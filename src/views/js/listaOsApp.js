import { listarOrdensServico } from './services/api.js';

document.addEventListener('DOMContentLoaded', async () => {
    try {
        const ordens = await listarOrdensServico();
        console.log('Ordens carregadas com sucesso:', ordens);
        // Aqui você pode preencher uma tabela HTML dinamicamente com os dados recebidos
    } catch (error) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Erro', 'Não foi possível carregar os dados do servidor.', 'error');
        } else {
            alert('Erro ao carregar os dados.');
        }
    }
});
