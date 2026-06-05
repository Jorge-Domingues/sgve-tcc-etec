function botao_menu() {
    const menu = document.querySelector(".menu");
    const overlay = document.getElementById("overlay");

    menu.classList.toggle("menu-ativo");
    overlay.classList.toggle("ativo");
}


document.addEventListener("click", function (event) {
    const menu = document.querySelector(".menu");
    const botao = document.querySelector(".botao_menu");
    const overlay = document.getElementById("overlay");

    if (!menu.contains(event.target) && !botao.contains(event.target)) {
        menu.classList.remove("menu-ativo");
        overlay.classList.remove("ativo");
    }
});
