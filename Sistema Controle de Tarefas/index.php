<?php

require_once "conexao.php";
require_once "layout.php"; // inclui session_start(), navbar e abre <div class="container">

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, titulo, descricao, status, criado_em FROM tarefas WHERE usuario_id = ? ORDER BY criado_em DESC");
$stmt->execute([$_SESSION["usuario_id"]]);
$tarefas = $stmt->fetchAll();
?>

<!-- Cabeçalho da página -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold" style="font-family:'Syne',sans-serif;">
            <i class="bi bi-list-task me-2" style="color:#cc0000;"></i>Minhas Tarefas
        </h2>
        <small class="text-muted">
            <?= count($tarefas) ?> tarefa(s) encontrada(s)
        </small>
    </div>
    <a href="nova.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nova Tarefa
    </a>
</div>

<?php if (empty($tarefas)): ?>
<!-- Estado vazio -->
<div class="card text-center py-5">
    <div class="card-body">
        <i class="bi bi-inbox display-4 text-muted mb-3 d-block"></i>
        <h5 class="text-muted">Nenhuma tarefa cadastrada ainda.</h5>
        <a href="nova.php" class="btn btn-primary mt-2">
            <i class="bi bi-plus-lg me-1"></i>Criar primeira tarefa
        </a>
    </div>
</div>

<?php else: ?>
<!-- Tabela de tarefas -->
<div class="card">
    <div class="card-header d-flex align-items-center gap-2 py-3">
        <i class="bi bi-table"></i> Lista de Tarefas
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:35%">Título</th>
                    <th style="width:15%">Status</th>
                    <th style="width:20%">Criado em</th>
                    <th style="width:30%" class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tarefas as $t): ?>
                <tr>
                    <td>
                        <span class="fw-semibold"><?= htmlspecialchars($t['titulo']) ?></span>
                        <?php if ($t['descricao']): ?>
                        <br><small class="text-muted"><?= htmlspecialchars(mb_strimwidth($t['descricao'], 0, 60, '…')) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($t['status'] === 'concluida'): ?>
                            <!-- Badge VERDE para concluída -->
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="bi bi-check-circle me-1"></i>Concluída
                            </span>
                        <?php else: ?>
                            <!-- Badge AMARELO para pendente -->
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                <i class="bi bi-clock me-1"></i>Pendente
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <small><?= date('d/m/Y H:i', strtotime($t['criado_em'])) ?></small>
                    </td>
                    <td class="text-center">
                        <!-- Botão Editar -->
                        <a href="editar.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>

                        <?php if ($t['status'] === 'pendente'): ?>
                        <!-- Botão Concluir (só aparece se pendente) -->
                        <a href="concluir.php?id=<?= $t['id'] ?>"
                           class="btn btn-sm btn-outline-success me-1"
                           title="Marcar como concluída"
                           onclick="return confirm('Marcar como concluída?')">
                            <i class="bi bi-check-lg"></i> Concluir
                        </a>
                        <?php endif; ?>

                        <!-- Botão Excluir -->
                        <a href="excluir.php?id=<?= $t['id'] ?>"
                           class="btn btn-sm btn-outline-danger"
                           title="Excluir tarefa"
                           onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">
                            <i class="bi bi-trash3"></i> Excluir
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once "layout_footer.php"; ?>
