@extends('admin.master')

@section('page-title')
Edit supplier
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                        <h4 class="card-title">Add Supplier</h4><br><br>
                        
                        <form method="POST" action="{{ route('update.supplier', $supplier->id) }}" id="myForm" enctype="multipart/form-data" >           
                            @csrf                 
                        <div class="row mb-3">
                            <label for="name" class="col-sm-2 col-form-label">Supplier Name</label>
                            <div class="col-sm-10 form-group">
                                <input class="form-control" type="text" name="name" id="name" value="{{ $supplier->name }}">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label for="email" class="col-sm-2 col-form-label">Supplier Email</label>
                            <div class="col-sm-10 form-group">
                                <input class="form-control" type="email" name="email" id="email" value="{{ $supplier->email }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="adress" class="col-sm-2 col-form-label">Supplier Address</label>
                            <div class="col-sm-10 form-group">
                                <input class="form-control" type="text" name="adress" id="adress" value="{{ $supplier->adress }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="number" class="col-sm-2 col-form-label">Supplier Number</label>
                            <div class="col-sm-10 form-group">
                                <input class="form-control" type="text" name="mobile_no" id="mobile_no" value="{{ $supplier->mobile_no }}">
                            </div>
                        </div>

                        <input type="submit" class="btn btn-rounded btn-info" value="Add Supplier">
                        </form>
                    </div>
                </div>
            </div>        
        </div>
    </div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                name: {
                    required : true,
                },
                email: {
                    required : true,
                    email: true
                },
                number: {
                    required : true,
                },
                adress: {
                    required : true,
                },
            },
            messages :{
                name: {
                    required : 'Please Enter Your name',
                },
                email: {
                    required : 'Please Enter Your email',
                    email : 'Please Enter a Valid Email'
                },
                number: {
                    required : 'Please Enter Your number',
                },
                adress: {
                    required : 'Please Enter Your address',
                },
            },
            errorElement : 'span', 
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
</script> 
@endsection