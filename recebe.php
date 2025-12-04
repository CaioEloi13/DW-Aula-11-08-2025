<?php
session_start();
require_once 'aluno.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aluno = new Aluno(
        $_POST['nome'],
        $_POST['nascimento'],
        $_POST['curso'],
        $_POST['matricula']
    );
    $_SESSION['aluno_serializado'] = serialize($aluno);
    header('Location: recebe.php');
    exit;
}

$aluno = isset($_SESSION['aluno_serializado']) ? unserialize($_SESSION['aluno_serializado']) : null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aluno Salvo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include 'menu.php'; ?>

<div class="container py-5">
    <div class="text-center">
        <h2>Aluno salvo com sucesso!</h2>
        <?php if ($aluno): ?>
            <button type="button" class="btn btn-success btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#alunoModal">
                Mostrar Dados do Aluno
            </button>
        <?php endif; ?>
        <div class="mt-4">
            <a href="formulario.php" class="btn btn-outline-primary">Cadastrar outro</a>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="alunoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Dados do Aluno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Nome:</strong> <?= htmlspecialchars($aluno->nome) ?></p>
                <p><strong>Nascimento:</strong> <?= date('d/m/Y', strtotime($aluno->nascimento)) ?></p>
                <p><strong>Curso:</strong> <?= htmlspecialchars($aluno->curso) ?></p>
                <p><strong>Matrícula:</strong> <?= htmlspecialchars($aluno->matricula) ?></p>
                <p><strong>Idade:</strong> <?= $aluno->idade() ?> anos</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>