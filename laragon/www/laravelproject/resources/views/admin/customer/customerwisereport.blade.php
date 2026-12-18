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
                            <h4 class="card-title">Customer Wise Report</h4>
                            
                            <!-- Action route parameter bina $alldata->id ke direct load hoga -->
                            <form id="searchForm" action="{{ route('customer.stock.wise.pdf') }}" method="GET" target="_blank">
                                <div class="input-box text-center mb-3">
                                    <input type="radio" name="search_by" id="customer_credit" value="supplier"> 
                                    <label for="customer_credit">Customer Credit record</label> 
                                    &nbsp;&nbsp;
                                    <input type="radio" name="search_by" id="customer_paid" value="product">
                                    <label for="customer_paid">Customer Paid record</label>
                                    <br>
                                    <span id="radio_error" class="text-danger" style="display:none;">Please select an option.</span>
                                </div>

                                <div class="row align-items-end">
                                    <!-- Customer Credit Dropdown Container -->
                                    <!-- Customer Credit Dropdown Container -->
                                    <div class="col-sm-8" id="customer_credit_container" style="display: none;">
                                        <label class="form-label">Customer (Credit)</label>
                                        <!-- Change name to customer_credit_id -->
<!-- Customer Credit Dropdown -->
<select name="customer_credit_id" id="customer_credit_id" class="form-select">
    <option value="">Select Customer</option>
    @foreach ($customer as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select>

<!-- Customer Paid Dropdown -->
                                 <span id="customer_credit_error" class="text-danger" style="display:none;">Please select a customer.</span>
                                    </div>

                                    <!-- Customer Paid Dropdown Container -->
                                    <div class="col-sm-8" id="customer_paid_container" style="display: none;">
                                        <label class="form-label">Customer (Paid)</label>
                                        <!-- Change name to customer_paid_id -->
<select name="customer_paid_id" id="customer_paid_id" class="form-select">
    <option value="">Select Customer</option>
    @foreach ($customerpaid as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select>                               <span id="customer_paid_error" class="text-danger" style="display:none;">Please select a customer.</span>
                                    </div>                                    <div class="col-sm-4">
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
            $('#customer_credit_container').show();
            $('#customer_paid_container').hide();
            $('#customer_paid_id').val('');
            $('#customer_credit_error, #customer_paid_error').hide();
        } else if ($(this).val() === 'product') {
            $('#customer_paid_container').show();
            $('#customer_credit_container').hide();
            $('#customer_credit_id').val('');
            $('#customer_credit_error, #customer_paid_error').hide();
        }
    });

    // Form Validation logic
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
            if ($('#customer_credit_id').val() === '') {
                $('#customer_credit_error').show();
                isValid = false;
            } else {
                $('#customer_credit_error').hide();
            }
        }

        if (selectedOption === 'product') {
            if ($('#customer_paid_id').val() === '') {
                $('#customer_paid_error').show();
                isValid = false;
            } else {
                $('#customer_paid_error').hide();
            }
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
});
</script>
@endsection