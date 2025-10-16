<?php
require_once __DIR__ . '/inc/functions.php';
include __DIR__ . '/inc/header.php';
$c = isset($_GET['c']) ? $_GET['c'] : '';
echo '<h2>' . t('Category','الفئة') . ' - ' . htmlspecialchars($c) . '</h2>';
include __DIR__ . '/inc/footer.php';
