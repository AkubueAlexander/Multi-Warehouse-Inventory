@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Sales</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <a href="{{ route('sale.add') }}" class="btn btn-secondary">Add Sale</a>
                    </ol>
                </div>


            </div>

            <!-- Datatables  -->
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title mb-0">All Products</h5>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Warehouse</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Grand Total</th>
                                        <th>Due Amount</th>
                                        <th>Paid Amount</th>
                                        <th>Created</th>                                       
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sales as $key => $sale)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $sale->warehouse->name }}</td>  
                                            <td>{{ $sale->customer->name }}</td>                                           
                                            <td>{{ $sale->status }}</td>
                                            <td>TK{{ $sale->grand_total }}</td>
                                            <td> <h4><span class="badge text-bg-secondary">TK{{ $sale->due_amount }}</span></h4> </td>
                                            <td> <h4><span class="badge text-bg-info">TK{{ $sale->paid_amount }}</span></h4> </td>
                                            <td>{{ \Carbon\Carbon::parse($sale->created_at)->format('Y-m-d') }}</td>
                                            
                                            <td>
                                                <a title="View" href="{{ route('sale.detail', $sale->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <span class="mdi mdi-eye-circle mdi-18px"></span>
                                                </a>

                                                 <a title="PDF Invoice" href="{{ route('sale.invoice', $sale->id) }}"
                                                    class="btn btn-sm btn-success">
                                                    <span class="mdi mdi-download-circle mdi-18px"></span>
                                                </a>

                                                <a title="Edit" href="{{ route('sale.edit', $sale->id) }}"
                                                    class="btn btn-sm btn-secondary">
                                                    <span class="mdi mdi-book-edit mdi-18px"></span>
                                                </a>

                                                <form action="{{ route('sale.delete', $sale->id) }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')                                              

                                                    <button title="Delete" type="submit" class="btn btn-sm btn-danger delete-btn"
                                                        data-id="{{ $sale->id }}">
                                                        <span class="mdi mdi-delete-circle mdi-18px"></span>
                                                    </button>
                                                </form>

                                            </td>

                                        </tr>
                                    @endforeach


                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>





        </div> <!-- container-fluid -->

    </div>
@endsection
