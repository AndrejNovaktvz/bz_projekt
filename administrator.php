<?php
session_start();
include 'connect.php';
include 'functions.php';
$poruka = '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: administrator.php');
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $sql = "SELECT id, ime, korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime=?";
    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $korisnik = mysqli_fetch_assoc($result);
    if ($korisnik && password_verify($pass, $korisnik['lozinka'])) {
        $_SESSION['username'] = $korisnik['korisnicko_ime'];
        $_SESSION['ime'] = $korisnik['ime'];
        $_SESSION['level'] = (int)$korisnik['razina'];
    } else {
        $poruka = 'Neispravno korisničko ime i/ili lozinka. Morate se prvo registrirati.';
    }
}

if (isset($_POST['delete']) && isset($_SESSION['level']) && $_SESSION['level'] == 1) {
    $id = (int)$_POST['id'];
    $sql = "DELETE FROM vijesti WHERE id=?";
    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $poruka = 'Vijest je obrisana.';
}

if (isset($_POST['update']) && isset($_SESSION['level']) && $_SESSION['level'] == 1) {
    $id = (int)$_POST['id'];
    $title = $_POST['title'] ?? '';
    $about = $_POST['about'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? 'sport';
    $archive = isset($_POST['archive']) ? 1 : 0;
    $sql = "UPDATE vijesti SET naslov=?, sazetak=?, tekst=?, kategorija=?, arhiva=? WHERE id=?";
    $stmt = mysqli_stmt_init($dbc);
    mysqli_stmt_prepare($stmt, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssii', $title, $about, $content, $category, $archive, $id);
    mysqli_stmt_execute($stmt);
    $poruka = 'Vijest je ažurirana.';
}

include 'header.php';

if (!isset($_SESSION['username'])) {
?>
<main class="login-box">
    <h1>Administracija</h1>
    <?php if ($poruka != '') { ?>
        <p class="message"><?php echo e($poruka); ?> <a href="registracija.php">Registracija</a></p>
    <?php } ?>
    <form action="" method="POST">
        <div class="form-item"><label for="username">Korisničko ime</label><input type="text" name="username" id="username" required></div>
        <div class="form-item"><label for="pass">Lozinka</label><input type="password" name="pass" id="pass" required></div>
        <button type="submit" name="login">Prijava</button>
    </form>
    <p>Nemate račun? <a href="registracija.php">Registrirajte se</a></p>
</main>
<?php
} else if ($_SESSION['level'] != 1) {
?>
<main class="form-container">
    <p class="message"><?php echo e($_SESSION['ime']); ?>, nemate dovoljna prava za pristup ovoj stranici.</p>
    <p><a class="button" href="administrator.php?logout=1">Odjava</a></p>
</main>
<?php
} else {
    $edit_id = 0;
    if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
        $edit_id = (int)$_GET['edit'];
    }
    if ($edit_id > 0) {
        $sql = "SELECT * FROM vijesti WHERE id=?";
        $stmt = mysqli_stmt_init($dbc);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, 'i', $edit_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
?>
<main class="form-container">
    <h1>Uredi vijest</h1>
    <?php if ($poruka != '') { ?><p class="message"><?php echo e($poruka); ?></p><?php } ?>
    <?php if ($row) { ?>
    <form action="administrator.php" method="POST">
        <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
        <div class="form-item"><label>Naslov</label><input type="text" name="title" value="<?php echo e($row['naslov']); ?>"></div>
        <div class="form-item"><label>Sažetak</label><textarea name="about"><?php echo e($row['sazetak']); ?></textarea></div>
        <div class="form-item"><label>Tekst</label><textarea name="content"><?php echo e($row['tekst']); ?></textarea></div>
        <div class="form-item"><label>Kategorija</label><select name="category"><option value="sport" <?php if($row['kategorija']=='sport') echo 'selected'; ?>>Berlin-Sport</option><option value="kultura" <?php if($row['kategorija']=='kultura') echo 'selected'; ?>>Kultur und Show</option></select></div>
        <div class="form-item"><label><input type="checkbox" name="archive" <?php if($row['arhiva']==1) echo 'checked'; ?>> Arhiva</label></div>
        <button type="submit" name="update">Spremi promjene</button>
        <a class="button secondary" href="administrator.php">Natrag</a>
    </form>
    <?php } ?>
</main>
<?php
    } else {
        $sql = "SELECT * FROM vijesti ORDER BY id DESC";
        $result = mysqli_query($dbc, $sql);
?>
<main class="admin-container">
    <h1>Administracija vijesti</h1>
    <p>Prijavljeni ste kao <?php echo e($_SESSION['username']); ?>. <a href="unos.php">Unos nove vijesti</a> | <a href="administrator.php?logout=1">Odjava</a></p>
    <?php if ($poruka != '') { ?><p class="message"><?php echo e($poruka); ?></p><?php } ?>
    <div class="admin-list">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="admin-item">
            <img src="<?php echo e(slika_putanja($row['slika'])); ?>" alt="">
            <div>
                <strong><?php echo e($row['naslov']); ?></strong><br>
                <?php echo e(category_title($row['kategorija'])); ?> | Arhiva: <?php echo (int)$row['arhiva']; ?>
            </div>
            <div class="admin-actions">
                <a class="button secondary" href="administrator.php?edit=<?php echo (int)$row['id']; ?>">Uredi</a>
                <form action="administrator.php" method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                    <button type="submit" name="delete">Obriši</button>
                </form>
            </div>
        </div>
    <?php } ?>
    </div>
</main>
<?php
    }
}
mysqli_close($dbc);
include 'footer.php';
?>
