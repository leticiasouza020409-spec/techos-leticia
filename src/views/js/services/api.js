// URL base da API no ambiente local do XAMPP (ajuste o caminho se necessário)
const API_BASE_URL = 'http://localhost/techos-leticia/src/routes/api/api.php';

/**
 * Busca todas as ordens de serviço da API
 */
export async function listarOrdensServico() {
    try {
        const response = await fetch(`${API_BASE_URL}/os`);
        if (!response.ok) {
            throw new Error('Falha ao carregar as ordens de serviço.');
        }
        return await response.json();
    } catch (error) {
        console.error('Erro na requisição GET:', error);
        throw error;
    }
}

/**
 * Cadastra uma nova ordem de serviço na API
 */
export async function criarOrdemServico(dados) {
    try {
        const response = await fetch(`${API_BASE_URL}/os`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(dados)
        });

        if (!response.ok) {
            const erroData = await response.json();
            throw new Error(erroData.erro || 'Falha ao registrar OS.');
        }

        return await response.json();
    } catch (error) {
        console.error('Erro na requisição POST:', error);
        throw error;
    }
}
