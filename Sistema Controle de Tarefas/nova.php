<?php

require_once "conexao.php";
require_once "layout.php"; // session_start() + navbar

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo    = trim($_POST["titulo"]    ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    if ($titulo === "") {
        $erro = "O título é obrigatório.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (?, ?, ?)");
        $stmt->execute([$titulo, $descricao, $_SESSION["usuario_id"]]);
        header("Location: index.php");
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <div class="d-flex align-items-center mb-4">
            <a href="index.php" class="btn btn-sm btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="mb-0 fw-bold" style="font-family:'Syne',sans-serif;">
                <i class="bi bi-plus-square me-2" style="color:#cc0000;"></i>Nova Tarefa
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
                <i class="bi bi-pencil me-2"></i>Preencha os dados da tarefa
            </div>
            <div class="card-body p-4">
                <form method="POST" action="nova.php" novalidate>

                    <div class="mb-3">
                        <label for="titulo" class="form-label fw-semibold">
                            Título <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control form-control-lg" id="titulo" name="titulo"
                               value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>"
                               placeholder="Ex: Estudar para a prova de PHP" required autofocus>
                        <div class="form-text">Campo obrigatório.</div>
                    </div>

                    <div class="mb-4">
                        <label for="descricao" class="form-label fw-semibold">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao"
                                  rows="4"
                                  placeholder="Detalhes adicionais sobre a tarefa (opcional)..."><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-floppy me-1"></i>Salvar Tarefa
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
