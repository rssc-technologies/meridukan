<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shop;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $allowedStatuses = Order::allowedStatuses();
        $allowedPaymentStatuses = $this->allowedPaymentStatuses();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in($allowedStatuses)],
            'payment_status' => ['nullable', Rule::in($allowedPaymentStatuses)],
            'shop_id' => ['nullable', 'integer', 'exists:shops,id'],
            'customer_id' => ['nullable', 'integer', 'exists:users,id'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $status = (string) ($validated['status'] ?? '');
        $paymentStatus = (string) ($validated['payment_status'] ?? '');
        $shopId = (int) ($validated['shop_id'] ?? 0);
        $customerId = (int) ($validated['customer_id'] ?? 0);
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $orders = Order::query()
            ->with([
                'customer:id,name,mobile',
                'shop:id,shop_name,city',
            ])
            ->withCount('orderItems')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('order_no', 'like', '%'.$search.'%')
                        ->orWhere('order_number', 'like', '%'.$search.'%')
                        ->orWhereHas('customer', function (Builder $customerQuery) use ($search): void {
                            $customerQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('mobile', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('shop', function (Builder $shopQuery) use ($search): void {
                            $shopQuery->where('shop_name', 'like', '%'.$search.'%')
                                ->orWhere('mobile', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($status !== '', fn (Builder $query): Builder => $query->where('status', $status))
            ->when($paymentStatus !== '', fn (Builder $query): Builder => $query->where('payment_status', $paymentStatus))
            ->when($shopId > 0, fn (Builder $query): Builder => $query->where('shop_id', $shopId))
            ->when($customerId > 0, fn (Builder $query): Builder => $query->where('customer_id', $customerId))
            ->when($startDate && $endDate, function (Builder $query) use ($startDate, $endDate): void {
                $query->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay(),
                ]);
            })
            ->when($startDate && ! $endDate, fn (Builder $query): Builder => $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay()))
            ->when(! $startDate && $endDate, fn (Builder $query): Builder => $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay()))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
            'paymentStatus' => $paymentStatus,
            'shopId' => $shopId,
            'customerId' => $customerId,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'allowedStatuses' => $allowedStatuses,
            'allowedPaymentStatuses' => $allowedPaymentStatuses,
            'shops' => Shop::query()->orderBy('shop_name')->get(['id', 'shop_name']),
            'customers' => $this->applyCustomerScope(User::query())
                ->orderBy('name')
                ->get(['id', 'name', 'mobile']),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()
            ->route('admin.orders.index')
            ->with('error', 'Orders are created through customer checkout flow.');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.orders.index')
            ->with('error', 'Orders are created through customer checkout flow.');
    }

    public function show(Order $order): View
    {
        $order->load([
            'customer:id,name,mobile,email,city,address',
            'shop:id,shop_name,owner_name,mobile,email,city,address,shop_category_id',
            'shop.shopCategory:id,name',
            'deliveryAddress',
            'customerDeliveryAddress',
            'orderItems.product:id,product_name,name',
            'payments' => fn ($query) => $query->latest('id'),
            'parchiRequest' => fn ($query) => $query->with(['items', 'attachments']),
            'quotation' => fn ($query) => $query->with('items'),
        ]);

        return view('admin.orders.show', [
            'order' => $order,
            'deliveryAddress' => $order->customerDeliveryAddress ?: $order->deliveryAddress,
            'allowedStatuses' => Order::allowedStatuses(),
            'allowedPaymentStatuses' => $this->allowedPaymentStatuses(),
        ]);
    }

    public function edit(Order $order): RedirectResponse
    {
        return redirect()->route('admin.orders.show', $order);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::allowedStatuses())],
            'payment_status' => ['nullable', Rule::in($this->allowedPaymentStatuses())],
            'cancel_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        return $this->persistStatusUpdate($order, $validated);
    }

    public function destroy(Order $order): RedirectResponse
    {
        if ($order->status !== Order::STATUS_CANCELLED) {
            return back()->with('error', 'Only cancelled orders can be deleted.');
        }

        try {
            $order->delete();

            return redirect()
                ->route('admin.orders.index')
                ->with('success', 'Order deleted successfully.');
        } catch (Throwable) {
            return back()->with('error', 'Unable to delete order right now.');
        }
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::allowedStatuses())],
            'cancel_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        return $this->persistStatusUpdate($order, $validated);
    }

    private function persistStatusUpdate(Order $order, array $validated): RedirectResponse
    {
        $nextStatus = (string) $validated['status'];
        $transitionError = $this->validateTransition($order, $nextStatus);

        if ($transitionError !== null) {
            return back()->with('error', $transitionError);
        }

        try {
            DB::transaction(function () use ($order, $validated, $nextStatus): void {
                $updates = [
                    'status' => $nextStatus,
                ];

                if (array_key_exists('payment_status', $validated) && $validated['payment_status'] !== null) {
                    $updates['payment_status'] = $validated['payment_status'];
                }

                if ($nextStatus === Order::STATUS_CONFIRMED && ! $order->confirmed_at) {
                    $updates['confirmed_at'] = now();
                }

                if ($nextStatus === Order::STATUS_DELIVERED) {
                    if (! $order->confirmed_at) {
                        $updates['confirmed_at'] = now();
                    }

                    if (! $order->delivered_at) {
                        $updates['delivered_at'] = now();
                    }
                }

                if ($nextStatus === Order::STATUS_CANCELLED) {
                    if (! $order->cancelled_at) {
                        $updates['cancelled_at'] = now();
                    }

                    $updates['cancel_reason'] = $validated['cancel_reason'] ?? $order->cancel_reason;
                }

                $order->update($updates);
            });

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success', 'Order status updated successfully.');
        } catch (Throwable) {
            return back()->with('error', 'Unable to update order status right now.');
        }
    }

    private function validateTransition(Order $order, string $nextStatus): ?string
    {
        $currentStatus = (string) $order->status;

        if ($currentStatus === Order::STATUS_DELIVERED && $nextStatus !== Order::STATUS_DELIVERED) {
            return 'Delivered order cannot be moved to another status.';
        }

        if ($currentStatus === Order::STATUS_CANCELLED && $nextStatus !== Order::STATUS_CANCELLED) {
            return 'Cancelled order cannot be moved to another status.';
        }

        if ($currentStatus === Order::STATUS_PENDING && $nextStatus === Order::STATUS_DELIVERED) {
            return 'Pending order must be confirmed before setting as delivered.';
        }

        if ($currentStatus === Order::STATUS_CONFIRMED && $nextStatus === Order::STATUS_PENDING) {
            return 'Confirmed order cannot be moved back to pending.';
        }

        return null;
    }

    private function applyCustomerScope(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery): void {
            $subQuery->where('role', User::ROLE_CUSTOMER);
        });
    }

    private function allowedPaymentStatuses(): array
    {
        return [
            Order::PAYMENT_UNPAID,
            Order::PAYMENT_ADVANCE_PAID,
            Order::PAYMENT_PAID,
            Order::PAYMENT_REFUNDED,
            Order::PAYMENT_PENDING,
            Order::PAYMENT_FAILED,
        ];
    }
}
