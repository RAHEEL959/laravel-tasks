@extends('layout')

@section('content')
<div class="card">
    <h2>Admin Dashboard — All Posts</h2>
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($posts->isEmpty())
        <p>No posts yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Author</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ Str::limit($post->content, 60) }}</td>
                    <td>{{ $post->user->name }}</td>
                    <td>
                        <form class="inline" method="POST" action="{{ route('posts.destroy', $post) }}"
                              onsubmit="return confirm('Delete this post?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="font-size:13px;">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
