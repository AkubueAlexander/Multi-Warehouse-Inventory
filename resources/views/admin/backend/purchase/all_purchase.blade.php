@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Purchase</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <a href="{{ route('purchase.add') }}" class="btn btn-secondary">Add Purchase</a>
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
                                        <th>Status</th>
                                        <th>Grand Total</th>
                                        <th>Payment</th>
                                        <th>Created</th>                                       
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchases as $key => $purchase)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $purchase->warehouse->name }}</td>                                            
                                            <td>{{ $purchase->status }}</td>
                                            <td>${{ $purchase->grand_total }}</td>
                                            <td>Cash</td>
                                            <td>{{ \Carbon\Carbon::parse($purchase->created_at)->format('Y-m-d') }}</td>
                                            
                                            <td>
                                                <a title="View" href="{{ route('purchase.detail', $purchase->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <span class="mdi mdi-eye-circle mdi-18px"></span>
                                                </a>

                                                 <a title="PDF Invoice" href="{{ route('purchase.invoice', $purchase->id) }}"
                                                    class="btn btn-sm btn-success">
                                                    <span class="mdi mdi-download-circle mdi-18px"></span>
                                                </a>

                                                <a title="Edit" href="{{ route('purchase.edit', $purchase->id) }}"
                                                    class="btn btn-sm btn-secondary">
                                                    <span class="mdi mdi-book-edit mdi-18px"></span>
                                                </a>

                                                <form action="{{ route('purchase.delete', $purchase->id) }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')                                              

                                                    <button title="Delete" type="submit" class="btn btn-sm btn-danger delete-btn"
                                                        data-id="{{ $purchase->id }}">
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
