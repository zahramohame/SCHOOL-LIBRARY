<?php
require_once __DIR__ . '/inc/functions.php';
include __DIR__ . '/inc/header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$id || !isset($books[$id])){
    echo '<p>'. t('Book not found.','الكتاب غير موجود.') .'</p>';
    include __DIR__ . '/inc/footer.php';
    exit;
}
$b = $books[$id];
?>
<article class="book-detail">
    <img class="detail-img" src="<?php echo $b['img']; ?>" alt="<?php echo t($b['title_en'],$b['title_ar']); ?>">
    <div class="detail-text">
        <h2><?php echo t($b['title_en'],$b['title_ar']); ?></h2>
        <p class="author"><?php echo t('Author:','المؤلف:') . ' ' . t($b['author_en'],$b['author_ar']); ?></p>
        <div class="cats-detail">
            <strong><?php echo 'Cat One'; ?>:</strong> <?php echo t($b['cat1_en'],$b['cat1_ar']); ?> &nbsp; | &nbsp;
            <strong><?php echo 'Cat Two'; ?>:</strong> <?php echo t($b['cat2_en'],$b['cat2_ar']); ?>
        </div>
        <p class="desc"><?php echo t($b['desc_en'],$b['desc_ar']); ?></p>
        <h4><?php echo t('Key points','نقاط رئيسية'); ?></h4>
        <ul>
            <?php $points = getLang() === 'ar' ? $b['points_ar'] : $b['points_en']; foreach($points as $p): ?>
                <li><?php echo $p; ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="<?php echo url('index.php'); ?>" class="btn back"><?php echo t('Back to Home','العودة للرئيسية'); ?></a>
    </div>
</article>

<?php include __DIR__ . '/inc/footer.php'; ?>
