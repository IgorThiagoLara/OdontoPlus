<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OdontoPlus</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>

<div class="layout">
    <header class="header">
        <div class="logo">
            <i class="fas fa-tooth"></i>
            <h5 class="mb-0">OdontoPlus</h5>
        </div>
    </header>>

    <main class="content">
    
        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
            
            <h3 class="text-center mb-4">Login</h3>

            <form action="../login.php" method="POST">

                <?php if(isset($errors)): ?>
                    <span class="alert alert-danger"><?= $errors['login'] ?? '' ?></span>
                <?php endif ?>

                <div class="mb-3 mt-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Digite seu email" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" name="password" class="form-control" placeholder="Digite sua senha" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Entrar
                </button>
            </form>
        </div>
    </main>
    <footer class="footer">
        <p class="mb-0">Desenvolvido por Igor Thiago &copy; todos os direitos reservados</p>
    </footer>

</div>

</body>
</html>
    