@extends('admin.admin_master')
@section('admin')
    <div class="content d-flex flex-column flex-column-fluid">
        <div class="d-flex flex-column-fluid">
            <div class="container-fluid my-4">
                <div class="d-md-flex align-items-center justify-content-between">
                    <h3 class="mb-0">Edit Return Purchase</h3>
                    <div class="text-end my-2 mt-md-0"><a class="btn btn-outline-primary"
                            href="{{ route('return.purchase.all') }}">Back</a></div>
                </div>


                <div class="card">
                    <div class="card-body">
                        <form action=" {{ route('return.purchase.update', $returnPurchase->id) }}" method="post">
                            @csrf
                            @method('PATCH')


                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Date: <span class="text-danger">*</span></label>
                                                <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>"
                                                    class="form-control" value="{{ $returnPurchase->date }}">
                                                @error('date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <div class="form-group w-100">
                                                    <label class="form-label" for="formBasic">Warehouse : <span
                                                            class="text-danger">*</span></label>
                                                            <input type="hidden" name="warehouse_id" value="{{$returnPurchase->warehouse_id  }}">
                                                    <select  id="warehouse_id"
                                                        class="form-control form-select" disabled>
                                                        <option value="">Select Warehouse</option>
                                                        @foreach ($warehouses as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ $item->id == $returnPurchase->warehouse_id ? 'selected' : '' }}>
                                                                {{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <small id="warehouse_error" class="text-danger d-none">Please select the
                                                        first warehouse.</small>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <div class="form-group w-100">
                                                    <label class="form-label" for="formBasic">Supplier : <span
                                                            class="text-danger">*</span></label>
                                                    <select name="supplier_id" id="supplier_id"
                                                        class="form-control form-select" >
                                                        <option value="">Select Supplier</option>
                                                        @foreach ($suppliers as $item)
                                                            <option value="{{ $item->id }}"
                                                                {{ $item->id == $returnPurchase->supplier_id ? 'selected' : '' }}>
                                                                {{ $item->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('supplier_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Product:</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-search"></i>
                                                    </span>
                                                    <input type="search" id="product_search" name="search"
                                                        class="form-control" placeholder="Search product by code or name">
                                                </div>
                                                <div id="product_list" class="list-group mt-2"></div>
                                            </div>
                                        </div>




                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="form-label">Order items: <span
                                                        class="text-danger">*</span></label>
                                                <table class="table table-striped table-bordered dataTable"
                                                    style="width: 100%;">
                                                    <thead>
                                                        <tr role="row">
                                                            <th>Product</th>
                                                            <th>Net Unit Cost</th>
                                                            <th>Stock</th>
                                                            <th>Qty</th>
                                                            <th>Discount</th>
                                                            <th>Subtotal</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="productBody">
                                                        @foreach ($returnPurchase->returnPurchaseItems as $item)
                                                            <tr data-id="{{ $item->id }}">
                                                                <td class="d-flex align-items-center gap-2">
                                                                    <input type="text" class="form-control"
                                                                        value="{{ $item->product->code }} - {{ $item->product->name }}"
                                                                        readonly style="max-width: 300px">
                                                                    <button type="button"
                                                                        class="btn btn-primary btn-sm
                                                                    edit-discount-btn"
                                                                        data-id="{{ $item->id }}"
                                                                        data-name="{{ $item->product->name }}"
                                                                        data-cost="{{ $item->net_unit_cost }}"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#discountModal"><span
                                                                            class="mdi mdi-book-edit "></span></button>

                                                                </td>

                                                                <td>
                                                                    <input type="number"
                                                                        name="products[{{ $item->product->id }}][net_unit_cost]"
                                                                        class="form-control net-cost"
                                                                        value="{{ $item->net_unit_cost }}" readonly>
                                                                </td>

                                                                <td>
                                                                    <input type="number"
                                                                        name="products[{{ $item->product->id }}][stock]"
                                                                        class="form-control" value="{{ $item->stock }}" style="max-width: 80px"
                                                                        readonly>
                                                                </td>

                                                                <td>
                                                                    <div class="input-group d-flex align-items-center">
                                                                        <button
                                                                            class="btn btn-outline-secondary decrement-qty"
                                                                            type="button">−</button>
                                                                        <input type="number"
                                                                            name="products[{{ $item->product->id }}][quantity]"
                                                                            class="form-control text-center qty-input"
                                                                            value="{{ $item->quantity }}" min="1"
                                                                            max="{{ $item->product->product_qty }}"
                                                                            data-cost="{{ $item->net_unit_cost }}"
                                                                            style="max-width: 100px;">
                                                                        <button
                                                                            class="btn btn-outline-secondary increment-qty"
                                                                            type="button">+</button>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        class="form-control discount-input"
                                                                        name="products[{{ $item->product->id }}][discount]"
                                                                        value="{{ $item->discount }}" min="0"
                                                                        style="width:100px">
                                                                </td>
                                                                <td class="subtotal">{{ number_format($item->sub_total, 2) }}</td>
                                                                <input type="hidden" name="products[{{ $item->product->id }}][sub_total]" value="{{ $item->sub_total }}">
                                                                <td><button type="button" data-id="{{ $item->id }}"
                                                                        class="btn btn-danger btn-sm remove-product"><span
                                                                            class="mdi mdi-delete-circle mdi-18px"></span></button>
                                                                </td>

                                                            </tr>
                                                        @endforeach


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 ms-auto">
                                                <div class="card">
                                                    <div class="card-body pt-7 pb-2">
                                                        <div class="table-responsive">
                                                            <table class="table border">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="py-3">Discount</td>
                                                                        <td class="py-3" id="displayDiscount">TK
                                                                            {{ $returnPurchase->discount }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="py-3">Shipping</td>
                                                                        <td class="py-3" id="shippingDisplay">TK
                                                                            {{ $returnPurchase->shipping }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="py-3 text-primary">Grand Total</td>
                                                                        <td class="py-3 text-primary" id="grandTotal">TK
                                                                            {{ $returnPurchase->grand_total }}</td>
                                                                        <input type="hidden" name="grand_total" value="{{ $returnPurchase->grand_total }}">
                                                                    </tr>


                                                                    <tr class="d-none">
                                                                        <td class="py-3">Paid Amount</td>
                                                                        <td class="py-3" id="paidAmount">
                                                                            <input type="text" name="paid_amount"
                                                                                placeholder="Enter amount paid"
                                                                                class="form-control">
                                                                        </td>
                                                                    </tr>
                                                                    <!-- new add full paid functionality  -->
                                                                    <tr class="d-none">
                                                                        <td class="py-3">Full Paid</td>
                                                                        <td class="py-3" id="fullPaid">
                                                                            <input type="text" name="full_paid"
                                                                                id="fullPaidInput">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="d-none">
                                                                        <td class="py-3">Due Amount</td>
                                                                        <td class="py-3" id="dueAmount">TK 0.00</td>
                                                                        <input type="hidden" name="due_amount">
                                                                    </tr>


                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Discount: </label>
                                                <input type="number" id="inputDiscount" name="discount"
                                                    class="form-control" value="{{ $returnPurchase->discount }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Shipping: </label>
                                                <input type="number" id="inputShipping" name="shipping"
                                                    class="form-control" value="{{ $returnPurchase->shipping }}">
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group w-100">
                                                    <label class="form-label" for="formBasic">Status : <span
                                                            class="text-danger">*</span></label>
                                                    <select name="status" id="status"
                                                        class="form-control form-select">
                                                        <option value="">Select Status</option>
                                                        <option value="Received"
                                                            {{ $returnPurchase->status == 'Received' ? 'selected' : '' }}>
                                                            Received</option>
                                                        <option value="Pending"
                                                            {{ $returnPurchase->status == 'Pending' ? 'selected' : '' }}>Pending
                                                        </option>
                                                        <option value="Ordered"
                                                            {{ $returnPurchase->status == 'Ordered' ? 'selected' : '' }}>Ordered
                                                        </option>
                                                    </select>
                                                    @error('status')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mt-2">
                                            <label class="form-label">Notes: </label>
                                            <textarea class="form-control" name="note" rows="3" placeholder="Enter Notes">{{ $returnPurchase->note }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-12">
                                <div class="d-flex mt-5 justify-content-end">
                                    <button class="btn btn-primary me-3" type="submit">Save</button>
                                    <a class="btn btn-secondary" href="{{ route('purchase.all') }}">Cancel</a>
                                </div>
                            </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
    const productBody = document.getElementById("productBody");

    // Update subtotal when quantity or net unit cost changes
    productBody.addEventListener("input", function (e) {
        if (e.target.classList.contains("qty-input") || e.target.classList.contains("net-cost") || e.target.classList.contains("discount-input")) {
            updateRowSubtotal(e.target.closest("tr"));
        }
    });
    
    // Increment quantity
    productBody.addEventListener("click", function (e) {
        if (e.target.classList.contains("increment-qty")) {
            let input = e.target.closest(".input-group").querySelector(".qty-input");
            let max = parseInt(input.getAttribute("max"));
            let value = parseInt(input.value) || 0;
            if (value < max) {
                input.value = value + 1;
                // Trigger input event to ensure all calculations update
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }
        
        // Decrement quantity
        if (e.target.classList.contains("decrement-qty")) {
            let input = e.target.closest(".input-group").querySelector(".qty-input");
            let min = parseInt(input.getAttribute("min"));
            let value = parseInt(input.value) || 0;
            if (value > min) {
                input.value = value - 1;
                // Trigger input event to ensure all calculations update
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }
        
        // Remove item
        if (e.target.classList.contains("remove-item") || e.target.closest(".remove-product")) {
            e.target.closest("tr").remove();
            updateGrandTotal();
        }
    });

    function updateRowSubtotal(row) {
        let qty = parseFloat(row.querySelector(".qty-input").value) || 0;
        let discount = parseFloat(row.querySelector(".discount-input").value) || 0;
        
        // Get cost - try net-cost input first, then fall back to dataset.cost
        let costInput = row.querySelector(".net-cost");
        let cost = 0;
        
        if (costInput) {
            cost = parseFloat(costInput.value) || 0;
        } else {
            // Fallback to dataset if net-cost input doesn't exist
            let qtyInput = row.querySelector(".qty-input");
            cost = parseFloat(qtyInput.dataset.cost) || 0;
        }
        
        // Calculate subtotal
        let subtotal = (qty * cost) - discount;
        
        // Ensure subtotal is not negative
        if (subtotal < 0) {
            subtotal = 0;
        }
        
        // Update visible subtotal
        let subtotalCell = row.querySelector(".subtotal");
        if (subtotalCell) {
            subtotalCell.textContent = subtotal.toFixed(2);
        }
        
        // Update hidden input for subtotal
        let subtotalInput = row.querySelector("input[name*='[subtotal]']");
        if (subtotalInput) {
            subtotalInput.value = subtotal.toFixed(2);
        }
        
        // Update Grand Total
        updateGrandTotal();
    }

    // Grand total update function
    function updateGrandTotal() {
        let grandTotal = 0;
        
        // Calculate subtotal sum from all hidden subtotal inputs
        document.querySelectorAll("input[name*='[subtotal]']").forEach(function (input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        
        // Alternative: calculate from visible subtotal cells if inputs don't exist
        if (grandTotal === 0) {
            document.querySelectorAll(".subtotal").forEach(function (item) {
                grandTotal += parseFloat(item.textContent) || 0;
            });
        }
        
        // Get discount and shipping values
        let discount = parseFloat(document.getElementById("inputDiscount").value) || 0;
        let shipping = parseFloat(document.getElementById("inputShipping").value) || 0;
        
        // Apply discount and add shipping cost
        grandTotal = grandTotal - discount + shipping;
        
        // Ensure grand total is not negative
        if (grandTotal < 0) {
            grandTotal = 0;
        }
        
        // Update Grand Total display
        document.getElementById("grandTotal").textContent = `TK ${grandTotal.toFixed(2)}`;
        
        // Also update the hidden input field
        document.getElementById("grandTotalInput").value = grandTotal.toFixed(2);
    }
    
    // Also update grand total when discount or shipping changes
    document.getElementById("inputDiscount")?.addEventListener("input", updateGrandTotal);
    document.getElementById("inputShipping")?.addEventListener("input", updateGrandTotal);
    
    // Initialize subtotals on page load
    document.querySelectorAll(".qty-input").forEach(input => {
        updateRowSubtotal(input.closest("tr"));
    });
});
</script>

@endsection
