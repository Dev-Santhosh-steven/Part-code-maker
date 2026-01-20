<!DOCTYPE html>
<html>
<head>
    <title>Varients</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2>Varients</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Part Description</th>
                <th>Standard Part Name</th>
                <th>Varient</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($descriptionPartCode as $dpc)
                <tr>
                    <td>{{ $dpc->id }}</td>
                    <td>{{ $dpc->description->part_description ?? 'N/A' }}</td>
                    <td>{{ $dpc->standardPartName->standard_part_name ?? 'N/A' }}</td>
                    <td>{{ $dpc->varient ?? 'N/A' }}</td> {{-- FIXED --}}
                    <td>{{ $dpc->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No Part Description Codes found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <button id="showFormBtn" class="btn btn-primary mb-3">New Description Value</button>

    <div id="modelForm" style="display:none;">
        <form action="{{ route('varients.store') }}" method="POST" id="varientForm">
            @csrf

            <div class="form-group">
                <label for="part_category_id">Part Description</label>
                <select name="part_description_id" id="part_category_id" class="form-control" required>
                    <option value="">--Select Description--</option>
                    @foreach($descriptions as $des)
                        <option value="{{ $des->id }}" data-name="{{ $des->part_description }}">
                            {{ $des->part_description }}
                        </option>
                    @endforeach
                </select>
                @error('part_description_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="standard_part_id">Enter Standard Name</label>
                <select name="standard_part_id" id="standard_part_id" class="form-control" required>
                    <option value="">-- Select Standard Part --</option>
                    @foreach($standardPartNames as $spn)
                        <option value="{{ $spn->id }}" data-name="{{ $spn->standard_part_name }}">
                            {{ $spn->standard_part_name }}
                        </option>
                    @endforeach
                </select>
                @error('standard_part_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Enter Varient (single digit 0-9)</label>
                <input type="number" name="varient" id="varient_input" min="0" max="9" step="1" placeholder="example:1" class="form-control" required>
                @error('varient')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="button" class="btn btn-info" id="validateBtn">Validate</button>
            <button type="submit" class="btn btn-success">Submit Varient</button>
        </form>
    </div>
</div>

<div class="form-group mt-3">
    <a href="{{ route('part.create') }}" class="btn btn-primary">Go to Create Part Code</a>
</div>

<!-- Validation Result Modal -->
<div class="modal fade" id="validateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Validation Result</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <div id="validateMessage" class="p-2"></div>
            <p><strong>Part Description:</strong> <span id="previewPartDescription"></span></p>
            <p><strong>Standard Part Name:</strong> <span id="previewStandardPartName"></span></p>
            <p><strong>Varient:</strong> <span id="previewVarient"></span></p>
        </div>
        <div class="modal-footer">
            <button id="closeValidateModal" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
    </div>
  </div>
</div>

<script>
$(function(){
    // show/hide form
    $("#showFormBtn").click(function(){
        $("#modelForm").toggle();
    });

    // Setup CSRF header for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $("#validateBtn").click(function(){
        // read values
        let part_description_id = $("#part_category_id").val();
        let standard_part_id = $("#standard_part_id").val();
        let varient = $("#varient_input").val();

        // preview text
        let partDescriptionText = $("#part_category_id option:selected").data('name') || 'N/A';
        let standardPartText = $("#standard_part_id option:selected").data('name') || 'N/A';

        $("#previewPartDescription").text(partDescriptionText);
        $("#previewStandardPartName").text(standardPartText);
        $("#previewVarient").text(varient || 'N/A');

        // basic client check before AJAX
        if (!part_description_id || !standard_part_id || varient === '' || varient === undefined) {
            $("#validateMessage").html('<div class="alert alert-danger">Please select description, standard part and enter a varient (0-9).</div>');
            $("#validateModal").modal('show');
            return;
        }

        $.post("{{ route('varients.validate') }}", {
            part_description_id: part_description_id,
            standard_part_id: standard_part_id,
            varient: varient
        }, function(response){
            if (response.status === 'success') {
                $("#validateMessage").html('<div class="alert alert-success">'+response.message+'</div>');
            } else {
                $("#validateMessage").html('<div class="alert alert-danger">'+response.message+'</div>');
            }
            $("#validateModal").modal('show');
        }, 'json').fail(function(xhr){
            let message = 'Validation failed. Please check inputs.';
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                // show first error
                let errs = xhr.responseJSON.errors;
                let first = Object.keys(errs)[0];
                message = errs[first][0];
            }
            $("#validateMessage").html('<div class="alert alert-danger">'+message+'</div>');
            $("#validateModal").modal('show');
        });
    });
});
</script>
</body>
</html>
