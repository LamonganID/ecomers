<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends BaseCrudController
{
    protected function getModel()
    {
        return User::class;
    }

    public function index()
    {
        $user = auth()->user()->load('addresses');
        return view('customers.page.profile.user', compact('user'));
    }

    // Other methods inherited from BaseCrudController
}
