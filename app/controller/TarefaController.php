<?php

require_once __DIR__ . '/../model/Tarefa.php';
class TarefaController
{
    public $conn;
    private $tarefaModel;
    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->tarefaModel = new Tarefa($conn);
    }

    public function index()
    {
        $tarefas = $this->tarefaModel->tarefas();
        require __DIR__ . '/../view/ListagemTarefas.php';
    }

    public function paginaAdicionarTarefa()
    {
        require __DIR__ . '/../view/AdicionarTarefa.php';
    }

    public function salvar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome_tarefa = $_POST['nome_tarefa'] ?? '';
            $custo = $_POST['custo'] ?? 0;
            $data_limite = $_POST['data_limite'] ?? '';

            //validação simples
            if (empty($nome_tarefa) || $custo < 0 || empty($data_limite)) {
                header('Location: /');
                exit;
            }
            
            $hoje = date('Y-m-d');

            if ($data_limite < $hoje) {
                die("A data limite não pode ser menor que a data atual");
            }

            $salvar = $this->tarefaModel->adicionar($nome_tarefa, $custo, $data_limite);
            
            if($salvar){
                $_SESSION['success'] = 'Tarefa adicionada com sucesso';
            }else{
                $_SESSION['error'] = 'Erro ao salvar a tefera';
            }
            header('Location: /');
            exit;
        }
    }

    public function excluir()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'] ?? null;
            $excluir = $this->tarefaModel->deletar($id);
            if($excluir){
                $_SESSION['success'] = 'Tarefa excluida com sucesso';
            }else{
                $_SESSION['error'] = 'Erro ao excluir a tefera';
            }
            header('Location: /');
            exit;
        }
    }

    public function editar()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'];
            $nome_tarefa = $_POST['nome_tarefa'] ?? '';
            $custo = $_POST['custo'] ?? 0;
            $data_limite = $_POST['data_limite'] ?? '';
            
            if(empty($nome_tarefa) || $custo < 0 || empty($data_limite)){
                header('Location: /');
                exit;
            }
            
            $hoje = date('Y-m-d');

            if ($data_limite < $hoje) {
                die("A data limite não pode ser menor que a data atual");
            }
            
            $editar = $this->tarefaModel->atualizar($id, $nome_tarefa, $custo, $data_limite);
            if($editar){
                $_SESSION['success'] = 'Tarefa editada com sucesso';
            }else{
                $_SESSION['error'] = 'Erro ao editar a tarefa';
            }
            header('Location: /');
            exit;
        }
    }

    public function listar()
    {
        $tarefas = $this->tarefaModel->tarefas();
        require __DIR__ . '/../view/ListagemTarefas.php';
    }

    public function mover()
    {
        $id = $_POST['id'] ?? null;
        $direcao = $_POST['direcao'] ?? null;

        if(!$id || !in_array($direcao, [1,-1])){
            header('Location: /');
            exit;
        }
        $this->tarefaModel->moverOrdem($id, $direcao);
        header('Location: /');
        exit;
    }

}
?>