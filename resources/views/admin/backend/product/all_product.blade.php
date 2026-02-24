@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Products</h4>
                </div>

                <div class="text-end">
                    <ol class="breadcrumb m-0 py-0">
                        <a href="{{ route('product.add') }}" class="btn btn-secondary">Add Product</a>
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
                                        <th>Product Name</th>
                                        <th>Image</th>
                                        <th>Warehouse</th>
                                        <th>Price</th>
                                        <th>In Stock</th>                                       
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($products as $key => $product)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $product->name }}</td>
                                            @php
                                                
                                                $primaryImage = $product->images->first()->image ?? 'upload/no_image.jpg';
                                            @endphp
                                            <td><img src="{{ asset($primaryImage) }}" alt="Product Image" width="50"></td>
                                            
                                            <td>{{ $product->warehouse->name }}</td>
                                            <td>{{ $product->price }}</td>
                                            <td>
                                                @if($product->product_qty <= 3 )
                                                    <span class="badge text-white bg-danger">{{ $product->product_qty }}</span>
                                                @else
                                                <h4><span class="badge text-white bg-secondary">{{ $product->product_qty }}</span></h4>
                                                @endif
                                            </td>
                                            <td>
                                                <a title="View" href="{{ route('product.detail', $product->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <span class="mdi mdi-eye-circle mdi-18px"></span>
                                                </a>

                                                <a title="Edit" href="{{ route('product.edit', $product->id) }}"
                                                    class="btn btn-sm btn-secondary">
                                                    <span class="mdi mdi-book-edit mdi-18px"></span>
                                                </a>

                                                <form action="{{ route('product.delete') }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <input type="hidden" name="id" value="{{ $product->id }}">

                                                    <button title="Delete" type="submit" class="btn btn-sm btn-danger delete-btn"
                                                        data-id="{{ $product->id }}">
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
