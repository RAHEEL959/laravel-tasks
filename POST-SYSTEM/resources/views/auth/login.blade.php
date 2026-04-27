@extends('layout')

@section('content')
<div style="max-width:420px;margin:60px auto;">
    <div class="card">
        <h2>Login</h2>
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        </form>
        <p class="mt-16" style="font-size:14px;">No account? <a href="{{ route('register') }}">Register</a></p>
    </div>
</div>
@endsection
