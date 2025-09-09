<?php
// editar_aluno.php — exibe formulário (GET) e atualiza (POST) no layout do dashboard
require_once "banco_dados.php";
$conn->set_charset("utf8mb4");

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// ---------- POST: atualizar ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matricula = isset($_POST["matricula"]) ? trim($_POST["matricula"]) : "";
    $nome      = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
    $curso     = isset($_POST["curso"]) ? trim($_POST["curso"]) : "";

    if ($matricula === "" || $nome === "" || $curso === "") {
        $conn->close();
        header("Location: editar_aluno.php?matricula=".urlencode($matricula)."&err=Preencha todos os campos.");
        exit;
    }

    $stmt = $conn->prepare("UPDATE aluno SET nome = ?, curso = ? WHERE matricula = ?");
    if(!$stmt){ $conn->close(); header("Location: editar_aluno.php?matricula=".urlencode($matricula)."&err=Erro ao preparar atualização."); exit; }
    $stmt->bind_param("sss", $nome, $curso, $matricula);

    if ($stmt->execute()) {
        $stmt->close(); $conn->close();
        header("Location: index.php?msg=Aluno atualizado com sucesso.");
        exit;
    } else {
        $stmt->close(); $conn->close();
        header("Location: editar_aluno.php?matricula=".urlencode($matricula)."&err=Erro ao atualizar.");
        exit;
    }
}

// ---------- GET: carregar dados ----------
$matricula = isset($_GET["matricula"]) ? trim($_GET["matricula"]) : "";
if ($matricula === "") { $conn->close(); header("Location: index.php?err=Matrícula não informada."); exit; }

$stmt = $conn->prepare("SELECT matricula, nome, curso FROM aluno WHERE matricula = ?");
if(!$stmt){ $conn->close(); header("Location: index.php?err=Erro ao preparar consulta."); exit; }
$stmt->bind_param("s", $matricula);
$stmt->execute();
$res   = $stmt->get_result();
$aluno = $res->fetch_assoc();
$stmt->close();
$conn->close();

if (!$aluno) { header("Location: index.php?err=Aluno não encontrado."); exit; }

$err = isset($_GET['err']) ? $_GET['err'] : "";
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Secretaria • Editar Aluno</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/estilo.css?v=4">
</head>
<body>
<div class="layout">

    <!-- Sidebar (igual às outras páginas) -->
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

    <!-- Conteúdo -->
    <main class="main">
        <div class="topbar">
            <div class="title">Secretaria</div>
            <div class="user">Olá, <strong>Usuário</strong></div>
        </div>

        <h2 style="margin:4px 0 12px">Editar Aluno</h2>
        <?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>

        <section class="card">
            <div class="card-header">
                <div class="card-title">Atualizar cadastro</div>
                <a class="btn btn-outline" href="index.php">Voltar à lista</a>
            </div>

            <div class="card-body">
                <form method="post" action="editar_aluno.php" autocomplete="off">
                    <div class="form-row">
                        <div style="min-width:260px; flex:1">
                            <label for="matricula">Matrícula</label>
                            <input class="input" type="text" id="matricula" name="matricula" value="<?= h($aluno['matricula']) ?>" readonly>
                        </div>
                        <div style="min-width:260px; flex:2">
                            <label for="nome">Nome</label>
                            <input class="input" type="text" id="nome" name="nome" value="<?= h($aluno['nome']) ?>" required>
                        </div>
                        <div style="min-width:260px; flex:2">
                            <label for="curso">Curso</label>
                            <input class="input" type="text" id="curso" name="curso" value="<?= h($aluno['curso']) ?>" required>
                        </div>
                    </div>

                    <div class="form-row" style="justify-content:flex-end">
                        <button class="btn" type="submit">Salvar alterações</button>
                        <a class="btn btn-outline" href="index.php">Cancelar</a>
                    </div>
                </form>
            </div>
        </section>
    </main>

</div>
</body>
</html>
