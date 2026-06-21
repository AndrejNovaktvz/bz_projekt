<?php
include 'connect.php';
include 'functions.php';
$msg = '';
$registriranKorisnik = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ime = $_POST['ime'] ?? '';
    $prezime = $_POST['prezime'] ?? '';
    $username = $_POST['username'] ?? '';
    $lozinka = $_POST['pass'] ?? '';
    $lozinka2 = $_POST['pass2'] ?? '';
    $razina = 0;

    if ($lozinka != $lozinka2) {
        $msg = 'Lozinke nisu jednake.';
    } else {
        $sql = "SELECT korisnicko_ime FROM korisnik WHERE korisnicko_ime=?";
        $stmt = mysqli_stmt_init($dbc);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $msg = 'Korisničko ime već postoji.';
        } else {
            $hashed_password = password_hash($lozinka, PASSWORD_BCRYPT);
            $sql = "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_stmt_init($dbc);
            mysqli_stmt_prepare($stmt, $sql);
            mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hashed_password, $razina);
            mysqli_stmt_execute($stmt);
            $registriranKorisnik = true;
        }
    }
}
include 'header.php';
?>
<main class="form-container">
    <h1>Registracija korisnika</h1>
    <?php if ($registriranKorisnik) { ?>
        <p class="message">Korisnik je uspješno registriran. Sada se možete prijaviti.</p>
        <p><a class="button" href="administrator.php">Prijava</a></p>
    <?php } else { ?>
        <?php if ($msg != '') { ?><p class="message"><?php echo e($msg); ?></p><?php } ?>
        <form action="" method="POST">
            <div class="form-item"><label for="ime">Ime</label><input type="text" name="ime" id="ime" required></div>
            <div class="form-item"><label for="prezime">Prezime</label><input type="text" name="prezime" id="prezime" required></div>
            <div class="form-item"><label for="username">Korisničko ime</label><input type="text" name="username" id="username" required></div>
            <div class="form-item"><label for="pass">Lozinka</label><input type="password" name="pass" id="pass" required></div>
            <div class="form-item"><label for="pass2">Ponovi lozinku</label><input type="password" name="pass2" id="pass2" required></div>
            <button type="submit">Registriraj se</button>
        </form>
    <?php } ?>
</main>
<?php
mysqli_close($dbc);
include 'footer.php';
?>
