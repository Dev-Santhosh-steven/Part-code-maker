$(document).ready(function () {
    // ---------- Generate Final Part Code ----------
    function updateFinalCode() {
        $.ajax({
            url: window.routes.generateFinalPartCode,
            type: "POST",
            data: {
                _token: window.csrfToken,
                category_code: $('#part_category_id option:selected').data('code'),
                capacity_code: $('#capacity_id option:selected').data('code'),
                description_code: $('#part_description_id option:selected').data('code'),
                supplier_code: $('#supplier_id option:selected').data('code'),
                brand_code: $('#brand_id option:selected').data('code'),
                variant_code: $('#part_description_name_id option:selected').data('code'),
                unique_number: $('#unique_number').val(),
            },
            success: function (response) {
                $('#final_part_code').val(response.final_part_code);
            }
        });
    }

    $('#part_category_id, #capacity_id, #part_description_id, #supplier_id, #brand_id, #part_description_name_id, #unique_number')
        .on('change keyup', updateFinalCode);

    updateFinalCode();

    // ---------- Validate Part & Standard ----------
    function checkPartStandardMatch() {
        let partNameId = $('#part_name_id').val();
        let standardPartId = $('#standard_part_id').val();

        if (partNameId && standardPartId) {
            $.ajax({
                url: window.routes.validatePartStandard,
                method: "POST",
                data: {
                    _token: window.csrfToken,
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

    // ---------- Check Final Part Code Uniqueness ----------
    $('#final_part_code').on('keyup change', function () {
        let finalCode = $(this).val();
        if(finalCode.length > 0){
            $.ajax({
                url: window.routes.checkFinalCode,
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
