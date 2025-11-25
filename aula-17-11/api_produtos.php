<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['id'])) {
    http_response_code(401); 
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado.']);
    exit;
}

header('Content-Type: application/json');
$metodo = $_SERVER['REQUEST_METHOD'];
$id_usuario_logado = $_SESSION['id'];

try {
    switch ($metodo) {
        case 'GET':
            $comandoSQL = "SELECT id, nome, data_validade, quantidade_estoque, estoque_minimo FROM produtos ORDER BY nome";
            $sth = $conexao->prepare($comandoSQL);
            $sth->execute();
            $produtos = $sth->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'produtos' => $produtos]);
            break;

        case 'POST':
            $dados = json_decode(file_get_contents('php://input'), true);

            $comandoSQL = "INSERT INTO produtos (nome, descricao, data_validade, quantidade_estoque, estoque_minimo, ultimo_preco) 
                           VALUES (?, ?, ?, ?, ?, ?)";
            $sth = $conexao->prepare($comandoSQL);
            $sth->execute([
                $dados['nome'],
                $dados['descricao'],
                $dados['data_validade'] ?: null,
                $dados['quantidade_estoque'],
                $dados['estoque_minimo'],
                $dados['ultimo_preco'] ?: 0
            ]);

            echo json_encode(['success' => true, 'message' => 'Produto cadastrado com sucesso.']);
            break;

        case 'PUT':
            $dados = json_decode(file_get_contents('php://input'), true);
            $id_produto = $dados['id_produto'];
            $ajuste_qtd = (int)($dados['mov_quantidade'] ?? 0);
            $novo_preco = $dados['novo_preco'] ?: null;
            $nova_validade = $dados['nova_validade'] ?: null;
            
            $conexao->beginTransaction();

            $sth = $conexao->prepare("SELECT * FROM produtos WHERE id = ?");
            $sth->execute([$id_produto]);
            $produto_atual = $sth->fetch(PDO::FETCH_ASSOC);

            if (!$produto_atual) {
                throw new Exception("Produto não encontrado.");
            }

            $nova_qtd_final = $produto_atual['quantidade_estoque'] + $ajuste_qtd;
            $log_alteracoes = [];
            
            $sql_update_parts = [];
            $params_update = [];

            if ($ajuste_qtd != 0) {
                $sql_update_parts[] = "quantidade_estoque = ?";
                $params_update[] = $nova_qtd_final;
                $log_alteracoes[] = "Quantidade alterada de {$produto_atual['quantidade_estoque']} para {$nova_qtd_final} (Ajuste: {$ajuste_qtd}).";
            }

            if ($novo_preco !== null && $novo_preco != $produto_atual['ultimo_preco']) {
                $sql_update_parts[] = "ultimo_preco = ?";
                $params_update[] = $novo_preco;
                $log_alteracoes[] = "Preço alterado de {$produto_atual['ultimo_preco']} para {$novo_preco}.";
            }

            if ($nova_validade !== null && $nova_validade != $produto_atual['data_validade']) {
                $sql_update_parts[] = "data_validade = ?";
                $params_update[] = $nova_validade;
                $log_alteracoes[] = "Validade alterada de {$produto_atual['data_validade']} para {$nova_validade}.";
            }

            if (!empty($sql_update_parts)) {
                $comandoSQL_Update = "UPDATE produtos SET " . implode(", ", $sql_update_parts) . " WHERE id = ?";
                $params_update[] = $id_produto;
                
                $sth_update = $conexao->prepare($comandoSQL_Update);
                $sth_update->execute($params_update);

                $descricao_log = implode("\n", $log_alteracoes);
                $comandoSQL_Log = "INSERT INTO alteracoes (id_produto, id_usuario, alteracoes_descricao) VALUES (?, ?, ?)";
                $sth_log = $conexao->prepare($comandoSQL_Log);
                $sth_log->execute([$id_produto, $id_usuario_logado, $descricao_log]);
            
            } else {
                echo json_encode(['success' => true, 'message' => 'Nenhuma alteração detectada.']);
                $conexao->rollBack();
                exit;
            }
            
            $conexao->commit();
            echo json_encode(['success' => true, 'message' => 'Movimentação registrada com sucesso.']);
            
            break;

        default:
            http_response_code(405); 
            echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
            break;
    }

} catch (Exception $e) {
    if ($conexao->inTransaction()) {
        $conexao->rollBack();
    }
    http_response_code(500); 
    echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
}
?>