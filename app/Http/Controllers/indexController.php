<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class indexController extends Controller
{
    public function index()
    {
        return view("index");
    }


    public function create(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
        ]);
        \App\Models\Request::create($validatedData);
        return redirect()->route('requests.index');
    }

}
