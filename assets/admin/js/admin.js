jQuery(document).ready(function ($) {
    "use strict";

    // Tab switching
    $(".nav-tab").on("click", function (e) {
        e.preventDefault();

        var target = $(this).attr("href");

        // Update tabs
        $(".nav-tab").removeClass("nav-tab-active");
        $(this).addClass("nav-tab-active");

        // Update content
        $(".tab-content").removeClass("active");
        $(target).addClass("active");
    });

    // Initialize WordPress color picker
    if ($.fn.wpColorPicker) {
        $(".elitedevs-color-picker").wpColorPicker();
    }

    // Initialize international phone input for company phone
    var companyPhoneInput = document.querySelector("#company_phone");

    if (companyPhoneInput) {
        // Wait a bit to ensure intl-tel-input library is loaded
        setTimeout(function () {
            if (typeof window.intlTelInput !== "undefined") {
                try {
                    var companyIti = window.intlTelInput(companyPhoneInput, {
                        initialCountry: "us",
                        preferredCountries: ["us", "gb", "ca", "au"],
                        separateDialCode: true,
                        autoPlaceholder: "aggressive",
                        formatOnDisplay: true,
                        nationalMode: false,
                        utilsScript:
                            "https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/utils.js",
                    });

                    console.log(
                        "International phone input initialized successfully",
                    );

                    // Update the input value with full international number on form submit
                    var settingsForm = companyPhoneInput.closest("form");
                    if (settingsForm) {
                        settingsForm.addEventListener("submit", function () {
                            var fullNumber = companyIti.getNumber();
                            if (fullNumber) {
                                companyPhoneInput.value = fullNumber;
                            }
                        });
                    }
                } catch (error) {
                    console.error("Error initializing intl-tel-input:", error);
                }
            } else {
                console.error("intlTelInput library not loaded");
            }
        }, 100);
    }

    // Image upload functionality - FIX: Create separate uploader for each button
    $(".elitedevs-upload-btn").on("click", function (e) {
        e.preventDefault();

        var button = $(this);
        var targetId = button.data("target");
        var targetInput = $("#" + targetId);
        var targetPreview = $("#" + targetId + "_preview");
        var removeBtn = button.siblings(".elitedevs-remove-btn");

        // Create a new media uploader for this specific field
        var mediaUploader = wp.media({
            title: "Choose Image",
            button: {
                text: "Use this image",
            },
            multiple: false,
        });

        // When an image is selected, run a callback
        mediaUploader.on("select", function () {
            var attachment = mediaUploader
                .state()
                .get("selection")
                .first()
                .toJSON();

            // Set the image URL in the hidden input
            targetInput.val(attachment.url);

            // Display the image preview
            targetPreview.html(
                '<img src="' +
                    attachment.url +
                    '" alt="Preview" style="max-width: 200px; height: auto;">',
            );

            // Show remove button
            removeBtn.show();
        });

        // Open the uploader dialog
        mediaUploader.open();
    });

    // Remove image functionality
    $(".elitedevs-remove-btn").on("click", function (e) {
        e.preventDefault();

        var button = $(this);
        var targetId = button.data("target");
        var targetInput = $("#" + targetId);
        var targetPreview = $("#" + targetId + "_preview");

        // Clear the input and preview
        targetInput.val("");
        targetPreview.html("");

        // Hide remove button
        button.hide();
    });

    // Tax fields toggle
    $("#tax_enabled")
        .on("change", function () {
            if ($(this).is(":checked")) {
                $(".tax-field").fadeIn();
            } else {
                $(".tax-field").fadeOut();
            }
        })
        .trigger("change");

    // Background type toggle
    $(".invoice-bg-type-radio").on("change", function () {
        var selectedType = $(
            'input[name="elitedevs_invoice_invoice_bg_type"]:checked',
        ).val();

        if (selectedType === "color") {
            $(".bg-color-field").fadeIn();
            $(".bg-image-field").fadeOut();
        } else {
            $(".bg-color-field").fadeOut();
            $(".bg-image-field").fadeIn();
        }
    });

    // Copy shortcode functionality
    $(".copy-shortcode").on("click", function (e) {
        e.preventDefault();

        var button = $(this);
        var text = button.data("clipboard-text");

        // Create temporary input
        var temp = $("<input>");
        $("body").append(temp);
        temp.val(text).select();
        document.execCommand("copy");
        temp.remove();

        // Show feedback
        var originalText = button.text();
        button.text("Copied!");

        setTimeout(function () {
            button.text(originalText);
        }, 2000);
    });
});
