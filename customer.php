<?php
require_once 'config.php';

// Simulação de login simples para fins de estudo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        header('Location: customer.php');
        exit;
    }
    else {
        $login_error = "Email ou senha incorretos.";
    }
}

// Simulação de cadastro de cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['reg_name'] ?? '');
    $email = trim($_POST['reg_email'] ?? '');
    $password = $_POST['reg_password'] ?? '';

    if ($name && $email && $password) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $reg_error = "Este e-mail já está em uso.";
        }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
            if ($stmt->execute([$name, $email, $hash])) {
                $reg_success = "Conta criada com sucesso! Você já pode fazer login como cliente.";
            }
            else {
                $reg_error = "Erro ao registrar.";
            }
        }
    }
}

if (isset($_GET['logout'])) {
    unset($_SESSION['user']);
    unset($_SESSION['cart']);
    header('Location: customer.php');
    exit;
}

$is_logged_in = isset($_SESSION['user']);

include 'includes/header.php';
?>

<div class="section-title" style="margin-top: 2rem;">
    <h2>Minha Conta</h2>
</div>

<?php if (!$is_logged_in): ?>
<div
    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; max-width: 900px; margin: 0 auto;">

    <!-- Form Login -->
    <div
        style="background: var(--bg-white); padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid rgba(128,128,128,0.1);">
        <h3 style="margin-bottom: 2rem; text-align: center;">Já sou cliente</h3>

        <?php if (isset($_GET['login_required'])): ?>
        <div
            style="background: rgba(var(--primary-rgb), 0.1); color: var(--primary); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; font-weight: 500;">
            Você precisa estar logado para adicionar produtos ao carrinho.
        </div>
        <?php
    endif; ?>

        <?php if (isset($login_error)): ?>
        <div
            style="background: rgba(250, 60, 150, 0.1); color: #fa3c96; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; font-weight: 500;">
            <?php echo htmlspecialchars($login_error); ?>
        </div>
        <?php
    endif; ?>

        <form method="POST" action="customer.php">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="Seu e-mail">
            </div>
            <div class="form-group" style="margin-bottom: 2.5rem;">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" class="form-control" required
                    placeholder="Sua senha">
            </div>
            <button type="submit" name="login" class="btn" style="width: 100%;"><i class="fas fa-sign-in-alt"></i>
                Entrar</button>
        </form>
        <p style="text-align: center; margin-top: 1rem; font-size: 0.85rem; color: var(--text-light);">Acesse a área
            administrativa separadamente usando suas credenciais.</p>
    </div>

    <!-- Form Cadastro -->
    <div
        style="background: var(--bg-white); padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid rgba(128,128,128,0.1);">
        <h3 style="margin-bottom: 2rem; text-align: center;">Criar nova conta</h3>

        <?php if (isset($reg_error)): ?>
        <div
            style="background: rgba(250, 60, 150, 0.1); color: #fa3c96; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; font-weight: 500;">
            <?php echo htmlspecialchars($reg_error); ?>
        </div>
        <?php
    endif; ?>

        <?php if (isset($reg_success)): ?>
        <div
            style="background: rgba(40, 167, 69, 0.1); color: #28a745; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; font-weight: 500;">
            <?php echo htmlspecialchars($reg_success); ?>
        </div>
        <?php
    endif; ?>

        <form method="POST" action="customer.php">
            <div class="form-group">
                <label for="reg_name">Nome Completo</label>
                <input type="text" id="reg_name" name="reg_name" class="form-control" required placeholder="Seu nome">
            </div>
            <div class="form-group">
                <label for="reg_email">E-mail</label>
                <input type="email" id="reg_email" name="reg_email" class="form-control" required
                    placeholder="Seu e-mail">
            </div>
            <div class="form-group" style="margin-bottom: 2.5rem;">
                <label for="reg_password">Senha</label>
                <input type="password" id="reg_password" name="reg_password" class="form-control" required
                    placeholder="Crie uma senha">
            </div>
            <button type="submit" name="register" class="btn btn-secondary" style="width: 100%;"><i
                    class="fas fa-user-plus"></i> Cadastrar Cliente</button>
        </form>
    </div>
</div>
<?php
else: ?>
<div
    style="background: var(--bg-white); padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid rgba(128,128,128,0.1);">
    <div
        style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(128,128,128,0.1); padding-bottom: 2rem; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Olá, <span style="color: var(--primary);">
                    <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                </span>!</h3>
            <p style="color: var(--text-light);">Bem-vindo ao seu painel.</p>
        </div>
        <a href="customer.php?logout=1" class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Sair da Conta</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
        <div
            style="border: 1px solid rgba(128,128,128,0.2); padding: 2.5rem 2rem; border-radius: var(--radius); text-align: center; transition: var(--transition);">
            <i class="fas fa-box-open"
                style="font-size: 3rem; color: var(--text-light); margin-bottom: 1.5rem; opacity: 0.5;"></i>
            <h4>Meus Pedidos</h4>
            <p style="color: var(--text-light); margin-top: 0.5rem; font-size: 0.95rem;">Área simulada para fins de
                estudo.</p>
        </div>

        <div
            style="border: 1px solid rgba(128,128,128,0.2); padding: 2.5rem 2rem; border-radius: var(--radius); text-align: center; transition: var(--transition);">
            <i class="fas fa-user-edit"
                style="font-size: 3rem; color: var(--text-light); margin-bottom: 1.5rem; opacity: 0.5;"></i>
            <h4>Meus Dados</h4>
            <p style="color: var(--text-light); margin-top: 0.5rem; font-size: 0.95rem;">
                <?php echo htmlspecialchars($_SESSION['user']['email']); ?>
            </p>
        </div>

    </div>
</div>
<?php
endif; ?>

<?php
include 'includes/footer.php';
?>