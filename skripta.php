<?php
include 'connect.php';
include 'functions.php';

$title = $_POST['title'] ?? '';
$about = $_POST['about'] ?? '';
$content = $_POST['content'] ?? '';
$category = $_POST['category'] ?? 'sport';
$archive = isset($_POST['archive']) ? 1 : 0;
$date = date('d.m.Y.');
$picture = '';

if (isset($_FILES['pphoto']) && $_FILES['pphoto']['name'] != '') {
    $originalName = basename($_FILES['pphoto']['name']);
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = array('jpg', 'jpeg', 'png', 'gif');
    if (in_array($extension, $allowed)) {
        $picture = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
        $target = 'img/' . $picture;
        move_uploaded_file($_FILES['pphoto']['tmp_name'], $target);
    }
}

if ($picture == '') {
    if ($category == 'kultura') {
        $picture = 'kultura1.jpg';
    } else {
        $picture = 'sport2.jpg';
    }
}

$sql = "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_stmt_init($dbc);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, 'ssssssi', $date, $title, $about, $content, $picture, $category, $archive);
mysqli_stmt_execute($stmt);
$novi_id = mysqli_insert_id($dbc);
mysqli_close($dbc);

include 'header.php';
?>
<article class="article-container">
    <h1><?php echo e($title); ?></h1>
    <img class="hero" src="<?php echo e(slika_putanja($picture)); ?>" alt="<?php echo e($title); ?>">
    <div class="article-body">
        <p class="summary"><?php echo e($about); ?></p>
        <?php echo nl2br(e($content)); ?>
        <p><a class="button" href="clanak.php?id=<?php echo (int)$novi_id; ?>">Otvori spremljeni članak</a></p>
    </div>
</article>
<?php include 'footer.php'; ?>
