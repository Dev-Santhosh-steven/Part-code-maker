<!DOCTYPE html>
<html>
<head>
    <title>Descriptions</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Descriptions</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif


    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Part Description</th>
                <th>Description Code</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($descriptions as $description)
                <tr>
                    <td>{{ $description->id }}</td>
                    <td>{{ $description->part_description}}</td>
                    <td>{{ $description->description_code}}</td>
                    <td>{{ $description->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No Description found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Description Value</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('description.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New Part Description</label>
                <input type="text" name="part_description" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Enter Description Code</label>
                <input type="text" length="2" placeholder="example:DO" name="description_code" class="form-control" required>
            </div>
            @error('description_code')
                <span class="text-danger">{{ $message }}</span>
            @enderror


            <button type="submit" class="btn btn-success">Save Part Description</button>
        </form>
    </div>
</div>
            <div class="form-group">
                <a href="{{ route('varients.create') }}" class="btn btn-secondary">
                    Check Varients
                </a>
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


