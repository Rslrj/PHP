<?php
require_once 'config.php';

// Buscar produtos em destaque para o slider
$stmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 LIMIT 5");
$featured_products = $stmt->fetchAll();

// Se não houver destaques suficientes (fallback para testes e dev)
if (empty($featured_products)) {
    $stmt = $pdo->query("SELECT * FROM products LIMIT 3");
    $featured_products = $stmt->fetchAll();
}

// Buscar os 8 produtos mais recentes
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$recent_products = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Slider Destaques -->
<?php if (!empty($featured_products)): ?>
<div class="slider-container">
    <div class="slider-wrapper">
        <?php foreach ($featured_products as $product): ?>
        <?php
        $imgSrc = "assets/img/" . htmlspecialchars($product['image']);
        if (!file_exists($imgSrc)) {
            $imgSrc = "https://picsum.photos/seed/{$product['id']}/1200/500";
        }
?>
        <div class="slide" style="background-image: url('<?php echo $imgSrc; ?>');">
            <div class="slide-content">
                <h2>
                    <?php echo htmlspecialchars($product['name']); ?>
                </h2>
                <p>
                    <?php echo htmlspecialchars($product['description']); ?>
                </p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">Ver Oferta Específica</a>
            </div>
        </div>
        <?php
    endforeach; ?>
    </div>

    <?php if (count($featured_products) > 1): ?>
    <button class="slider-btn slider-prev"><i class="fas fa-chevron-left"></i></button>
    <button class="slider-btn slider-next"><i class="fas fa-chevron-right"></i></button>
    <?php
    endif; ?>
</div>
<?php
endif; ?>

<!-- Produtos Recentes -->
<div class="section-title">
    <h2>Lançamentos Recentes</h2>
</div>

<div class="products-grid">
    <?php foreach ($recent_products as $product): ?>
    <?php
    $imgSrc = "assets/img/" . htmlspecialchars($product['image']);
    if (!file_exists($imgSrc)) {
        $imgSrc = "https://picsum.photos/seed/{$product['id']}x/400/400";
    }
?>
    <div class="product-card">
        <a href="product.php?id=<?php echo $product['id']; ?>" style="display: block;">
            <div class="img-wrapper">
                <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"
                    class="product-image">
            </div>
        </a>
        <div class="product-info">
            <h3 class="product-title">
                <?php echo htmlspecialchars($product['name']); ?>
            </h3>
            <div class="product-price">R$
                <?php echo number_format($product['price'], 2, ',', '.'); ?>
            </div>
            <form action="cart.php" method="POST" class="add-to-cart-form">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn"><i class="fas fa-cart-plus"></i> Adicionar</button>
            </form>
        </div>
    </div>
    <?php
endforeach; ?>

    <?php if (empty($recent_products)): ?>
    <p>Nenhum produto cadastrado no momento.</p>
    <?php
endif; ?>
</div>

<?php
include 'includes/footer.php';
?>