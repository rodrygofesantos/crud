<?php
// index.php — Dashboard de alunos
require_once "banco_dados.php";
$conn->set_charset("utf8mb4");

// Parâmetros
$q   = isset($_GET['q']) ? trim($_GET['q']) : "";
$campo = isset($_GET['campo']) ? $_GET['campo'] : "nome"; // nome|curso|matricula
$valid_campos = ["nome","curso","matricula"];
if (!in_array($campo, $valid_campos, true)) $campo = "nome";

$ord = isset($_GET['ord']) ? $_GET['ord'] : "nome";
$valid_ords = ["matricula","nome","curso"];
if (!in_array($ord, $valid_ords, true)) $ord = "nome";

// SQL
$sql = "SELECT matricula, nome, curso FROM aluno";
$params = []; $types = "";

if ($q !== "") {
    $sql .= " WHERE {$campo} LIKE ?";
    $params = ["%{$q}%"]; $types = "s";
}
$sql .= " ORDER BY {$ord} ASC";

$stmt = $conn->prepare($sql);
if (!$stmt) { http_response_code(500); die("Erro ao preparar consulta."); }
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$alunos = [];
while ($row = $res->fetch_assoc()) $alunos[] = $row;

$stmt->close();
$conn->close();

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$msg = isset($_GET['msg']) ? $_GET['msg'] : "";
$err = isset($_GET['err']) ? $_GET['err'] : "";
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Secretaria • Alunos</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/estilo.css?v=4">
</head>
<body>
<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">Nome da empresa</div>
        <ul class="nav">
            <li><a href="index.php" class="active">Dashboard</a></li>
            <li><a href="index.php">Alunos</a></li>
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

        <!-- Badges -->
        <div class="badges">
            <div class="badge green">Alunos matriculados <strong><?= count($alunos) ?></strong></div>
            <div class="badge red">Alunos Desativados <strong>0</strong></div>
            <div class="badge blue">Turmas Cadastradas <strong>3</strong></div>
        </div>

        <h2 style="margin:4px 0 12px">Alunos</h2>

        <!-- Filtro -->
        <form class="card" method="get" action="index.php" style="margin-bottom:16px">
            <div class="card-body">
                <div class="form-row">
                    <div style="flex:1; min-width:260px">
                        <label for="q">Campo de busca</label>
                        <input class="input" type="text" id="q" name="q" placeholder="Digite a busca..." value="<?= h($q) ?>">
                    </div>
                    <div>
                        <label for="campo">Buscar por:</label>
                        <select class="select" id="campo" name="campo">
                            <option value="nome" <?= $campo==='nome'?'selected':'' ?>>Nome do aluno</option>
                            <option value="matricula" <?= $campo==='matricula'?'selected':'' ?>>Matrícula</option>
                            <option value="curso" <?= $campo==='curso'?'selected':'' ?>>Curso</option>
                        </select>
                    </div>
                    <div>
                        <label for="ord">Ordenar por:</label>
                        <select class="select" id="ord" name="ord">
                            <option value="nome" <?= $ord==='nome'?'selected':'' ?>>Nome</option>
                            <option value="matricula" <?= $ord==='matricula'?'selected':'' ?>>Matrícula</option>
                            <option value="curso" <?= $ord==='curso'?'selected':'' ?>>Curso</option>
                        </select>
                    </div>
                    <div style="align-self:flex-end; display:flex; gap:10px">
                        <button class="btn btn-outline" type="submit">Aplicar</button>
                        <a class="btn btn-outline" href="index.php">Limpar</a>
                        <a class="btn" href="adicionar_aluno.php">+ Cadastrar aluno</a>
                    </div>
                </div>
            </div>
        </form>

        <?php if ($msg): ?><div class="alert ok"><?= h($msg) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>

        <!-- Card da Lista -->
        <section class="card">
            <div class="card-header">
                <div class="card-title">Alunos Matriculados</div>
                <div style="display:flex; gap:10px">
                    <button class="btn btn-danger" type="button">Desativar Alunos</button>
                    <button class="btn btn-outline" type="button" onclick="location.reload()">Atualizar lista ⟳</button>
                </div>
            </div>
            <div class="card-body" style="padding:0">
                <?php if (empty($alunos)): ?>
                    <div style="padding:16px;color:var(--muted)">Nenhum aluno encontrado.</div>
                <?php else: ?>
                    <table class="table" aria-label="Alunos">
                        <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Matrícula</th>
                            <th>Turma</th>
                            <th style="width:1%">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($alunos as $a): ?>
                            <tr>
                                <td style="font-weight:700"><?= h($a['nome']) ?></td>
                                <td><?= h($a['matricula']) ?></td>
                                <td><?= h($a['curso']) ?></td>
                                <td>
                                    <div class="actions">
                                        <form method="get" action="editar_aluno.php">
                                            <input type="hidden" name="matricula" value="<?= h($a['matricula']) ?>">
                                            <button class="btn btn-outline" type="submit">Editar</button>
                                        </form>
                                        <!-- agora exclusão abre a página de confirmação -->
                                        <form method="get" action="excluir_aluno.php">
                                            <input type="hidden" name="matricula" value="<?= h($a['matricula']) ?>">
                                            <button class="btn btn-danger" type="submit">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>
    </main>

</div>
</body>
</html>
