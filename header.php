<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    // Se não houver sessão de usuário, redireciona para o login.
    redirect('login.php');
}

// Pega o nome do arquivo atual para destacar o link no menu
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Tarefas</title>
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
            color: #f0f0f0;
        }

        /* ==================== SIDEBAR LATERAL ==================== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: rgba(20, 20, 30, 0.98);
            backdrop-filter: blur(15px);
            border-right: 1px solid rgba(74, 158, 255, 0.2);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            box-shadow: 5px 0 20px rgba(0, 0, 0, 0.5);
        }

        .sidebar-header {
            padding: 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, #4a9eff 0%, #00d2ff 100%);
        }

        .sidebar-header h3 {
            color: #ffffff;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin: 0;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 0;
        }

        .sidebar-nav a {
            display: block;
            padding: 15px 25px;
            color: #b8b8b8;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            margin: 5px 0;
        }

        .sidebar-nav a:hover {
            background: rgba(74, 158, 255, 0.1);
            color: #4a9eff;
            border-left-color: #4a9eff;
            padding-left: 30px;
        }

        .sidebar-nav a.active {
            background: linear-gradient(90deg, rgba(74, 158, 255, 0.2) 0%, transparent 100%);
            color: #ffffff;
            border-left-color: #4a9eff;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            display: block;
            padding: 12px 20px;
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid rgba(220, 53, 69, 0.3);
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.3);
            border-color: #ff6b6b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }

        /* ==================== CONTEÚDO PRINCIPAL ==================== */
        .main-content {
            margin-left: 280px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container-with-sidebar {
            flex: 1;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        h2, h3 {
            color: #ffffff;
            margin-bottom: 30px;
            font-weight: 300;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        h2 {
            font-size: 28px;
            border-bottom: 2px solid rgba(74, 158, 255, 0.3);
            padding-bottom: 15px;
        }

        h4 {
            color: #ffffff;
            font-size: 20px;
            margin: 0 0 10px 0;
        }

        /* ==================== FORMULÁRIOS ==================== */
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

        input[type="text"],
        input[type="date"],
        textarea,
        select {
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

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #4a9eff;
            background: rgba(40, 40, 50, 1);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 158, 255, 0.3);
        }

        input::placeholder,
        textarea::placeholder {
            color: #666;
            font-size: 14px;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        .form-tarefa {
            background: rgba(30, 30, 40, 0.6);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ==================== BOTÕES ==================== */
        .btn, button {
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

        .btn:hover, button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(74, 158, 255, 0.6);
            filter: brightness(1.15);
        }

        /* ==================== LISTA DE TAREFAS ==================== */
        .task-list {
            list-style-type: none;
            padding: 0;
            display: grid;
            gap: 20px;
        }

        .task-item {
            background: rgba(30, 30, 40, 0.8);
            border: 2px solid #333;
            padding: 25px;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .task-item:hover {
            transform: translateY(-3px);
            border-color: #4a9eff;
            box-shadow: 0 8px 25px rgba(74, 158, 255, 0.3);
        }

        .task-item p {
            color: #b8b8b8;
            line-height: 1.6;
            margin: 10px 0;
        }

        .status {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pendente {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.5);
        }

        .status-em_andamento {
            background: rgba(74, 158, 255, 0.2);
            color: #4a9eff;
            border: 1px solid rgba(74, 158, 255, 0.5);
        }

        .status-concluida {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.5);
        }

        .prazo {
            color: #00d2ff !important;
            font-weight: 500;
        }

        .task-actions {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
        }

        .status-select {
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            min-width: 150px;
        }

        .task-actions button {
            width: auto;
            padding: 10px 20px;
            font-size: 14px;
            margin-top: 0;
        }

        .btn-edit {
            display: inline-block;
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 193, 7, 0.5);
            filter: brightness(1.1);
            text-decoration: none;
        }

        /* ==================== ESTADO VAZIO ==================== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: rgba(30, 30, 40, 0.6);
            border-radius: 15px;
            border: 2px dashed rgba(74, 158, 255, 0.3);
        }

        .empty-state p {
            font-size: 18px;
            color: #b8b8b8;
            margin-bottom: 25px;
        }

        .empty-state .btn {
            max-width: 300px;
            margin: 0 auto;
        }

        /* ==================== MENSAGENS ==================== */
        .error {
            background: rgba(220, 53, 69, 0.2);
            color: #ffb4ab;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 2px solid rgba(220, 53, 69, 0.5);
            backdrop-filter: blur(10px);
        }

        /* ==================== FOOTER COM ONDAS ==================== */
        .wave-footer {
            position: relative;
            height: 200px;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            overflow: hidden;
            margin-top: auto;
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

        /* ==================== RESPONSIVIDADE ==================== */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid rgba(74, 158, 255, 0.2);
            }

            .main-content {
                margin-left: 0;
            }

            .container-with-sidebar {
                padding: 20px;
            }

            .task-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .status-form {
                width: 100%;
            }

            .task-actions button,
            .btn-edit {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .sidebar-header h3 {
                font-size: 16px;
            }

            .sidebar-nav a {
                font-size: 14px;
                padding: 10px 15px;
            }

            .container-with-sidebar {
                padding: 15px;
            }

            h2 {
                font-size: 24px;
            }

            .form-tarefa {
                padding: 20px;
            }

            input[type="text"],
            input[type="date"],
            textarea,
            select {
                padding: 13px 15px;
                font-size: 15px;
            }

            .btn, button {
                padding: 14px 18px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Lateral -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
        </div>
        <nav class="sidebar-nav">
            <a href="tarefas.php" class="<?php echo ($pagina_atual == 'tarefas.php') ? 'active' : ''; ?>">
                📋 Minhas Tarefas
            </a>
            <a href="tarefa_nova.php" class="<?php echo ($pagina_atual == 'tarefa_nova.php' || $pagina_atual == 'tarefa_editar.php') ? 'active' : ''; ?>">
                ➕ Nova Tarefa
            </a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn">🚪 Sair</a>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="main-content">
        <div class="container-with-sidebar">