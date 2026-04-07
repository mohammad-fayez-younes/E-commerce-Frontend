<div class="modal fade" id="cartModal-{{ $order['id'] }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header text-white" style="background-color: #242924;">
                <h5 class="modal-title">
                    <i class="fas fa-receipt me-2"></i>
                    Order #{{ $order['id'] }} Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">

                {{-- Customer & Order Info --}}
                <div class="row g-3 mb-4">

                    {{-- Customer Info --}}
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title mb-3 text-primary">
                                    <i class="fas fa-user me-2"></i>
                                    Customer Information
                                </h6>

                                <p class="mb-1">
                                    <strong>Name:</strong> {{ $order['customer_name'] }}
                                </p>
                                <p class="mb-1">
                                    <strong>Email:</strong> {{ $order['customer_email'] }}
                                </p>
                                <p class="mb-1">
                                    <strong>Phone:</strong> {{ $order['customer_phone'] }}
                                </p>
                                <p class="mb-1">
                                    <strong>Address:</strong> {{ $order['customer_address'] }}
                                </p>
                                <p class="mb-0">
                                    <strong>Delivery Date:</strong> {{ $order['delivery_date'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Order Info --}}
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title mb-3 text-warning">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Order Information
                                </h6>

                                <p class="mb-1">
                                    <strong>Placed By:</strong>
                                    {{ empty($order['user']['name']) ? session('user')['name'] : $order['user']['name'] }}
                                </p>
                                <p class="mb-1">
                                    <strong>Note:</strong>
                                    <span class="text-muted">
                                        {{ $order['note'] ?? '—' }}
                                    </span>
                                </p>
                                <p class="mb-1">
                                    <strong>Status:</strong>
                                    <span class="badge {{ $colors[$order['status']] }}">
                                        {{ $order['status'] }}
                                    </span>
                                </p>
                                <p class="mb-0">
                                    <strong>Total:</strong>
                                    <span class="fw-bold text-success">
                                        {{ $order['total'] }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Order Items --}}
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title mb-3 text-success">
                            <i class="fas fa-box-open me-2"></i>
                            Order Items
                        </h6>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center">
                                <thead class="table-success fw-bold">
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($order['details'] as $item)
                                        <tr>
                                            <td class="text-start">
                                                <i class="fas fa-eye me-1 text-muted"></i>
                                                {{ $item['product_name'] }}
                                            </td>
                                            <td>{{ $item['quantity'] }}</td>
                                            <td>{{ $item['price'] }}$</td>
                                            <td class="fw-bold">
                                                {{ $item['quantity'] * $item['price'] }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr class="table-success fw-bold">
                                        <td colspan="3" class="text-end">
                                            <i class="fas fa-coins me-1"></i>
                                            Grand Total
                                        </td>
                                        <td>{{ $order['total'] }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
