@extends('admin.master')

@section('page-title')
Stock Report
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                     <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Supplier And Product Wise Report</h4>
                            
                            <form id="searchForm" action="{{ route('stock.report.wise.pdf') }}" method="GET">
                                <div class="input-box text-center mb-3">
                                    <input type="radio" name="search_by" id="supplier_wise" value="supplier"> 
                                    <label for="supplier_wise">Supplier Wise record</label> 
                                    &nbsp;&nbsp;
                                    <input type="radio" name="search_by" id="product_wise" value="product">
                                    <label for="product_wise">Product Wise record</label>
                                    <br>
                                    <span id="radio_error" class="text-danger" style="display:none;">Please select an option.</span>
                                </div>

                                <div class="row align-items-end">
                                    <div class="col-sm-8" id="supplier_container" style="display: none;">
                                        <label class="form-label">Supplier</label>
                                        <select name="supplier_id" id="supplier_id" class="form-select">
                                            <option value="">Select supplier</option>
                                            @foreach ($supplier as $sup)
                                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                            @endforeach
                                        </select>
                                        <span id="supplier_error" class="text-danger" style="display:none;">Please select a supplier.</span>
                                    </div>

                                    <div class="col-sm-8" id="product_wise_wrapper" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Category</label>
                                                <select name="category_id" id="category_id" class="form-select">
                                                    <option value="">Select Category</option>
                                                    @foreach ($category as $cat)
                                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                    @endforeach
                                                </select>
                                                <span id="category_error" class="text-danger" style="display:none;">Please select a category.</span>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Product</label>
                                                <select name="product_id" id="product_id" class="form-select">
                                                    <option value="">Select Product</option>
                                                </select>
                                                <span id="product_error" class="text-danger" style="display:none;">Please select a product.</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <button type="submit" class="btn btn-info">Search</button>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('input[name="search_by"]').change(function() {
        $('#radio_error').hide();
        if ($(this).val() === 'supplier') {
            $('#supplier_container').show();
            $('#product_wise_wrapper').hide();
            $('#supplier_error').hide();
            
            $('#category_id').val('');
            $('#product_id').html('<option value="">Select Product</option>');
            $('#category_error, #product_error').hide();
        } else if ($(this).val() === 'product') {
            $('#product_wise_wrapper').show();
            $('#supplier_container').hide();
            $('#supplier_id').val('');
            $('#supplier_error').hide();
        }
    });

    $('#category_id').change(function() {
        var category_id = $(this).val();
        $('#category_error').hide();
        if (category_id) {
        $.ajax({
            url: "{{ route('get-product') }}", 
            type: "GET",
            data: { category_id: category_id },
            success: function(data) {
                var html = '<option value="">Select Product</option>';
                $.each(data, function(key, v) {
                    html += '<option value="'+ v.id +'">'+ v.name +'</option>';
                });
                $('#product_id').html(html);
            }
        });
        } else {
            $('#product_id').html('<option value="">Select Product</option>');
        }
    });

    $('#searchForm').submit(function(e) {
        let isValid = true;
        let selectedOption = $('input[name="search_by"]:checked').val();

        if (!selectedOption) {
            $('#radio_error').show();
            isValid = false;
        } else {
            $('#radio_error').hide();
        }

        if (selectedOption === 'supplier') {
            if ($('#supplier_id').val() === '') {
                $('#supplier_error').show();
                isValid = false;
            } else {
                $('#supplier_error').hide();
            }
        }

        if (selectedOption === 'product') {
            if ($('#category_id').val() === '') {
                $('#category_error').show();
                isValid = false;
            } else {
                $('#category_error').hide();
            }

            if ($('#product_id').val() === '') {
                $('#product_error').show();
                isValid = false;
            } else {
                $('#product_error').hide();
            }
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
@endsection