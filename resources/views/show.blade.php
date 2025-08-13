<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $blog->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .blog-container {
            max-width: 900px;
            margin: auto;
        }
        .blog-card {
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0px 2px 15px rgba(0,0,0,0.1);
        }
        .blog-image {
            width: 100%;
            height: auto;
            display: block;
        }
        /* Blog content scrollable */
        .blog-content {
            max-height: 250px;
            overflow-y: auto;
            white-space: pre-line;
            font-size: 1.1rem;
            line-height: 1.6;
            padding-right: 8px;
        }
        /* Comments scrollable */
        .comment-section {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }
        .comment-box {
            background: #ffffff;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid #eee;
        }
        .comment-form textarea {
            resize: none;
        }
    </style>
</head>
<body>

<div class="container blog-container py-4">

    <a href="{{ url('/') }}" class="btn btn-secondary mb-3">← Back to Home</a>

    <!-- Blog Details -->
    <div class="blog-card mb-4">
        @if($blog->image)
            <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="blog-image">
        @endif
        <div class="p-4">
            <h1 class="mb-3">{{ $blog->title }}</h1>
            <p class="text-muted">
                By {{ optional($blog->user)->name ?? 'Unknown Author' }} • {{ $blog->created_at->format('d M Y') }}
            </p>
            <div class="blog-content">
                {{ $blog->content }}
            </div>
        </div>
    </div>

    <!-- Comments -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Comments
        </div>
        <div class="card-body comment-section">
            @forelse($blog->comments as $comment)
                <div class="comment-box">
                    <strong>{{ $comment->name ?? 'Guest' }}</strong> 
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    <p class="mb-1">{{ $comment->comment }}</p>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted">No comments yet. Be the first to comment!</p>
            @endforelse
        </div>
    </div>

    <!-- Comment Form -->
    <div class="card">
        <div class="card-header bg-success text-white">
            Leave a Comment
        </div>
        <div class="card-body comment-form">
            <form action="{{ route('comments.store', $blog->id) }}" method="POST">
                @csrf
                {{-- <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Your Name (optional)" value="{{ old('name') }}">
                </div> --}}
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Your Email (optional)" value="{{ old('email') }}">
                </div>
                <div class="mb-3">
                    <textarea name="comment" class="form-control" placeholder="Your Comment" rows="3" required>{{ old('comment') }}</textarea>
                </div>
                <button class="btn btn-success">Post Comment</button>
            </form>
        </div>
    </div>

</div>

</body>
</html>
