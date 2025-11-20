@extends('Backend.AdminLayout.main')
@section('centerContent')
    <!-- begin app-main -->
    <div class="app-main" id="main">
        <!-- begin container-fluid -->
        <div class="container-fluid">
            <!-- begin row -->
            <div class="row">
                <div class="col-md-12 m-b-30">
                    <h2>Add new Product</h2>
                    <form action="" method="post" enctype="multipart/form-data">
                        @csrf
                        <label> Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                        <label> Product Description</label>
                        <input type="text" name="name" class="form-control" required>
                        <label> Product Price</label>
                        <input type="number" name="price" class="form-control" required>
                        <label>Product Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control" required>
                        <label >Category</label>
                        <select name="category_id" class="form-control">
                            @foreach ($categories as $cat)
                            <option value="{{$cat->id}}">{{$cat->name}}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-success mt-3">Save Category</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end app-main -->
@endsection
