<?php
session_start();

if(!isset($_SESSION['usuario_id'])){
    header("location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h1>
<p>Guarde algumas lembranças</p>


<br><br>

<?php include 'usuario.php'; ?>

<a href="logout.php">Sair</a>
</body>
</html>
