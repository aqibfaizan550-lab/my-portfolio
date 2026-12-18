@extends('admin.master')

@section('page-title')
Add Purchase
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Add Purchase</h4>
                            
                            <form method="POST" action="{{ route('store.invoice')}}" id="myForm" enctype="multipart/form-data">           
                                @csrf                 
                                
                                <div class="row mb-3">
                                    <div class="col-md-4 form-group">
                                        <label for="date" class="form-label">Date</label>
                                        <input class="form-control" type="date" name="date" id="date" value="{{ date('Y-m-d') }}">
                                    </div>
                                    
                                    <div class="col-md-4 form-group">
                                        <label for="purchase_no" class="form-label">Purchase No</label>
                                        <input class="form-control" type="text" name="purchase_no" id="purchase_no">
                                    </div>

                                    <div class="col-md-4 form-group"> 
                                        <label for="supplier_id" class="form-label">Supplier Name</label>
                                        <select name="supplier_id" id="supplier_id" class="form-select select2">
                                            <option selected="" value="">Open this select menu</option>
                                            @foreach ($supplier as $supp)
                                                <option value="{{ $supp->id }}">{{ $supp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> 

                                <div class="row mb-4 align-items-end">
                                    <div class="col-md-4 form-group"> 
                                        <label for="category_id" class="form-label">Category Name</label>
                                        <select name="category_id" id="category_id" class="form-select select2">
                                            <option selected="" value="">Open this select menu</option>
                                            @foreach ($category as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4 form-group"> 
                                        <label for="product_id" class="form-label">product Name</label>
                                        <select name="product_id" id="product_id" class="form-select select2">
                                            <option selected="" value="">Open this select menu</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-1">
                                        <i class="btn btn-secondary btn-rounded waves-effect waves-light fas fa-plus-circle addeventmore">Add More</i> 
                                    </div>
                                </div>

                                <div class="card-boby p-5">
                                    <table class="table-sm table-bordered" width="100%" style="border-color: #ddd;">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Product Name</th>
                                                <th>PSC/KG</th>
                                                <th>Unit price</th>
                                                <th>Desctiption</th>
                                                <th>Total price</th>
                                                <th>action</th>
                                            </tr>
                                        </thead>

                                        <tbody id="addrow" class="addrow">
                                        </tbody>

                                        <tbody>
                                            <tr>
                                                <td colspan="5"></td>
                                                <td>
                                                    <input type="text" name="estimated_amount" value="0" class="form-control estimated_amount" id="estimated_amount" readonly style="background-color: #ddd;">
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-12">
                                        <input type="submit" class="btn btn-rounded btn-info px-4" value="Add Purchase">
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="card-boby p-5">
                            <form method="" action="">
                                @csrf
                                <table class="table-sm table-bordered" width="100%" style="border-color: #ddd;">
                                    <thead>
                                        <tr>
                                        <th>Category</th>
                                        <th>Product Name</th>
                                        <th>PSC/KG</th>
                                        <th>Unit price</th>
                                        <th>Desctiption</th>
                                        <th>Total price</th>
                                        <th>action</th>
                                        </tr>
                                    </thead>

                                    <tbody id="addrow" class="addrow">

                                    </tbody>

                                    <tbody>
                                        <tr>
                                            <td colspan="5"></td>
                                            <td>
                                                <input type="text" name="estimated_amount" value="0" class="form-control estimated_amount" id="estimated_amount" readonly style="background-color: #ddd;">
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>        
            </div>
        </div>
    </div>
</div>


<script id="document-template" type="text/x-handlebars-template">

<tr class="delete_add_more_item" id="delete_add_more_item">
    <input type="hidden" name="date[]" value="@{{date}}">
    <input type="hidden" name="purchase_no[]" value="@{{purchase_no}}">
    <input type="hidden" name="supplier_id[]" value="@{{supplier_id}}">

    <td>
        <input type="hidden" name="category_id[]" value="@{{category_id}}">
        @{{category_name}}
    </td>

    <td>
        <input type="hidden" name="product_id[]" value="@{{product_id}}">
        @{{product_name}}
    </td>
    
    <td>
        <input type="number" name="buying_qty[]" min="1" class="form-control buying_qty text-right" value="">
    </td>

    <td>
        <input type="number" name="unit_price[]" class="form-control unit_price text-right" value="">
    </td>

    <td>
        <input type="text" name="description[]" class="form-control">
    </td>

    <td>
        <input type="number" name="buying_price[]" class="form-control buying_price text-right" value="0" readonly>
    </td>

    <td>
        <i class="btn btn-danger btn-sm fas fa-window-close removeeventmore"></i>
    </td>

</tr>

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/handlebars.js/4.7.7/handlebars.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>
    $(document).ready(function(){
        $(document).on('click', ".addeventmore", function(){
            var date = $('#date').val();
            var purchase_no = $('#purchase_no').val();
            var supplier_id = $('#supplier_id').val();
            var category_id = $('#category_id').val();
            var category_name = $('#category_id').find('option:selected').text();
            var product_id = $('#product_id').val();
            var product_name = $('#product_id').find('option:selected').text();

            if(date == ''){
                alert("Date is required");
                return false;
            }

            if(purchase_no == ''){
                alert("Purchase No is required");
                return false;
            }

            if(supplier_id == ''){
                alert("Supplier is required");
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
                purchase_no: purchase_no,
                supplier_id: supplier_id,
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

        $(document).on("keyup click", '.unit_price,.buying_qty', function(){
            var unit_price = $(this).closest('tr').find('input.unit_price').val();
            var qty = $(this).closest('tr').find('input.buying_qty').val();
            var total = unit_price * qty;
            $(this).closest("tr").find('input.buying_price').val(total);
            totalamountprice();
        });

        function totalamountprice(){
            var sum = 0;
            $(".buying_price").each(function(){
                var value = $(this).val();
                if(!isNaN(value) && value.length != 0){
                    sum += parseFloat(value);
                }
            });
            $('#estimated_amount').val(sum);
        }
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('change', "#supplier_id", function() {
            var supplier_id = $(this).val();

            if (supplier_id) {
                $.ajax({
                    url: "{{ route('get-category') }}", 
                    type: "GET",                        
                    data: { supplier_id: supplier_id },
                    dataType: "json",
                    success: function(data) {
                        var html = '<option value="">Select Category</option>';
                        $.each(data, function(key, v) {
                            if(v.category) {
                                html += '<option value="' + v.category_id + '">' + v.category.name + '</option>';
                            }
                        });
                        $('#category_id').html(html);
                        $('#product_id').html('<option value="">Open this select menu</option>');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#category_id').html('<option value="">Open this select menu</option>');
                $('#product_id').html('<option value="">Open this select menu</option>');
            }
        });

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
                        $('#product_id').html(html);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#product_id').html('<option value="">Open this select menu</option>');
            }
        });
    });
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>



<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('change', "#supplier_id", function() {
            var supplier_id = $(this).val();

            if (supplier_id) {
                $.ajax({
                    url: "{{ route('get-category') }}", 
                    type: "GET",                        
                    data: { supplier_id: supplier_id },
                    dataType: "json",
                    success: function(data) {
                        var html = '<option value="">Select Category</option>';
                        $.each(data, function(key, v) {
                            if(v.category) {
                                html += '<option value="' + v.category_id + '">' + v.category.name + '</option>';
                            }
                        });
                        $('#category_id').html(html);
                        $('#product_id').html('<option value="">Open this select menu</option>');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#category_id').html('<option value="">Open this select menu</option>');
                $('#product_id').html('<option value="">Open this select menu</option>');
            }
        });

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
                        $('#product_id').html(html);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            } else {
                $('#product_id').html('<option value="">Open this select menu</option>');
            }
        });
    });
</script>
@endsection