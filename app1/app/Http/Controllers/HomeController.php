<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        return view('Frontend.home');
    }

    public function adminpanel(){
        return view('Backend.adminDashboad');
    }

    //view all users in table
    public function viewAllUsers(){
        $users = User::all();
        return view('Backend.allUsers',compact('users'));
    }
    //edit users role
    public function updateRole(Request $request,$id){
        $user = User::findorFail($id);
        $user->role = $request->role;
        $user->save();
        return redirect()->back()->with('Success','User ROle updated Successfully.!');
    }
}
