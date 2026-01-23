

// Función para mostrar alertas animadas
function mostrarAlerta(mensaje, color = "#28a745") {
    const alerta = document.createElement('div');
    alerta.textContent = mensaje;
    alerta.className = "alerta-notificacion";
    alerta.style.backgroundColor = color;
    document.body.appendChild(alerta);

    setTimeout(() => alerta.classList.add('show'), 10);
    setTimeout(() => alerta.classList.remove('show'), 2000);
    setTimeout(() => alerta.remove(), 2500);
}

document.addEventListener("DOMContentLoaded", () => {
    // Manejo de botones
    document.querySelectorAll(".btn-estado").forEach(btn => {
        btn.addEventListener("click", async () => {
            const fila = btn.closest("tr");
            const id = btn.dataset.id;
            const estadoActual = btn.dataset.estado;

            // Confirmación de cambio de estado
            if(!confirm("¿Seguro que quieres cambiar el estado?")) return;

            // Enviar petición al servidor usando fetch
            try {
                const resp = await fetch(`app/scripts/update_estado.php?id=${id}&estado=${estadoActual === 'Activa' ? 'Inactiva' : 'Activa'}`);
                const data = await resp.text(); 

                // Actualizar badge y botón al instante
                const badge = fila.querySelector(".badge");
                if(estadoActual === 'Activa') {
                    badge.textContent = "Inactiva";
                    badge.classList.remove("bg-success");
                    badge.classList.add("bg-secondary");
                    btn.textContent = "Activar";
                    btn.classList.remove("btn-danger");
                    btn.classList.add("btn-success");
                    btn.dataset.estado = "Inactiva";
                    mostrarAlerta("Antena desactivada", "#dc3545");
                } else {
                    badge.textContent = "Activa";
                    badge.classList.remove("bg-secondary");
                    badge.classList.add("bg-success");
                    btn.textContent = "Desactivar";
                    btn.classList.remove("btn-success");
                    btn.classList.add("btn-danger");
                    btn.dataset.estado = "Activa";
                    mostrarAlerta("Antena activada", "#28a745"); 
                }
            } catch (err) {
                mostrarAlerta("Error al cambiar el estado", "#ffc107"); 
                console.error(err);
            }
        });
    });
});
