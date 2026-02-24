@extends('admin.admin_master')
@section('admin')
    <div class="content">

        <!-- Start Content-->
        <div class="container-xxl">

            <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-18 fw-semibold m-0">All Product Category</h4>
                </div>

                <div class="text-end">
                    <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#standard-modal">
                        Add Category
                    </button>
                </div>


            </div>

            <!-- Datatables  -->
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title mb-0">All Product Category</h5>
                        </div><!-- end card header -->

                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Category Name</th>
                                        <th>Category Slug</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $key => $category)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="category-name">{{ $category->category_name }}</td>
                                            <td>{{ $category->category_slug }}</td>
                                            <td>
                                                <button type="button" class="btn btn-success btn-sm edit" data-bs-toggle="modal"
                                                    data-bs-target="#category" data-id="{{ $category->id }}">
                                                    Edit
                                                </button>

                                                <form action="{{ route('category.delete') }}" method="POST"
                                                    class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')

                                                    <input type="hidden" name="id" value="{{ $category->id }}">

                                                    <button type="submit" class="btn btn-sm btn-danger delete-btn"
                                                        data-id="{{ $category->id }}">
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

    <!-- Create Modal -->
    <div class="modal fade" id="standard-modal" tabindex="-1" aria-labelledby="standard-modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="standard-modalLabel">Product Category</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('category.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group col-md-12">
                            <label for="categoryName" class="form-label">Product Category Name</label>
                            <input type="text" class="form-control" name="category_name">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="category" tabindex="-1" aria-labelledby="standard-modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="standard-modalLabel">Edit Product Category</h1>
                    <button type="button" class="btn-close edit" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('category.update') }}" method="post">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="form-group col-md-12">
                            <label for="categoryName" class="form-label">Product Category Name</label>
                            <input type="text" class="form-control" name="category_name" id="modalCategoryName">
                        </div>
                        <input id="modalId" type="hidden" name="id" value="">

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const allEdit = document.querySelectorAll('.edit')
        const modalEdit = document.querySelector('#category')
        const modalId = document.querySelector('#modalId')
        allEdit.forEach(edit => {
            edit.addEventListener('click', (event) => {
                tr = event.target.parentElement.parentElement;                
                const id = event.target.dataset.id;                           
                modalEdit.querySelector('#modalCategoryName').value =  tr.querySelector('.category-name').innerHTML
                modalId.value = id;               
            })
        })
    </script>
@endsection
