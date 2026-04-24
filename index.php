<?php
require_once 'db.php';

$database = new Database();
$db = $database->getConnection();

// Обработка добавления в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = 1;
    
    // Получаем информацию о товаре
    $stmt = $db->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        // Проверяем остаток
        $current_cart_qty = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id]['quantity'] : 0;
        
        if ($current_cart_qty + $quantity <= $product['stock']) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity
                ];
            }
            $success_message = "Товар добавлен в корзину!";
        } else {
            $error_message = "Извините, на складе осталось только {$product['stock']} шт.";
        }
    }
}

// Получаем все товары
$query = "SELECT * FROM products ORDER BY id";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ТехноМаркет - Каталог техники</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1>🛒 ТехноМаркет</h1>
                <a href="cart.php" class="cart-link">
                    🛍️ Корзина (<?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?>)
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <h2>Каталог товаров</h2>
        
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         class="product-image">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</div>
                    <div class="product-stock">
                        <?php if ($product['stock'] > 0): ?>
                            <span class="stock-available">✅ В наличии: <?php echo $product['stock']; ?> шт.</span>
                        <?php else: ?>
                            <span class="stock-out">❌ Нет в наличии</span>
                        <?php endif; ?>
                    </div>
                    <form method="POST" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" name="add_to_cart" class="btn-add-to-cart" 
                                <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                            Добавить в корзину
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 ТехноМаркет. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>