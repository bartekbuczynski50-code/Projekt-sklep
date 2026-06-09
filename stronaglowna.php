<?php
include 'db.php';

// --- LOGIKA KOSZYKA Z TWOJEGO KODU ---
if (isset($_GET['action'])) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($_GET['action'] == 'increase' && $id > 0) { $_SESSION['koszyk'][$id]++; }
    if ($_GET['action'] == 'decrease' && $id > 0) {
        if ($_SESSION['koszyk'][$id] > 1) { $_SESSION['koszyk'][$id]--; } else { unset($_SESSION['koszyk'][$id]); }
    }
    if ($_GET['action'] == 'delete' && $id > 0) { unset($_SESSION['koszyk'][$id]); }
    header("Location: index.php");
    exit;
}

// Liczenie danych koszyka
$cart_qty = 0; $cart_total = 0;
if (!empty($_SESSION['koszyk'])) {
    $ids = implode(',', array_keys($_SESSION['koszyk']));
    $res = $conn->query("SELECT id, cena FROM produkty WHERE id IN ($ids)");
    while ($row = $res->fetch_assoc()) {
        $qty = $_SESSION['koszyk'][$row['id']];
        $cart_qty += $qty;
        $cart_total += $row['cena'] * $qty;
    }
}

// Obsługa zapisu do newslettera
$news_msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['news_email'])) {
    $email = $conn->real_escape_string($_POST['news_email']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($conn->query("INSERT INTO newsletter (email) VALUES ('$email')")) {
            $news_msg = "Zapisano pomyślnie do newslettera!";
        } else {
            $news_msg = "Ten e-mail jest już zapisany.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>GameStore - Strona Główna</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">🎮 GameStore</div>
    <nav>
        <a href="index.php" class="active">Strona główna</a>
        <a href="produkty.php">Produkty</a>
        <a href="index.php#koszyk">Koszyk</a>
        <a href="kontakt.php">Kontakt</a>
    </nav>
    <div class="header-cart-btn">🛒 Koszyk: <?php echo $cart_qty; ?> | <?php echo number_format($cart_total, 2, ',', ' '); ?> zł</div>
</header>

<div class="hero-banner" style="background: url('banner-main-page.png') center/cover no-repeat;">
    <h2>Sklep z grami</h2>
    <p>Najnowsze gry, promocje i bestsellery</p>
</div>

<div class="main-container">
    <?php if($news_msg != "") echo "<div class='alert'>$news_msg</div>"; ?>

    <div id="koszyk" class="cart-section">
        <h3>🛒 Twój Koszyk</h3>
        <br>
        <?php if (empty($_SESSION['koszyk'])): ?>
            <p style="color: #8fa0b5;">Twój koszyk jest aktualnie pusty. Dodaj produkty w zakładce <a href="produkty.php" style="color:#3399FD; text-decoration:underline;">Produkty</a>.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Produkt</th>
                        <th style="text-align:center;">Ilość</th>
                        <th>Cena jednostkowa</th>
                        <th>Suma</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ids = implode(',', array_keys($_SESSION['koszyk']));
                    $cart_res = $conn->query("SELECT * FROM produkty WHERE id IN ($ids)");
                    while ($row = $cart_res->fetch_assoc()) {
                        $id = $row['id'];
                        $qty = $_SESSION['koszyk'][$id];
                        $sum = $row['cena'] * $qty;
                        echo '<tr>';
                        echo '<td><b>' . htmlspecialchars($row['tytul']) . '</b> <span style="font-size:0.85rem; color:#8fa0b5;">(' . $row['platforma'] . ')</span></td>';
                        echo '<td style="text-align:center;">';
                        echo '<a href="index.php?action=decrease&id='.$id.'" class="qty-btn">-</a>';
                        echo '<span style="margin:0 15px; font-weight:bold;">'.$qty.'</span>';
                        echo '<a href="index.php?action=increase&id='.$id.'" class="qty-btn">+</a>';
                        echo '</td>';
                        echo '<td>' . number_format($row['cena'], 2, ',', ' ') . ' zł</td>';
                        echo '<td>' . number_format($sum, 2, ',', ' ') . ' zł</td>';
                        echo '<td><a href="index.php?action=delete&id='.$id.'" class="btn-delete">🗑 Usuń</a></td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
            <div class="cart-summary">Razem: <span><?php echo number_format($cart_total, 2, ',', ' '); ?> zł</span></div>
            <div style="text-align: right; margin-top: 25px;">
                <a href="zamowienie.php" class="btn-purple">Przejdź do kasy</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer>
    <div class="footer-top">
        <div class="footer-col">
            <h4 style="color:#3399FD; margin-bottom:15px;">🎮 GameStore</h4>
            <p style="font-size:0.85rem; color:#8fa0b5; line-height:1.5;">Twoje miejsce na najlepsze gry digitalne.</p>
        </div>
        <div class="footer-col"><h5>Sklep</h5><ul><li><a href="produkty.php">Wszystkie gry</a></li></ul></div>
        <div class="footer-col"><h5>Pomoc</h5><ul><li><a href="#">FAQ</a></li></ul></div>
        <div class="footer-col"><h5>Informacje</h5><ul><li><a href="kontakt.php">Kontakt</a></li></ul></div>
        <div class="footer-col">
            <h5>Newsletter</h5>
            <form action="index.php" method="POST">
                <input type="email" name="news_email" placeholder="Twój e-mail" required style="width:100%; background:#121e31; border:1px solid #1a2638; padding:10px; color:white; border-radius:6px; margin-bottom:10px;">
                <button type="submit" class="btn-purple" style="width:100%;">Zapisz się</button>
            </form>
        </div>
    </div>
</footer>

</body>
</html>