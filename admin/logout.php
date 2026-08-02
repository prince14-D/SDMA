<?php
require_once __DIR__ . '/../includes/storage.php';

sdma_logout_admin();
sdma_set_flash('success', 'You have been logged out.');

header('Location: login.php');
exit;
