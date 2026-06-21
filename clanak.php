<?php
include 'connect.php';
include 'functions.php';
include 'header.php';
$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
}
$sql = "SELECT naslov, sazetak, tekst, slika FROM vijesti WHERE id=?";
$stmt = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
if ($row) {
?>
<article class="article-container">
    <h1><?php echo e($row['naslov']); ?></h1>
    <img class="hero" src="<?php echo e(slika_putanja($row['slika'])); ?>" alt="<?php echo e($row['naslov']); ?>">
    <div class="article-body">
        <p class="summary"><?php echo e($row['sazetak']); ?></p>
        <?php echo nl2br(e($row['tekst'])); ?>
    </div>
</article>
<?php } else { ?>
<div class="form-container"><p>Traženi članak ne postoji.</p></div>
<?php }
mysqli_close($dbc);
include 'footer.php';
?>
