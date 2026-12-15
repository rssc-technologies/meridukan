<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AdminCustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        if (! in_array($status, [User::STATUS_ACTIVE, User::STATUS_INACTIVE], true)) {
            $status = '';
        }

        $customers = $this->applyCustomerScope(User::query())
            ->withCount([
                'customerParchiRequests as total_parchi_requests_count',
                'customerOrders as total_orders_count',
                'customerOrders as delivered_orders_count' => fn (Builder $query): Builder => $query->where('status', Order::STATUS_DELIVERED),
                'customerOrders as cancelled_orders_count' => fn (Builder $query): Builder => $query->where('status', Order::STATUS_CANCELLED),
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('mobile', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('city', 'like', '%'.$search.'%');
                });
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where(function (Builder $statusQuery) use ($status): void {
                    $statusQuery->where('status', $status);
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()
            ->route('admin.customers.index')
            ->with('error', 'Customer creation is managed through app registration.');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('admin.customers.index')
            ->with('error', 'Customer creation is managed through app registration.');
    }

    public function show(User $customer): View
    {
        $this->ensureCustomer($customer);

        $customer->loadCount([
            'customerParchiRequests as total_parchi_requests_count',
            'customerOrders as total_orders_count',
            'customerOrders as delivered_orders_count' => fn (Builder $query): Builder => $query->where('status', Order::STATUS_DELIVERED),
            'customerOrders as cancelled_orders_count' => fn (Builder $query): Builder => $query->where('status', Order::STATUS_CANCELLED),
        ]);

        $recentOrders = $customer->customerOrders()
            ->with(['shop:id,shop_name,city'])
            ->latest('id')
            ->limit(10)
            ->get();

        $recentParchiRequests = $customer->customerParchiRequests()
            ->with(['shop:id,shop_name,city'])
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.customers.show', [
            'customer' => $customer,
            'recentOrders' => $recentOrders,
            'recentParchiRequests' => $recentParchiRequests,
        ]);
    }

    public function edit(User $customer): View
    {
        $this->ensureCustomer($customer);

        return view('admin.customers.edit', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request, User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'mobile')->ignore($customer->id),
                Rule::unique('users', 'mobile')->ignore($customer->id),
            ],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($customer->id)],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ]);

        try {
            DB::transaction(function () use ($customer, $validated): void {
                $customer->update([
                    'name' => $validated['name'],
                    'mobile' => $validated['mobile'] ?? null,
                    'mobile' => $validated['mobile'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'role' => User::ROLE_CUSTOMER,
                    'user' => User::TYPE_CUSTOMER,
                    'status' => $validated['status'],
                    'account_status' => $validated['status'],
                ]);
            });

            return redirect()
                ->route('admin.customers.show', $customer)
                ->with('success', 'Customer updated successfully.');
        } catch (Throwable) {
            return back()
                ->withInput()
                ->with('error', 'Unable to update customer right now. Please try again.');
        }
    }

    public function destroy(User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        try {
            $customer->delete();

            return redirect()
                ->route('admin.customers.index')
                ->with('success', 'Customer deleted successfully.');
        } catch (Throwable) {
            return redirect()
                ->route('admin.customers.index')
                ->with('error', 'Unable to delete customer right now.');
        }
    }

    public function updateStatus(Request $request, User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $validated = $request->validate([
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_INACTIVE])],
        ]);

        try {
            DB::transaction(function () use ($customer, $validated): void {
                $customer->update([
                    'status' => $validated['status'],
                    'role' => User::ROLE_CUSTOMER,
                    'user' => User::TYPE_CUSTOMER,
                ]);
            });

            return back()->with('success', 'Customer status updated successfully.');
        } catch (Throwable) {
            return back()->with('error', 'Unable to update customer status right now.');
        }
    }

    private function applyCustomerScope(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery): void {
            $subQuery->where('role', User::ROLE_CUSTOMER);
        });
    }

    private function ensureCustomer(User $user): void
    {
        if (! $this->isCustomer($user)) {
            abort(404);
        }
    }

    private function isCustomer(User $user): bool
    {
        return $user->role === User::ROLE_CUSTOMER;
    }
}