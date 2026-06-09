<?php
include 'db.php';

if (empty($_SESSION['koszyk'])) {
    header("Location: index.php");
    exit;
}

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $imie = htmlspecialchars($_POST['imie']);
    $email = htmlspecialchars($_POST['email']);
    $adres = htmlspecialchars($_POST['adres']);
    
    $nowe_zamowienie = [
        'id_zamowienia' => uniqid('ORDER_'),
        'data' => date('Y-m-d H:i:s'),
        'klient' => ['imie' => $imie, 'email' => $email, 'adres' => $adres],
        'produkty' => [],
        'podsumowanie_cena' => $_POST['total_val'] . " PLN"
    ];

    $ids = implode(',', array_keys($_SESSION['koszyk']));
    $res = $conn->query("SELECT id, tytul, cena, platforma FROM produkty WHERE id IN ($ids)");
    while($row = $res->fetch_assoc()){
        $nowe_zamowienie['produkty'][] = [
            'tytul' => $row['tytul'],
            'platforma' => $row['platforma'],
            'cena_jednostkowa' => $row['cena'],
            'ilosc' => $_SESSION['koszyk'][$row['id']]
        ];
    }

    $file = 'zamowienia.json';
    $current_data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    if(!is_array($current_data)) $current_data = [];
    
    $current_data[] = $nowe_zamowienie;
    file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    unset($_SESSION['koszyk']);
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kasa - Podsumowanie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="logo">🎮 GameStore</div>
    <nav><a href="index.php">Strona Główna</a></nav>
</header>
<div class="main-container" style="max-width: 600px;">
    <?php if($success): ?>
        <div class="alert">Dziękujemy! Zamówienie zapisano do bazy systemowej zamowienia.json.</div>
        <a href="index.php" class="btn-blue" style="display:block; text-align:center;">Wróć do sklepu</a>
    <?php else: ?>
        <div class="filter-sidebar">
            <h3>📋 Formularz realizacji zamówienia</h3>
            <br>
            <form action="zamowienie.php" method="POST">
                <?php
                $total = 0;
                $ids = implode(',', array_keys($_SESSION['koszyk']));
                $cart_res = $conn->query("SELECT id, cena FROM produkty WHERE id IN ($ids)");
                while($r = $cart_res->fetch_assoc()) $total += $r['cena'] * $_SESSION['koszyk'][$r['id']];
                ?>
                <input type="hidden" name="total_val" value="<?php echo $total; ?>">
                
                <div class="form-group">
                    <label>Imię i nazwisko</label>
                    <input type="text" name="imie" required placeholder="np. Jan Kowalski">
                </div>
                <div class="form-group">
                    <label>Adres e-mail</label>
                    <input type="email" name="email" required placeholder="np. jan.kowalski@gmail.com">
                </div>
                <div class="form-group">
                    <label>Adres dostawy</label>
                    <input type="text" name="adres" required placeholder="Ulica, kod pocztowy, miasto">
                </div>
                <button type="submit" name="submit_order" class="btn-blue-submit">Złóż zamówienie na kwotę: <?php echo number_format($total, 2, ',', ' '); ?> zł</button>
            </form>
        </div>
    <?php endif; ?>
</div>
</body>
</html>