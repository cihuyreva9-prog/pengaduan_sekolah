<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/dashboard_view.php';
require_role('petugas');
render_dashboard(null, 'Dashboard Petugas');
