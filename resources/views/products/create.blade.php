@extends('layout')
@section('content')
<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Create Products</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Fill Details</li>
                        </ol>
                    <div class="card">
                        <h1> Create Product </h1>
                        <form action="{{ route('products.store')}}" method="POST">
                            @csrf
                            <div>
                                <label>Name:</label>
                                <input type="text" name="name" value="{{ old('name') }}">
                                @error('name')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label>Description:</label>
                        <textarea name="description">{{ old('description') }}</textarea>
                        @error('description')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label>Price:</label>
                        <input type="text" name="price" value="{{ old('price') }}">
                        @error('price')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit">Create</button>
                </form>
                </div>
                </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
@endsection
