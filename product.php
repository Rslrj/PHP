<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';

$imgSrc = "assets/img/" . htmlspecialchars($product['image']);
if (!file_exists($imgSrc)) {
    $imgSrc = "https://picsum.photos/seed/{$product['id']}/800/800";
}
?>

<div class="product-detail">
    <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"
        class="product-detail-img">

    <div class="product-detail-info">
        <h1>
            <?php echo htmlspecialchars($product['name']); ?>
        </h1>
        <div class="product-detail-price">R$
            <?php echo number_format($product['price'], 2, ',', '.'); ?>
        </div>

        <p class="product-detail-desc">
            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
        </p>

        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="quantity">Quantidade:</label>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <input type="number" id="quantity" name="quantity" class="qty-input" value="1" min="1" max="99">
                    <button type="submit" class="btn"><i class="fas fa-cart-plus"></i> Adicionar ao Carrinho</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
include 'includes/footer.php';
?>