<?php
require_once __DIR__ . '/functions.php';
$lang = getLang();
$dir = $lang === 'ar' ? 'rtl' : 'ltr';
?>
<!doctype html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>School Library</title>
    <link rel="stylesheet" href="<?php echo url('css/style.css'); ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-top">
        <a class="logo" href="<?php echo url('index.php'); ?>">School Library</a>
        <div class="header-right">
            <nav class="main-nav">
                <a href="<?php echo url('index.php'); ?>"><?php echo t('Home','الرئيسية'); ?></a>
                <a href="<?php echo url('books.php'); ?>"><?php echo t('Books','الكتب'); ?></a>
                <a href="<?php echo url('about.php'); ?>"><?php echo t('About','من نحن'); ?></a>
                <a href="<?php echo url('contact.php'); ?>"><?php echo t('Contact','اتصل بنا'); ?></a>
            </nav>
            <div class="welcome-wrap">
                <div class="welcome-text">Welcome to the School Library</div>
            </div>
            <div class="controls">
                <div class="quick-links">
                    <a class="quick" href="<?php echo url('category.php?c=art'); ?>"><?php echo t('Cat One','Cat One'); ?></a>
                    <a class="quick" href="<?php echo url('category.php?c=phil'); ?>"><?php echo t('Cat Two','Cat Two'); ?></a>
                </div>
                <a class="lang-toggle" href="?lang=<?php echo $lang === 'ar' ? 'en' : 'ar'; ?>"><?php echo $lang === 'ar' ? 'English' : 'العربية'; ?></a>
            </div>
        </div>
    </div>
</header>
<main class="container">
