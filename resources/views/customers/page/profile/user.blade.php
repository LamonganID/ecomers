@extends('customers.layouts.app')
@section('title','Profile')
@section('content')
@auth(Auth::user()->check())
    <div>
        <!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Marie Curie -->
        <h1>{{ Auth::user()->name }}</h1>
    </div>
    
@endauth
