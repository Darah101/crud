@extends('layout')
@section('content')
    <x-page-header title="Products">
        <li class="breadcrumb-item active">List of Products</li>
        <li class="breadcrumb-item">
            <a href="/products/create" class="btn btn-info">
                Create Product
            </a>
        </li>
    </x-page-header>
    <div class="card">
        <table>
            <tr>
                <td>ID</td>
                <td>NAME</td>
                <td>DESCRIPTION</td>
                <td>ACTION</td>
            </tr>
            @foreach($products as $product)
                <tr>
                    <td>{{$product->id}}</td>
                    <td>{{$product->name}}</td>
                    <td>{{$product->description}}</td>
                    <td>{{$product->price}}</td>
                    <td>
                        <a href="{{ route('products.show', $product->id)}}">View</a>
                        <a href="{{ route('products.edit', $product->id)}}">Edit</a>
                        <form action="{{ route('products.destroy', $product->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
