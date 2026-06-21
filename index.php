<?php
include 'connect.php';
include 'functions.php';
include 'header.php';

function prikazi_kategoriju($dbc, $category, $className) {
    $sql = "SELECT id, naslov, sazetak, slika FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC LIMIT 3";
    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 's', $category);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $color = $category == 'sport' ? 'orange' : 'red';
    echo '<section class="container home-container '.$className.'">';
    echo '<h1 class="category-title '.$color.'">'.category_title($category).' &gt;</h1>';
    echo '<div class="news-grid">';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<article class="card">';
        echo '<a href="clanak.php?id='.(int)$row['id'].'"><img src="'.e(slika_putanja($row['slika'])).'" alt="'.e($row['naslov']).'"></a>';
        echo '<p class="tag">'.e($row['sazetak']).'</p>';
        echo '<h2><a href="clanak.php?id='.(int)$row['id'].'">'.e($row['naslov']).'</a></h2>';
        echo '</article>';
    }
    echo '</div></section>';
}

prikazi_kategoriju($dbc, 'sport', 'sport-section');
prikazi_kategoriju($dbc, 'kultura', 'red-section');
mysqli_close($dbc);
include 'footer.php';
?>
