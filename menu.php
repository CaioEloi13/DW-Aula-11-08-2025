<?php
$pagina = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="formulario.php">Sistema Aluno</a>
        <div class="navbar-nav">
            <a class="nav-link <?= $pagina=='formulario.php'?'active':'' ?>" href="formulario.php">Cadastrar</a>
            <a class="nav-link <?= $pagina=='mostra.php'?'active':'' ?>" href="mostra.php">Mostrar</a>
            <a class="nav-link <?= $pagina=='mostra_idade.php'?'active':'' ?>" href="mostra_idade.php">Idade</a>
            <a class="nav-link" href="sair.php">Sair</a>
        </div>
    </div>
</nav>