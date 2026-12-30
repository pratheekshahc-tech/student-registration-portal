/**
 * Student Registration Portal - JavaScript & jQuery (script.js)
 * Features:
 *   1. jQuery fade-in animation on page load & smooth section reveal
 *   2. Input focus highlighting & button hover effects
 *   3. Client-side validation (required fields, email, 10-digit mobile, 6-digit PIN, checkbox)
 *   4. Confirmation prompt before submitting valid form data to submit.php
 *   5. Reset handler & Print Application (window.print)
 *
 * Note: Server-side validation in submit.php always runs even if JavaScript is disabled.
 */

// Ensure Print button works even if jQuery CDN is unavailable offline
document.addEventListener("DOMContentLoaded", function () {
    var printBtn = document.getElementById("print-btn");
    if (printBtn) {
        printBtn.addEventListener("click", function () {
            window.print();
        });
    }
});

// Initialize jQuery-powered animations and validation once jQuery is ready
(function waitForJQuery() {
    if (typeof window.jQuery === "undefined") {
        return;
    }

    jQuery(function ($) {
        // 1. Smooth fade-in animation when the form or success page loads
        var $wrapper = $(".form-wrapper, .result-card");
        if ($wrapper.length) {
            $wrapper.hide().fadeIn(450);
        }

        // 2. Smooth staggered animation when form sections appear
        $(".form-section").each(function (index) {
            var $section = $(this);
            $section.css({ opacity: 0 });
            setTimeout(function () {
                $section.animate({ opacity: 1 }, 350);
            }, 90 * index);
        });

        // 3. Button hover effects using jQuery
        $(".btn").hover(
            function () {
                $(this).addClass("btn-hovered");
            },
            function () {
                $(this).removeClass("btn-hovered");
            }
        );

        // 4. Highlight input fields on focus and remove highlight on blur
        $("input, select, textarea").on("focus", function () {
            $(this).addClass("input-focused");
        }).on("blur", function () {
            $(this).removeClass("input-focused");
        });

        // Keep mobile and PIN inputs numeric-friendly while typing
        $("#mobile, #pin_code").on("input", function () {
            this.value = this.value.replace(/[^0-9]/g, "");
        });

        var $form = $("#registration-form");
        if (!$form.length) {
            return;
        }

        // Helper: Show error message smoothly beneath a field
        function showError(fieldId, message) {
            var $error = $("#error-" + fieldId);
            $error.text(message).stop(true, true).slideDown(180);
            if (fieldId === "gender") {
                $(".radio-group").addClass("input-invalid-group");
            } else {
                $("#" + fieldId).addClass("input-invalid");
            }
        }

        // Helper: Hide error message for a field
        function clearError(fieldId) {
            $("#error-" + fieldId).stop(true, true).slideUp(120).text("");
            if (fieldId === "gender") {
                $(".radio-group").removeClass("input-invalid-group");
            } else {
                $("#" + fieldId).removeClass("input-invalid");
            }
        }

        // Clear individual field error when user interacts with it
        $("input, select, textarea").on("input change", function () {
            var name = $(this).attr("name");
            if (name) {
                clearError(name);
            }
            $("#form-error-summary").stop(true, true).slideUp(120);
        });

        // Validate entire form before allowing POST submission to submit.php
        $form.on("submit", function (event) {
            var errors = [];
            var firstInvalidSelector = null;

            function flag(fieldId, message, selector) {
                errors.push(message);
                showError(fieldId, message);
                if (!firstInvalidSelector) {
                    firstInvalidSelector = selector || ("#" + fieldId);
                }
            }

            // Reset previous error messages
            $(".field-error").hide().text("");
            $(".input-invalid").removeClass("input-invalid");
            $("#form-error-summary").hide().empty();

            // Section A: Personal Information
            var fullName = $.trim($("#full_name").val());
            if (fullName.length < 2) {
                flag("full_name", "Please enter your full name (at least 2 characters).");
            }

            var dob = $.trim($("#dob").val());
            if (dob === "") {
                flag("dob", "Please select your date of birth.");
            } else {
                var todayStr = new Date().toISOString().split("T")[0];
                if (dob > todayStr) {
                    flag("dob", "Date of birth cannot be in the future.");
                }
            }

            if ($("input[name='gender']:checked").length === 0) {
                flag("gender", "Please select your gender.", "#gender_male");
            }

            var email = $.trim($("#email").val());
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            if (!emailPattern.test(email)) {
                flag("email", "Please enter a valid email address (e.g., student@example.com).");
            }

            var mobile = $.trim($("#mobile").val());
            if (!/^[0-9]{10}$/.test(mobile)) {
                flag("mobile", "Mobile number must contain exactly 10 digits.");
            }

            if ($.trim($("#father_name").val()).length < 2) {
                flag("father_name", "Please enter your father's name.");
            }

            if ($.trim($("#mother_name").val()).length < 2) {
                flag("mother_name", "Please enter your mother's name.");
            }

            // Section B: Academic Information
            if ($("#course").val() === "") {
                flag("course", "Please select a course.");
            }

            if ($("#branch").val() === "") {
                flag("branch", "Please select a branch / department.");
            }

            if ($.trim($("#college_name").val()) === "") {
                flag("college_name", "Please enter your college name.");
            }

            if ($.trim($("#university_name").val()) === "") {
                flag("university_name", "Please enter your university name.");
            }

            if ($("#semester").val() === "") {
                flag("semester", "Please select your current semester.");
            }

            if ($("#prev_qualification").val() === "") {
                flag("prev_qualification", "Please select your previous qualification.");
            }

            // Section C: Address Information
            if ($.trim($("#address").val()).length < 5) {
                flag("address", "Please enter your full address.");
            }

            if ($.trim($("#city").val()) === "") {
                flag("city", "Please enter your city.");
            }

            if ($("#state").val() === "") {
                flag("state", "Please select your state.");
            }

            var pinCode = $.trim($("#pin_code").val());
            if (!/^[0-9]{6}$/.test(pinCode)) {
                flag("pin_code", "PIN code must contain exactly 6 digits.");
            }

            // Section D: Confirmation Checkbox
            if (!$("#confirm").is(":checked")) {
                flag("confirm", "Please confirm that all information provided is correct.");
            }

            // If any errors exist, stop submission and show summary
            if (errors.length > 0) {
                event.preventDefault();

                var $summary = $("#form-error-summary");
                $summary.empty();
                $summary.append($("<strong>").text("Please fix the following error(s) before submitting:"));
                var $list = $("<ul class='error-list'>");
                $.each(errors, function (_, msg) {
                    $list.append($("<li>").text(msg));
                });
                $summary.append($list).stop(true, true).slideDown(220);

                if (firstInvalidSelector) {
                    $("html, body").animate(
                        { scrollTop: Math.max(0, $(firstInvalidSelector).offset().top - 110) },
                        250
                    );
                    $(firstInvalidSelector).focus();
                }
                return false;
            }

            // Ask for confirmation before submitting valid data to PHP
            var confirmed = window.confirm(
                "Are you sure you want to submit your Student Registration Application?"
            );
            if (!confirmed) {
                event.preventDefault();
                return false;
            }

            // Valid and confirmed: let the form POST normally to submit.php
            return true;
        });

        // 5. Reset button clears all validation errors smoothly
        $("#reset-btn").on("click", function () {
            setTimeout(function () {
                $(".field-error").stop(true, true).slideUp(120).text("");
                $(".input-invalid").removeClass("input-invalid");
                $(".input-focused").removeClass("input-focused");
                $("#form-error-summary").stop(true, true).slideUp(120).empty();
            }, 10);
        });
    });
})();
