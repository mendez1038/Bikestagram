import "./bootstrap";
import { createApp } from "vue";
import ExampleComponent from "./components/ExampleComponent.vue";

document.addEventListener("DOMContentLoaded", () => {
    const baseUrl = window.location.origin;

    document.addEventListener("click", function (e) {
        const button = e.target.closest(".btn-like, .btn-dislike");
        if (!button) return;

        const imageId = button.dataset.id;
        if (!imageId) return;

        let url;
        let willLike;

        if (button.classList.contains("btn-dislike")) {
            url = `${baseUrl}/like/${imageId}`;
            willLike = true;
        } else {
            url = `${baseUrl}/dislike/${imageId}`;
            willLike = false;
        }

        fetch(url, {
            method: "GET",
            headers: { "X-Requested-With": "XMLHttpRequest" },
        })
            .then((res) => res.json())
            .then((data) => {
                console.log("Respuesta del servidor:", data);

                // 👇 Aquí aplicamos la animación
                button.classList.add("heart-anim");
                setTimeout(() => button.classList.remove("heart-anim"), 300);

                if (willLike && data.status === "liked") {
                    button.classList.remove("btn-dislike");
                    button.classList.add("btn-like");
                    button.src = `${baseUrl}/img/heart-red.png`;
                } else if (!willLike && data.status === "disliked") {
                    button.classList.remove("btn-like");
                    button.classList.add("btn-dislike");
                    button.src = `${baseUrl}/img/heart.png`;
                }
            })
            .catch((error) => console.error("Error en la petición:", error));
    });

    const form = document.getElementById("buscador");
    const searchInput = document.getElementById("search");

    form.addEventListener("submit", function (e) {
        // actualiza el action del formulario antes de enviarlo
        const searchValue = searchInput.value.trim();

        // Construye el nuevo action con el valor del input
        if (searchValue !== "") {
            form.action = baseUrl + "/gente/" + encodeURIComponent(searchValue);
        } else {
            form.action = baseUrl + "/gente";
        }
    });
});
