<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coletar dados do formulário
    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $idade = intval($_POST['idade']);
    $matricula = mysqli_real_escape_string($conn, $_POST['matricula']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);
    $id_turma = intval($_POST['id_turma']);
    
    // Verificar se a matrícula já existe
    $check_matricula = "SELECT * FROM Aluno WHERE matricula = '$matricula'";
    $result_matricula = $conn->query($check_matricula);
    
    if ($result_matricula->num_rows > 0) {
        $erro = "Matrícula já cadastrada!";
    } else {
        // Verificar se o email já existe
        $check_email = "SELECT * FROM Aluno WHERE email = '$email'";
        $result_email = $conn->query($check_email);
        
        if ($result_email->num_rows > 0) {
            $erro = "Email já cadastrado!";
        } else {
            // Inserir novo aluno no banco de dados
            $sql = "INSERT INTO Aluno (nome, idade, matricula, email, senha, id_turma) 
                    VALUES ('$nome', $idade, '$matricula', '$email', '$senha', $id_turma)";
            
            if ($conn->query($sql)) {
                $sucesso = "Aluno cadastrado com sucesso!";
                // Limpar os campos do formulário
                $_POST = array();
            } else {
                $erro = "Erro ao cadastrar aluno: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Aluno - Sistema Escolar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            padding: 30px;
            width: 100%;
            max-width: 500px;
            background-color: #fff;
        }
        .card h2 {
            margin-bottom: 20px;
            color: #2575fc;
            text-align: center;
        }
        .btn-primary {
            background-color: #2575fc;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1a67e8;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .navbar {
            background-color: #2575fc;
            padding: 10px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
            font-weight: bold;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="navbar">Sistema Escolar - Cadastro</div>
    
    <h2>Cadastro de Novo Aluno</h2>
    
    <?php if (isset($sucesso)): ?>
        <div class="alert alert-success">
            <?php echo $sucesso; ?>
            <div class="mt-2">
                <a href="login.php" class="btn btn-success btn-sm">Fazer Login</a>
            </div>
        </div>
    <?php endif; ?>
    
    <?php if (isset($erro)): ?>
        <div class="alert alert-danger"><?php echo $erro; ?></div>
    <?php endif; ?>
    
    <form action="cadastrar_aluno.php" method="POST">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome Completo:</label>
            <input type="text" name="nome" id="nome" class="form-control" 
                   placeholder="Digite o nome completo" 
                   value="<?php echo isset($_POST['nome']) ? $_POST['nome'] : ''; ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="idade" class="form-label">Idade:</label>
            <input type="number" name="idade" id="idade" class="form-control" 
                   placeholder="Digite a idade" min="10" max="25" 
                   value="<?php echo isset($_POST['idade']) ? $_POST['idade'] : ''; ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="matricula" class="form-label">Matrícula:</label>
            <input type="text" name="matricula" id="matricula" class="form-control" 
                   placeholder="Número de matrícula" 
                   value="<?php echo isset($_POST['matricula']) ? $_POST['matricula'] : ''; ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" name="email" id="email" class="form-control" 
                   placeholder="email@exemplo.com" 
                   value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="senha" class="form-label">Senha:</label>
            <input type="password" name="senha" id="senha" class="form-control" 
                   placeholder="Crie uma senha" required>
        </div>
        
        <div class="mb-3">
            <label for="id_turma" class="form-label">Turma:</label>
            <select name="id_turma" id="id_turma" class="form-control" required>
                <option value="">Selecione uma turma</option>
                <?php
                // Buscar turmas disponíveis
                $sql = "SELECT id_turma, nome_turma FROM Turma";
                $result = $conn->query($sql);
                
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $selected = (isset($_POST['id_turma']) && $_POST['id_turma'] == $row['id_turma']) ? 'selected' : '';
                        echo "<option value='" . $row['id_turma'] . "' $selected>" . $row['nome_turma'] . "</option>";
                    }
                } else {
                    echo "<option value=''>Nenhuma turma disponível</option>";
                }
                ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary w-100">Cadastrar Aluno</button>
    </form>
    
    <div class="login-link">
        <a href="login.php">Já tem uma conta? Faça login aqui</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// Fechar conexão
if (isset($conn)) {
    $conn->close();
}
?>