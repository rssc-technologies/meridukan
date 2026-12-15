<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use Illuminate\Http\Request;    

class ContactRequestController extends Controller
{
    public function index()
    {
        $requests = ContactRequest::latest()->paginate(20);

        return view('admin.contact_requests.index',
            compact('requests')
        );
    }
    public function store(Request $request)
    {
        $request->validate([
            'email'  => 'required|email',
            'mobile' => 'required',
            'city'   => 'required'
        ]);

        ContactRequest::create([
            'email'  => $request->email,
            'mobile' => $request->mobile,
            'city'   => $request->city,
        ]);

        return back()->with(
            'success',
            'Thank you! Our team will contact you soon.'
        );
    }
}