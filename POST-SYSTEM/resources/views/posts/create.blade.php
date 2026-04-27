@extends('layout')

@section('content')
<div style="max-width:600px;margin:0 auto;">
    <div class="card">
        <h2>Create Post</h2>
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('posts.store') }}">
            @csrf
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" required>{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Publish Post</button>
            <a href="{{ url()->previous() }}" class="btn" style="background:#6b7280;color:white;margin-left:8px;">Cancel</a>
        </form>
    </div>
</div>
@endsection
