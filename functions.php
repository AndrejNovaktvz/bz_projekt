<?php
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function slika_putanja($slika) {
    if ($slika == '') {
        return 'img/sport1.jpg';
    }
    return 'img/' . $slika;
}

function category_title($category) {
    if ($category == 'sport') {
        return 'Berlin-Sport';
    }
    return 'Kultur und Show';
}
?>
