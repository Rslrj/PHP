<?php
require_once 'config.php';

// Inicializar carrinho na sessão se não existir
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lidar com ações do carrinho (adicionar, remover, atualizar, limpar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

    if ($action === 'add' && $product_id > 0) {
        // Bloquear adicionar ao carrinho se não estiver logado como cliente
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'customer') {
            header('Location: customer.php?login_required=1');
            exit;
        }

        $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

        // Verificar se produto existe
        $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            }
            else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header('Location: ' . $referer);
        exit;
    }

    if ($action === 'update' && $product_id > 0) {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
        if ($quantity > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            }
        }
        else {
            unset($_SESSION['cart'][$product_id]);
        }
        header('Location: cart.php');
        exit;
    }

    if ($action === 'remove' && $product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
        header('Location: cart.php');
        exit;
    }

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit;
    }

    if ($action === 'checkout') {
        // Redirecionar para login ou checkout se implementado
        // Para este estudo, apenas exibimos uma mensagem e limpamos o carrinho.
        if (empty($_SESSION['cart'])) {
            header('Location: cart.php');
            exit;
        }
        // Se quisermos simular compra
        $_SESSION['checkout_success'] = true;
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit;
    }
}

include 'includes/header.php';
?>

<div class="section-title" style="margin-top: 2rem;">
    <h2>Meu Carrinho</h2>
</div>

<?php if (isset($_SESSION['checkout_success'])): ?>
<div
    style="background: rgba(var(--primary-rgb), 0.1); padding: 2rem; border-radius: var(--radius); text-align: center; margin-bottom: 2rem; border: 1px solid var(--primary);">
    <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
    <h3>Compra Finalizada com Sucesso!</h3>
    <p>Obrigado por testar nossa loja virtual. Este é um projeto de estudos.</p>
</div>
<?php unset($_SESSION['checkout_success']); ?>
<?php
endif; ?>

<?php if (empty($_SESSION['cart'])): ?>
<div style="text-align: center; padding: 4rem 2rem;">
    <i class="fas fa-shopping-cart"
        style="font-size: 4rem; color: var(--text-light); margin-bottom: 1.5rem; opacity: 0.5;"></i>
    <p style="font-size: 1.2rem; color: var(--text-light);">Seu carrinho está vazio.</p>
    <a href="index.php" class="btn" style="margin-top: 1.5rem;">Continuar Comprando</a>
</div>
<?php
else: ?>
<?php $total = 0; ?>
<div style="overflow-x: auto;">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 100px;">Produto</th>
                <th>Nome</th>
                <th>Preço Unit.</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
                <th style="text-align: center;">Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['cart'] as $item): ?>
            <?php
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
        $imgSrc = "assets/img/" . htmlspecialchars($item['image']);
        if (!file_exists($imgSrc)) {
            $imgSrc = "https://picsum.photos/seed/{$item['id']}x/100/100";
        }
?>
            <tr>
                <td>
                    <img src="<?php echo $imgSrc; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                </td>
                <td style="font-weight: 500; font-size: 1.1rem;">
                    <?php echo htmlspecialchars($item['name']); ?>
                </td>
                <td>R$
                    <?php echo number_format($item['price'], 2, ',', '.'); ?>
                </td>
                <td>
                    <form action="cart.php" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99"
                            style="width: 70px; padding: 0.5rem; border-radius: 8px; border: 1px solid rgba(128,128,128,0.2); background: var(--bg-light); color: var(--text-dark);">
                        <button type="submit" class="btn btn-secondary" style="padding: 0.5rem 1rem;"><i
                                class="fas fa-sync-alt"></i></button>
                    </form>
                </td>
                <td style="font-weight: 700; color: var(--primary);">R$
                    <?php echo number_format($subtotal, 2, ',', '.'); ?>
                </td>
                <td style="text-align: center;">
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                        <button type="submit"
                            style="background: transparent; border: none; color: #fa3c96; cursor: pointer; font-size: 1.2rem; padding: 0.5rem; transition: var(--transition);"><i
                                class="fas fa-trash-alt"></i></button>
                    </form>
                </td>
            </tr>
            <?php
    endforeach; ?>
        </tbody>
    </table>
</div>

<div class="cart-summary">
    <h3>Total do Pedido</h3>
    <div class="total">R$
        <?php echo number_format($total, 2, ',', '.'); ?>
    </div>
    <div style="display: flex; gap: 1rem; justify-content: flex-end; flex-wrap: wrap;">
        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="btn btn-secondary">Limpar Carrinho</button>
        </form>
        <form action="cart.php" method="POST">
            <input type="hidden" name="action" value="checkout">
            <button type="submit" class="btn"><i class="fas fa-check"></i> Finalizar Compra</button>
        </form>
    </div>
</div>
<?php
endif; ?>

<?php
include 'includes/footer.php';
?>