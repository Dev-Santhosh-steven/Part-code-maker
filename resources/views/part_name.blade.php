    <!DOCTYPE html>
    <html>
    <head>
        <title>Part Name</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
    <body>
    <div class="container mt-5">
        <h2>Part Name</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Part Name</th>
                    <th>Standard Name</th>
                    <th>Model No</th>
                    <th>Created At</th>
                </tr>
            </thead>

            
            <tbody>
                @forelse($partNames as $part)
                    <tr>
                        <td>{{ $part->id }}</td>
                        <td>{{ $part->part_name}}</td>
                        <td>{{ $part->StandardPart ? $part->StandardPart->standard_part_name : '-' }}</td>
                        <td>{{ $part->model ? $part->model->model_no : '-' }}</td>
                        <td>{{ $part->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No Part Name found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <button id="showFormBtn" class="btn btn-primary mb-3">New Part Name</button>

        <div id="modelForm" style="display:none;">
            <form action="{{ route('part_names.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Enter New Part Name</label>
                    <input type="text" name="part_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="model_id">Enter Model Name</label>
                    <select name="model_id" id="model_id" class="form-control" required>
                        <option value="">-- Select Model --</option>
                        @foreach($models as $model)
                            <option value="{{ $model->id }}">{{ $model->model_no }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="standard_part_id">Enter Standard Name</label>
                    <select name="standard_part_id" id="standard_part_id" class="form-control" required>
                        <option value="">-- Select Standard Part --</option>
                        @foreach($standardPartNames as $spn)
                            <option value="{{ $spn->id }}">{{ $spn->standard_part_name }}</option>
                        @endforeach
                    </select>
                </div>


                <button type="submit" class="btn btn-success">Save Part Name</button>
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
