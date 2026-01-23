document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".btn-estado").forEach(btn => {
        btn.addEventListener("click", (e) => {
            if(!confirm("¿Seguro que quieres cambiar el estado de esta antena?")) {
                e.preventDefault();
            }
        });
    });
});
