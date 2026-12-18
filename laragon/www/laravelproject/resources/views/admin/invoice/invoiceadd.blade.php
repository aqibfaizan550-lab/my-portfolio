@extends('admin.master')

@section('page-title')
Add Invoice
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Add Invoice</h4>
                            
                            <form method="POST" action="{{ route('store.invoice') }}" id="myForm" enctype="multipart/form-data">           
                                @csrf                 

                                <!-- All Fields in a Single Perfect Line -->
                                <div class="row g-3 align-items-end mb-4">
                                    
                                    <!-- Invoice No -->
                                    <div class="col-md-1 form-group">
                                        <label for="invoice_no" class="form-label">Invoice No</label>
                                        <input class="form-control" type="text" readonly name="invoice_no" id="invoice_no" value="{{ $invoice_no }}">
                                    </div>
                                    
                                    <!-- Date -->
                                    <div class="col-md-2 form-group">
                                        <label for="date" class="form-label">Date</label>
                                        <input class="form-control" type="date" name="date" id="date" value="{{ date('Y-m-d') }}">
                                    </div>
                                    
                                    <!-- Category Name -->
                                    <div class="col-md-3 form-group"> 
                                        <label for="category_id" class="form-label">Category Name</label>
                                        <select name="category_id" id="category_id" class="form-select select2">
                                            <option selected value="">Open this select menu</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Product Name -->
                                    <div class="col-md-3 form-group"> 
                                        <label for="product_id" class="form-label">Product Name</label>
                                        <select name="product_id" id="product_id" class="form-select select2">
                                            <option selected value="">Open this select menu</option>
                                        </select>
                                    </div>
 
                                    <!-- Pcs/KG -->
                                    <div class="col-md-2 form-group">
                                        <label for="quantity" class="form-label">Pcs/KG</label>
                                        <input class="form-control" type="number" name="quantity" id="quantity" value="" readonly>
                                    </div>

                                    <div class="col-md-2 form-group">
                                        <button type="button" class="btn btn-secondary btn-rounded waves-effect waves-light w-100 addeventmore text-nowrap">
                                            <i class="fas fa-plus-circle me-1"></i> Add More
                                        </button> 
                                    </div>

                                </div>

                                <!-- Dynamic Table Section -->
                                <div class="p-3">
                                    <table class="table table-sm table-bordered" width="100%" style="border-color: #ddd;">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Product Name</th>
                                                <th width="10%">PSC/KG</th>
                                                <th width="15%">Unit price</th>
                                                <th width="15%">Total price</th>
                                                <th width="7%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="addrow" class="addrow">
                                        </tbody>

                                        <tbody>
                                            <tr>
                                                <td colspan="4">Discount</td>
                                                <td>
                                                    <input type="text" name="discount_price" value="0" class="form-control discount_price" id="discount_price" style="background-color: #ddd;">
                                                </td>

                                            </tr>
                                            <tr>
                                                <td colspan="4">grand total</td>
                                                <td>
                                                    <input type="text" name="estimated_amount" value="0" class="form-control estimated_amount" id="estimated_amount" readonly style="background-color: #ddd;">
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    </div>
                                    

                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <textarea name="description" id="description" class="form-control" placeholder="description"></textarea>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="paid status">Paid status</label>
                                        <select name="paid_status" id="paid_status" class="form-select">
                                            <option value="">Select Status</option>
                                            <option value="full_paid">full paid</option>
                                            <option value="full_due">full due</option>
                                            <option value="partial_paid">partial paid</option>
                                        </select>

                                        <input type="text" name="paid_amount" id="paid_amount" class="form-control paid_amount" style="display: none;" placeholder="Enter Paid amount">
                                    </div>

                                    <div class="form-group col-md-9">
                                        <label for="customer">customer</label>
                                        <select name="customer_id" id="customer" class="form-select">
                                            <option value="">Select customer</option>

                                            @foreach ($customer as $custom)
                                            <option value="{{ $custom->id }}">{{ $custom->name }} - {{ $custom->mobile_no }}</option>
                                            @endforeach
                                            <option value="new_customer">New Customer</option>
                                        </select>
                                    </div>
                                </div> <br>

                                <div class="row new-customer" style="display: none;">
                                    <div class="form-group col-md-4">
                                        <input type="text" name="name" id="name" class="form-control" placeholder="enter customer name">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <input type="text" name="mobile_no" id="mobile_no" class="form-control" placeholder="enter customer mobile_no">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <input type="text" name="email" id="email" class="form-control" placeholder="enter customer email">
                                    </div>

                                </div>
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <input type="submit" class="btn btn-rounded btn-info px-4" value="Add Invoice">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>        
            </div>
        </div>
    </div>
</div>

<!-- Handlebars Template -->
<script id="document-template" type="text/x-handlebars-template">
<tr class="delete_add_more_item">
    <input type="hidden" name="date" value="@{{date}}">
    <input type="hidden" name="invoice_no" value="@{{invoice_no}}">

    <td>
        <input type="hidden" name="category_id[]" value="@{{category_id}}">
        @{{category_name}}
    </td>

    <td>
        <input type="hidden" name="product_id[]" value="@{{product_id}}">
        @{{product_name}}
    </td>
    
    <td>
        <input type="number" name="selling_qty[]" min="1" class="form-control selling_qty text-right" value="">
    </td>

    <td>
        <!-- Yeh input field missing tha -->
        <input type="number" name="unit_price[]" class="form-control unit_price text-right" value="">
    </td>

    <td>
        <input type="number" name="selling_price[]" class="form-control selling_price text-right" value="0" readonly>
    </td>

    <td>
        <i class="btn btn-danger btn-sm fas fa-window-close removeeventmore"></i>
    </td>
</tr>
</script>

<!-- Scripts (Removed Duplications) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/handlebars.js/4.7.7/handlebars.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>
    $(document).ready(function(){
        $(document).on('click', ".addeventmore", function(){
            var date = $('#date').val();
            var invoice_no = $('#invoice_no').val(); 
            var category_id = $('#category_id').val();
            var category_name = $('#category_id').find('option:selected').text();
            var product_id = $('#product_id').val();
            var product_name = $('#product_id').find('option:selected').text();

            if(date == ''){
                alert("Date is required");
                return false;
            }

            if(invoice_no == ''){
                alert("Invoice No is required");
                return false;
            }

            if(category_id == ''){
                alert("Category is required");
                return false;
            }

            if(product_id == ''){
                alert("Product is required");
                return false;
            }

            var source = $("#document-template").html();
            var template = Handlebars.compile(source); 
            
            var data = {
                date: date,
                invoice_no: invoice_no,
                category_id: category_id,
                category_name: category_name,
                product_id: product_id,
                product_name: product_name
            };

            var html = template(data);
            $("#addrow").append(html);
        });

        $(document).on("click", ".removeeventmore", function(e){
            $(this).closest(".delete_add_more_item").remove();
            totalamountprice();
        });

$(document).on("keyup click", '.unit_price,.selling_qty', function(){
            var unit_price = $(this).closest('tr').find('input.unit_price').val();
            var qty = $(this).closest('tr').find('input.selling_qty').val();
            var total = unit_price * qty;
            $(this).closest("tr").find('input.selling_price').val(total);
            totalamountprice();
        });

        $(document).on('keyup change', "#discount_price", function(){
            totalamountprice();
        });

        function totalamountprice(){
            var sum = 0;
            $(".selling_price").each(function(){
                var value = $(this).val();
                if(!isNaN(value) && value.length != 0){
                    sum += parseFloat(value);
                }
            });

            var discount_amount = $('#discount_price').val();
            if(!isNaN(discount_amount) && discount_amount.length != 0){
                sum -= parseFloat(discount_amount);
            }
            
            $('#estimated_amount').val(sum);
        }
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('change', "#category_id", function() {
            var category_id = $(this).val();
            if (category_id) {
                $.ajax({
                    url: "{{ route('get-product') }}", 
                    type: "GET",                        
                    data: { category_id: category_id },
                    dataType: "json",
                    success: function(data) {
                        var html = '<option value="">Select Product</option>';
                        $.each(data, function(key, v) {
                            html += '<option value="' + v.id + '">' + v.name + '</option>';
                        });
                        $('#product_id').html(html).trigger('change'); 
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#product_id').html('<option value="">Open this select menu</option>').trigger('change');
                $('#quantity').val('');
            }
        });
        $('#product_id').on('change', function() {
            var product_id = $(this).val();
            if (product_id) {
                $.ajax({
                    url: "{{ route('check-product-stock') }}", 
                    type: "GET",                        
                    data: { product_id: product_id },
                    dataType: "json",
                    success: function(data) {
                        $("#quantity").val(data);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#quantity').val('');
            }
        });
    });
</script>

<script type="text/javascript">
$(document).ready(function(){
    $(document).on('change', "#customer", function(){
        var customer = $(this).val();

        if(customer == 'new_customer'){
            $('.new-customer').show();
        }else{
            $('.new-customer').hide();
        }
    });

    $(document).on('change', "#paid_status", function(){
        var paid_status = $(this).val();

        if(paid_status == 'partial_paid'){
            $('.paid_amount').show();
        }else{
            $('.paid_amount').hide();
        }
    });
});

</script>
@endsection