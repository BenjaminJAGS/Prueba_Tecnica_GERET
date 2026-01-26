// Script para iniciar desde abajo las tablas
document.addEventListener('DOMContentLoaded', () => {
    const filas = document.querySelectorAll('#tabla-antenas tbody tr');

    filas.forEach((fila, index) => {
        fila.classList.add('animate');

        // Animación con delay
        setTimeout(() => {
            fila.classList.add('visible');
        }, index * 100); // 100ms entre cada fila
    });
});
