@extends('admin.master')

@section('page-title')
Edit category
@endsection

@section('main-content')
<style>
    .invalid-feedback {
        display: block !important;
        color: #fc544b !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                        <h4 class="card-title">Edit category</h4><br><br>
                        
                        <form method="POST" action="{{ route('category.update') }}" id="myForm">
                            @csrf
                            <!-- Hidden input ID pass karne ke liye -->
                            <input type="hidden" name="id" value="{{ $editcategory->id }}">
                        @csrf                 
                        <div class="row mb-3">
                            <label for="name" class="col-sm-2 col-form-label">category Name</label>
                            <div class="col-sm-10 form-group">
                                <input class="form-control @error('name') is-invalid @enderror" value="{{ $editcategory->name }}" type="text" name="name" id="name" value="{{ old('name') }}">
                                @error('name')
                                    <span class="text-danger mt-1 d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <input type="submit" class="btn btn-rounded btn-info" value="Edit category">
                    </form>
                    </div>
                </div>
            </div>        
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                name: {
                    required : true,
                },
            },
            messages :{
                name: {
                    required : 'Please Enter Your Name',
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