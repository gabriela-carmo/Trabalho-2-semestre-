<?php
// Roteador simples
$page = $_GET['page'] ?? null;

if ($page === null) {
    // Página inicial
    include __DIR__ . '/../views/includes/header.php';
    echo '<div class="card"><h2>Bem-vindo ao Sistema de Gerenciamento Escolar</h2><p>Use o menu para navegar entre Alunos, Professores e Disciplinas.</p></div>';
    include __DIR__ . '/../views/includes/footer.php';
    exit;
}

$allowed = ['alunos','professores','disciplinas'];

if (!in_array($page, $allowed)) {
    echo 'Página inválida';
    exit;
}

$map = [
    'alunos' => 'AlunoController.php',
    'professores' => 'ProfessorController.php',
    'disciplinas' => 'DisciplinaController.php'
];

if (!array_key_exists($page, $map)) {
    echo 'Página inválida';
    exit;
}

$controller = __DIR__ . "/../controllers/" . $map[$page];

if(file_exists($controller)) {
    require $controller;
} else {
    echo 'Controller não encontrado: ' . htmlspecialchars($controller);
}

