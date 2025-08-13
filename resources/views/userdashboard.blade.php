<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .blog { border: 1px solid #dee2e6; border-radius: .5rem; padding: 16px; margin-bottom: 20px; background:#fff; }
        .blog img { max-width: 220px; border-radius: .25rem; }
        .comment { margin-left: 12px; padding: 8px 0; border-bottom: 1px solid #f1f1f1; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('userdashboard') }}">User Dashboard</a>

        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Home</a>
            <a href="{{ route('userdashboard') }}" class="btn btn-outline-light btn-sm">My Blogs</a>
            <a href="{{ route('blog.create') }}" class="btn btn-success btn-sm">Create Blog</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">

    <h1 class="fs-3 mb-4">Your Blogs</h1>

    @forelse($blogs as $blog)
        <div class="blog shadow-sm">
            <div class="d-flex gap-3 align-items-start">
                @if($blog->image)
                    <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}">
                @endif

                <div class="flex-grow-1">
                    <h2 class="h5 mb-1">{{ $blog->title }}</h2>
                    <p class="mb-2 text-muted"><small>Posted on {{ $blog->created_at->format('d M Y') }}</small></p>
                    <p class="mb-3">{{ $blog->content }}</p>

                    <div class="d-flex gap-2 mb-3">
                        <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this blog?')">Delete</button>
                        </form>
                        <a href="{{ route('blog.show', $blog->id) }}" class="btn btn-primary btn-sm">Open & Comment</a>
                    </div>

                    {{-- Recent comments preview (read-only) --}}
                    @if(isset($blog->comments) && $blog->comments->count())
                        <h6 class="mt-2 mb-2">Recent Comments</h6>
                        @foreach($blog->comments->take(3) as $comment)
                            <div class="comment">
                                <strong>{{ $comment->email ?? 'Guest' }}:</strong>
                                {{ $comment->comment }}
                            </div>
                        @endforeach
                        @if($blog->comments->count() > 3)
                            <a href="{{ route('blog.show', $blog->id) }}" class="link-primary">View all comments →</a>
                        @endif
                    @else
                        <p class="text-muted mb-0">No comments yet.</p>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">You haven’t created any blogs yet. Click <strong>Create Blog</strong> to add one.</div>
    @endforelse

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
