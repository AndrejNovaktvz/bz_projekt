<?php include 'header.php'; ?>
<main class="form-container">
    <h1>Unos nove vijesti</h1>
    <form enctype="multipart/form-data" action="skripta.php" method="POST">
        <div class="form-item">
            <label for="title">Naslov vijesti</label>
            <input type="text" name="title" id="title" class="form-field-textual" required>
        </div>
        <div class="form-item">
            <label for="about">Kratki sadržaj vijesti</label>
            <textarea name="about" id="about" class="form-field-textual" required></textarea>
        </div>
        <div class="form-item">
            <label for="content">Sadržaj vijesti</label>
            <textarea name="content" id="content" class="form-field-textual" required></textarea>
        </div>
        <div class="form-item">
            <label for="pphoto">Slika</label>
            <input type="file" name="pphoto" id="pphoto" accept="image/jpeg,image/png,image/gif">
        </div>
        <div class="form-item">
            <label for="category">Kategorija vijesti</label>
            <select name="category" id="category" class="form-field-textual">
                <option value="sport">Berlin-Sport</option>
                <option value="kultura">Kultur und Show</option>
            </select>
        </div>
        <div class="form-item">
            <label><input type="checkbox" name="archive"> Spremiti u arhivu</label>
        </div>
        <button type="reset" class="secondary">Poništi</button>
        <button type="submit">Prihvati</button>
    </form>
</main>
<?php include 'footer.php'; ?>
