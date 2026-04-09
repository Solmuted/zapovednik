<?php

namespace App\Http\Controllers;

use App\Models\Veteran;

class VeteranController extends Controller
{
    public function index()
    {
        $veterans = Veteran::latest()->paginate(6);
        return view('veterans.index', compact('veterans'));
    }
    
	    public function show(Veteran $veteran)
	{
	    return view('veterans.show', compact('veteran'));
	}
}
