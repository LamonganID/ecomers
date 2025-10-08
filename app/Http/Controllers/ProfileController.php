<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('addresses');
        return view('customers.page.profile.user', compact('user'));
    }
}
