jQuery(document).ready(function ($) {
    "use strict";

    var itemIndex = 1;
    var currencySymbol = elitedevsInvoice.currencySymbol || "$";
    var currencyPosition = elitedevsInvoice.currencyPosition || "before";
    var taxEnabled = elitedevsInvoice.taxEnabled === "yes";
    var taxRate = parseFloat(elitedevsInvoice.taxRate) || 0;

    // Initialize international phone input
    var phoneInput = document.querySelector("#client_phone");
    var iti = null;

    if (phoneInput && typeof window.intlTelInput !== "undefined") {
        iti = window.intlTelInput(phoneInput, {
            initialCountry: "us",
            preferredCountries: ["us", "gb", "ca", "au"],
            separateDialCode: true,
            autoPlaceholder: "aggressive",
            formatOnDisplay: true,
            nationalMode: false,
            utilsScript:
                "https://cdn.jsdelivr.net/npm/intl-tel-input@19.5.6/build/js/utils.js",
        });

        // Update hidden field with full international number
        phoneInput.addEventListener("blur", function () {
            var fullNumber = iti.getNumber();
            document.querySelector("#client_phone_full").value = fullNumber;
        });

        // Also update on country change
        phoneInput.addEventListener("countrychange", function () {
            var fullNumber = iti.getNumber();
            document.querySelector("#client_phone_full").value = fullNumber;
        });
    }

    // Make date inputs open calendar on click anywhere
    $('input[type="date"]').on("click", function () {
        // For browsers that support showPicker
        if (this.showPicker) {
            try {
                this.showPicker();
            } catch (error) {
                // Fallback: just focus the input
                this.focus();
            }
        } else {
            // Fallback for browsers without showPicker
            this.focus();
        }
    });

    // Format currency
    function formatCurrency(amount) {
        var formatted = parseFloat(amount).toFixed(2);
        return currencyPosition === "before"
            ? currencySymbol + formatted
            : formatted + currencySymbol;
    }

    // Calculate item total
    function calculateItemTotal(item) {
        var quantity = parseFloat(item.find(".item-quantity-input").val()) || 0;
        var price = parseFloat(item.find(".item-price-input").val()) || 0;
        var total = quantity * price;

        item.find(".item-total-display").text(formatCurrency(total));

        calculateInvoiceTotals();
    }

    // Calculate invoice totals
    function calculateInvoiceTotals() {
        var subtotal = 0;

        $(".invoice-item").each(function () {
            var quantity =
                parseFloat($(this).find(".item-quantity-input").val()) || 0;
            var price =
                parseFloat($(this).find(".item-price-input").val()) || 0;
            subtotal += quantity * price;
        });

        var tax = 0;
        if (taxEnabled) {
            tax = (subtotal * taxRate) / 100;
        }

        var total = subtotal + tax;

        $("#invoice-subtotal").text(formatCurrency(subtotal));
        $("#invoice-tax").text(formatCurrency(tax));
        $("#invoice-total").text(formatCurrency(total));
    }

    // Add new item
    $("#add-item-btn").on("click", function (e) {
        e.preventDefault();

        var newItem = `
            <div class="invoice-item" data-item-index="${itemIndex}">
                <div class="item-header">
                    <span class="item-number">Item #${itemIndex + 1}</span>
                    <button type="button" class="remove-item-btn">
                        <span class="dashicons dashicons-trash"></span>
                    </button>
                </div>
                <div class="item-grid">
                    <div class="form-group item-description">
                        <label>
                            Description
                            <span class="required">*</span>
                        </label>
                        <input type="text"
                               name="items[${itemIndex}][description]"
                               required
                               placeholder="Product or service description">
                    </div>
                    <div class="form-group item-quantity">
                        <label>
                            Quantity
                            <span class="required">*</span>
                        </label>
                        <input type="number"
                               name="items[${itemIndex}][quantity]"
                               required
                               min="1"
                               step="1"
                               value="1"
                               class="item-quantity-input">
                    </div>
                    <div class="form-group item-price">
                        <label>
                            Price
                            <span class="required">*</span>
                        </label>
                        <input type="number"
                               name="items[${itemIndex}][price]"
                               required
                               min="0"
                               step="0.01"
                               value="0"
                               class="item-price-input">
                    </div>
                    <div class="form-group item-total">
                        <label>Total</label>
                        <div class="item-total-display">${formatCurrency(0)}</div>
                    </div>
                </div>
            </div>
        `;

        $("#invoice-items-container").append(newItem);
        itemIndex++;

        // Show remove buttons if more than one item
        if ($(".invoice-item").length > 1) {
            $(".remove-item-btn").show();
        }
    });

    // Remove item
    $(document).on("click", ".remove-item-btn", function (e) {
        e.preventDefault();

        $(this)
            .closest(".invoice-item")
            .fadeOut(300, function () {
                $(this).remove();

                // Hide remove buttons if only one item left
                if ($(".invoice-item").length === 1) {
                    $(".remove-item-btn").hide();
                }

                // Renumber items
                $(".invoice-item").each(function (index) {
                    $(this)
                        .find(".item-number")
                        .text("Item #" + (index + 1));
                });

                calculateInvoiceTotals();
            });
    });

    // Calculate on input change
    $(document).on(
        "input",
        ".item-quantity-input, .item-price-input",
        function () {
            var item = $(this).closest(".invoice-item");
            calculateItemTotal(item);
        },
    );

    // Form submission
    $("#elitedevs-invoice-form").on("submit", function (e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("action", "generate_invoice_preview");
        formData.append("nonce", elitedevsInvoice.nonce);

        // Show loading state
        var submitBtn = $(".generate-invoice-btn");
        var originalText = submitBtn.html();
        submitBtn
            .html('<span class="btn-icon">⏳</span> Generating...')
            .prop("disabled", true);

        $.ajax({
            url: elitedevsInvoice.ajaxUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    // Hide form and show preview
                    $("#elitedevs-invoice-form").slideUp();
                    $("#invoice-preview-content").html(response.data.html);
                    $("#invoice-preview-container").slideDown();

                    // Scroll to preview
                    $("html, body").animate(
                        {
                            scrollTop:
                                $("#invoice-preview-container").offset().top -
                                50,
                        },
                        500,
                    );
                } else {
                    alert("Error generating invoice. Please try again.");
                }
            },
            error: function () {
                alert("Error generating invoice. Please try again.");
            },
            complete: function () {
                submitBtn.html(originalText).prop("disabled", false);
            },
        });
    });

    // Edit invoice
    $(document).on("click", "#edit-invoice-btn", function (e) {
        e.preventDefault();

        $("#invoice-preview-container").slideUp();
        $("#elitedevs-invoice-form").slideDown();

        // Scroll to form
        $("html, body").animate(
            {
                scrollTop: $(".elitedevs-invoice-header").offset().top - 50,
            },
            500,
        );
    });

    // Save Invoice
    $(document).on("click", "#save-invoice-btn", function (e) {
        e.preventDefault();

        console.log("Save Invoice button clicked");

        // Get all form data
        var formData = new FormData(
            document.getElementById("elitedevs-invoice-form"),
        );
        formData.append("action", "save_invoice");
        formData.append("nonce", elitedevsInvoice.nonce);

        // Get invoice number from preview - try multiple methods
        var invoiceNumber = "";

        // Method 1: Try to find in invoice-details
        var invoiceDetailsText = $("#invoice-preview-content")
            .find(".invoice-details")
            .text();
        var invoiceMatch = invoiceDetailsText.match(/Invoice #:\s*([^\n]+)/);

        if (invoiceMatch) {
            invoiceNumber = invoiceMatch[1].trim();
        } else {
            // Method 2: Try to find by looking for any element containing invoice number
            $("#invoice-preview-content")
                .find("*")
                .each(function () {
                    var text = $(this).text();
                    var match = text.match(/Invoice #:\s*([A-Z0-9\-]+)/);
                    if (match && !invoiceNumber) {
                        invoiceNumber = match[1].trim();
                        return false; // break the loop
                    }
                });
        }

        console.log("Invoice number found:", invoiceNumber);

        if (invoiceNumber) {
            formData.append("invoice_number", invoiceNumber);
        } else {
            alert(
                "Could not find invoice number. Please try generating the invoice again.",
            );
            return;
        }

        // Show loading state
        var saveBtn = $(this);
        var originalText = saveBtn.html();
        saveBtn
            .html('<span class="dashicons dashicons-update"></span> Saving...')
            .prop("disabled", true);

        console.log("Sending AJAX request to save invoice");

        $.ajax({
            url: elitedevsInvoice.ajaxUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log("AJAX response:", response);

                if (response.success) {
                    // Show success message
                    alert(response.data.message);

                    // Optionally redirect to view invoice in admin
                    if (
                        confirm(
                            "Invoice saved! Would you like to view it in the admin panel?",
                        )
                    ) {
                        window.location.href = response.data.redirect_url;
                    } else {
                        // Disable save button to prevent duplicate saves
                        saveBtn
                            .html(
                                '<span class="dashicons dashicons-yes"></span> Saved!',
                            )
                            .prop("disabled", true)
                            .css("opacity", "0.6");
                    }
                } else {
                    console.error("Save failed:", response.data);
                    alert(
                        response.data.message ||
                            "Error saving invoice. Please try again.",
                    );
                    saveBtn.html(originalText).prop("disabled", false);
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX error:", status, error);
                console.error("Response:", xhr.responseText);
                alert(
                    "Error saving invoice. Please check the console for details.",
                );
                saveBtn.html(originalText).prop("disabled", false);
            },
        });
    });

    // Download PDF - Server-Side Generation
    $(document).on("click", "#download-pdf-btn", function (e) {
        e.preventDefault();

        // Get all form data
        var formData = new FormData(
            document.getElementById("elitedevs-invoice-form"),
        );
        formData.append("action", "download_invoice_pdf");
        formData.append("nonce", elitedevsInvoice.nonce);

        // Get invoice number from preview
        var invoiceNumber = $("#invoice-preview-content")
            .find(".invoice-details")
            .text();
        var invoiceMatch = invoiceNumber.match(/Invoice #:\s*([^\n]+)/);
        if (invoiceMatch) {
            formData.append("invoice_number", invoiceMatch[1].trim());
        }

        // Show loading state
        var downloadBtn = $(this);
        var originalText = downloadBtn.html();
        downloadBtn
            .html(
                '<span class="dashicons dashicons-update"></span> Generating PDF...',
            )
            .prop("disabled", true);

        // Create a temporary form to submit
        var tempForm = $("<form>", {
            method: "POST",
            action: elitedevsInvoice.ajaxUrl,
            target: "_blank",
        });

        // Add all form data as hidden inputs
        for (var pair of formData.entries()) {
            $("<input>")
                .attr({
                    type: "hidden",
                    name: pair[0],
                    value: pair[1],
                })
                .appendTo(tempForm);
        }

        // Append to body and submit
        tempForm.appendTo("body").submit().remove();

        // Reset button after a delay
        setTimeout(function () {
            downloadBtn.html(originalText).prop("disabled", false);
        }, 2000);
    });

    // Initial calculation
    calculateInvoiceTotals();
});
