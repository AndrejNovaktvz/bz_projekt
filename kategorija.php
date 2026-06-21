<?php
include 'connect.php';
include 'functions.php';
include 'header.php';
$category = $_GET['id'] ?? 'sport';
if ($category != 'sport' && $category != 'kultura') {
    $category = 'sport';
}
$sql = "SELECT id, naslov, sazetak, slika FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC";
$stmt = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, 's', $category);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$color = $category == 'sport' ? 'orange' : 'red';
?>
<section class="container home-container <?php echo $category == 'kultura' ? 'red-section' : ''; ?>">
    <h1 class="category-title <?php echo $color; ?>"><?php echo e(category_title($category)); ?> &gt;</h1>
    <div class="news-grid">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <article class="card">
                <a href="clanak.php?id=<?php echo (int)$row['id']; ?>"><img src="<?php echo e(slika_putanja($row['slika'])); ?>" alt="<?php echo e($row['naslov']); ?>"></a>
                <p class="tag"><?php echo e($row['sazetak']); ?></p>
                <h2><a href="clanak.php?id=<?php echo (int)$row['id']; ?>"><?php echo e($row['naslov']); ?></a></h2>
            </article>
        <?php } ?>
    </div>
</section>
<?php
mysqli_close($dbc);
include 'footer.php';
?>
