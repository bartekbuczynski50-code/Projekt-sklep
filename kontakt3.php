<?php
include 'db.php';
$sent = false;
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_contact'])){
    $email = htmlspecialchars($_POST['c_email']);
    $tresc = htmlspecialchars($_POST['c_text']);
    
    $log = "Data: ".date('Y-m-d H:i:s')." | Od: $email | Wiadomość: $tresc\n" . str_repeat("-", 40) . "\n";
    file_put_contents('kontakt.txt', $log, FILE_APPEND);
    $sent = true;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kontakt - GameStore</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">🎮 GameStore</div>
    <nav>
        <a href="index.php">Strona główna</a>
        <a href="produkty.php">Produkty</a>
        <a href="kontakt.php" class="active">Kontakt</a>
    </nav>
</header>
<div class="main-container" style="max-width: 600px;">
    <?php if($sent): ?>
        <div class="alert">Wiadomość została wysłana i zapisana do rejestru tekstowego.</div>
    <?php endif; ?>
    <div class="filter-sidebar">
        <h3>✉ Wyślij wiadomość do GameStore</h3>
        <br>
        <form action="kontakt.php" method="POST">
            <div class="form-group">
                <label>Twój adres E-mail</label>
                <input type="email" name="c_email" required>
            </div>
            <div class="form-group">
                <label>Treść wiadomości</label>
                <input type="text" name="c_text" style="height: 120px;" required>
            </div>
            <button type="submit" name="send_contact" class="btn-blue-submit">Wyślij formularz</button>
        </form>
    </div>
</div>
</body>
</html>