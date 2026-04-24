<?php
require_once 'db.php';

$database = new Database();
$db = $database->getConnection();

// Обработка обновления количества
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $quantity = max(0, (int)$quantity);
            
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                // Проверяем остаток в БД
                $stmt = $db->prepare("SELECT stock FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product && $quantity <= $product['stock']) {
                    $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                } else {
                    $error_message = "Недостаточно товара на складе!";
                }
            }
        }
    }
    
    // Оформление заказа
    if (isset($_POST['checkout'])) {
        try {
            $db->beginTransaction();
            
            // Проверяем остатки и списываем товары
            foreach ($_SESSION['cart'] as $item) {
                $stmt = $db->prepare("SELECT stock FROM products WHERE id = ? FOR UPDATE");
                $stmt->execute([$item['id']]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product['stock'] < $item['quantity']) {
                    throw new Exception("Недостаточно товара: {$item['name']}");
                }
                
                // Уменьшаем остаток
                $stmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['id']]);
            }
            
            $db->commit();
            
            // Очищаем корзину
            $_SESSION['cart'] = [];
            $success_message = "✅ Заказ успешно оформлен! Спасибо за покупку!";
            
        } catch (Exception $e) {
            $db->rollBack();
            $error_message = "Ошибка при оформлении заказа: " . $e->getMessage();
        }
    }
    
    // Удаление товара из корзины
    if (isset($_POST['remove_item'])) {
        $product_id = $_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);
    }
}

// Подсчет итоговой суммы
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина - ТехноМаркет</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1>🛒 ТехноМаркет</h1>
                <div class="header-links">
                    <a href="index.php" class="cart-link">🏠 Продолжить покупки</a>
                    <a href="cart.php" class="cart-link">
                        🛍️ Корзина (<?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?>)
                    </a>
                </div>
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

        <h2>Ваша корзина</h2>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <p>Ваша корзина пуста</p>
                <a href="index.php" class="btn-primary">Перейти к покупкам</a>
            </div>
        <?php else: ?>
            <form method="POST" id="cart-form">
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Сумма</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td><?php echo number_format($item['price'], 0, ',', ' '); ?> ₽</td>
                                    <td>
                                        <input type="number" name="quantity[<?php echo $product_id; ?>]" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="1" class="quantity-input">
                                    </td>
                                    <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', ' '); ?> ₽</td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                            <button type="submit" name="remove_item" class="btn-remove">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="3"><strong>Итого:</strong></td>
                                <td colspan="2"><strong><?php echo number_format($total, 0, ',', ' '); ?> ₽</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="cart-actions">
                    <button type="submit" name="update_cart" class="btn-secondary">Обновить корзину</button>
                    <button type="submit" name="checkout" class="btn-primary">Оформить заказ</button>
                </div>
            </form>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 ТехноМаркет. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>