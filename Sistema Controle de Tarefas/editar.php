<?php

require_once "conexao.php";
require_once "layout.php"; // session_start() + navbar

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id   = (int)($_GET["id"] ?? 0);
$erro = "";

$stmt = $pdo->prepare("SELECT id, titulo, descricao, status FROM tarefas WHERE id = ? AND usuario_id = ? LIMIT 1");
$stmt->execute([$id, $_SESSION["usuario_id"]]);
$tarefa = $stmt->fetch();

if (!$tarefa) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo    = trim($_POST["titulo"]    ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $status    = $_POST["status"] ?? "pendente";

    if (!in_array($status, ["pendente", "concluida"])) {
        $status = "pendente";
    }

    if ($titulo === "") {
        $erro = "O título é obrigatório.";
    } else {
        $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$titulo, $descricao, $status, $id, $_SESSION["usuario_id"]]);
        header("Location: index.php");
        exit;
    }

    $tarefa["titulo"]    = $titulo;
    $tarefa["descricao"] = $descricao;
    $tarefa["status"]    = $status;
}
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <div class="d-flex align-items-center mb-4">
            <a href="index.php" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="mb-0 fw-bold" style="font-family:'Syne',sans-serif;">
                <i class="bi bi-pencil-square me-2" style="color:#cc0000;"></i>Editar Tarefa
            </h2>
        </div>

        <?php if ($erro): ?>
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <?= htmlspecialchars($erro) ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header py-3">
                <i class="bi bi-pencil me-2"></i>Editar dados da tarefa
            </div>
            <div class="card-body p-4">
                <form method="POST" action="editar.php?id=<?= $id ?>" novalidate>

                    <div class="mb-3">
                        <label for="titulo" class="form-label fw-semibold">
                            Título <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="titulo" name="titulo"
                               value="<?= htmlspecialchars($tarefa['titulo']) ?>"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label fw-semibold">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao"
                                  rows="4"><?= htmlspecialchars($tarefa['descricao']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pendente"  <?= $tarefa['status'] === 'pendente'  ? 'selected' : '' ?>>
                                ⏳ Pendente
                            </option>
                            <option value="concluida" <?= $tarefa['status'] === 'concluida' ? 'selected' : '' ?>>
                                ✅ Concluída
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-floppy me-1"></i>Salvar Alterações
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary px-4">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php require_once "layout_footer.php"; ?>
