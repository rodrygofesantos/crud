<?php
// adicionar_aluno.php — Form no padrão do dashboard (GET mostra, POST salva)
require_once "banco_dados.php";
$conn->set_charset("utf8mb4");

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = isset($_POST["matricula"]) ? trim($_POST["matricula"]) : "";
    $nome      = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
    $curso     = isset($_POST["curso"]) ? trim($_POST["curso"]) : "";

    if ($matricula === "" || $nome === "" || $curso === "") {
        header("Location: adicionar_aluno.php?err=Preencha todos os campos.");
        exit;
    }

    // Checa duplicidade
    $check = $conn->prepare("SELECT 1 FROM aluno WHERE matricula = ?");
    $check->bind_param("s", $matricula);
    $check->execute();
    $existe = $check->get_result()->num_rows > 0;
    $check->close();

    if ($existe) {
        $conn->close();
        header("Location: adicionar_aluno.php?err=Já existe um aluno com essa matrícula.");
        exit;
    }

    // Insere
    $stmt = $conn->prepare("INSERT INTO aluno (matricula, nome, curso) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $matricula, $nome, $curso);

    if ($stmt->execute()) {
        $stmt->close(); $conn->close();
        header("Location: index.php?msg=Aluno cadastrado com sucesso.");
        exit;
    } else {
        $stmt->close(); $conn->close();
        header("Location: adicionar_aluno.php?err=Erro ao cadastrar aluno.");
        exit;
    }
}

$conn->close();
$err = isset($_GET['err']) ? $_GET['err'] : "";
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Secretaria • Cadastrar Aluno</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/estilo.css?v=2">
</head>
<body>
<div class="layout">

    <!-- Sidebar (mesma do index) -->
    <aside class="sidebar">
        <div class="brand">Nome da empresa</div>
        <ul class="nav">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="index.php">Alunos</a></li>
            <li><a href="#">Turmas</a></li>
            <li><a href="adicionar_aluno.php" class="active">Cadastrar alunos</a></li>
            <li><a href="#">Alunos desativados</a></li>
            <li><a href="#">Enviar notificações</a></li>
        </ul>
    </aside>

    <!-- Conteúdo -->
    <main class="main">
        <div class="topbar">
            <div class="title">Secretaria</div>
            <div class="user">Olá, <strong>Usuário</strong></div>
        </div>

        <h2 style="margin:4px 0 12px">Cadastrar Aluno</h2>

        <?php if ($err): ?>
            <div class="alert err"><?= h($err) ?></div>
        <?php endif; ?>

        <section class="card">
            <div class="card-header">
                <div class="card-title">Novo cadastro</div>
                <a class="btn btn-outline" href="index.php">Voltar à lista</a>
            </div>

            <div class="card-body">
                <form method="post" action="adicionar_aluno.php" autocomplete="off">
                    <div class="form-row">
                        <div style="min-width:260px; flex:1">
                            <label for="matricula">Matrícula</label>
                            <input class="input" type="text" id="matricula" name="matricula" required>
                        </div>
                        <div style="min-width:260px; flex:2">
                            <label for="nome">Nome</label>
                            <input class="input" type="text" id="nome" name="nome" required>
                        </div>
                        <div style="min-width:260px; flex:2">
                            <label for="curso">Curso</label>
                            <input class="input" type="text" id="curso" name="curso" required>
                        </div>
                    </div>

                    <div class="form-row" style="justify-content:flex-end">
                        <button class="btn" type="submit">Salvar</button>
                        <a class="btn btn-outline" href="index.php">Cancelar</a>
                    </div>
                </form>
            </div>
        </section>

    </main>
</div>
</body>
</html>
