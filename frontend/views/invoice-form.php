<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="elitedevs-invoice-wrapper">
    <div class="elitedevs-invoice-container">
        <div class="elitedevs-invoice-header">
            <h2>
                <?php _e('Create New Invoice', 'elitedevs-invoice-generator'); ?>
            </h2>
            <p class="subtitle">
                <?php _e('Fill in the details below to generate your invoice', 'elitedevs-invoice-generator'); ?>
            </p>
        </div>

        <form id="elitedevs-invoice-form" class="elitedevs-invoice-form">
            <!-- Client Information Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <span class="icon">👤</span>
                    <?php _e('Client Information', 'elitedevs-invoice-generator'); ?>
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="client_name">
                            <?php _e('Client Name', 'elitedevs-invoice-generator'); ?>
                            <span class="required">*</span>
                        </label>
                        <input type="text" id="client_name" name="client_name" required
                            placeholder="<?php esc_attr_e('Enter client name', 'elitedevs-invoice-generator'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="client_email">
                            <?php _e('Email Address', 'elitedevs-invoice-generator'); ?>
                            <span class="required">*</span>
                        </label>
                        <input type="email" id="client_email" name="client_email" required
                            placeholder="<?php esc_attr_e('client@example.com', 'elitedevs-invoice-generator'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="client_phone">
                            <?php _e('Phone Number', 'elitedevs-invoice-generator'); ?>
                        </label>
                        <input type="tel" id="client_phone" name="client_phone_display" class="elitedevs-phone-input"
                            placeholder="">
                        <input type="hidden" id="client_phone_full" name="client_phone">
                    </div>

                    <div class="form-group full-width">
                        <label for="client_address">
                            <?php _e('Client Address', 'elitedevs-invoice-generator'); ?>
                        </label>
                        <textarea id="client_address" name="client_address" rows="3"
                            placeholder="<?php esc_attr_e('Enter full address', 'elitedevs-invoice-generator'); ?>"></textarea>
                    </div>
                </div>
            </div>

            <!-- Invoice Details Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <span class="icon">📅</span>
                    <?php _e('Invoice Details', 'elitedevs-invoice-generator'); ?>
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="invoice_date">
                            <?php _e('Invoice Date', 'elitedevs-invoice-generator'); ?>
                            <span class="required">*</span>
                        </label>
                        <input type="date" id="invoice_date" name="invoice_date" required
                            value="<?php echo current_time('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="due_date">
                            <?php _e('Due Date', 'elitedevs-invoice-generator'); ?>
                        </label>
                        <input type="date" id="due_date" name="due_date">
                    </div>
                </div>
            </div>

            <!-- Items/Products Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <span class="icon">📦</span>
                    <?php _e('Products / Services', 'elitedevs-invoice-generator'); ?>
                </h3>

                <div id="invoice-items-container">
                    <!-- Item rows will be added here -->
                    <div class="invoice-item" data-item-index="0">
                        <div class="item-header">
                            <span class="item-number">
                                <?php _e('Item #1', 'elitedevs-invoice-generator'); ?>
                            </span>
                            <button type="button" class="remove-item-btn" style="display: none;">
                                <span class="dashicons dashicons-trash"></span>
                            </button>
                        </div>
                        <div class="item-grid">
                            <div class="form-group item-description">
                                <label>
                                    <?php _e('Description', 'elitedevs-invoice-generator'); ?>
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="items[0][description]" required
                                    placeholder="<?php esc_attr_e('Product or service description', 'elitedevs-invoice-generator'); ?>">
                            </div>
                            <div class="form-group item-quantity">
                                <label>
                                    <?php _e('Quantity', 'elitedevs-invoice-generator'); ?>
                                    <span class="required">*</span>
                                </label>
                                <input type="number" name="items[0][quantity]" required min="1" step="1" value="1"
                                    class="item-quantity-input">
                            </div>
                            <div class="form-group item-price">
                                <label>
                                    <?php _e('Price', 'elitedevs-invoice-generator'); ?>
                                    <span class="required">*</span>
                                </label>
                                <input type="number" name="items[0][price]" required min="0" step="0.01" value="0"
                                    class="item-price-input">
                            </div>
                            <div class="form-group item-total">
                                <label>
                                    <?php _e('Total', 'elitedevs-invoice-generator'); ?>
                                </label>
                                <div class="item-total-display">
                                    <?php echo esc_html(get_option('elitedevs_invoice_currency_symbol', '$')); ?>0.00
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-item-btn" class="add-item-btn">
                    <span class="dashicons dashicons-plus-alt"></span>
                    <?php _e('Add Another Item', 'elitedevs-invoice-generator'); ?>
                </button>
            </div>

            <!-- Summary Section -->
            <div class="form-section">
                <div class="invoice-summary">
                    <div class="summary-row">
                        <span class="summary-label">
                            <?php _e('Subtotal:', 'elitedevs-invoice-generator'); ?>
                        </span>
                        <span class="summary-value" id="invoice-subtotal">
                            <?php echo esc_html(get_option('elitedevs_invoice_currency_symbol', '$')); ?>0.00
                        </span>
                    </div>
                    <?php if (get_option('elitedevs_invoice_tax_enabled', 'no') === 'yes'): ?>
                        <div class="summary-row">
                            <span class="summary-label">
                                <?php echo esc_html(get_option('elitedevs_invoice_tax_label', 'Tax')); ?>
                                (
                                <?php echo esc_html(get_option('elitedevs_invoice_tax_rate', '0')); ?>%):
                            </span>
                            <span class="summary-value" id="invoice-tax">
                                <?php echo esc_html(get_option('elitedevs_invoice_currency_symbol', '$')); ?>0.00
                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="summary-row total-row">
                        <span class="summary-label">
                            <?php _e('Total:', 'elitedevs-invoice-generator'); ?>
                        </span>
                        <span class="summary-value" id="invoice-total">
                            <?php echo esc_html(get_option('elitedevs_invoice_currency_symbol', '$')); ?>0.00
                        </span>
                    </div>
                </div>
            </div>

            <!-- Additional Notes Section -->
            <div class="form-section">
                <h3 class="section-title">
                    <span class="icon">📝</span>
                    <?php _e('Additional Notes', 'elitedevs-invoice-generator'); ?>
                </h3>
                <div class="form-group">
                    <label for="notes">
                        <?php _e('Notes (Optional)', 'elitedevs-invoice-generator'); ?>
                    </label>
                    <textarea id="notes" name="notes" rows="4"
                        placeholder="<?php esc_attr_e('Any additional information or terms...', 'elitedevs-invoice-generator'); ?>"></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="form-actions">
                <button type="submit" class="generate-invoice-btn">
                    <span class="btn-icon">✨</span>
                    <?php _e('Generate Invoice', 'elitedevs-invoice-generator'); ?>
                </button>
            </div>
        </form>

        <!-- Invoice Preview Container -->
        <div id="invoice-preview-container" style="display: none;">
            <div class="preview-header">
                <h3>
                    <?php _e('Invoice Preview', 'elitedevs-invoice-generator'); ?>
                </h3>
                <div class="preview-actions">
                    <button type="button" id="edit-invoice-btn" class="secondary-btn">
                        <?php _e('Edit Invoice', 'elitedevs-invoice-generator'); ?>
                    </button>
                    <button type="button" id="save-invoice-btn" class="primary-btn save-btn">
                        <span class="dashicons dashicons-yes"></span>
                        <?php _e('Save Invoice', 'elitedevs-invoice-generator'); ?>
                    </button>
                    <button type="button" id="download-pdf-btn" class="primary-btn">
                        <span class="dashicons dashicons-download"></span>
                        <?php _e('Download PDF', 'elitedevs-invoice-generator'); ?>
                    </button>
                </div>
            </div>
            <div id="invoice-preview-content"></div>
        </div>
    </div>
</div>