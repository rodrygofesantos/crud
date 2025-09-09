<?php
// excluir_aluno.php — página de confirmação + remoção
require_once "banco_dados.php";
$conn->set_charset("utf8mb4");

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// ----- POST: executa exclusão -----
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = isset($_POST["matricula"]) ? trim($_POST["matricula"]) : "";
    if ($matricula === "") {
        $conn->close();
        header("Location: index.php?err=Matrícula não informada.");
        exit;
    }

    // Confere existência (opcional, mas dá feedback melhor)
    $chk = $conn->prepare("SELECT 1 FROM aluno WHERE matricula = ?");
    $chk->bind_param("s", $matricula);
    $chk->execute();
    $exists = $chk->get_result()->num_rows > 0;
    $chk->close();

    if (!$exists) {
        $conn->close();
        header("Location: index.php?err=Aluno não encontrado.");
        exit;
    }

    $del = $conn->prepare("DELETE FROM aluno WHERE matricula = ?");
    $del->bind_param("s", $matricula);
    if ($del->execute()) {
        $del->close(); $conn->close();
        header("Location: index.php?msg=Aluno excluído com sucesso.");
        exit;
    } else {
        $del->close(); $conn->close();
        header("Location: index.php?err=Erro ao excluir aluno.");
        exit;
    }
}

// ----- GET: mostra confirmação -----
$matricula = isset($_GET["matricula"]) ? trim($_GET["matricula"]) : "";
if ($matricula === "") {
    $conn->close();
    header("Location: index.php?err=Matrícula não informada.");
    exit;
}

$stmt = $conn->prepare("SELECT matricula, nome, curso FROM aluno WHERE matricula = ?");
$stmt->bind_param("s", $matricula);
$stmt->execute();
$res  = $stmt->get_result();
$aluno = $res->fetch_assoc();
$stmt->close();
$conn->close();

if (!$aluno) {
    header("Location: index.php?err=Aluno não encontrado.");
    exit;
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Secretaria • Excluir Aluno</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/estilo.css?v=3">
</head>
<body>
<div class="layout">

    <!-- Sidebar (mesmo padrão do index) -->
    <aside class="sidebar">
        <div class="brand">Nome da empresa</div>
        <ul class="nav">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="index.php" class="active">Alunos</a></li>
            <li><a href="#">Turmas</a></li>
            <li><a href="adicionar_aluno.php">Cadastrar alunos</a></li>
            <li><a href="#">Alunos desativados</a></li>
            <li><a href="#">Enviar notificações</a></li>
        </ul>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="title">Secretaria</div>
            <div class="user">Olá, <strong>Usuário</strong></div>
        </div>

        <h2 style="margin:4px 0 12px">Excluir Aluno</h2>

        <section class="card">
            <div class="card-header">
                <div class="card-title">Confirmação de exclusão</div>
                <a class="btn btn-outline" href="index.php">Voltar à lista</a>
            </div>

            <div class="card-body">
                <p style="margin-bottom:12px;color:#b91c1c;font-weight:700">
                    Esta ação não pode ser desfeita.
                </p>

                <div class="form-row" style="margin-bottom:16px">
                    <div style="min-width:260px;flex:1">
                        <label>Matrícula</label>
                        <input class="input" type="text" value="<?= h($aluno['matricula']) ?>" readonly>
                    </div>
                    <div style="min-width:260px;flex:2">
                        <label>Nome</label>
                        <input class="input" type="text" value="<?= h($aluno['nome']) ?>" readonly>
                    </div>
                    <div style="min-width:260px;flex:2">
                        <label>Curso</label>
                        <input class="input" type="text" value="<?= h($aluno['curso']) ?>" readonly>
                    </div>
                </div>

                <form method="post" action="excluir_aluno.php" onsubmit="return confirm('Confirma excluir definitivamente este aluno?');">
                    <input type="hidden" name="matricula" value="<?= h($aluno['matricula']) ?>">
                    <div class="form-row" style="justify-content:flex-end">
                        <a class="btn btn-outline" href="index.php">Cancelar</a>
                        <button class="btn btn-danger" type="submit">Excluir definitivamente</button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
</body>
</html>
