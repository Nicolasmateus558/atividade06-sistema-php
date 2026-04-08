<?php
session_start();
require 'conexao.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_digitado = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    // Busca o usuário no banco PostgreSQL
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :u AND senha = :s");
    $stmt->execute(['u' => $usuario_digitado, 's' => $senha_digitada]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // CORREÇÃO DO BUG: Limpa qualquer rastro de login anterior
        session_unset();
        // Grava os novos dados na sessão
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $user['usuario']; 
        
        header("Location: listagem.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Cadastro de Funcionários</title>
    <style>
        /* CSS Integrado para garantir o visual da sua Tela 1 */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }

        .login-header img {
            width: 55px;
            /* Filtro para deixar o ícone azul igual à imagem */
            filter: invert(31%) sepia(31%) saturate(1253%) hue-rotate(182%) brightness(95%) contrast(92%);
            margin-bottom: 10px;
        }

        .login-header h2 {
            color: #2c5ba9;
            font-size: 22px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .input-group {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .input-icon {
            background: #f8f9fa;
            padding: 10px 12px;
            border-right: 1px solid #ddd;
            color: #777;
        }

        .input-group input {
            border: none;
            padding: 10px;
            width: 100%;
            outline: none;
            font-size: 14px;
        }

        .btn-entrar {
            background: linear-gradient(to bottom, #4a90e2, #3b71ca);
            color: white;
            border: 1px solid #2c5ba9;
            padding: 12px;
            width: 100%;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .btn-entrar:hover {
            filter: brightness(1.1);
        }

        /* Rodapé com a função que você quer */
        .login-footer {
            margin-top: 25px;
        }

        .login-footer hr {
            border: 0;
            border-top: 1px solid #eee;
            margin-bottom: 20px;
        }

        .forgot-link {
            color: #3b71ca;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .alert-error {
            color: #d9534f;
            background: #f2dede;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 13px;
            border: 1px solid #ebccd1;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png" alt="User Icon">
            <h2>Cadastro de Funcionários</h2>
        </div>

        <?php if($erro != ""): ?>
            <div class="alert-error"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="input-group">
                <span class="input-icon">👤</span>
                <input type="text" name="usuario" placeholder="Usuário" required>
            </div>

            <div class="input-group">
                <span class="input-icon">🔒</span>
                <input type="password" name="senha" placeholder="Senha" required>
            </div>

            <button type="submit" class="btn-entrar">Entrar</button>
        </form>

        <div class="login-footer">
            <hr>
            <a href="esqueci-senha.php" class="forgot-link">Esqueci minha senha</a>
        </div>
    </div>

</body>
</html>