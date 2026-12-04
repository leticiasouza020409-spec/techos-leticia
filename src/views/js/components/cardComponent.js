/**
 * Componente reutilizável para Cards de Indicadores do Dashboard
 */
export function renderCard(titulo, valor, cor) {
    return `
        <div class="card" style="border-left: 4px solid ${cor};">
            <h2>${titulo}</h2>
            <p style="font-size: 2rem; font-weight: bold; color: ${cor};">${valor}</p>
        </div>
    `;
}
