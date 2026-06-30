<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$pageTitle = 'How to Request Documents';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navigation.php';

// Fetch available document types and fees
$documentTypes = $pdo->query("SELECT * FROM document_types ORDER BY name ASC")->fetchAll();
?>

<div class="page page-sm stack">

    <div>
        <h1 class="page-title">How to Request Documents</h1>
        <p class="page-subtitle">Please read the instructions before submitting your request.</p>
    </div>

    <div class="card card-padded">
        <h2 class="card-title">Step-by-Step Process</h2>
        <ol style="margin:0;padding-left:1.25rem;line-height:2;font-size:0.9375rem;color:var(--stone-700);">
            <li>Fill out the document request form with the required details.</li>
            <li>Your request will be reviewed by the admin for approval.</li>
            <li>Once approved, you will need to pay the corresponding fee.</li>
            <li>Upload your proof of payment (GCash, bank transfer, or over-the-counter).</li>
            <li>The admin will verify your payment and begin processing your document.</li>
            <li>You will be notified once your document is ready for pick-up or delivery.</li>
        </ol>
    </div>

    <?php if (!empty($documentTypes)): ?>
    <div class="card">
        <div class="card-header">
            <h2 class="card-header-title">Available Documents &amp; Fees</h2>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Document</th>
                        <th>Description</th>
                        <th>Fee per Copy</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($documentTypes as $dt): ?>
                        <tr>
                            <td class="cell-primary"><?= htmlspecialchars($dt['name']) ?></td>
                            <td class="cell-muted"><?= $dt['description'] ? htmlspecialchars($dt['description']) : '<span class="cell-faint">—</span>' ?></td>
                            <td class="cell-secondary">&#8369;<?= number_format($dt['fee'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="card card-padded" style="background:var(--maroon-50);border-color:var(--maroon-200);">
        <p style="margin:0;font-size:0.9375rem;color:var(--maroon-700);">
            <strong>Note:</strong> Processing time is typically 3–5 business days after payment is verified.
            Make sure your contact details are up to date in your profile.
        </p>
    </div>

    <div class="form-actions">
        <a href="<?= BASE_URL ?>/student/requests/new.php" class="btn btn-primary">
            Proceed to Request Form
        </a>
        <a href="<?= BASE_URL ?>/student/dashboard.php" class="text-link">
            Back to Dashboard
        </a>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
