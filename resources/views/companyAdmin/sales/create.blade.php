@extends('companyAdmin.layouts.master')

@section('page-title')
  Add Sales
@endsection

@section('main-content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                  <form name="formCreate" id="formCreate" method="POST" action="{{ route('company-sale.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-body">
        <h3 class="card-title">Add Sales</h3>
        <hr>
        <div class="row p-t-20">

            <!-- Customer Field -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Customer</label><br>
                    <select name="customer_id" id="customer_id" class="form-control" style="width:400px;">
                        <option value="">Select a customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <small class="form-control-feedback text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
      <!-- Items Field -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label">Items</label><br>
                        <select name="item_id" id="item_id" class="form-control" style="width:420px;">
                            <option value="">Select an Item</option>
                            @foreach ($items as $item)
                                @php
                                    $selected = false;
                                    // Check if this item was previously selected in the form (not in table)
                                    if (old('item_id') == $item->id) {
                                        $selected = true;
                                    }
                                @endphp
                                <option value="{{ $item->id }}" data-sale-price="{{ $item->sale_price }}" {{ $selected ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <small class="form-control-feedback text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            
            <!-- Note Field -->
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label">Note</label>
                    <input type="text" name="note" id="note" class="form-control" value="{{ old('note') }}">
                    @error('note')
                        <small class="form-control-feedback text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            
            <!-- Bottles Field -->
            <!-- Bottles Field -->
<div class="col-md-6">
    <div class="form-group">
        <label class="control-label">19L Empty bottles</label>
        <input type="number" name="initial_bottles" id="initial_bottles" class="form-control" value="{{ old('initial_bottles') }}">
        @error('bottles')
            <small class="form-control-feedback text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="md-3">
            <label for="example-text-input" class="form-label" style="margin-top: 43px;"></label>
            <i class="btn btn-secondary btn-rounded waves-effect waves-light fa fa-plus-circle addeventmore"> Add Items</i>
        </div>
    </div><br><br>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>19L Empty bottles</th>
                <th>Unit Price</th>
                <th>Total Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="addRow">
            <!-- New rows will be appended here -->
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong></strong></td>
                <td>
                    <input type="text" name="total_amount" id="total_amount" class="form-control text-right" value="{{ old('total_amount', '0') }}" readonly>
                </td>
                <!--<td></td>-->
            </tr>
        </tfoot>
    </table>
    
    <!-- Payment Type Field -->
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Payment Type</label>
            <div class="d-flex">
                <div class="form-check mx-3">
                    <input type="radio" name="payment" id="payment_credit" value="credit" class="form-check-input" onchange="togglePaymentFields()" {{ old('payment', 'credit') == 'credit' ? 'checked' : '' }}>
                    <label class="form-check-label" for="payment_credit">Credit</label>
                </div>
                <div class="form-check mx-3">
                    <input type="radio" name="payment" id="payment_cash" value="cash" class="form-check-input" onchange="togglePaymentFields()" {{ old('payment') == 'cash' ? 'checked' : '' }}>
                    <label class="form-check-label" for="payment_cash">Cash</label>
                </div>
            </div>
            @error('payment')
                <small class="form-control-feedback text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
    
    <!-- Cash Fields -->
    <div id="cashFields" style="display: {{ old('payment') == 'cash' ? 'block' : 'none' }};">
        <div class="form-group">
            <label for="cash_received">Cash Received</label>
            <input type="number" name="cash_received" id="cash_received" class="form-control" value="{{ old('cash_received', 0) }}">
            @error('cash_received')
                <small class="form-control-feedback text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label for="balance">Balance</label>
            <input type="number" name="balance" id="balance" class="form-control" value="{{ old('balance', 0) }}" readonly>
            @error('balance')
                <small class="form-control-feedback text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <!-- Buttons -->
    <div class="form-actions mt-5">
        <!-- Clear Button -->
        <a href="/company/sale" class="btn btn-secondary" onclick="clearForm()">
            Clear
        </a>

        <!-- Post Button -->
        <button type="submit" class="btn btn-primary" id="postButton">
            Save
        </button>
    </div>
</form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Handlebars template -->
<script id="document-template" type="text/x-handlebars-template">
    <tr class="delete_add_more_item" id="delete_add_more_item">
        <td>
            <input type="hidden" name="customer_id" value="@{{customer_id}}">
            @{{customer_name}}
        </td>
        <td>
            <input type="hidden" name="item_id[]" value="@{{item_id}}">
            @{{item_name}}
        </td>
        <td>
            <input type="number" name="buying_qty[]" min="1" class="form-control buying_qty">
        </td>
        <td>
            <input type="number" name="bottles[]" class="form-control bottles" value="@{{bottles}}" readonly>
        </td>

        <td>
            <input type="number" name="unit_price[]" class="form-control unit_price" value="@{{unit_price}}.0" readonly>
        </td>
        <td>
            <input type="number" name="buying_price[]" class="form-control buying_price text-right" value="0" readonly>
        </td>
        <td>
            <i class="btn btn-danger btn-sm fa fa-window-close removeeventmore"></i>
        </td>
    </tr>
</script>

<!-- Handlebars CDN -->
<script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    $(document).ready(function(){
        var itemSalePrice = {};
    
        // Store sale prices for items
        $('#item_id option').each(function(){
            var itemId = $(this).val();
            var salePrice = $(this).data('sale-price');
            itemSalePrice[itemId] = salePrice;
        });
    
        // Add event handler
        $(document).on("click", ".addeventmore", function(){
            var customer_id = $('#customer_id').val();
            var customer_name = $('#customer_id').find('option:selected').text();
            var item_id = $('#item_id').val();
            var item_name = $('#item_id').find('option:selected').text();
            var unit_price = itemSalePrice[item_id];
           // In the addeventmore click handler:
var bottles = $('#initial_bottles').val(); // Changed from $('#bottles').val()
    
            // Ensure customer and item are selected
            if (customer_id == '') {
                toastr.error('Please select a customer first!');
                return;
            }
    
            if (item_id == '') {
                toastr.error('Please select an item first!');
                return;
            }
    
            // Get the Handlebars template
            var source = $("#document-template").html();
            var template = Handlebars.compile(source);
    
            // Prepare the data for the template
            var data = {
                customer_id: customer_id,
                customer_name: customer_name,
                item_id: item_id,
                item_name: item_name,
                unit_price: unit_price,
                bottles: bottles 
            }
            // Generate the HTML
            var html = template(data);
    
            // Append the generated HTML to the table
            $("#addRow").append(html);
    
            // Disable customer selection
            $('#customer_id').prop('disabled', true);
        });
    
        // Remove event handler
        $(document).on("click", ".removeeventmore", function(event){
            $(this).closest('.delete_add_more_item').remove();
            totalAmountPrice();
    
            // Enable customer selection if no items are left
            if ($('#addRow').children().length === 0) {
                $('#customer_id').prop('disabled', false);
            }
        });
    
        // Update buying price
        $(document).on('keyup click', '.unit_price, .buying_qty', function(){
            var unit_price = $(this).closest("tr").find("input.unit_price").val();
            var qty = $(this).closest("tr").find("input.buying_qty").val();
            var total = (unit_price * qty).toFixed(2); // ensure two decimal places
            $(this).closest("tr").find("input.buying_price").val(total);
            totalAmountPrice();
        });
    
        // Calculate total amount
        function totalAmountPrice(){
            var sum = 0;
            $(".buying_price").each(function(){
                var value = $(this).val();
                if (!isNaN(value) && value.length != 0) {
                    sum += parseFloat(value);
                }   
            });
            $('#total_amount').val(sum.toFixed(2)); // ensure two decimal places
        }
    
        // Update balance based on cash received
        $(document).on('keyup', '#cash_received', function(){
            var totalAmount = parseFloat($('#total_amount').val());
            var cashReceived = parseFloat($(this).val());
            var balance = totalAmount - cashReceived;
            $('#balance').val(balance.toFixed(2)); // ensure two decimal places
        });
    });
    
    // Show/hide payment fields based on selected payment type
    function togglePaymentFields() {
        var paymentType = $('input[name="payment"]:checked').val();
    
        if (paymentType === 'cash') {
            $('#cashFields').slideDown();
            $('#bankFields').slideUp();
        } else if (paymentType === 'bank') {
            $('#cashFields').slideUp();
            $('#bankFields').slideDown();
        } else {
            $('#cashFields').slideUp();
            $('#bankFields').slideUp();
        }
    }
    
    // Clear form function
    function clearForm() {
        document.getElementById("formCreate").reset();
        $('#total_amount').val('');
        $('#addRow').empty();
        $('#balance').val('');
        $('#customer_id').prop('disabled', false); // Enable customer selection on form reset
    }
</script>

@if(old('item_id'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // old values
        let items    = @json(old('item_id'));
        let qtys     = @json(old('buying_qty'));
        let prices   = @json(old('unit_price'));
        let totals   = @json(old('buying_price'));
        let bottles  = @json(old('bottles'));
        let customer = @json(old('customer_id'));

        // lookup maps for names (from controller you passed $customers, $items)
        let customers = @json($customers->pluck('name','id'));
        let itemNames = @json($items->pluck('name','id'));

        let tbody = document.getElementById("addRow");

        items.forEach((item_id, index) => {
            let tr = document.createElement("tr");
            tr.innerHTML = `
                <td>
                    <input type="hidden" name="customer_id" value="${customer}">
                    ${customers[customer] ?? ''}
                </td>
                <td>
                    <input type="hidden" name="item_id[]" value="${item_id}">
                    ${itemNames[item_id] ?? ''}
                </td>
                <td>
                    <input type="number" name="buying_qty[]" value="${qtys[index]}" class="form-control buying_qty">
                </td>
                <td>
                    <input type="number" name="bottles[]" value="${bottles[index]}" class="form-control bottles" readonly>
                </td>
                <td>
                    <input type="number" name="unit_price[]" value="${prices[index]}" class="form-control unit_price" readonly>
                </td>
                <td>
                    <input type="number" name="buying_price[]" value="${totals[index]}" class="form-control buying_price text-right" readonly>
                </td>
                <td>
                    <i class="btn btn-danger btn-sm fa fa-window-close removeeventmore"></i>
                </td>
            `;
            tbody.appendChild(tr);
        });

        // restore total
        document.getElementById("total_amount").value = 
            totals.reduce((a, b) => parseFloat(a) + parseFloat(b), 0);
    });
</script>
@endif



@endsection
