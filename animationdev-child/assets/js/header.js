document.addEventListener("DOMContentLoaded", function () {

    const menuButton = document.querySelector(".ad-menu-toggle");
    const closeButton = document.querySelector(".ad-close");
    const sidebar = document.querySelector(".ad-sidebar");
    const overlay = document.querySelector(".ad-sidebar-overlay");
    const header = document.querySelector(".ad-header");

    // Open Sidebar
    if (menuButton) {

        menuButton.addEventListener("click", function () {

            sidebar.classList.add("active");
            overlay.classList.add("active");

        });

    }

    // Close Sidebar
    function closeSidebar() {

        sidebar.classList.remove("active");
        overlay.classList.remove("active");

    }

    if (closeButton) {

        closeButton.addEventListener("click", closeSidebar);

    }

    if (overlay) {

        overlay.addEventListener("click", closeSidebar);

    }

    // ESC Key
    document.addEventListener("keydown", function (e) {

        if (e.key === "Escape") {

            closeSidebar();

        }

    });

    // Sticky Header Background
    window.addEventListener("scroll", function () {

        if (window.scrollY > 60) {

            header.style.background = "#111827";
            header.style.boxShadow = "0 8px 25px rgba(0,0,0,.15)";

        } else {

            header.style.background = "rgba(20,20,20,.70)";
            header.style.boxShadow = "none";

        }

    });

});