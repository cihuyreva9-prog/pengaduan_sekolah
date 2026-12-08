<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/dashboard_view.php';
require_role('pelapor');
render_dashboard((int) current_user()['id'], 'Dashboard Pelapor');
