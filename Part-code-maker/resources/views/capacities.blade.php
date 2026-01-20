<!DOCTYPE html>
<html>
<head>
    <title>Capacities</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Capacities</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Capacity (Kg)</th>
                <th>Capacity Code</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($capacities as $capacity)
                <tr>
                    <td>{{ $capacity->id }}</td>
                    <td>{{ $capacity->capacity }}</td>
                    <td>{{ $capacity->capacity_code }}</td>
                    <td>{{ $capacity->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No Capacity Values found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Capacity Value</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('capacity.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New Capacity Value</label>
                <input type="number" name="capacity" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Enter Capacity Code</label>
                <input type="number" name="capacity_code" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-success">Save Value</button>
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
