@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Transfer</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <a href="{{ route('transfer.add') }}" class="btn btn-secondary">Add Transfer</a>
                    </ol>
                </div>


            </div>

            <!-- Datatables  -->
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title mb-0">All Transfer</h5>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Date</th>
                                        <th>From Warehouse</th>
                                        <th>To Warehouse</th>
                                        <th>Product</th>
                                        <th>Stock Transfer</th>                                                                            
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transfers as $key => $transfer)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($transfer->created_at)->format('Y-m-d') }}</td> 
                                            <td>{{ $transfer->fromWarehouse->name }}</td>                                           
                                            <td>{{ $transfer->toWarehouse->name }}</td>
                                            <td>
                                             @foreach ($transfer->transferItems as $item)
                                                 {{ $item->product->name ?? 'N/A'}}<br>
                                             @endforeach</td>
                                            <td>
                                             @foreach ($transfer->transferItems as $item)
                                             <h4><span class="badge text-white bg-secondary">{{ $item->quantity }}</span></h4>
                                              
                                             @endforeach</td>
                                            
                                            
                                            <td>
                                                <a title="View" href="{{ route('transfer.detail', $transfer->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <span class="mdi mdi-eye-circle mdi-18px"></span>
                                                </a>

                                                <a title="Edit" href="{{ route('transfer.edit', $transfer->id) }}"
                                                    class="btn btn-sm btn-secondary">
                                                    <span class="mdi mdi-book-edit mdi-18px"></span>
                                                </a>

                                                <form action="{{ route('transfer.delete', $transfer->id) }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')                                              

                                                    <button title="Delete" type="submit" class="btn btn-sm btn-danger delete-btn"
                                                        data-id="{{ $transfer->id }}">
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
