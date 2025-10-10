<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

abstract class BaseCrudController extends Controller
{
    protected $model;

    public function __construct()
    {
        $this->model = $this->getModel();
    }

    abstract protected function getModel();

    public function index()
    {
        if ($this->model === \App\Models\User::class) {
            $item = Auth::user();
            return view('customers.page.profile.user', compact('item'));
        } else {
            $items = Auth::user()->{$this->getRelation()}()->get();
            return view('customers.page.profile.user', compact('items')); // assume view exists
        }
    }

    public function create()
    {
        if ($this->model === \App\Models\User::class) {
            $item = Auth::user();
            return view('customers.page.profile.edit', compact('item'));
        } else {
            return view('customers.page.address.create');
        }
    }

    public function store(Request $request)
    {
        if ($this->model === \App\Models\User::class) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . Auth::id(),
                'avatar' => 'nullable|image',
            ]);

            $user = Auth::user();
            $user->fill($request->only(['name', 'email']));
            if ($request->hasFile('avatar')) {
                $user->avatar = $request->file('avatar')->store('avatars');
            }
            $user->save();

            return redirect()->route('profile.index')->with('success', 'Profile updated');
        } else {
            $request->validate([
                'label' => 'nullable|string|max:255',
                'recipient_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'zip_code' => 'required|string|max:10',
                'is_default' => 'boolean',
            ]);

            $address = new \App\Models\Address($request->all());
            $address->user_id = Auth::id();
            $address->save();

            return redirect()->route('address.index')->with('success', 'Address created');
        }
    }

    public function show($id)
    {
        if ($this->model === \App\Models\User::class) {
            $item = Auth::user();
            return view('customers.page.profile.user', compact('item'));
        } else {
            $item = Auth::user()->{$this->getRelation()}()->findOrFail($id);
            return view('customers.page.address.show', compact('item'));
        }
    }

    public function edit($id)
    {
        if ($this->model === \App\Models\User::class) {
            $item = Auth::user();
            return view('customers.page.profile.edit', compact('item'));
        } else {
            $item = Auth::user()->{$this->getRelation()}()->findOrFail($id);
            return view('customers.page.address.edit', compact('item'));
        }
    }

    public function update(Request $request, $id)
    {
        if ($this->model === \App\Models\User::class) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . Auth::id(),
                'avatar' => 'nullable|image',
            ]);

            $user = Auth::user();
            $user->fill($request->only(['name', 'email']));
            if ($request->hasFile('avatar')) {
                $user->avatar = $request->file('avatar')->store('avatars');
            }
            $user->save();

            return redirect()->route('profile.index')->with('success', 'Profile updated');
        } else {
            $request->validate([
                'label' => 'nullable|string|max:255',
                'recipient_name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'address' => 'required|string',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'zip_code' => 'required|string|max:10',
                'is_default' => 'boolean',
            ]);

            $address = Auth::user()->{$this->getRelation()}()->findOrFail($id);
            $address->fill($request->all());
            $address->save();

            return redirect()->route('address.index')->with('success', 'Address updated');
        }
    }

    public function destroy($id)
    {
        if ($this->model === \App\Models\User::class) {
            $user = Auth::user();
            $user->delete();
            Auth::logout();
            return redirect('/')->with('success', 'Account deleted');
        } else {
            $address = Auth::user()->{$this->getRelation()}()->findOrFail($id);
            $address->delete();
            return redirect()->route('address.index')->with('success', 'Address deleted');
        }
    }

    protected function getRelation()
    {
        if ($this->model === \App\Models\Address::class) {
            return 'addresses';
        }
        return '';
    }
}
