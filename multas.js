/**
 * 1. Função principal para buscar e exibir os dados
 */
function buscarEExibirMultas() {
    // 1.1. URL do seu script PHP (criado no Passo 2.2)
    const urlBusca = 'buscar_multas.php'; 
    const corpoTabela = document.getElementById('tabela-multas-corpo');

    // Limpa a tabela antes de buscar novos dados
    corpoTabela.innerHTML = '<tr><td colspan="5">Carregando dados...</td></tr>';

    // 1.2. Faz a chamada AJAX (fetch) para o PHP
    fetch(urlBusca)
        .then(response => {
            // Verifica se a resposta HTTP foi OK
            if (!response.ok) {
                throw new Error('Erro na rede ou no servidor PHP: ' + response.statusText);
            }
            // Converte a resposta para JSON (o que o PHP retornou)
            return response.json();
        })
        .then(dadosMultas => {
            // 1.3. Limpa o corpo da tabela novamente
            corpoTabela.innerHTML = ''; 

            // 1.4. Verifica se há multas para exibir
            if (dadosMultas.length === 0) {
                corpoTabela.innerHTML = '<tr><td colspan="5">Nenhuma multa registrada no momento.</td></tr>';
                return;
            }

            // 1.5. Itera sobre cada multa recebida e constrói a linha da tabela
            dadosMultas.forEach(multa => {
                const novaLinha = corpoTabela.insertRow();
                
                // Exemplo de cor condicional para o Status "Pendente"
                let statusFormatado = multa.status;
                if (multa.status === 'Pendente') {
                    statusFormatado = `<span style="color: red; font-weight: bold;">${multa.status}</span>`;
                }

                novaLinha.innerHTML = `
                    <td>${multa.placa}</td>
                    <td>${multa.cor}</td>
                    <td>R$ ${multa.valor}</td>
                    <td>${multa.hora}</td>
                    <td>${statusFormatado}</td>
                `;
            });
        })
        .catch(error => {
            // 1.6. Exibe o erro no console e na tabela
            console.error('Erro ao buscar multas:', error);
            corpoTabela.innerHTML = `<tr><td colspan="5" style="color: red;">Erro ao carregar multas: ${error.message}</td></tr>`;
        });
}

/**
 * 2. Chamada para atualizar os dados a cada 3 segundos (Simulação de tempo real)
 */
// 2.1. Chama a função imediatamente ao carregar
buscarEExibirMultas(); 

// 2.2. Configura a função para ser chamada a cada 3000 milissegundos (3 segundos)
// Isso dará o efeito de "tempo real", atualizando a tabela com novos registros.
setInterval(buscarEExibirMultas, 3000);