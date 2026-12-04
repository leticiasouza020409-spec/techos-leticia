import { renderCard } from './components/cardComponent.js';

document.addEventListener('DOMContentLoaded', () => {
    const gridContainer = document.getElementById('dashboard-cards');
    
    if (gridContainer) {
        // Simulando dados dinâmicos carregados via API
        const dadosIndicadores = [
            { titulo: 'OS Abertas', valor: 12, cor: '#2563eb' },
            { titulo: 'Em Andamento', valor: 5, cor: '#d97706' },
            { titulo: 'Concluídas', valor: 38, cor: '#16a34a' }
        ];

        // Renderiza dinamicamente os cards utilizando o componente modularizado
        gridContainer.innerHTML = dadosIndicadores.map(item => 
            renderCard(item.titulo, item.valor, item.cor)
        ).join('');
    }
});
