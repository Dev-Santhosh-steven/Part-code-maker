<!DOCTYPE html>
<html>
<head>
    <title>Suppliers</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Suppliers</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Supplier Name</th>
                <th>Supplier Code</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->id }}</td>
                    <td>{{ $supplier->supplier_name}}</td>
                    <td>{{ $supplier->supplier_code}}</td>
                    <td>{{ $supplier->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No Suppliers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Supplier Name</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New supplier Name</label>
                <input type="text" name="supplier_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Enter supplier Code</label>
                <input type="text" name="supplier_code" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-success">Save Supplier Name</button>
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
