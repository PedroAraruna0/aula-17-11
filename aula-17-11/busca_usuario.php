<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $senha_cripto = hash('sha256', $senha);

    $comandoSQL = "SELECT `id`, `email` FROM `usuarios` WHERE `email` = '$email' AND `senha` = '$senha_cripto'";

    include 'conexao.php';

    $sth = $conexao->prepare($comandoSQL);
    $sth->execute();

    $resultado = $sth->fetch(PDO::FETCH_ASSOC);

    if( $resultado ) {
        session_start();
        $_SESSION['id'] = $resultado['id'];
        $_SESSION['email'] = $resultado['email'];
        
        header('Location: ola.php');
        exit;
    } else {
        echo "Usuário não encontrado!";
        echo '<br><a href="login_usuario.php">Voltar</a>';
    }
    ?>
</body>
</html>