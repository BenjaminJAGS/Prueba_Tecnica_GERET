//script para animacion en login.php
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("login-form");
    const container = document.getElementById("login-container");
    const errorMsg = document.getElementById("error-msg");

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        const formData = new FormData(form);
        formData.append('ajax', '1'); // Indica que es petición AJAX

        fetch("login.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                container.classList.add("login-success");
                setTimeout(() => {
                    window.location.href = "../index.php";
                }, 800); //tiempo de animación
            } else {
                errorMsg.textContent = "Usuario o contraseña incorrecta";
                errorMsg.classList.remove("d-none");
            }
        })
        .catch(err => console.error(err));
    });
});
