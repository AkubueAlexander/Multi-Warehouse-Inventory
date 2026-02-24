@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">Edit Warehouse</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">

                        <li class="breadcrumb-item active">Edit Warehouse</li>
                    </ol>
                </div>
            </div>

            <!-- Form Validation -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Edit Warehouse</h5>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <form class="row g-3" action="{{ route('warehouse.update') }}" method="post">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="id" value="{{ $warehouse -> id }}">
                                <div class="col-md-12">
                                    <label class="form-label">Warehouse Name</label>
                                    <input type="text"
                                        class="form-control @error('name')
                                                    is-invalid
                                                @enderror"
                                        name="name" value="{{ $warehouse -> name }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Email</label>
                                    <input type="text"
                                        class="form-control @error('email')
                                                    is-invalid
                                                @enderror"
                                        name="email" value="{{ $warehouse -> email }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Phone</label>
                                    <input type="text"
                                        class="form-control @error('phone')
                                                    is-invalid
                                                @enderror"
                                        name="phone" value="{{ $warehouse -> phone }}">
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">City</label>
                                    <input type="text"
                                        class="form-control @error('city')
                                                    is-invalid
                                                @enderror"
                                        name="city" value="{{ $warehouse -> city }}">
                                    @error('city')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>


                               

                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Save Changes</button>
                                </div>
                            </form>
                        </div> <!-- end card-body -->
                    </div> <!-- end card-->
                </div> <!-- end col -->




            </div> <!-- container-fluid -->

        </div>

    @endsection
