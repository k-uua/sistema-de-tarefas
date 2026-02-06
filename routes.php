<?php

return [
    'POST' => [
        '/tarefas/salvar' => ['TarefaController', 'salvar'],
        '/tarefas/mover'  => ['TarefaController', 'mover'],
        '/tarefas/excluir' => ['TarefaController', 'excluir'],
        '/tarefas/editar' => ['TarefaController', 'editar']
    ],
    'GET' => [
        '/' => ['TarefaController', 'index'],
        '/tarefas/adicionar' => ['TarefaController', 'paginaAdicionarTarefa']
    ]
];
