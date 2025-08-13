<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <!-- Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Welcome, Admin</h1>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url('/') }}" class="btn btn-outline-primary">Home</a>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs" id="adminTabs">
        <li class="nav-item">
            <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">User List</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="blogs-tab" data-bs-toggle="tab" data-bs-target="#blogs" type="button">All Blogs</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content mt-3">
        <!-- Users Tab -->
        <div class="tab-pane fade show active" id="users">
            <h3>Users</h3>
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($user as $use)
                        <tr>
                            <td>{{ $use->name }}</td>
                            <td>{{ $use->email }}</td>
                            <td>{{ ucfirst($use->role) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Blogs Tab -->
        <div class="tab-pane fade" id="blogs">
            <div class="d-flex justify-content-between align-items-center">
                <h3>All Blogs</h3>
                <a href="{{ route('blog.create') }}" class="btn btn-success">Create New Blog</a>
            </div>
            <table class="table table-bordered table-striped mt-2">
                <thead class="table-warning">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Content</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blogs as $blog)
                        <tr>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->user->name }}</td>
                            <td>{{ Str::limit($blog->content, 50) }}</td>
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset('storage/'.$blog->image) }}" width="80" class="rounded">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this blog?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
