<!DOCTYPE html>
<html>
<head>
    <title>Standard Part Name</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Standard Part Name</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Standard Part Name</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($standardPartNames as $part)
                <tr>
                    <td>{{ $part->id }}</td>
                    <td>{{ $part->standard_part_name }}</td>    
                    <td>{{ $part->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No Standard Part Name found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Standard Part Name</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('standard_part_names.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New Standard Part Name</label>
                <input type="text" name="standard_part_name" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-success">Save Standard Part Name</button>
        </form>
    </div>
</div>

<div class="form-group mt-3">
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
