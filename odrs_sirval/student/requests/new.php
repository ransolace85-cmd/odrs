<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_once __DIR__ . '/../../../includes/functions.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$documentTypes = $pdo->query("SELECT * FROM document_types ORDER BY name ASC")->fetchAll();

// Flash errors and old input
$error   = $_SESSION['error']   ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);

$errors = [
    'document_type_id'   => $_SESSION['error_document_type_id']   ?? null,
    'quantity'           => $_SESSION['error_quantity']           ?? null,
    'purpose'            => $_SESSION['error_purpose']            ?? null,
    'delivery_method'    => $_SESSION['error_delivery_method']    ?? null,
    'delivery_details'   => $_SESSION['error_delivery_details']   ?? null,
];
$old = [
    'document_type_id'        => $_SESSION['old_document_type_id']        ?? '',
    'quantity'                => $_SESSION['old_quantity']                ?? 1,
    'purpose'                 => $_SESSION['old_purpose']                 ?? '',
    'delivery_method'         => $_SESSION['old_delivery_method']         ?? '',
    'courier'                 => $_SESSION['old_courier']                 ?? '',
    'delivery_address'        => $_SESSION['old_delivery_address']        ?? '',
    'delivery_contact_number' => $_SESSION['old_delivery_contact_number'] ?? '',
    'remarks'                 => $_SESSION['old_remarks']                 ?? '',
];
foreach (array_keys($errors) as $k) {
    unset($_SESSION['error_' . $k]);
}
foreach (array_keys($old) as $k) {
    unset($_SESSION['old_' . $k]);
}

$pageTitle = 'New Document Request';
require_once __DIR__ . '/../../../includes/header.php';
require_once __DIR__ . '/../../../includes/navigation.php';
?>

<div class="page page-sm stack">

    <div>
        <h1 class="page-title">New Document Request</h1>
        <p class="page-subtitle">Fill out the form below. All fields marked * are required.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card card-padded">
        <form method="POST" action="<?= BASE_URL ?>/actions/requests/store.php" class="form-stack" id="requestForm">

            <div class="form-group">
                <label class="form-label" for="document_type_id">Document Type <span style="color:var(--red-500)">*</span></label>
                <select name="document_type_id" id="document_type_id" class="select-input" required onchange="updateFee(this)">
                    <option value="">Select a document type</option>
                    <?php foreach ($documentTypes as $dt): ?>
                        <option value="<?= $dt['document_type_id'] ?>"
                            data-fee="<?= $dt['fee'] ?>"
                            <?= ($old['document_type_id'] == $dt['document_type_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dt['name']) ?> — &#8369;<?= number_format($dt['fee'], 2) ?>/copy
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($errors['document_type_id']): ?>
                    <p class="field-error"><?= htmlspecialchars($errors['document_type_id']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="quantity">Quantity <span style="color:var(--red-500)">*</span></label>
                    <input type="number" id="quantity" name="quantity" class="text-input"
                        value="<?= htmlspecialchars($old['quantity']) ?>"
                        min="1" max="20" required oninput="updateFee(document.getElementById('document_type_id'))">
                    <?php if ($errors['quantity']): ?>
                        <p class="field-error"><?= htmlspecialchars($errors['quantity']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Estimated Total</label>
                    <div id="feeDisplay" style="padding:0.5rem 0.75rem;font-weight:600;color:var(--maroon-700);font-size:1rem;">
                        &#8369;0.00
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="purpose">Purpose <span style="color:var(--red-500)">*</span></label>
                <input type="text" id="purpose" name="purpose" class="text-input"
                    value="<?= htmlspecialchars($old['purpose']) ?>"
                    placeholder="e.g. Employment, Graduate School Application, Scholarship" required>
                <?php if ($errors['purpose']): ?>
                    <p class="field-error"><?= htmlspecialchars($errors['purpose']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Delivery Method <span style="color:var(--red-500)">*</span></label>
                <div style="display:flex;gap:1.5rem;margin-top:0.25rem;">
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="radio" name="delivery_method" value="pickup"
                            <?= ($old['delivery_method'] === 'pickup' || $old['delivery_method'] === '') ? 'checked' : '' ?>
                            onchange="toggleDelivery(this.value)">
                        Pick-Up
                    </label>
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="radio" name="delivery_method" value="delivery"
                            <?= ($old['delivery_method'] === 'delivery') ? 'checked' : '' ?>
                            onchange="toggleDelivery(this.value)">
                        Delivery
                    </label>
                </div>
                <?php if ($errors['delivery_method']): ?>
                    <p class="field-error"><?= htmlspecialchars($errors['delivery_method']) ?></p>
                <?php endif; ?>
            </div>

            <div id="deliveryFields" class="form-stack" style="<?= ($old['delivery_method'] !== 'delivery') ? 'display:none;' : '' ?>">
                <div class="form-group">
                    <label class="form-label" for="courier">Courier</label>
                    <input type="text" id="courier" name="courier" class="text-input"
                        value="<?= htmlspecialchars($old['courier']) ?>"
                        placeholder="e.g. J&T Express, LBC, Grab">
                </div>
                <div class="form-group">
                    <label class="form-label" for="delivery_address">Delivery Address</label>
                    <textarea id="delivery_address" name="delivery_address" rows="2" class="textarea-input"
                        placeholder="Complete delivery address"><?= htmlspecialchars($old['delivery_address']) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="delivery_contact_number">Delivery Contact Number</label>
                    <input type="tel" id="delivery_contact_number" name="delivery_contact_number" class="text-input"
                        value="<?= htmlspecialchars($old['delivery_contact_number']) ?>"
                        placeholder="09XXXXXXXXX">
                </div>
                <?php if ($errors['delivery_details']): ?>
                    <p class="field-error"><?= htmlspecialchars($errors['delivery_details']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="remarks">Additional Remarks <span style="color:var(--stone-400);font-weight:400">(optional)</span></label>
                <textarea id="remarks" name="remarks" rows="3" class="textarea-input"
                    placeholder="Any special instructions or notes"><?= htmlspecialchars($old['remarks']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Submit Request</button>
                <a href="<?= BASE_URL ?>/student/instructions.php" class="text-link">Back</a>
            </div>

        </form>
    </div>

</div>

<script>
function updateFee(select) {
    var fee = parseFloat(select.options[select.selectedIndex]?.dataset.fee || 0);
    var qty = parseInt(document.getElementById('quantity').value) || 0;
    document.getElementById('feeDisplay').textContent = '\u20b1' + (fee * qty).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function toggleDelivery(value) {
    document.getElementById('deliveryFields').style.display = (value === 'delivery') ? '' : 'none';
}

// Initialize on load
window.addEventListener('DOMContentLoaded', function() {
    updateFee(document.getElementById('document_type_id'));
    var checked = document.querySelector('input[name="delivery_method"]:checked');
    if (checked) toggleDelivery(checked.value);
});
</script>

<?php require_once __DIR__ . '/../../../includes/footer.php'; ?>
