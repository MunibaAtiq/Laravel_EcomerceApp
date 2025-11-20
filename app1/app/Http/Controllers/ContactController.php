<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
   

    //fech data in table
    public function index(){
        $contacts = Contact::all();
        return view('Backend.contacts',compact('contacts'));
    } 

    public function showform(){
        return view('Frontend.contact');
    }

    public function store(Request $request){
        $contacts = new Contact();

        $contacts->name = $request->name;
        $contacts->email = $request->email;
        $contacts->subject = $request->subject;
        $contacts->Message = $request->Message;
        
        $contacts->save();
        return redirect()->back()->with('success','your message has been sent succesfully.!');
    }
}
