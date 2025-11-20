@extends('Backend.AdminLayout.main')
@section('centerContent')
    <!-- begin app-main -->
    <div class="app-main" id="main">
        <!-- begin container-fluid -->
        <div class="container-fluid">
            <!-- begin row -->
            <div class="row">
                <div class="col-md-12 m-b-30">
                    <h2>edit Category</h2>
                    <form action="{{route('categories.update',$category->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <label> Category Name</label>
                        <input type="text" name="name"  value="{{old('name',$category->name)}}" class="form-control" required>
                        <label> Category Description</label>
                        <input type="text" name="description" value="{{old('description',$category->description)}}" class="form-control" required>
                        <label>Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control" >
                        @if ($category->image)
                        <img src="{{$category->image ? asset($category->image) : ''}}" height="100" alt="">
                        @endif
<br>

                        <button type="submit" class="btn btn-success mt-3">update Category</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end app-main -->
@endsection
