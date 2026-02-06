<footer class="bg-light text-center text-muted py-3 mt-5">
    <small>
        © <?= date('Y') ?> • Sistema de Tarefas
    </small>
</footer>
<?php
if (isset($_SESSION['success'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sucesso',
            text: '<?= $_SESSION['success'] ?>'
        });
    </script>
<?php unset($_SESSION['success']);
endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
    
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.btn-editar').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('modal_id').value = btn.dataset.id;
      document.getElementById('modal_nome_tarefa').value = btn.dataset.nome;
      document.getElementById('modal_custo').value = btn.dataset.custo;
      document.getElementById('modal_data_limite').value = btn.dataset.data;
    });
  });
});
</script>
