<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Categories</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Category Code</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->category_name }}</td>
                    <td>{{ $category->category_code }}</td>
                    <td>{{ $category->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No Categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Categories Value</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New Category</label>
                <input type="text" name="category_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Enter Category Code</label>
                <input type="text" name="category_code" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-success">Save Category</button>
        </form>
    </div>
</div>

        <div class="form-group">
            <a href="{{ route('part.create') }}" class="btn btn-primary">
                Go to Create Part Code
            </a>
        </div>

<script>
    $(document).ready(function(){
        $("#showFormBtn").click(function(){
            $("#modelForm").toggle(); 
        });
    });
</script>
</body>
</html>
