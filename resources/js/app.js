// Kaypee Motors site behaviour: theme toggle, mobile menu, reveal-on-scroll.
(function () {
    var toggle = document.querySelector("[data-theme-toggle]");
    if (toggle) {
        toggle.addEventListener("click", function () {
            var root = document.documentElement;
            var next = root.classList.contains("dark") ? "light" : "dark";
            root.classList.remove("light", "dark");
            root.classList.add(next);
            try {
                localStorage.setItem("kp-theme", next);
            } catch (e) {}
        });
    }

    var menu = document.querySelector("[data-mobile-menu]");
    var panel = document.getElementById("mobile-nav");
    if (menu && panel) {
        menu.addEventListener("click", function () {
            var open = panel.classList.toggle("hidden") === false;
            menu.setAttribute("aria-expanded", open ? "true" : "false");
        });
    }

    var headerBar = document.querySelector("[data-header-bar]");
    if (headerBar) {
        var onScroll = function () {
            headerBar.classList.toggle("is-scrolled", window.scrollY > 40);
        };
        onScroll();
        window.addEventListener("scroll", onScroll, { passive: true });
    }

    var reveals = document.querySelectorAll(".kp-reveal");
    if (reveals.length) {
        if ("IntersectionObserver" in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            reveals.forEach(function (el) { observer.observe(el); });
        } else {
            reveals.forEach(function (el) { el.classList.add("is-visible"); });
        }
    }
})();
