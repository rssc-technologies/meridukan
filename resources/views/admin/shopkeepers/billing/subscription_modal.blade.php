<div class="modal fade" id="subscriptionModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.billing.store') }}">
                @csrf
                <div class="modal-header">
                    <h5>Subscription</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Free Orders Per Month</label>
                        <input type="number" name="free_orders_per_month" class="form-control" value="{{ $billing->free_orders_per_month ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Price Per Extra Order</label>
                        <input  type="number"  step="0.01"  name="price_per_extra_order"  class="form-control"  value="{{ $billing->price_per_extra_order ?? '' }}"  required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>