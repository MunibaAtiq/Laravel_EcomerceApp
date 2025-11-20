@extends('Backend.AdminLayout.main')
@section('centerContent')
    <!-- begin app-main -->
    <div class="app-main" id="main">
        <!-- begin container-fluid -->
        <div class="container-fluid">
            <!-- begin row -->
            <div class="row">
                <div class="col-md-12 m-b-30">
                    <h2>All Users</h2>
    <input type="search" placeholder="Serach users..." class="form-control" id=""><br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Manage Role</th>
                <th>Action</th>
            </tr>    
        </thead>
        <tbody>
            @foreach ($users as $item)
                <tr>
                    <td>{{$item->id}}</td>
                    <td>{{$item->name}}</td>
                    <td>{{$item->email}}</td>
                    <td>{{$item->role}}</td>
                    <td>
                        <form action="{{route('admin.updateRole',$item->id)}}" method="POST">
                            @csrf
                            <select name="role" class="form-control d-inline w-auto">
                            <option value="admin" {{$item->role == 'admin' ? 'selected' : ''}}>Admin</option>
                            <option value="user"{{$item->role == 'user' ? 'selected' : ''}}>User</option>
                        </select>
                        <button type="submit" class="btn btn-success btn-sm">Edit Role</button>
                        </form>
                    </td>
                    <td>
                        <a href="" class="btn btn-outline-warning btn-sm">Edit</a>
                        <a href="" class="btn btn-outline-danger btn-sm">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

 </div>
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end app-main -->
@endsection
