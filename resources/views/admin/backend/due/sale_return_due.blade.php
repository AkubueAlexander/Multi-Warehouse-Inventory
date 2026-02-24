@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Due Sales Returns</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        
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
                                        <th>Customer Name</th>
                                        <th>Due Amount</th>
                                        <th>Full Payment</th>                                                                           
                                        

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($salesReturn as $key => $saleReturn)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $saleReturn->warehouse->name }}</td>  
                                            <td>{{ $saleReturn->customer->name }}</td>                                           
                                            <td><h4><span class="badge text-bg-secondary">TK{{ $saleReturn->due_amount }}</span></h4></td>                                          
                                            
                                            <td>

                                                <a class="btn btn-sm btn-info" href="{{ route('sale.return.edit', $saleReturn->id) }}">
                                                    Pay Now
                                                </a>
                                                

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
