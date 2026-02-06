<?php
include_once __DIR__ . '/components/header.php';
?>
<main class="flex-fill">
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="/tarefas/adicionar" class="btn btn-primary">Adicionar tarefa</a>
        </div>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Nome</th>
                    <th scope="col">Custo</th>
                    <th scope="col">Data limite</th>
                    <th scope="col">Ordem</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>

            <tbody>
                <?php $custoTotal = 0;?>
                <?php 
                
                foreach ($tarefas as $tarefa): 
                    $custoTotal += (float) $tarefa['custo'];
                ?>
                <!--mudar a cor caso maior que 1000-->
                    <tr <?php
                        if($tarefa['custo'] >= 1000){
                           echo 'class="table-warning"';
                        }?>>
                        
                        <td><?= $tarefa['nome_tarefa'] ?></td>
                        <td>R$ <?= number_format($tarefa['custo'], 2, ',', '.') ?></td>
                        <td><?= date('d/m/Y', strtotime($tarefa['data_limite'])) ?></td>
                        <td>
                            <form action="/tarefas/mover" method="POST" class="d-inline">
                                <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                                <input type="hidden" name="direcao" value="-1">
                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Subir">▲</button>
                            </form>

                            <?= $tarefa['ordem_exibicao'] ?>

                            <form action="/tarefas/mover" method="POST" class="d-inline">
                                <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                                <input type="hidden" name="direcao" value="1">
                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Descer">▼</button>
                            </form>
                        </td>
                        <td>
                            <!--Excluir-->
                            <form action="/tarefas/excluir" method="POST" class="d-inline">
                                <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta tarefa?')">
                                    Excluir
                                </button>
                            </form>
                            <!--Editar-->
                            <button
                                type="button"
                                class="btn btn-warning btn-sm btn-editar"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditar"
                                data-id="<?= $tarefa['id'] ?>"
                                data-nome="<?= htmlspecialchars($tarefa['nome_tarefa'], ENT_QUOTES, 'UTF-8') ?>"
                                data-custo="<?= $tarefa['custo'] ?>"
                                data-data="<?= $tarefa['data_limite'] ?>">
                                Editar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h4>Custo total: R$ <?= number_format($custoTotal) ?></h4>
    </div>
</main>
<!--Modal editar tarefa-->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditar" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">
            <div class="container mt-3" style="text-align:center">
                <h3>Editar tarefa</h3>
            </div>
            <form action="/tarefas/editar" method="POST">
                <input type="hidden" name="id" id="modal_id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome tarefa</label>
                        <input type="text" class="form-control" id="modal_nome_tarefa" name="nome_tarefa">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Custo da tarefa</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="modal_custo" name="custo">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Data limite</label>
                        <input type="date" min="<?= date('Y-m-d') ?>" class="form-control" id="modal_data_limite" name="data_limite">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php
include_once __DIR__ . '/components/footer.php';
?>