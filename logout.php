<?php
require_once __DIR__ . '/includes/functions.php';
unset($_SESSION['visitor_id']);
set_flash('success', 'Visitor session cleared. You can check in with another profile.');
redirect('visitor/register.php');
