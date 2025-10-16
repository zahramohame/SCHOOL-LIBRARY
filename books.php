<?php
require_once __DIR__ . '/inc/functions.php';
include __DIR__ . '/inc/header.php';
?>
<h2><?php echo t('All Books','كل الكتب'); ?></h2>
<div class="cards">
    <?php foreach($books as $id => $b): ?>
        <div class="book-card">
            <a href="<?php echo url('book.php?id=' . $id); ?>" class="card-link">
                <div class="img-wrap">
                    <img src="<?php echo $b['img']; ?>" alt="<?php echo t($b['title_en'],$b['title_ar']); ?>">
                </div>
                <h3><?php echo t($b['title_en'],$b['title_ar']); ?></h3>
                <p class="author"><?php echo t('By','بواسطة') . ' ' . t($b['author_en'],$b['author_ar']); ?></p>
            </a>
            <a class="btn" href="<?php echo url('book.php?id=' . $id); ?>"><?php echo t('Details','تفاصيل'); ?></a>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/inc/footer.php'; ?>
