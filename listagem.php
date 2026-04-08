<?php
session_start();
require 'conexao.php';

// Lógica de Exclusão
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $pdo->prepare("DELETE FROM funcionarios WHERE id = ?")->execute([$id]);
    header("Location: listagem.php");
    exit;
}

// Lógica de Busca
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$sql = "SELECT * FROM funcionarios WHERE nome ILIKE ? ORDER BY id ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$busca%"]);
$funcionarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem - Empresa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">🌍 Cadastro de Funcionários</div>
        <nav><a href="#">Início</a> <a href="listagem.php" class="active">Listagem</a></nav>
        <div class="user">Olá, Admin ▾</div>
    </header>

    <div class="container">
        <h2>Listagem de Funcionários</h2>
        <div class="card">
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <form method="GET" style="display: flex; flex: 1; gap: 10px;">
                    <input type="text" name="busca" value="<?= $busca ?>" placeholder="🔍 Buscar funcionário..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    <button type="submit" class="btn btn-save">Pesquisar</button>
                </form>
                <a href="cadastro.php" class="btn btn-save" style="margin-left: 10px;">Novo Funcionário</a>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th><th>Nome</th><th>Cargo</th><th>E-mail</th><th>Situação</th><th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($funcionarios as $f): ?>
                    <tr>
                        <td><?= $f['id'] ?>.</td>
                        <td><strong><?= $f['nome'] ?></strong></td>
                        <td><?= $f['cargo'] ?></td>
                        <td><em style="color: #666;"><?= $f['email'] ?></em></td>
                        <td>
                            <span class="badge <?= $f['situacao'] == 'Ativo' ? 'badge-active' : 'badge-inactive' ?>">
                                <?= $f['situacao'] ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn-action" title="Editar">✏️</button>
                            <button class="btn-action" title="Mensagem">✉️</button>
                            <button class="btn-action" title="Excluir" onclick="confirmarExclusao(<?= $f['id'] ?>)" style="color: red;">🗑️</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function confirmarExclusao(id) {
        if (confirm("Deseja realmente excluir este funcionário?")) {
            window.location.href = "listagem.php?excluir=" + id;
        }
    }
    </script>
</body>
</html>