@extends('Backend.AdminLayout.main')
@section('centerContent')
    <!-- begin app-main -->
    <div class="app-main" id="main">
        <!-- begin container-fluid -->
        <div class="container-fluid">
            <!-- begin row -->
            <div class="row">
                <div class="col-md-12 m-b-30">
                    <h2>Add new Category</h2>
                    <form action="{{route('categories.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <label> Category Name</label>
                        <input type="text" name="name" class="form-control" required>
                        <label> Category Description</label>
                        <input type="text" name="description" class="form-control" required>
                        <label>Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control" required>
                        <button type="submit" class="btn btn-success mt-3">Save Category</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end app-main -->
@endsection
