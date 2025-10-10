<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends BaseCrudController
{
    protected function getModel()
    {
        return Address::class;
    }

    // All methods inherited from BaseCrudController
}
