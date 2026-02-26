<?php
session_start();
include_once('config.php');

if ((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha']) == true)) {
    unset($_SESSION['email']);
    unset($_SESSION['senha']);
    header('Location: login.php');
}
$logado = $_SESSION['email'];

if (!empty($_GET['search'])) {
    $data = $_GET['search'];
    $sql = "SELECT * FROM usuarios WHERE id LIKE '%$data%' or nome LIKE '%$data%' or email LIKE '%$data%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM usuarios ORDER BY id DESC";
}
$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="icon" href="./imagens/LSGames.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Controle - LS Games</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgb(138,34,195);
            background: linear-gradient(0deg, rgba(138,34,195,1) 0%, rgba(7,59,126,1) 60%);
            background-size: cover; 
            background-repeat: no-repeat; 
            background-position: center; 
            height: 100vh; 
            margin: 0; 
            padding: 0; 
            display: flex;
            flex-direction: column; 
            justify-content: flex-start;
            align-items: center; 
            color: #ffffff;
            text-align: center;
        }
        .container {
            width: 90%;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #333;
            border-radius: 10px;
        }
        .header {
            margin: 20px 0;
        }
        .logout-button {
            margin: 20px 0;
        }
        .logout-button button {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        footer {
            background-color: #1e1e1e;
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
            position: absolute;
            bottom: 0;
        }   
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Bem vindo, <u><?= $logado ?></u></h1>
        </div>
        <a href="painel.php" class="logout-button">
            <button type="button">Sair</button>
        </a>
        <div class="users-list">
            <h2>Lista de Usuários</h2>
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Buscar usuário...">
                <button type="submit">Pesquisar</button>
            </form>
            <ul>
                <?php while ($user = $result->fetch_assoc()): ?>
                    <li><?= $user['nome'] ?> - <?= $user['email'] ?></li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 LSGames - Todos os direitos reservados.</p>
    </footer>
</body>
</html>
