document.addEventListener('DOMContentLoaded', () => {
    const filas = document.querySelectorAll('#tabla-antenas tbody tr');
    
    filas.forEach((fila, index) => {
        // Agregar clase 'visible' con retraso incremental
        setTimeout(() => {
            fila.classList.add('visible');
        }, index * 100); // 100ms entre cada fila
    });
});
