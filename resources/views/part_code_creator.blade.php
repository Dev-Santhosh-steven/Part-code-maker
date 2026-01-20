<!DOCTYPE html>
<html>
<head>
    <title>Part Code Creator</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Compact input fields */
        .form-control {
            padding: 4px 8px;
            font-size: 14px;
        }
        label {
            font-weight: 600;
            font-size: 13px;
        }
        .form-section {
            margin-bottom: 15px;
        }
        /* Highlight Final Part Code */
        .final-part-code-box {
            text-align: center;
            margin: 20px 0;
        }
        .final-part-code-box input {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            border: 2px solid #007bff;
            background-color: #f8f9fa;
            color: #333;
        }
    </style>
</head>

<body>

@if(session('success'))
    <div class="alert alert-success text-center alert-dismissible fade show">
        {{ session('success') }}
    </div>
@endif

<div class="container mt-4">
    <h2 class="text-center mb-3">Part Code Creator</h2>

    @include('links')


    @if(session('error'))
        <div class="alert alert-{{ session('alert_type') ?? 'danger' }} alert-dismissible fade show" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('part.store') }}" method="POST">
        @csrf

            <div class="final-part-code-box">
                <label for="final_part_code" class="d-block">Final Part Code</label>
                <input type="text" name="final_part_code" id="final_part_code" class="form-control mx-auto" style="max-width: 350px;" readonly>
                <small id="finalCodeFeedback" class="text-danger d-block mt-1"></small>
            </div>

        <div class="row">
            <!-- Row 1 -->
            <div class="col-md-3 form-section">
                <label>S No of BOM</label>
                <input type="number" name="s_no_bom" class="form-control" required>
            </div>
            <div class="col-md-3 form-section">
                <label for="model_no_id">Model No</label>
                <select name="model_no_id" id="model_no_id" class="form-control" required>
                    <option value="">-- Select Model --</option>
                    @foreach($models as $model)
                        <option value="{{ $model->id }}">{{ $model->model_no }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-section">
                <label for="part_category_id">Part Category</label>
                <select name="part_category_id" id="part_category_id" class="form-control" required>
                    <option value="">--Select Category--</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" data-code="{{ $cat->category_code }}">
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-section">
                <label for="capacity_id">Capacity</label>
                <select name="capacity_id" id="capacity_id" class="form-control" required>
                    <option value="">--Select Capacity--</option>
                    @foreach($capacities as $cap)
                        <option value="{{ $cap->id }}" data-code="{{ $cap->capacity_code }}">
                            {{ $cap->capacity }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Row 2 -->
            <div class="col-md-3 form-section">
                <label for="part_name_id">Part Name</label>
                <select name="part_name_id" id="part_name_id" class="form-control" required>
                    <option value="">-- Select Part Name --</option>
                    @foreach($partNames as $part)
                        <option value="{{ $part->id }}">{{ $part->part_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-section">
                <label for="standard_part_id">Standard Name</label>
                <select name="standard_part_id" id="standard_part_id" class="form-control" required>
                    <option value="">-- Select Standard Part --</option>
                    @foreach($standardPartNames as $spn)
                        <option value="{{ $spn->id }}" {{ old('standard_part_id') == $spn->id ? 'selected' : '' }}>
                            {{ $spn->standard_part_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-section">
                <label for="part_description_id">Part Description</label>
                <select name="part_description_id" id="part_description_id" class="form-control" required>
                    <option value="">--Select Description--</option>
                    @foreach($descriptions as $desc)
                        <option value="{{ $desc->id }}" data-code="{{ $desc->description_code }}">
                            {{ $desc->part_description }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-section">
                <label for="brand_id">Brand</label>
                <select name="brand_id" id="brand_id" class="form-control" required>
                    <option value="">--Select Brand--</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" data-code="{{ $brand->brand_code }}">
                            {{ $brand->brand_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Row 3 -->
            <div class="col-md-4 form-section">
                <label>Supplier</label>
                <select name="supplier_id" id="supplier_id" class="form-control" required>
                    <option value="">--Select Supplier--</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" data-code="{{ $supplier->supplier_code }}">
                            {{ $supplier->supplier_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 form-section">
                <label for="varient">Variant</label>
                <select name="varient" id="varient" class="form-control" required>
                    <option value="">--Select Variant--</option>
                    @foreach($descriptionPartCodes as $dpc)
                        <option value="{{ $dpc->varient }}" data-code="{{ $dpc->varient }}">
                            {{ $dpc->description?->part_description }} || 
                            {{ $dpc->standardPartName?->standard_part_name }} || 
                            Var: {{ $dpc->varient }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 form-section">
                <label>Unique / Running No</label>
                <div class="input-group">
                    <input type="number" name="unique_number" id="unique_number" class="form-control" required>
                    <div class="input-group-append">
                        <button type="button" id="validateUniqueBtn" class="btn btn-outline-primary">Validate</button>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-4">Save Part</button>
        </div>
    </form>
</div>


{{-- JS Scripts --}}
<script>
$(document).ready(function () {
    function updateFinalCode() {
        $.ajax({
            url: "{{ route('generate.final.part.code') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                category_code: $('#part_category_id option:selected').data('code'),
                capacity_code: $('#capacity_id option:selected').data('code'),
                description_code: $('#part_description_id option:selected').data('code'),
                supplier_code: $('#supplier_id option:selected').data('code'),
                brand_code: $('#brand_id option:selected').data('code'),
                variant_code: $('#varient option:selected').data('code'),
                unique_number: $('#unique_number').val(),
            },
            success: function (response) {
                $('#final_part_code').val(response.final_part_code);
            }
        });
    }

    $('#part_category_id, #capacity_id, #part_description_id, #supplier_id, #brand_id, #varient, #unique_number')
        .on('change keyup', updateFinalCode);

    updateFinalCode();
});
</script>

<script>
$(document).ready(function () {
    function checkPartStandardMatch() {
        let partNameId = $('#part_name_id').val();
        let standardPartId = $('#standard_part_id').val();

        if (partNameId && standardPartId) {
            $.ajax({
                url: "{{ route('validate.part.standard') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    part_name_id: partNameId,
                    standard_part_id: standardPartId
                },
                success: function (response) {
                    $('#part-standard-error').remove();

                    if (!response.valid) {
                        $('#standard_part_id').after('<small id="part-standard-error" class="text-danger">' + response.message + '</small>');
                    } else {
                        $('#standard_part_id').after('<small id="part-standard-error" class="text-success">' + response.message + '</small>');
                    }
                }
            });
        }
    }

    $('#part_name_id, #standard_part_id').on('change', checkPartStandardMatch);
});
</script>

<script>
$(document).ready(function () {
    $('#final_part_code').on('keyup change', function () {
        let finalCode = $(this).val();
        if(finalCode.length > 0){
            $.ajax({
                url: "{{ route('partcodes.checkFinalCode') }}",
                type: "GET",
                data: { final_part_code: finalCode },
                success: function (response) {
                    if (response.exists) {
                        $('#finalCodeFeedback').text('This final part code is already taken.');
                    } else {
                        $('#finalCodeFeedback').text('');
                    }
                }
            });
        } else {
            $('#finalCodeFeedback').text('');
        }
    });
});
</script>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!-- Unique Number Conflict Modal -->
<div class="modal fade" id="uniqueNumberModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Duplicate Part Code</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p id="uniqueModalMessage"></p>
      </div>
      <div class="modal-footer">
        <button type="button" id="confirmUniqueYes" class="btn btn-primary">Yes, Confirm!</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function(){
    function validateUniqueNumber(){
        let number = $('#unique_number').val();
        let finalCode = $('#final_part_code').val(); // send this too

        if(number && finalCode){
            $.ajax({
                url: "{{ route('partcode.checkUnique') }}",
                method: "POST",
                data: {
                    unique_number: number,
                    final_part_code: finalCode,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response){
                    if(response.exists){
                        $('#uniqueModalMessage').html(
                            "Unique number <b>" + number + "</b> already exists for this part.<br>" +
                            "Do you want to use the next running number <b>" + response.next + "</b>?"
                        );
                        $('#uniqueNumberModal').modal('show');

                        $('#confirmUniqueYes').off('click').on('click', function(){
                            $('#unique_number').val(response.next);
                            $('#uniqueNumberModal').modal('hide');
                            $('#unique_number').trigger('change'); // updates final_part_code
                        });
                    } else {
                        alert("✅ Unique number " + number + " is available!");
                    }
                }
            });
        } else {
            alert("⚠️ Please enter a number and generate the final part code first!");
        }
    }

    $('#validateUniqueBtn').on('click', validateUniqueNumber);
});
</script>




</body>
</html>


