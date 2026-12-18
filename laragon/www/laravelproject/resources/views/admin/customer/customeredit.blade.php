@extends('admin.master')

@section('page-title')
Edit Customer
@endsection

@section('main-content')
<style>
    .invalid-feedback {
        display: block !important;
        color: #fc544b !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                        <h4 class="card-title">Edit Customer</h4><br><br>
                        
                        <form method="POST" action="{{ Route('customer.update') }}" id="myForm" enctype="multipart/form-data">           
                            @csrf          
                            <input type="hidden" name="id" value="{{ $customer->id }}">
                            
                            <div class="row mb-3">
                                <label for="name" class="col-sm-2 col-form-label">Customer Name</label>
                                <div class="col-sm-10 form-group">
                                    <input class="form-control" type="text" name="name" id="name" value="{{ $customer->name }}">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <label for="email" class="col-sm-2 col-form-label">Customer Email</label>
                                <div class="col-sm-10 form-group">
                                    <input class="form-control" type="email" name="email" id="email" value="{{ $customer->email }}">
                                </div>
                            </div>
     
                            <div class="row mb-3">
                                <label for="adress" class="col-sm-2 col-form-label">Customer Address</label>
                                <div class="col-sm-10 form-group">
                                    <input class="form-control" type="text" name="adress" id="adress" value="{{ $customer->adress }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="number" class="col-sm-2 col-form-label">Customer Number</label>
                                <div class="col-sm-10 form-group">
                                    <input class="form-control" type="text" name="mobile_no" id="mobile_no" value="{{ $customer->mobile_no }}">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="example-text-input" class="col-sm-2 col-form-label">Profile Image</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="file" name="customer_image" id="customer_image" >
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-10">
                                    <img id="showimage" src="{{ (!empty($customer->customer_image)) ? asset($customer->customer_image) : asset('upload/admin_image/no-img.png') }}" class="avatar-lg rounded" alt="customer image" style="width: 100px; height: 100px;">
                                </div>
                            </div>

                            <input type="submit" class="btn btn-rounded btn-info" value="Update Customer">
                        </form>
                    </div>
                </div>
            </div>        
        </div>
    </div>
</div>
</div>

<!-- Scripts Section -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                mobile_no: {
                    required : true,
                },
                adress: {
                    required : true,
                },
                customer_image: {
                    required : true,
                }
            },
            messages :{
                name: {
                    required : 'Please Enter Your Name',
                },
                email: {
                    required : 'Please Enter Your Email',
                    email : 'Please Enter a Valid Email'
                },
                mobile_no: {
                    required : 'Please Enter Your Phone Number',
                },
                adress: {
                    required : 'Please Enter Your Address',
                },
                customer_image: {
                    required : 'Please Select a Profile Image',
                }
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

        $('#customer_image').change(function(e){
            var reader = new FileReader(); 
            reader.onload = function(e){
                $('#showimage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files[0]); 
        });
    });
</script>
@endsection