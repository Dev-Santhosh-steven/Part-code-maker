<!DOCTYPE html>
<html>
<head>
    <title>Brands</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Brands</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th>Brand Code</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($brands as $brand)
                <tr>
                    <td>{{ $brand->id }}</td>
                    <td>{{ $brand->brand_name}}</td>
                    <td>{{ $brand->brand_code}}</td>
                    <td>{{ $brand->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No Brand found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Brand Name</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('brands.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New Brand Name</label>
                <input type="text" name="brand_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Enter Brand Code</label>
                <input type="text" name="brand_code" placeholder="eg:AK" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-success">Save Brand Name</button>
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
