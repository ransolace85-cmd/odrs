<?php

function formatStatus($status) {
    return ucwords(str_replace('_', ' ', $status));
}

function statusBadgeClass($status) {
    $map = [
        'pending_approval'      => 'badge-pending_approval',
        'approved'               => 'badge-approved',
        'payment_verification'  => 'badge-payment_verification',
        'processing'             => 'badge-processing',
        'ready_for_release'      => 'badge-ready_for_release',
        'out_for_delivery'       => 'badge-out_for_delivery',
        'completed'              => 'badge-completed',
        'rejected'               => 'badge-rejected',
    ];
    return $map[$status] ?? 'badge-default';
}
