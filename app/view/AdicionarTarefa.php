<?php include_once __DIR__ . '/components/header.php'?>
<main  class="flex-fill">
    <div class="container mt-5">
        <form action="/tarefas/salvar" method="POST">
            <div class="mb-3">
                <label class="form-label">Nome tarefa</label>
                <input type="text" class="form-control" id="nome_tarefa"
                    placeholder="Nome tarefa" name="nome_tarefa">
            </div>
            <div class="mb-3">
                <label class="form-label">Custo da tarefa</label>
                <input type="number" step="0.01" min="0" class="form-control" id="custo" name="custo"
                    placeholder="Custo">
            </div>
            <div class="mb-3">
                <label class="form-label">Data limite</label>
                <input type="date" class="form-control" id="data_limite" name="data_limite"
                    placeholder="Data limite">
            </div>
            <button type="submit" class="btn btn-primary">Adicionar tarefa</button>
        </form>
    </div>
</main>
<?php include_once __DIR__ . '/components/footer.php'?>