document.addEventListener('DOMContentLoaded', () => {
    const filas = document.querySelectorAll('#tabla-antenas tbody tr');

    filas.forEach((fila, index) => {
        // Agregar clase 'animate' para iniciar desde abajo
        fila.classList.add('animate');

        // Animación con delay
        setTimeout(() => {
            fila.classList.add('visible');
        }, index * 100); // 100ms entre cada fila
    });
});
