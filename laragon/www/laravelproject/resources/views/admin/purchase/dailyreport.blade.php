@extends('admin.master')

@section('page-title')
Add purchase
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Add purchase</h4>
                            
                            <form action="{{ route('daily.report.purchase') }}" method="GET">
                                <div class="row align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label text-nowrap">Start Date</label>
                                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label text-nowrap">End Date</label>
                                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" required>
                                    </div>

                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-info waves-effect waves-light">Search</button>
                                        <a href="{{ route('daily.report.purchase') }}" class="btn btn-secondary waves-effect waves-light ms-1">Reset</a>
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



@endsection