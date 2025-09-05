<!-- <?php include'../config.php';?>conexão com o banco -->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificados</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <script type="text/javascript" src="assets/js/bootstrap5.min.js"></script>
    <script type="text/javascript" src="assets/js/script.js"></script>
</head>
<body>
    <nav class="navbar bg-dark border-bottom border-body" data-bs-theme="dark">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="./" class="navbar-brand">Classificados</a>
            </div>
            <div>
                <ul class="nav navbra-nav navbar-right">
                    <?php if(isset($_SESSION['cLogin']) && !empty($_SESSION['cLogin'])):?>
                        <li><a href="meus-anuncios.php" class="navbar-brand">Meus Anúncios</a></li>
                        <li><a href="sair.php" class="navbar-brand">Sair</a></li>
                    <?php else: ?>
                        <li><a href="cadastre-se.php" class="navbar-brand">Cadastre-se</a></li>
                        <li><a href="login.php" class="navbar-brand">Login</a></li>
                    <?php endif;?>
                </ul>
            </div>
        </div>
    </nav>