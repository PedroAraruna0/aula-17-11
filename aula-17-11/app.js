const API_PRODUTOS = 'api_produtos.php';

const tabelaEstoque = document.getElementById('tabelaEstoque');
const formNovoProduto = document.getElementById('formNovoProduto');
const formMovimentacao = document.getElementById('formMovimentacao');
const modalMovimentacao = document.getElementById('blocoMovimentacao');

const blocos = document.querySelectorAll('.bloco');
function mostrarBloco(idBloco) {
    blocos.forEach(bloco => {
        bloco.style.display = (bloco.id === idBloco) ? 'block' : 'none';
    });
    if (idBloco !== 'blocoMovimentacao') {
        fecharModal();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    carregarProdutos();
    
    formNovoProduto.addEventListener('submit', salvarProduto);
    formMovimentacao.addEventListener('submit', salvarMovimentacao);
});

async function carregarProdutos() {
    try {
        const response = await fetch(API_PRODUTOS); 
        if (response.status === 401) {
             window.location.href = 'login_usuario.php'; 
             return;
        }
        const data = await response.json();

        if (data.success) {
            tabelaEstoque.innerHTML = ''; 
            data.produtos.forEach(produto => {
                
                let classeQtd = '';
                if (produto.quantidade_estoque < produto.estoque_minimo) {
                    classeQtd = 'class="estoque-baixo"';
                }

                let dataValidade = 'N/A';
                if (produto.data_validade) {
                    const [ano, mes, dia] = produto.data_validade.split('-');
                    dataValidade = `${dia}/${mes}/${ano}`;
                }

                const linha = `
                    <tr>
                        <td>${produto.nome}</td>
                        <td ${classeQtd}>${produto.quantidade_estoque}</td>
                        <td>${dataValidade}</td>
                        <td>
                            <button onclick="abrirModalMovimentacao(${produto.id}, '${produto.nome}', ${produto.quantidade_estoque})">
                                Registrar Movimentação
                            </button>
                        </td>
                    </tr>
                `;
                tabelaEstoque.innerHTML += linha;
            });
        }
    } catch (error) {
        console.error('Erro ao carregar produtos:', error);
    }
}

async function salvarProduto(event) {
    event.preventDefault();
    
    const formData = new FormData(formNovoProduto);
    const dados = Object.fromEntries(formData.entries());

    try {
        const response = await fetch(API_PRODUTOS, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dados)
        });

        const resultado = await response.json();

        if (resultado.success) {
            alert('Produto salvo com sucesso!');
            formNovoProduto.reset();
            carregarProdutos(); 
            mostrarBloco('blocoDashboard'); 
        } else {
            alert('Erro ao salvar produto: ' + resultado.message);
        }
    } catch (error) {
        console.error('Erro ao salvar produto:', error);
    }
}

function abrirModalMovimentacao(id, nome, estoqueAtual) {
    document.getElementById('mov_id_produto').value = id;
    document.getElementById('mov_nome_produto').textContent = nome;
    document.getElementById('mov_estoque_atual').textContent = estoqueAtual;

    formMovimentacao.reset(); 
    document.getElementById('mov_id_produto').value = id; 

    modalMovimentacao.style.display = 'block';
}

function fecharModal() {
    modalMovimentacao.style.display = 'none';
}

async function salvarMovimentacao(event) {
    event.preventDefault();

    const formData = new FormData(formMovimentacao);
    const dados = Object.fromEntries(formData.entries());

    if (dados.novo_preco === '') delete dados.novo_preco;
    if (dados.nova_validade === '') delete dados.nova_validade;

    try {
        const response = await fetch(API_PRODUTOS, { 
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dados)
        });

        const resultado = await response.json();

        if (resultado.success) {
            alert(resultado.message);
            fecharModal();
            carregarProdutos(); 
        } else {
            alert('Erro ao salvar movimentação: ' + resultado.message);
        }
    } catch (error) {
        console.error('Erro ao salvar movimentação:', error);
    }
}