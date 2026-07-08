<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasters - Loja Virtual</title>
    <!-- CSS Otimizado -->
    <link rel="stylesheet" href="<?php echo $base_path ?? ''; ?>assets/css/style.css">
    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <header>
        <div class="nav-container">
            <a href="<?php echo $base_path ?? ''; ?>index.php" class="logo">Informasters<span
                    style="color:var(--accent)">:.</span></a>

            <?php if (!isset($is_admin_page) || !$is_admin_page): ?>
            <form action="<?php echo $base_path ?? ''; ?>search.php" method="GET" class="search-bar">
                <input type="text" name="q" placeholder="Buscar produtos fascinantes..." required
                    value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>

            <div class="nav-links">
                <a href="<?php echo $base_path ?? ''; ?>index.php">Home</a>
                <a href="<?php echo $base_path ?? ''; ?>customer.php">Minha Conta</a>

                <a href="<?php echo $base_path ?? ''; ?>cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">
                        <?php echo $cart_count; ?>
                    </span>
                </a>
            </div>
            <?php
else: ?>
            <div style="flex-grow: 1;"></div>
            <?php
endif; ?>
        </div>
    </header>
    <main>