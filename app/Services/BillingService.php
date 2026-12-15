<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\BillingSetting;
use App\Models\User;
use App\Models\InvoiceItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\ShopkeeperMonthlyUsage;

class BillingService
{
    public function generate(User $shopkeeper): Invoice
    {
        return DB::transaction(function () use ($shopkeeper) {

            $month = now()->month;

            $year = now()->year;

            $billing = BillingSetting::findOrFail(1);

            $orders = Order::query()

                ->where('shopkeeper_id', $shopkeeper->id)

                ->whereMonth('created_at', $month)

                ->whereYear('created_at', $year)

                ->orderBy('created_at')

                ->get();

            $totalOrders = $orders->count();

            $freeOrders = $billing->free_orders_per_month;

            $paidOrders = max(
                0,
                $totalOrders - $freeOrders
            );

            $amount = $paidOrders * $billing->price_per_extra_order;

            $invoice = Invoice::firstOrNew([

                'shopkeeper_id' => $shopkeeper->id,

                'billing_month' => $month,

                'billing_year' => $year,

            ]);

            if (!$invoice->exists) {
                $invoice->invoice_number = $this->generateInvoiceNumber($month, $year);
            }

            $invoice->total_orders = $totalOrders;

            $invoice->free_orders = $freeOrders;

            $invoice->chargeable_orders = $paidOrders;

            $invoice->price_per_order = $billing->price_per_extra_order;

            $invoice->subtotal = $amount;

            $invoice->grand_total = $amount;

            $invoice->payment_status = 'pending';

            $invoice->invoice_status = 'draft';

            $invoice->save();
            InvoiceItem::where('invoice_id',$invoice->id)->delete();
            $this->updateMonthlyUsage(

                $shopkeeper,
            
                $invoice
            
            );
            
            return $invoice;

        });

    }
    private function generateInvoiceNumber(int $month, int $year): string
    {
        $prefix = 'INV-' . $year . str_pad($month, 2, '0', STR_PAD_LEFT);
    
        $lastInvoice = Invoice::where('billing_month', $month)
            ->where('billing_year', $year)
            ->orderByDesc('id')
            ->first();
    
        if (!$lastInvoice) {
            $next = 1;
        } else {
    
            $parts = explode('-', $lastInvoice->invoice_number);
    
            $next = (int) end($parts) + 1;
        }
    
        return $prefix . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
    private function getBillingSetting(){}

    private function getMonthlyOrders( User $shopkeeper,int $month,  int $year)
    {
        return Order::query()
            ->with('customer')
            ->where('shopkeeper_id', $shopkeeper->id)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('created_at')
            ->get();
    }

    private function createOrUpdateInvoice(){}

    private function syncInvoiceItems(){}

    private function updateOrders(){}

    private function updateMonthlyUsage(){}
}