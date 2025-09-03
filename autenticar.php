<?php
session_start();
include("conexao.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

// Verifica professor
$sql = "SELECT * FROM Professor WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user && $senha === $user['senha']) {  // compara texto puro
    $_SESSION['usuario'] = $user['nome'];
    $_SESSION['tipo'] = "professor";
    header("Location: dashboard.php");
    exit;
}

// Verifica aluno
$sql2 = "SELECT * FROM Aluno WHERE email = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $email);
$stmt2->execute();
$result2 = $stmt2->get_result();
$user2 = $result2->fetch_assoc();

if($user2 && $senha === $user2['senha']) {  // compara texto puro
    $_SESSION['usuario'] = $user2['nome'];
    $_SESSION['tipo'] = "aluno";
    header("Location: dashboard.php");
    exit;
}

// Se não encontrou
echo "<script>alert('Email ou senha incorretos!');window.location='login.php';</script>";
?>

