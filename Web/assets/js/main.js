//Script para filtrar en listado de antenas
document.addEventListener("DOMContentLoaded", () => {

    const filtroId     = document.getElementById("filtro-id");
    const filtroCodigo = document.getElementById("filtro-codigo");
    const filtroIp     = document.getElementById("filtro-ip");
    const filtroEstado = document.getElementById("filtro-estado");

    const filas = document.querySelectorAll("#tabla-antenas tbody tr");

    function filtrar() {
        filas.forEach(fila => {
            const id     = fila.cells[0].textContent.trim();
            const codigo = fila.cells[1].textContent.trim().toLowerCase();
            const ip     = fila.cells[2].textContent.trim().toLowerCase();
            const estado = fila.cells[3]
                .querySelector("span")
                .textContent
                .trim()
                .toLowerCase();

            const visible =
                id.includes(filtroId.value.trim()) &&
                codigo.includes(filtroCodigo.value.toLowerCase()) &&
                ip.includes(filtroIp.value.toLowerCase()) &&
                (
                    filtroEstado.value === "" ||
                    estado === filtroEstado.value.toLowerCase()
                );

            fila.style.display = visible ? "" : "none";
        });
    }

    filtroId.addEventListener("input", filtrar);
    filtroCodigo.addEventListener("input", filtrar);
    filtroIp.addEventListener("input", filtrar);
    filtroEstado.addEventListener("change", filtrar);
});


