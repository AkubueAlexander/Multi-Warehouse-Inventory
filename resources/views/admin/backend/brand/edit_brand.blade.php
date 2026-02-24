@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">Edit Brand</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">

                        <li class="breadcrumb-item active">Edit Brand</li>
                    </ol>
                </div>
            </div>

            <!-- Form Validation -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Edit Brand</h5>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <form class="row g-3" action="{{ route('brand.update') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="id" value="{{ $brand -> id }}">
                                <div class="col-md-12">
                                    <label class="form-label">Brand Name</label>
                                    <input type="text"
                                        class="form-control @error('name')
                                                    is-invalid
                                                @enderror"
                                        name="name" value="{{ $brand -> name }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Brand Image</label>
                                    <input id="image" class="form-control @error('image') is-invalid @enderror"
                                        name="image" type="file">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Image Preview -->
                                <div class="form-group mb-3 row">
                                    <div class="col-lg-12 col-xl-12 mt-4">
                                        <img id="showImage"
                                            src="{{ !empty($brand->image) ? asset($brand->image) : asset('upload/no_image.jpg') }}"
                                            class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
                                    </div>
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
          @push('scripts')
        <script>
            $(document).ready(function() {
                $('#image').on('change', function(e) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        $('#showImage').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(e.target.files[0]);
                });
            });
        </script>
    @endpush
    @endsection
