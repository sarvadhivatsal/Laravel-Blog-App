<!DOCTYPE html>
<html>
<head>
    <title>All Blogs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="text-center mb-4">ALL BLOGS</h1>

    {{-- Top right buttons --}}
    <div class="d-flex justify-content-end mb-4">
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admindashboard') }}" class="btn btn-warning me-2">Admin Dashboard</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        @else
            <a href="{{ route('register') }}" class="btn btn-success me-2">Register</a>
            <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
        @endauth
    </div>

    <div class="row">
        @forelse($blogs as $blog)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    {{-- Blog Image --}}
                    <a href="{{ route('blog.show', $blog->id) }}">
                        @if($blog->image)
                            <img src="{{ asset('storage/'.$blog->image) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                        @else
                            <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" style="height:200px; object-fit:cover;">
                        @endif
                    </a>

                    {{-- Blog Body --}}
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('blog.show', $blog->id) }}" class="text-decoration-none text-dark">
                                {{ $blog->title }}
                            </a>
                        </h5>
                        <p class="card-text text-muted mb-1">
                            By {{ optional($blog->user)->name ?? 'Unknown Author' }} <br>
                            <small>{{ $blog->created_at->format('d M Y') }}</small>
                        </p>
                        <p class="card-text">
                            {{ Str::limit($blog->content, 100) }}
                        </p>
                        <a href="{{ route('blog.show', $blog->id) }}" class="btn btn-primary">Read More & Comment</a>

                        {{-- Delete button for admin --}}
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" class="mt-2">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this blog?')">Delete</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No blogs found.
                </div>
            </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
