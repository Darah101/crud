@extends('layout')
@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Product</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Product Details</li>
            </ol>
            <div class="card">
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $product->name }}</p>
                    <p><strong>Description:</strong> {{ $product->description }}</p>
                    <p><strong>Price:</strong> {{ $product->price }}</p>
                </div>
            </div>
            <a href="{{ route('products.index') }}">Back to products</a>
        </div>
    </main>
</div>
@endsection
