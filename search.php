<?php
require_once 'config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$search_results = [];

if ($query !== '') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $searchTerm = "%{$query}%";
    $stmt->execute([$searchTerm, $searchTerm]);
    $search_results = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<div class="section-title" style="margin-top: 2rem;">
    <h2>Resultados para: "
        <?php echo htmlspecialchars($query); ?>"
    </h2>
</div>

<?php if (empty($search_results)): ?>
<div style="text-align: center; padding: 4rem 2rem;">
    <i class="fas fa-search" style="font-size: 3rem; color: var(--text-light); margin-bottom: 1rem;"></i>
    <p style="font-size: 1.2rem; color: var(--text-light);">Nenhum produto encontrado para sua busca.</p>
    <a href="index.php" class="btn btn-secondary" style="margin-top: 2rem;">Voltar para Home</a>
</div>
<?php
else: ?>
<div class="products-grid">
    <?php foreach ($search_results as $product): ?>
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
</div>
<?php
endif; ?>

<?php
include 'includes/footer.php';
?>