<?php
class Tarefa
{
    public $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function tarefas()
    {
        $sql = "SELECT * FROM tarefas ORDER BY ordem_exibicao";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function adicionar($nome_tarefa, $custo, $data_limite)
    {
        try {
            $sql = "INSERT INTO tarefas (nome_tarefa, custo, data_limite, ordem_exibicao)
            SELECT ?, ?, ?, COALESCE(MAX(ordem_exibicao), 0) + 1
            FROM tarefas";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$nome_tarefa, $custo, $data_limite]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function atualizar($id, $nome_tarefa, $custo, $data_limite)
    {
        try {
            $sql = "UPDATE tarefas SET nome_tarefa = ?,
            custo = ?, data_limite = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$nome_tarefa, $custo,  $data_limite, $id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function moverOrdem($id, $direcao)
    {
        try {
            $sql = "SELECT id, ordem_exibicao FROM tarefas WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            $tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$tarefa) return false;

            $ordemAtual = (int)$tarefa['ordem_exibicao'];

            // vizinha
            if ((int)$direcao === 1) {
                // descer
                $sql = "SELECT id, ordem_exibicao
                    FROM tarefas
                    WHERE ordem_exibicao > ?
                    ORDER BY ordem_exibicao ASC
                    LIMIT 1";
            } else {
                // subir
                $sql = "SELECT id, ordem_exibicao
                    FROM tarefas
                    WHERE ordem_exibicao < ?
                    ORDER BY ordem_exibicao DESC
                    LIMIT 1";
            }

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$ordemAtual]);
            $vizinha = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$vizinha) return false;

            $idVizinha = (int)$vizinha['id'];
            $ordemVizinha = (int)$vizinha['ordem_exibicao'];

            // Troca de valores
            $this->conn->beginTransaction();

            $sql = "UPDATE tarefas
                SET ordem_exibicao = CASE
                    WHEN id = ? THEN ?
                    WHEN id = ? THEN ?
                    ELSE ordem_exibicao
                END
                WHERE id IN (?, ?)";

            $stmt = $this->conn->prepare($sql);
            $ok = $stmt->execute([$id, $ordemVizinha, $idVizinha, $ordemAtual, $id, $idVizinha]);

            $this->conn->commit();
            return $ok;
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            return false;
        }
    }

    public function deletar($id)
    {
        try {
            $sql = "DELETE FROM tarefas WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
