<?php
session_start();
require_once 'aluno.php';
$aluno = isset($_SESSION['aluno_serializado']) ? unserialize($_SESSION['aluno_serializado']) : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mostrar Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'menu.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <?php if ($aluno): ?>
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4>Dados do Aluno</h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Nome:</strong> <?= htmlspecialchars($aluno->nome) ?></p>
                        <p><strong>Data de Nascimento:</strong> <?= date('d/m/Y', strtotime($aluno->nascimento)) ?></p>
                        <p><strong>Curso:</strong> <?= htmlspecialchars($aluno->curso) ?></p>
                        <p><strong>Matrícula:</strong> <?= htmlspecialchars($aluno->matricula) ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center">Nenhum aluno cadastrado ainda.</div>
            <?php endif; ?>
            <div class="text-center mt-4">
                <a href="formulario.php" class="btn btn-primary">Cadastrar Aluno</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>