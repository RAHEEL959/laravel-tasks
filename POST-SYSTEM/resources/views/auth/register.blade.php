@extends('layout')

@section('content')
<div style="max-width:420px;margin:60px auto;">
    <div class="card">
        <h2>Register</h2>
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role">
                    <option value="author" {{ old('role') == 'author' ? 'selected' : '' }}>Author</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
        </form>
        <p class="mt-16" style="font-size:14px;">Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </div>
</div>
@endsection
