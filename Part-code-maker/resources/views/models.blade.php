<!DOCTYPE html>
<html>
<head>
    <title>Models</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Models</h2>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Table of existing models -->
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Model No</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($models as $model)
                <tr>
                    <td>{{ $model->id }}</td>
                    <td>{{ $model->model_no }}</td>
                    <td>{{ $model->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No models found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Button to show the form -->
    <button id="showFormBtn" class="btn btn-primary mb-3">New Model</button>

    <!-- Form (hidden by default) -->
    <div id="modelForm" style="display:none;">
        <form action="{{ route('models.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Enter New Model NO</label>
                <input type="text" name="model_no" class="form-control" required>
            </div>



            <button type="submit" class="btn btn-success">Save Model</button>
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
            $("#modelForm").toggle(); // show/hide form
        });
    });
</script>
</body>
</html>
