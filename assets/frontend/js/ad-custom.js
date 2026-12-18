/**
 * Custom JS for Ad Landing Pages
 * 1. Get cities by state ID via POST /cities-by-state-id
 * 2. Form Validation using jQuery Validate
 */

$(document).ready(function () {
    // -------------------------------------------------------------
    // 1. Dynamic City Loading by State ID
    // -------------------------------------------------------------
    $(document).on('change', 'select[name="state"]', function () {
        let $stateSelect = $(this);
        let $selectedOption = $stateSelect.find('option:selected');

        // Get state ID from data-id attribute or value attribute
        let stateId = $selectedOption.attr('data-id') || $selectedOption.data('id') || $stateSelect.val();

        // Find the city select element in the same form/container
        let $form = $stateSelect.closest('form');
        let $citySelect = $form.length ? $form.find('select[name="city"]') : $('select[name="city"]');

        // Reset city options
        $citySelect.html('<option value="">Select City *</option>');

        if (stateId) {
            let csrfToken = $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val();

            $.ajax({
                url: '/cities-by-state-id',
                type: 'POST',
                data: {
                    _token: csrfToken,
                    state_id: stateId
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                dataType: 'json',
                beforeSend: function () {
                    $citySelect.html('<option value="">Loading cities...</option>').prop('disabled', true);
                },
                success: function (response) {
                    let htmlContent = '<option value="">Select City *</option>';
                    if (Array.isArray(response) && response.length > 0) {
                        $.each(response, function (index, city) {
                            htmlContent += '<option value="' + city.name + '" data-id="' + city.id + '">' + city.name + '</option>';
                        });
                    } else {
                        htmlContent = '<option value="">No cities available</option>';
                    }
                    $citySelect.html(htmlContent).prop('disabled', false);
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching cities:', error);
                    $citySelect.html('<option value="">Select City *</option>').prop('disabled', false);
                }
            });
        }
    });

    // -------------------------------------------------------------
    // 2. Form Validation using jQuery Validate
    // -------------------------------------------------------------
    if (typeof $.fn.validate !== 'undefined') {
        // Custom Rule: Full Name (requires at least first and last name)
        $.validator.addMethod("fullName", function (value, element) {
            return this.optional(element) || /^[A-Za-z]+(?:\s+[A-Za-z]+)+$/.test($.trim(value));
        }, "Please enter your full name (first and last name).");

        // Custom Rule: 10-digit Indian Mobile Number starting with 6-9
        $.validator.addMethod("indianMobile", function (value, element) {
            return this.optional(element) || /^[6-9]\d{9}$/.test($.trim(value));
        }, "Please enter a valid 10-digit mobile number.");

        let validationConfig = {
            rules: {
                name: {
                    required: true,
                    fullName: true
                },
                email: {
                    required: true,
                    email: true
                },
                mobile: {
                    required: true,
                    indianMobile: true
                },
                state: {
                    required: true
                },
                city: {
                    required: true
                },
                program_level: {
                    required: true
                },
                program: {
                    required: true
                },
                terms: {
                    required: true
                }
            },
            messages: {
                name: {
                    required: "Please enter your full name.",
                    fullName: "Please enter full name (first and last name)."
                },
                email: {
                    required: "Please enter your email address.",
                    email: "Please enter a valid email address."
                },
                mobile: {
                    required: "Please enter your mobile number.",
                    indianMobile: "Please enter a valid 10-digit mobile number."
                },
                state: {
                    required: "Please select your state."
                },
                city: {
                    required: "Please select your city."
                },
                program_level: {
                    required: "Please select program level."
                },
                program: {
                    required: "Please select program name."
                },
                terms: {
                    required: "You must accept the terms and conditions."
                }
            },
            errorElement: 'label',
            errorClass: 'error',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            },
            errorPlacement: function (error, element) {
                if (element.attr("name") === "mobile") {
                    error.insertAfter(element.closest('.mobile-group'));
                } else if (element.attr("type") === "checkbox") {
                    error.insertAfter(element.closest('label'));
                } else {
                    error.insertAfter(element);
                }
            }
        };

        // Initialize validation on all ad lead capture forms
        $('form[id*="lead-capture-form"]').each(function () {
            $(this).validate(validationConfig);
        });
    }
});
