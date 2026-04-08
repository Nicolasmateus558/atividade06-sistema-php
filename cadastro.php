<?php
session_start();
require 'conexao.php';

// Lógica do botão Salvar
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'salvar') {
    $nome = $_POST['nome'];
    $cargo = $_POST['cargo'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $situacao = $_POST['situacao'];

    $sql = "INSERT INTO funcionarios (nome, cargo, email, telefone, situacao) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nome, $cargo, $email, $telefone, $situacao]);
    
    header("Location: listagem.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Empresa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">🌍 Cadastro de Funcionários</div>
        <nav><a href="#">Início</a> <a href="listagem.php" class="active">Listagem</a></nav>
        <div class="user">Olá, Admin ▾</div>
    </header>

    <div class="container">
        <h2>Cadastro de Funcionários</h2>
        <div class="card">
            <h3 style="color: #2c5ba9; margin-bottom: 25px;">👤 Cadastro de Funcionários</h3>
            <form method="POST">
                <input type="hidden" name="acao" value="salvar">
                <div class="form-grid">
                    <div class="form-group">
                        <label>ID: Automático</label>
                        <input type="text" name="nome" placeholder="Nome" required>
                    </div>
                    <div class="form-group">
                        <label>Nome</label>
                        <select name="cargo">
                            <option value="Administrador">Administrador</option>
                            <option value="Gerente">Gerente</option>
                            <option value="Assistente">Assistente</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" placeholder="E-mail">
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" placeholder="joao@dsebrosc.com" required>
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input type="text" name="telefone" placeholder="Telefone">
                    </div>
                    <div class="form-group">
                        <label>Situação</label>
                        <div style="padding-top: 10px;">
                            <input type="radio" name="situacao" value="Ativo" checked> Ativo
                            <input type="radio" name="situacao" value="Inativo" style="margin-left: 15px;"> Inativo
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-save">Salvar</button>
                    <button type="reset" class="btn btn-light">Limpar</button>
                    <button type="button" class="btn btn-light" onclick="history.back()">Voltar</button>
                    <a href="index.php" class="btn btn-light">Fechar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>