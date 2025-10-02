<?php
require_once 'db.php';

$email = '';
$error = '';

// Se o usuário já estiver logado, redireciona para as tarefas
if (isset($_SESSION['user_id'])) {
    redirect('tarefas.php');
}

// Verifica se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        $error = "Por favor, preencha e-mail e senha.";
    } else {
        $sql = "SELECT id, nome, senha_hash FROM usuarios WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Usuário encontrado, verifica a senha
            if (password_verify($senha, $user['senha_hash'])) {
                // Senha correta, inicia a sessão
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nome'];
                redirect('tarefas.php');
            } else {
                $error = "E-mail ou senha inválidos.";
            }
        } else {
            $error = "E-mail ou senha inválidos.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #f0f0f0;
        }

        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            width: 100%;
        }

        .cadastro-container {
            background: rgba(20, 20, 30, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 450px;
            transform: translateY(0);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: float 6s ease-in-out infinite;
        }

        .cadastro-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.7);
        }

        h2 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 35px;
            font-size: 32px;
            font-weight: 300;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            border-bottom: 2px solid rgba(74, 158, 255, 0.3);
            padding-bottom: 20px;
            letter-spacing: 2px;
        }

        .error {
            background: rgba(220, 53, 69, 0.2);
            color: #ffb4ab;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid rgba(220, 53, 69, 0.5);
            backdrop-filter: blur(10px);
        }

        .success {
            background: rgba(40, 167, 69, 0.2);
            color: #b9f6ca;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid rgba(40, 167, 69, 0.5);
            backdrop-filter: blur(10px);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #b8b8b8;
            font-weight: 500;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #333;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(30, 30, 40, 0.8);
            color: #ffffff;
            font-family: 'Arial', sans-serif;
        }

        input:focus {
            outline: none;
            border-color: #4a9eff;
            background: rgba(40, 40, 50, 1);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 158, 255, 0.3);
        }

        input::placeholder {
            color: #666;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 16px 20px;
            background: linear-gradient(135deg, #4a9eff 0%, #00d2ff 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 5px 20px rgba(74, 158, 255, 0.4);
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(74, 158, 255, 0.6);
            filter: brightness(1.15);
        }

        .link-container {
            margin-top: 30px;
            padding-top: 25px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .link-container a {
            color: #4a9eff;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .link-container a:hover {
            color: #00d2ff;
            text-decoration: underline;
        }

        /* Footer com ondas */
        .wave-footer {
            position: relative;
            height: 200px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            overflow: hidden;
        }

        .wave {
            position: absolute;
            width: 200%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M0,60 Q300,0 600,60 T1200,60 L1200,120 L0,120 Z' fill='%234a9eff' fill-opacity='0.2'/%3E%3C/svg%3E") repeat-x;
            animation: wave1 10s linear infinite;
            opacity: 0.8;
        }

        .wave:nth-child(2) {
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M0,80 Q300,20 600,80 T1200,80 L1200,120 L0,120 Z' fill='%2300d2ff' fill-opacity='0.15'/%3E%3C/svg%3E") repeat-x;
            animation: wave2 8s linear infinite reverse;
            opacity: 0.6;
        }

        .wave:nth-child(3) {
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M0,40 Q300,80 600,40 T1200,40 L1200,120 L0,120 Z' fill='%23ffffff' fill-opacity='0.05'/%3E%3C/svg%3E") repeat-x;
            animation: wave3 12s linear infinite;
            opacity: 0.4;
        }

        @keyframes wave1 {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        @keyframes wave2 {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }

        @keyframes wave3 {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Responsividade */
        @media (max-width: 480px) {
            .cadastro-container {
                padding: 35px 25px;
                max-width: 100%;
                margin: 0 10px;
            }

            h2 {
                font-size: 26px;
            }

            input[type="email"],
            input[type="password"] {
                padding: 13px 15px;
                font-size: 15px;
            }

            button {
                padding: 14px 18px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cadastro-container">
            <h2>Login</h2>
            
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="success"><?php echo $_SESSION['flash_message']; ?></div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha" placeholder="Digite sua senha" required>
                </div>
                <div class="form-group">
                    <button type="submit">Entrar</button>
                </div>
            </form>
            <div class="link-container">
                <a href="registrar.php">Não tem uma conta? Registre-se</a>
            </div>
        </div>
    </div>

    <!-- Footer com animação de ondas -->
    <div class="wave-footer">
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
    </div>
</body>
</html>