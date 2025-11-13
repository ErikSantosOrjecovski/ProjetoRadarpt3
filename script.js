// Espera a página carregar completamente antes de rodar o código
document.addEventListener("DOMContentLoaded", () => {

    // Seleciona o formulário e o campo de resultado
    const form = document.getElementById("formBusca");
    const resultado = document.getElementById("resultado").querySelector("tbody");

    // Adiciona um "ouvinte" pro evento de envio do formulário
    form.addEventListener("submit", async (e) => {
        e.preventDefault(); // Evita o recarregamento da página

        // Pega o valor digitado na caixa de texto (a placa)
        const placa = document.getElementById("placa").value.trim();

        // Verifica se o campo não está vazio
        if (placa === "") {
            alert("Por favor, digite uma placa!");
            return;
        }

        // Faz a requisição para o backend Python (Flask)
        try {
            const response = await fetch(`http://127.0.0.1:5000/buscar?placa=${placa}`);

            // Verifica se a resposta foi bem-sucedida
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }

            // Converte a resposta pra JSON
            const data = await response.json();

            // 🔧 Corrigido: variável correta é `resultado`, não `resultados`
            resultado.innerHTML = "";

            // Se o veículo foi encontrado
            if (data.sucesso) {
                const v = data.veiculo; // Pega o objeto do veículo retornado

                // Cria dinamicamente uma linha na tabela
                const row = `
                    <tr>
                        <td>${v.placa}</td>
                        <td>${v.cor}</td>
                        <td>${v.modelo}</td>
                        <td>R$ ${v.valor_multa.toFixed(2)}</td>
                        <td><span class="${v.status === 'Pendente' ? 'pendente' : 'pago'}">${v.status}</span></td>
                    </tr>
                `;
                resultado.innerHTML = row;
            } else {
                resultado.innerHTML = `<tr><td colspan="5">Veículo não encontrado</td></tr>`;
            }

        } catch (error) {
            console.error("Erro:", error);
            resultado.innerHTML = `<tr><td colspan="5">Erro ao buscar dados</td></tr>`;
        }
    });
});