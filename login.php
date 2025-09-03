<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Escola</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #ff7f50, #ffb347);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            padding: 30px;
            width: 100%;
            max-width: 400px;
            background-color: #fff;
        }
        .card h2 {
            margin-bottom: 20px;
            color: #ff7f50;
            text-align: center;
        }
        .btn-login {
            background-color: #ff7f50;
            border: none;
        }
        .btn-login:hover {
            background-color: #ff6347;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Login Escolar</h2>
    <form action="autenticar.php" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="seuemail@exemplo.com" required>
        </div>
        <div class="mb-3">
            <label for="senha" class="form-label">Senha:</label>
            <input type="password" name="senha" id="senha" class="form-control" placeholder="********" required>
        </div>
        <button type="submit" class="btn btn-login w-100">Entrar</button>
    </form>
    
    <div class="register-link">
        <p>Não tem uma conta? <a href="cadastrar_aluno.php">Cadastre-se como aluno</a></p>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>