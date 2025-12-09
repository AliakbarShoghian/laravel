<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShowRequestController extends Controller
{
    public function index()
    {
        $requests = \App\Models\Request::all();
        return view('requests' , compact('requests'));
    }

}
