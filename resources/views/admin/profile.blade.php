@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">
            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">Profile</h4>
                </div>


            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-body">

                            <div class="align-items-center">
                                <div class="d-flex align-items-center">
                                    <img src="{{ !empty($user->photo) ? asset($user->photo) : asset('upload/no_image.jpg') }}"
                                        class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">

                                    <div class="overflow-hidden ms-4">
                                        <h4 class="m-0 text-dark fs-20">{{ $user->name }}</h4>
                                        <p class="my-1 text-muted fs-16">{{ $user->email }}</p>

                                    </div>
                                </div>
                            </div>





                            <div class="tab-pane pt-4" id="profile_setting" role="tabpanel">
                                <div class="row">

                                    <div class="row">
                                        <div class="col-lg-6 col-xl-6">
                                            <div class="card border mb-0">

                                                <div class="card-header">
                                                    <div class="row align-items-center">
                                                        <div class="col">
                                                            <h4 class="card-title mb-0">Personal Information</h4>
                                                        </div><!--end col-->
                                                    </div>
                                                </div>
                                                <form action="{{ route('admin.profile.update') }}" method="post"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="card-body">

                                                        <!-- Name Field with Error -->
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Name</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <input
                                                                    class="form-control @error('name') is-invalid @enderror"
                                                                    name="name" type="text"
                                                                    value="{{ old('name', $user->name) }}">
                                                                @error('name')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Email Field with Error -->
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Email</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <input
                                                                    class="form-control @error('email') is-invalid @enderror"
                                                                    name="email" type="email"
                                                                    value="{{ old('email', $user->email) }}">
                                                                @error('email')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Phone Field with Error -->
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Phone</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <input
                                                                    class="form-control @error('phone') is-invalid @enderror"
                                                                    name="phone" type="text"
                                                                    value="{{ old('phone', $user->phone) }}">
                                                                @error('phone')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Address Field with Error -->
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Address</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address"
                                                                    placeholder="Address">{{ old('address', $user->address) }}</textarea>
                                                                @error('address')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Photo Field with Error -->
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Profile Photo</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <input id="image"
                                                                    class="form-control @error('photo') is-invalid @enderror"
                                                                    name="photo" type="file">
                                                                @error('photo')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Image Preview -->
                                                        <div class="form-group mb-3 row">
                                                            <div class="col-lg-12 col-xl-12">
                                                                <img id="showImage"
                                                                    src="{{ !empty($user->photo) ? asset($user->photo) : asset('upload/no_image.jpg') }}"
                                                                    class="rounded-circle avatar-xxl img-thumbnail float-start"
                                                                    alt="image profile">
                                                            </div>
                                                        </div>

                                                        <!-- Save Button -->
                                                        <div class="col-lg-12 col-xl-12">
                                                            <button type="submit" class="btn btn-primary">Save
                                                                Changes</button>
                                                        </div>

                                                    </div><!--end card-body-->
                                                </form>


                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-xl-6">
                                            <form action="{{ route('admin.password.update') }}" method="post">
                                                @csrf
                                                @method('PATCH')
                                                <div class="card border mb-0">

                                                    <div class="card-header">
                                                        <div class="row align-items-center">
                                                            <div class="col">
                                                                <h4 class="card-title mb-0">Change Password</h4>
                                                            </div><!--end col-->
                                                        </div>
                                                    </div>

                                                    <div class="card-body mb-0">
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Old Password</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <input class="form-control @error('old_password')
                                                                    is-invalid
                                                                @enderror" type="password"
                                                                name="old_password"    placeholder="Old Password">
                                                                @error('old_password')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror    

                                                            </div>
                                                        </div>
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">New Password</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                 <input class="form-control @error('new_password')
                                                                    is-invalid
                                                                @enderror" type="password"
                                                                name="new_password"    placeholder="New Password">
                                                                @error('new_password')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="form-group mb-3 row">
                                                            <label class="form-label">Confirm Password</label>
                                                            <div class="col-lg-12 col-xl-12">
                                                                <input class="form-control @error('new_password_confirmation')
                                                                    is-invalid
                                                                @enderror" type="password"
                                                                name="new_password_confirmation"    placeholder="Confirm Password">
                                                                @error('new_password_confirmation')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <div class="col-lg-12 col-xl-12">
                                                                <button type="submit" class="btn btn-primary">Change
                                                                    Password</button>
                                                                
                                                            </div>
                                                        </div>

                                                    </div><!--end card-body-->
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div> <!-- end education -->


                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- container-fluid -->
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
