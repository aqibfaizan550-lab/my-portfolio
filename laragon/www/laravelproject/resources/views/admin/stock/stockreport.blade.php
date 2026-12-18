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

                            <h4 class="card-title">Stock Report Data</h4>

                            <a href="{{ route('add.product') }}"
                                class="btn btn-dark waves-effect waves-light btn-rounded float-end mb-3">
                                Add Product
                            </a>

                            <table id="datatable"
                                class="table table-bordered dt-responsive nowrap"
                                style="width:100%;">

                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Product Name</th>
                                        <th>Supplier</th>
                                        <th>Category</th>
                                        <th>Unit</th>
                                        <th>In Qty</th>
                                        <th>Out Qty</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($alldata as $key => $item)

                                    @php

                                    // Total Purchase Qty
                                    $buying_total = App\Models\Purchase::where('product_id', $item->id)
                                                    ->sum('buying_qty');

                                    // Total Sold Qty
                                    $selling_total = App\Models\InvoiceDetail::where('product_id', $item->id)
                                                    ->sum('selling_qty');

                                    @endphp

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td>{{ $item->name }}</td>

                                        <td>{{ optional($item->supplier)->name ?? 'N/A' }}</td>

                                        <td>{{ optional($item->category)->name ?? 'N/A' }}</td>

                                        <td>{{ optional($item->unit)->name ?? 'N/A' }}</td>

                                        <td>{{ $buying_total }}</td>

                                        <td>{{ $selling_total }}</td>

                                        <td>{{ $item->quantity }}</td>

                                    </tr>

                                    @empty

                                    <tr>
                                        <td colspan="8" class="text-center text-danger">
                                            No Record Found
                                        </td>
                                    </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection