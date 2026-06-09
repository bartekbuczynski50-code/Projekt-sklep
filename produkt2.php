<?php
include 'db.php';

// Obsługa dodawania do koszyka przy aktywnych filtrach
if (isset($_GET['add_id'])) {
    $add_id = intval($_GET['add_id']);
    if (!isset($_SESSION['koszyk'])) $_SESSION['koszyk'] = [];
    $_SESSION['koszyk'][$add_id] = isset($_SESSION['koszyk'][$add_id]) ? $_SESSION['koszyk'][$add_id] + 1 : 1;
    
    // Powrót do filtrów bez parametru add_id
    $clean_get = $_GET; unset($clean_get['add_id']);
    header("Location: produkty.php?" . http_build_query($clean_get));
    exit;
}

// Liczenie danych nagłówka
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

// --- ODZYTANIE FILTRÓW Z FORMULARZA ---
$gatunek = isset($_GET['gatunek']) ? $_GET['gatunek'] : '';
$platforma = isset($_GET['platforma']) ? $_GET['platforma'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 500;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'popularnosc';

// Paginacja (6 pozycji na stronę zgodnie z makietą produktów)
$limit = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Budowanie zapytania SQL WHERE
$where_clauses = ["cena <= $max_price"];
if ($gatunek != '') $where_clauses[] = "gatunek = '" . $conn->real_escape_string($gatunek) . "'";
if ($platforma != '') $where_clauses[] = "platforma = '" . $conn->real_escape_string($platforma) . "'";
if ($search != '') $where_clauses[] = "tytul LIKE '%" . $conn->real_escape_string($search) . "%'";
$where_str = implode(' AND ', $where_clauses);

// Logika Sortowania
$order_by = "id ASC"; 
if ($sort == 'cena_asc') $order_by = "cena ASC";
if ($sort == 'cena_desc') $order_by = "cena DESC";

// Zliczanie produktów do podziału na strony
$total_res = $conn->query("SELECT COUNT(*) as total FROM produkty WHERE $where_str");
$total_products = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);
if ($total_pages < 1) $total_pages = 1;

// Pobranie przefiltrowanej partii produktów
$products_res = $conn->query("SELECT * FROM produkty WHERE $where_str ORDER BY $order_by LIMIT $limit OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>GameStore - Produkty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">🎮 GameStore</div>
    <nav>
        <a href="index.php">Strona główna</a>
        <a href="produkty.php" class="active">Produkty</a>
        <a href="index.php#koszyk">Koszyk</a>
        <a href="kontakt.php">Kontakt</a>
    </nav>
    <div class="header-cart-btn">🛒 Koszyk: <?php echo $cart_qty; ?> | <?php echo number_format($cart_total, 2, ',', ' '); ?> zł</div>
</header>

<div class="hero-banner" style="background: url('banner-products.png') center/cover no-repeat;">
    <h2>Produkty</h2>
    <p>Odkryj najlepsze gry w najlepszych cenach</p>
</div>

<div class="main-container">
    <div class="store-layout">
        
        <aside class="filter-sidebar">
            <h3>⏳ Filtry</h3>
            <br>
            <form action="produkty.php" method="GET">
                <div class="form-group">
                    <label>Gatunek</label>
                    <select name="gatunek">
                        <option value="">Wszystkie gatunki</option>
                        <option value="RPG" <?php if($gatunek=='RPG') echo 'selected'; ?>>RPG</option>
                        <option value="Wyścigi" <?php if($gatunek=='Wyścigi') echo 'selected'; ?>>Wyścigi</option>
                        <option value="Akcja" <?php if($gatunek=='Akcja') echo 'selected'; ?>>Akcja</option>
                        <option value="Sportowe" <?php if($gatunek=='Sportowe') echo 'selected'; ?>>Sportowe</option>
                        <option value="Sci-Fi" <?php if($gatunek=='Sci-Fi') echo 'selected'; ?>>Sci-Fi</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Platforma</label>
                    <select name="platforma">
                        <option value="">Wszystkie platformy</option>
                        <option value="PC" <?php if($platforma=='PC') echo 'selected'; ?>>PC</option>
                        <option value="PS5" <?php if($platforma=='PS5') echo 'selected'; ?>>PS5</option>
                        <option value="Xbox Series X" <?php if($platforma=='Xbox Series X') echo 'selected'; ?>>Xbox Series X</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Cena (zł)</label>
                    <div class="price-slider-container">
                        <input type="range" name="max_price" min="0" max="500" step="10" value="<?php echo $max_price; ?>" style="width:100%;" oninput="document.getElementById('live_price').innerText = this.value + ' zł'">
                        <div class="price-inputs">
                            <div class="price-box">0 zł</div>
                            <div class="price-box" id="live_price"><?php echo $max_price; ?> zł</div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sortowanie</label>
                    <select name="sort">
                        <option value="popularnosc" <?php if($sort=='popularnosc') echo 'selected'; ?>>Popularność</option>
                        <option value="cena_asc" <?php if($sort=='cena_asc') echo 'selected'; ?>>Cena (rosnąco)</option>
                        <option value="cena_desc" <?php if($sort=='cena_desc') echo 'selected'; ?>>Cena (malejąco)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Wyszukiwanie</label>
                    <input type="text" name="search" placeholder="Wpisz nazwę gry..." value="<?php echo htmlspecialchars($search); ?>">
                </div>

                <button type="submit" class="btn-blue-submit">⚙ Filtruj</button>
            </form>
        </aside>

        <main>
            <div class="products-top-bar">
                <div>Znaleziono <b style="color:#3399FD;"><?php echo $total_products; ?></b> produktów</div>
            </div>

            <div class="products-grid">
                <?php
                if ($products_res && $products_res->num_rows > 0) {
                    while ($row = $products_res->fetch_assoc()) {
                        echo '<div class="product-card">';
                        echo '<img src="' . htmlspecialchars($row['obrazek']) . '" alt="' . htmlspecialchars($row['tytul']) . '" onerror="this.src=\'https://placehold.co/320x380?text=Okładka\'">';
                        echo '<h4>' . htmlspecialchars($row['tytul']) . '</h4>';
                        echo '<div class="product-details">';
                        echo '<span>Platforma: <b>' . htmlspecialchars($row['platforma']) . '</b></span>';
                        echo '<span>Gatunek: <b>' . htmlspecialchars($row['gatunek']) . '</b></span>';
                        echo '</div>';
                        echo '<div class="price">' . number_format($row['cena'], 2, ',', ' ') . ' zł</div>';
                        
                        // Link przekazuje filtry dalej i dokłada ID dodawanej gry
                        $current_filters = $_GET; 
                        $current_filters['add_id'] = $row['id'];
                        echo '<a href="produkty.php?' . http_build_query($current_filters) . '" class="btn-blue">🛒 Dodaj do koszyka</a>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="grid-column:1/-1; color:#8fa0b5;">Brak gier spełniających wybrane kryteria.</p>';
                }
                ?>
            </div>

            <div class="pagination">
                <?php
                // Przycisk "Poprzednia"
                if ($page > 1) {
                    $prev_filters = $_GET; $prev_filters['page'] = $page - 1;
                    echo '<a href="produkty.php?' . http_build_query($prev_filters) . '">« Poprzednia</a>';
                }

                // Numery stron
                for ($i = 1; $i <= $total_pages; $i++) {
                    $page_filters = $_GET; $page_filters['page'] = $i;
                    $active = ($i === $page) ? 'class="active"' : '';
                    echo '<a href="produkty.php?' . http_build_query($page_filters) . '" ' . $active . '>' . $i . '</a>';
                }

                // Przycisk "Następna"
                if ($page < $total_pages) {
                    $next_filters = $_GET; $next_filters['page'] = $page + 1;
                    echo '<a href="produkty.php?' . http_build_query($next_filters) . '">Następna »</a>';
                }
                ?>
            </div>
        </main>
    </div>
</div>

</body>
</html>