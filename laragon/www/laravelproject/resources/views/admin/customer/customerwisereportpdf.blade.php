@extends('admin.master')

@section('page-title')
Customer Wise Credit Report
@endsection

@section('main-content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            
                            <!-- Header / Logo & Title -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="invoice-title">
                                        <h3>
                                            <img src="{{ asset('/assets/images/logo-sm.png') }}" alt="logo" height="24"> 
                                            <strong>Easy Shopping Mall</strong>
                                        </h3>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-6 mt-3">
                                            <address>
                                                <strong>Easy Shopping Mall:</strong><br>
                                                Purana Palton Dhaka<br>
                                                support@easylearningbd.com
                                            </address>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Report Table Section -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-white">
                                            <thead>
                                                <tr>
                                                    <td><strong>Sl</strong></td>
                                                    <td class="text-center"><strong>Customer Name</strong></td>
                                                    <td class="text-center"><strong>Invoice No</strong></td>
                                                    <td class="text-center"><strong>Date</strong></td>
                                                    <td class="text-end"><strong>Due Amount</strong></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $total_due = 0; @endphp

                                                @forelse($alldata as $key => $item)
                                                    @php $total_due += $item->due_amount; @endphp
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td class="text-center">{{ $item['customer']['name'] ?? 'N/A' }}</td>
                                                        <td class="text-center">#{{ $item['invoice']['invoice_no'] ?? 'N/A' }}</td>
                                                        <td class="text-center">{{ date('d-m-Y', strtotime($item['invoice']['date'] ?? now())) }}</td>
                                                        <td class="text-end">{{ $item->due_amount }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-danger">No record found</td>
                                                    </tr>
                                                @endforelse

                                                <!-- Grand Due Amount Row -->
                                                <tr>
                                                    <td colspan="4" class="text-end border-0">
                                                        <strong>Grand Due Amount</strong>
                                                    </td>
                                                    <td class="text-end border-0">
                                                        <h3 class="m-0"><strong>${{ $total_due }}</strong></h3>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Printing Time Footer -->
                                    <div class="mt-3">
                                        <p class="text-muted fst-italic mb-0">
                                            Printing Time : {{ date('M d, Y, g:i a') }}
                                        </p>
                                    </div>

                                    <!-- Action Buttons (Print / Download) -->
                                    <div class="d-print-none mt-4">
                                        <div class="float-end">
                                            <a href="javascript:window.print()" class="btn btn-success waves-effect waves-light">
                                                <i class="fa fa-print"></i>
                                            </a>
                                            <a href="#" class="btn btn-primary waves-effect waves-light ms-1">
                                                Download
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div> <!-- end row -->

                        </div>
                    </div>
                </div> 
            </div> 
        </div> 
    </div>
</div>
@endsection