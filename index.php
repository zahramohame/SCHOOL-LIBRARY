<?php
require_once __DIR__ . '/inc/functions.php';
include __DIR__ . '/inc/header.php';
?>
<section class="cards">
    <?php foreach($books as $id => $b): ?>
        <div class="book-card">
            <a href="<?php echo url('book.php?id=' . $id); ?>" class="card-link">
                <div class="img-wrap">
                    <img src="<?php echo $b['img']; ?>" alt="<?php echo t($b['title_en'],$b['title_ar']); ?>">
                </div>
                <h3><?php echo t($b['title_en'],$b['title_ar']); ?></h3>
                <p class="author"><?php echo t('By','بواسطة') . ' ' . t($b['author_en'],$b['author_ar']); ?></p>
                <div class="cats">
                    <span class="cat"><?php echo 'Cat One'; ?> • <?php echo t($b['cat1_en'],$b['cat1_ar']); ?></span>
                    <span class="cat small"><?php echo 'Cat Two'; ?> • <?php echo t($b['cat2_en'],$b['cat2_ar']); ?></span>
                </div>
                <p class="short"><?php echo t($b['desc_en'],$b['desc_ar']); ?></p>
            </a>
            <a class="btn" href="<?php echo url('book.php?id=' . $id); ?>"><?php echo t('Read More','اقرأ المزيد'); ?></a>
        </div>
    <?php endforeach; ?>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
