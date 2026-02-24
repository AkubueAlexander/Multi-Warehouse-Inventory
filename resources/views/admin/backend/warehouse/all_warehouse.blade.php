@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Warehouse</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <a href="{{ route('warehouse.add') }}" class="btn btn-secondary">Add Warehouse</a>
                    </ol>
                </div>


            </div>

            <!-- Datatables  -->
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title mb-0">All Warehouse</h5>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Warehouse Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>City</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($warehouses as $key => $warehouse)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $warehouse->name }}</td>
                                            <td>{{ $warehouse->email }}</td>
                                            <td>{{ $warehouse->phone }}</td>
                                            <td>{{ $warehouse->city }}</td>
                                            <td>
                                                <a href="{{ route('warehouse.edit', $warehouse->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Edit
                                                </a>

                                                <form action="{{ route('warehouse.delete') }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <input type="hidden" name="id" value="{{ $warehouse->id }}">

                                                    <button type="submit" class="btn btn-sm btn-danger delete-btn"
                                                        data-id="{{ $warehouse->id }}">
                                                        Delete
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
