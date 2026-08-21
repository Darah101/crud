@extends('layout')
@section('content')
    <x-page-header title="Edit Products">
        <li class="breadcrumb-item active">Fill Details</li>
    </x-page-header>
    <div class="card">
        <h1> Edit Product </h1>
        <x-product-form
            :action="route('products.update', $product->id)"
            method="PUT"
            :product="$product"
            submit-label="Update"
        />
    </div>
@endsection
