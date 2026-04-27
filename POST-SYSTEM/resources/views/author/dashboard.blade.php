@extends('layout')

@section('content')
<div class="card">
    <h2>Author Dashboard — My Posts</h2>
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($posts->isEmpty())
        <p>You have no posts yet. <a href="{{ route('posts.create') }}">Create one!</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ Str::limit($post->content, 80) }}</td>
                    <td>{{ $post->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
