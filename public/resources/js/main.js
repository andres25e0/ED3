// ==========================================================================
// Manipulación del DOM y Scripts Interactivos - Miraculous Reseñas (main.js)
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {
    console.log('Miraculous Reseñas iniciado correctamente.');

    // 1. Filtrado dinámico de las Temporadas en el DOM
    const filterInput = document.getElementById('filter-temporadas');
    const temporadaCards = document.querySelectorAll('.temporada-card');

    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();

            temporadaCards.forEach((card) => {
                const temporadaNombre = card.getAttribute('data-nombre').toLowerCase();
                if (temporadaNombre.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // 2. Confirmación antes de eliminar un registro
    const deleteForms = document.querySelectorAll('.form-delete');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            const mensaje = form.dataset.confirm || '¿Seguro que deseas eliminar este registro?';
            if (!confirm(mensaje)) {
                e.preventDefault();
            }
        });
    });

    // 3. Estado de carga del botón al enviar un formulario (evita doble envío)
    const dataForms = document.querySelectorAll('.form-data');
    dataForms.forEach((form) => {
        form.addEventListener('submit', () => {
            const btnSubmit = form.querySelector('button[type="submit"]');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Procesando...';
        });
    });
});
