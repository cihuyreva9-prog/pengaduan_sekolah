<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/complaint_detail_view.php';
require_role('pelapor');
$complaint = complaint_by_id((int) ($_GET['id'] ?? 0));
if (!$complaint || !can_view_complaint($complaint)) {
    http_response_code(404);
    flash('error', 'Pengaduan tidak ditemukan.');
    redirect('pelapor/complaints/index.php');
}
render_complaint_detail($complaint);
