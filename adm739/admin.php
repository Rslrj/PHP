<?php
require_once '../config.php';

// Verificar permissão de administrador na sessão independente de admin
$is_admin = isset($_SESSION['admin_user']) && $_SESSION['admin_user']['role'] === 'admin';

// Processar logout se requisitado
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_user']);
    header('Location: admin.php');
    exit;
}

// Processar login de admin se formulário for enviado
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
        header('Location: admin.php');
        exit;
    }
    else {
        $login_error = "Credenciais de administrador inválidas.";
    }
}

// Se não for admin e tentar acessar, ou apenas exibir login:
if (!$is_admin) {
    $base_path = '../';
    $is_admin_page = true;
    include '../includes/header.php';
?>
<div class="section-title" style="margin-top: 2rem;">
    <h2>Acesso Restrito</h2>
</div>

<div
    style="max-width: 400px; margin: 0 auto; background: var(--bg-white); padding: 3rem; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid rgba(128,128,128,0.1);">
    <h3 style="margin-bottom: 2rem; text-align: center; color: var(--primary);">Login Administrativo</h3>

    <?php if (isset($_SESSION['admin_user']) && $_SESSION['admin_user']['role'] !== 'admin'): ?>
    <div
        style="background: rgba(250, 60, 150, 0.1); color: #fa3c96; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; font-weight: 500;">
        Sua conta atual não possui privilégios de administrador. Faça login com credenciais válidas.
    </div>
    <?php
    elseif ($login_error): ?>
    <div
        style="background: rgba(250, 60, 150, 0.1); color: #fa3c96; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem; font-weight: 500;">
        <?php echo htmlspecialchars($login_error); ?>
    </div>
    <?php
    endif; ?>

    <form method="POST" action="admin.php">
        <div class="form-group">
            <label for="email">E-mail Administrativo</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="admin@loja.local">
        </div>
        <div class="form-group" style="margin-bottom: 2.5rem;">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" class="form-control" required placeholder="Sua senha">
        </div>
        <button type="submit" name="admin_login" class="btn" style="width: 100%;"><i class="fas fa-lock"></i> Acessar
            Painel</button>
    </form>
</div>
<?php
    include '../includes/footer.php';
    exit;
}

$message = '';

// Garantir que a pasta de imagens exista
$upload_dir = __DIR__ . '/../assets/img/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_product') {
        $name = $_POST['name'] ?? '';
        $price = (float)($_POST['price'] ?? 0);
        $description = $_POST['description'] ?? '';
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;

        $image_name = 'produto_generico.jpg'; // fallback default

        // Lidar com upload de imagem
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

            // Gerar um nome de pasta baseada no produto
            $clean_name = preg_replace('/[^a-zA-Z0-9_-]/', '', strtolower(str_replace(' ', '_', $name)));
            $folder_name = "produto_" . $clean_name . '_' . time();

            $product_upload_dir = $upload_dir . $folder_name . '/';
            if (!file_exists($product_upload_dir)) {
                mkdir($product_upload_dir, 0755, true);
            }

            // Gerar nome para o arquivo
            $new_filename = 'imagem_principal.' . $file_extension;
            $destination = $product_upload_dir . $new_filename;

            if (move_uploaded_file($tmp_name, $destination)) {
                $image_name = $folder_name . '/' . $new_filename;
            }
            else {
                $message = "Erro ao fazer upload da imagem. O arquivo não foi movido. Usando imagem genérica.";
            }
        }

        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, is_featured) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $image_name, $is_featured])) {
            $message = $message ? $message . " Produto '{$name}' cadastrado!" : "Produto '{$name}' cadastrado com sucesso!";
        }
        else {
            $message = "Erro ao cadastrar produto no banco de dados.";
        }
    }

    if ($action === 'delete_product') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = "Produto removido com sucesso!";
        }
    }
}

// Buscar todos produtos
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

$base_path = '../';
$is_admin_page = true;
include '../includes/header.php';
?>

<div
    style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <div class="section-title" style="margin: 0;">
        <h2>Painel de Controle</h2>
    </div>
    <a href="admin.php?logout=1" class="btn btn-secondary"
        style="background: transparent; border: 1px solid var(--primary); color: var(--primary);"><i
            class="fas fa-sign-out-alt"></i> Sair do Painel</a>
</div>

<?php if ($message): ?>
<div
    style="background: rgba(var(--primary-rgb), 0.1); color: var(--primary); padding: 1rem 1.5rem; border-radius: var(--radius); margin-bottom: 2rem; border: 1px solid rgba(var(--primary-rgb), 0.3); font-weight: 500; display: flex; align-items: center; gap: 1rem;">
    <i class="fas fa-info-circle" style="font-size: 1.5rem;"></i>
    <?php echo htmlspecialchars($message); ?>
</div>
<?php
endif; ?>

<div class="admin-panel" style="margin-bottom: 4rem;">
    <h3 style="margin-bottom: 0.5rem;"><i class="fas fa-plus-square" style="color: var(--primary);"></i> Adicionar Novo
        Produto</h3>
    <p style="color: var(--text-light); margin-bottom: 2rem; font-size: 0.95rem;">Preencha os dados reais ou simulados
        para inserir um item no catálogo.</p>

    <form method="POST" action="admin.php" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_product">

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            <div class="form-group">
                <label for="name">Nome do Produto</label>
                <input type="text" id="name" name="name" class="form-control" required
                    placeholder="Ex: Câmera Mirrorless">
            </div>
            <div class="form-group">
                <label for="price">Preço (R$)</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control" required
                    placeholder="Ex: 1999.90">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea id="description" name="description" class="form-control" rows="4" required
                placeholder="Descreva as características incríveis do produto..."></textarea>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 1rem;">
            <div class="form-group">
                <label for="image">Imagem do Produto</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" required
                    style="padding: 0.75rem 1.5rem; background: var(--bg-white);">
                <small style="color: var(--text-light); display: block; margin-top: 0.5rem;">Formatos aceitos: JPG, PNG,
                    WEBP.</small>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 1rem; margin-top: 2rem;">
                <input type="checkbox" id="is_featured" name="is_featured"
                    style="width: 22px; height: 22px; accent-color: var(--primary); cursor: pointer;">
                <label for="is_featured" style="margin: 0; cursor: pointer; font-weight: 600;">Destacar no Slider
                    Principal?</label>
            </div>
        </div>

        <div style="margin-top: 2rem; text-align: right;">
            <button type="submit" class="btn"><i class="fas fa-save"></i> Publicar Produto</button>
        </div>
    </form>
</div>

<div class="admin-panel">
    <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-list" style="color: var(--primary);"></i> Produtos Cadastrados (
        <?php echo count($products); ?>)
    </h3>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nome do Produto</th>
                    <th>Preço Unitário</th>
                    <th>Destaque</th>
                    <th style="text-align: center; width: 120px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td style="color: var(--text-light);">#
                        <?php echo $p['id']; ?>
                    </td>
                    <td style="font-weight: 500;">
                        <?php echo htmlspecialchars($p['name']); ?>
                    </td>
                    <td>R$
                        <?php echo number_format($p['price'], 2, ',', '.'); ?>
                    </td>
                    <td>
                        <?php if ($p['is_featured']): ?>
                        <span
                            style="background: rgba(var(--primary-rgb), 0.1); color: var(--primary); padding: 0.3rem 0.8rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600;">
                            <i class="fas fa-star" style="font-size: 0.8rem;"></i> Sim
                        </span>
                        <?php
    else: ?>
                        <span style="color: var(--text-light); font-size: 0.9rem;">Não</span>
                        <?php
    endif; ?>
                    </td>
                    <td style="text-align: center;">
                        <form method="POST" action="admin.php"
                            onsubmit="return confirm('ATENÇÃO: Operação irreversível. Deseja realmente excluir este produto?');">
                            <input type="hidden" name="action" value="delete_product">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            <button type="submit"
                                style="background: transparent; border: none; color: #dc3545; cursor: pointer; padding: 0.5rem; transition: var(--transition);"><i
                                    class="fas fa-trash-alt" style="font-size: 1.2rem;"></i></button>
                        </form>
                    </td>
                </tr>
                <?php
endforeach; ?>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-light); padding: 2rem;">Nenhum produto
                        cadastrado.</td>
                </tr>
                <?php
endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include '../includes/footer.php';
?>