<?php
session_start();
include("conexao.php");

// Verifica se o usuário está logado
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$tipo_usuario = $_SESSION['tipo'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Escola</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .navbar { background-color: #ff7f50; }
        .navbar-brand, .nav-link, .logout-btn { color: white !important; }
        .nav-link.active { font-weight: bold; border-bottom: 2px solid white; }
        .card { margin-top: 20px; }
        table { background: white; border-radius: 5px; }
        th { background-color: #ff7f50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Dashboard Escola</a>
        <div class="d-flex">
            <span class="me-3">Olá, <?php echo $usuario; ?></span>
            <a class="btn btn-outline-light logout-btn" href="logout.php">Sair</a>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Abas -->
    <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="alunos-tab" data-bs-toggle="tab" data-bs-target="#alunos" type="button" role="tab">Alunos</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="professores-tab" data-bs-toggle="tab" data-bs-target="#professores" type="button" role="tab">Professores</button>
        </li>
    </ul>

    <!-- Conteúdo das abas -->
    <div class="tab-content">
        <!-- Alunos -->
        <div class="tab-pane fade show active" id="alunos" role="tabpanel">
            <div class="card p-3">
                <h4>Lista de Alunos</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Idade</th>
                            <th>Matrícula</th>
                            <th>Email</th>
                            <th>Turma</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT a.id_aluno, a.nome, a.idade, a.matricula, a.email, t.nome_turma
                                FROM Aluno a
                                LEFT JOIN Turma t ON a.id_turma = t.id_turma";
                        $res = $conn->query($sql);
                        if($res->num_rows > 0){
                            while($row = $res->fetch_assoc()){
                                echo "<tr>
                                        <td>{$row['id_aluno']}</td>
                                        <td>{$row['nome']}</td>
                                        <td>{$row['idade']}</td>
                                        <td>{$row['matricula']}</td>
                                        <td>{$row['email']}</td>
                                        <td>{$row['nome_turma']}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Nenhum aluno cadastrado</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Professores -->
        <div class="tab-pane fade" id="professores" role="tabpanel">
            <div class="card p-3">
                <h4>Lista de Professores</h4>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Especialidade</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM Professor";
                        $res = $conn->query($sql);
                        if($res->num_rows > 0){
                            while($row = $res->fetch_assoc()){
                                echo "<tr>
                                        <td>{$row['id_professor']}</td>
                                        <td>{$row['nome']}</td>
                                        <td>{$row['especialidade']}</td>
                                        <td>{$row['email']}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>Nenhum professor cadastrado</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
