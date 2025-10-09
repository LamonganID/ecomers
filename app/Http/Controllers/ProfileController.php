<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{

    public function create(){
        
    }
    public function delete(){

    }
    public function edit(){

    }
    public function index()
    {
        $user = auth()->user()->load('addresses');
        return view('customers.page.profile.user', compact('user'));
    }
}
