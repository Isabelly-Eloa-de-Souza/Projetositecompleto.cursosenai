<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Visitante</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container mt-4 text-center">
    <img src="https://abcdjornal.com.br/wp-content/uploads/2019/10/191004-Visita-Zoo-SBC-Estoril-foto-Omar-Matsmoto28-1.jpg" 
     alt="header-image" class="header-image img-fluid mx-auto d-block" width="600px">
    <hr>
    <nav class="navbar navbar-expand-lg navbar-light bg-light justify-content-center navbar-custom mb-4">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="cadastro.php">Cadastro</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="visualizar_cadastros.php">Visualizar</a>
            </li>
        </ul>
    </nav>
    <h1>Cadastro de Visitante</h1>
</div>

<div class="card mx-auto" style="max-width:600px;">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group">
            <label for="autor">Nome:</label>
            <input type="text" id="autor" name="autor" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="titulo">Data de Inscrição:</label>
            <input type="date" id="titulo" name="titulo" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success btn-block">Cadastrar</button>
    </form>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger mt-3" role="alert">
            <?php echo $erro; ?>
        </div>
    <?php elseif (isset($_SESSION['mensagem']) && !empty($_SESSION['mensagem'])): ?>
        <div class="alert alert-success mt-3" role="alert">
            <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
        </div>
    <?php endif; ?>
</div>

<div class="footer mt-4 py-2 text-center bg-success text-white">
    © 2025 ZooOfical
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
