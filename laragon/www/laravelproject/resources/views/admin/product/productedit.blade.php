@extends('admin.master')

@section('page-title')
Edit product
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                        <h4 class="card-title">Edit product</h4><br><br>
                        
                        <form method="POST" action="{{ Route('product.update', $product->id) }}" id="myForm" enctype="multipart/form-data" >           
                            @csrf                 
                            <input type="hidden" name="id" value="{{ $product->id }}">
                        <div class="row mb-3">
                            <label for="name" class="col-sm-2 col-form-label">product Name</label>
                            <div class="col-sm-10 form-group">
                                <input class="form-control" type="text" value="{{ $product->name }}" name="name" id="name">
                            </div>
                        </div>
                        
                        <!-- 1. Supplier Dropdown -->

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">supplier</label>
                            <div class="col-sm-10 form-group"> 
                                <select name="supplier_id" class="form-select" aria-label="Default select example">
                                    <option selected="" value="">Select supplier</option>
                                    @foreach ($supplier as $supp)
                                    <option value="{{ $supp->id }}" {{ $supp->id == $product->supplier_id ? 'selected' : ''}}>{{ $supp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> 

                        <!-- 2.category dropdown -->

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">category</label>
                            <div class="col-sm-10 form-group"> 
                                <select name="category_id" class="form-select" aria-label="Default select example">
                                    <option selected="" value="">Select category</option>
                                    @foreach ($category as $supp)
                                    <option value="{{ $supp->id }}" {{ $supp->id == $product->category_id ? 'selected' : ''}}>{{ $supp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> 

                        <!-- 3. Unit Dropdown -->
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">unit</label>
                            <div class="col-sm-10 form-group"> 
                                <select name="unit_id" class="form-select" aria-label="Default select example">
                                    <option selected="" value="">Select unit</option>
                                    @foreach ($unit as $supp)
                                    <option value="{{ $supp->id }}" {{ $supp->id == $product->unit_id ? 'selected' : ''}}>{{ $supp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> 
                        
                        <input type="submit" class="btn btn-rounded btn-info" value="Edit product">
                        </form>
                    </div>
                </div>
            </div>        
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script><script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            ignore: [], 
            rules: {
                name: {
                    required : true,
                },
                category_id: {
                    required : true,
                },
                supplier_id: {
                    required : true,
                },
                unit_id: {
                    required : true,
                }
            },
            messages :{
                name: {
                    required : 'Please Enter Your name',
                },
                category_id: {
                    required : 'Please Enter Your category',
                },
                supplier_id: {
                    required : 'Please Enter Your supplier',
                },
                unit_id: {
                    required : 'Please Enter Your unit',
                },
            },
            errorElement : 'span', 
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                if(element.hasClass('form-select')) {
                    element.parent().append(error);
                } else {
                    element.closest('.form-group').append(error);
                }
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