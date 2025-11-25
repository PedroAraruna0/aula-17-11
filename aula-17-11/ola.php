<?php

session_start();

if(isset($_SESSION['id'])) {
    $email_usuario = $_SESSION['email'];
} else {    
    header('Location: http://localhost/estoque/login_usuario.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque</title>
    <style>
        .estoque-baixo {
            background-color: #ffcccc; 
            color: #a94442;
            font-weight: bold;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        body { font-family: Arial, sans-serif; }
        nav { background-color: #eee; padding: 10px; margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; }
        .container { max-width: 1200px; margin: auto; padding: 20px; }
        .bloco { display: none; margin-top: 20px; border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        #blocoDashboard { display: block; }
        form label { display: block; margin-top: 10px; }
        form input, form textarea { width: 95%; padding: 8px; margin-top: 5px; }
        form input[type="submit"] { width: auto; background-color: #007bff; color: white; border: none; cursor: pointer; padding: 10px 15px; }
    </style>
</head>
<body>

    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 id="saudacao">Bem-vindo(a), <?php echo htmlspecialchars($email_usuario); ?>!</h2>
            <a href="sair.php">(Sair)</a>
        </div>

        <nav>
            <a href="#" onclick="mostrarBloco('blocoDashboard')">Dashboard (Estoque)</a>
            <a href="#" onclick="mostrarBloco('blocoNovoProduto')">Novo Produto</a>
        </nav>

        <div id="blocoDashboard" class="bloco">
            <h3>Estoque Atual</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Quantidade</th>
                        <th>Validade</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabelaEstoque">
                </tbody>
            </table>
        </div>

        <div id="blocoNovoProduto" class="bloco">
            <h3>Cadastrar Novo Produto</h3>
            <form id="formNovoProduto">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>

                <label for="descricao">Descrição:</label>
                <textarea id="descricao" name="descricao"></textarea>

                <label for="data_validade">Data de Validade:</label>
                <input type="date" id="data_validade" name="data_validade">

                <label for="quantidade_estoque">Quantidade em Estoque:</label>
                <input type="number" id="quantidade_estoque" name="quantidade_estoque" required>

                <label for="estoque_minimo">Estoque Mínimo:</label>
                <input type="number" id="estoque_minimo" name="estoque_minimo" required>

                <label for="ultimo_preco">Último Preço:</label>
                <input type="number" step="0.01" id="ultimo_preco" name="ultimo_preco">

                <input type="submit" value="Salvar Produto">
            </form>
        </div>

        <div id="blocoMovimentacao" class="bloco" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; z-index: 1000; width: 400px; box-shadow: 0 0 10px rgba(0,0,0,0.5);">
            <h3>Registrar Movimentação</h3>
            <form id="formMovimentacao">
                <input type="hidden" id="mov_id_produto" name="id_produto">
                
                <label>Produto: <strong id="mov_nome_produto"></strong></label>
                <label>Estoque Atual: <strong id="mov_estoque_atual"></strong></label>

                <label for="mov_quantidade">Ajuste de Quantidade (ex: +10 ou -5):</label>
                <input type="number" id="mov_quantidade" name="mov_quantidade" placeholder="0" required>

                <hr>
                <p>Alterações Opcionais:</p>
                <label for="mov_preco">Novo Preço:</label>
                <input type="number" step="0.01" id="mov_preco" name="novo_preco" placeholder="Deixar em branco para não alterar">

                <label for="mov_validade">Nova Data de Validade:</label>
                <input type="date" id="mov_validade" name="nova_validade">

                <input type="submit" value="Salvar Movimentação">
                <button type="button" onclick="fecharModal()">Cancelar</button>
            </form>
        </div>

    </div>

    <script src="app.js"></script>
</body>
</html>