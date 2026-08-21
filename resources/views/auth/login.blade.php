@extends('layout')
@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Sign in</h1>
            <div class="card">
                @if ($errors->any())
                    <ul class="text-danger">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div>
                        <label>Email:</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div>
                        <label>Password:</label>
                        <input type="password" name="password" required>
                    </div>
                    <div>
                        <label>Remember me:</label>
                        <input type="checkbox" name="remember" value="1">
                    </div>
                    <button type="submit">Sign in</button>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
