@extends('layout')
@section('content')
    <x-page-header title="Create Products">
        <li class="breadcrumb-item active">Fill Details</li>
    </x-page-header>
    <div class="card">
        <h1> Create Product </h1>
        <x-product-form :action="route('products.store')" submit-label="Create" />
    </div>
@endsection
