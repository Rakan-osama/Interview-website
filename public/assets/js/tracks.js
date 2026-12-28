(() => {
    let root = document.getElementById("track-browser");
    let controller,
        timer,
        view = "grid";
    const key = "learningTracksView";
    try {
        if (localStorage.getItem(key) === "list") view = "list";
    } catch {}
    const find = (selector) => root.querySelector(selector);

    function layout() {
        root.classList.toggle("tc-list", view === "list");
        root.querySelectorAll(".tc-views button").forEach((button) =>
            button.setAttribute("aria-pressed", String(button.value === view)),
        );
    }

    function place() {
        const dialog = find("dialog");
        if (!dialog.open) return;
        if (innerWidth <= 760) {
            dialog.style.removeProperty("top");
            dialog.style.removeProperty("left");
            return;
        }
        const rect = find(".tc-strip").getBoundingClientRect();
        dialog.style.top =
            Math.max(
                8,
                Math.min(
                    rect.bottom + 6,
                    innerHeight - dialog.offsetHeight - 10,
                ),
            ) + "px";
        dialog.style.left =
            Math.min(rect.right, innerWidth - 10) - dialog.offsetWidth + "px";
    }

    const observer = new ResizeObserver(() => navigation());

    function navigation() {
        const nav = find(".tc-strip nav");
        const button = find(".tc-strip button");
        button.hidden = nav.scrollWidth <= nav.clientWidth + 1;
        const end = nav.scrollLeft + nav.clientWidth >= nav.scrollWidth - 2;
        button.firstElementChild.className = end
            ? "bi bi-chevron-left"
            : "bi bi-chevron-right";
        button.ariaLabel = button.title = end
            ? "Previous categories"
            : "More categories";
    }

    async function load(url, focus, replace = false) {
        clearTimeout(timer);
        controller?.abort();
        const request = (controller = new AbortController());
        find(".tc-results").setAttribute("aria-busy", "true");
        try {
            const response = await fetch(url, {
                signal: request.signal,
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });
            if (!response.ok || response.redirected)
                return location.assign(response.url);
            const doc = new DOMParser().parseFromString(
                await response.text(),
                "text/html",
            );
            const next = doc.getElementById("track-browser");
            if (controller !== request || request.signal.aborted) return;
            if (!next) return location.assign(url);
            const left = find(".tc-strip nav").scrollLeft;
            const caret = find("[name=q]").selectionStart;
            if (
                focus === "[name=q]" &&
                document.activeElement !== find("[name=q]")
            )
                focus = null;
            root.replaceWith(next);
            root = next;
            history[replace ? "replaceState" : "pushState"]({}, "", url);
            mount(left);
            // Removing the resume strip can shift the controls above the viewport.
            if (focus && find(".tc-bar").getBoundingClientRect().top < 0)
                window.scrollTo({ top: 0, behavior: "instant" });
            if (focus) find(focus)?.focus({ preventScroll: true });
            if (focus === "[name=q]")
                find(focus).setSelectionRange(caret, caret);
        } catch (error) {
            if (error.name !== "AbortError") location.assign(url);
        }
    }

    function mount(left = 0) {
        layout();
        const form = find("form"),
            dialog = find("dialog"),
            nav = find(".tc-strip nav");
        observer.disconnect();
        observer.observe(nav);
        nav.scrollLeft = left;
        const current = nav.querySelector("[aria-current]");
        if (
            current &&
            (current.getBoundingClientRect().left <
                nav.getBoundingClientRect().left ||
                current.getBoundingClientRect().right >
                    nav.getBoundingClientRect().right)
        )
            nav.scrollLeft +=
                current.getBoundingClientRect().left -
                nav.getBoundingClientRect().left;
        navigation();
        nav.onscroll = navigation;
        find(".tc-strip button").onclick = () => {
            const end = nav.scrollLeft + nav.clientWidth >= nav.scrollWidth - 2;
            nav.scrollBy({
                left: (end ? -1 : 1) * nav.clientWidth * 0.8,
                behavior: matchMedia("(prefers-reduced-motion: reduce)").matches
                    ? "instant"
                    : "smooth",
            });
        };
        find(".tc-filter").onclick = () => {
            clearTimeout(timer);
            controller?.abort();
            find(".tc-results").removeAttribute("aria-busy");
            dialog.showModal();
            place();
        };
        dialog.onclose = () => {
            if (!root.contains(dialog)) return;
            dialog.querySelectorAll("select").forEach((select) => {
                select.selectedIndex = Array.from(select.options).findIndex(
                    (option) => option.defaultSelected,
                );
                if (select.selectedIndex < 0) select.selectedIndex = 0;
            });
            if (
                !find(".tc-results").hasAttribute("aria-busy") &&
                form.elements.q.value !== form.elements.q.defaultValue
            )
                submit(".tc-filter", true);
        };
        find("[data-close]").onclick = () => dialog.close();
        dialog.onclick = (event) => {
            if (event.target !== dialog) return;
            const r = dialog.getBoundingClientRect();
            if (
                event.clientX < r.left ||
                event.clientX > r.right ||
                event.clientY < r.top ||
                event.clientY > r.bottom
            )
                dialog.close();
        };
        root.onclick = (event) => {
            const button = event.target.closest(".tc-views button");
            if (button) {
                view = button.value;
                layout();
                try {
                    localStorage.setItem(key, view);
                } catch {}
            }
            const link = event.target.closest("a[data-load]");
            if (
                !link ||
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            )
                return;
            event.preventDefault();
            if (dialog.open) dialog.close();
            const url = new URL(link.href);
            if (nav.contains(link) || dialog.contains(link)) {
                const search = form.elements.q.value.trim();
                if (search) url.searchParams.set("q", search);
                else url.searchParams.delete("q");
            }
            load(
                url,
                nav.contains(link) ? ".tc-strip [aria-current]" : ".tc-filter",
            );
        };
        function submit(focus, replace = false) {
            const url = new URL(form.action);
            for (const [k, v] of new FormData(form)) {
                if (v.trim() && !(k === "sort" && v === "curriculum"))
                    url.searchParams.set(k, v.trim());
            }
            if (dialog.open) dialog.close();
            load(url, focus, replace);
        }
        form.onsubmit = (event) => {
            event.preventDefault();
            submit(dialog.open ? ".tc-filter" : "[name=q]");
        };
        form.elements.sort.onchange = () => submit("[name=sort]");
        form.elements.q.oninput = (event) => {
            clearTimeout(timer);
            controller?.abort();
            if (!event.isComposing)
                timer = setTimeout(() => submit("[name=q]", true), 260);
        };
    }
    window.addEventListener("popstate", () => load(location.href, null, true));
    window.addEventListener("resize", () => {
        place();
        navigation();
    });
    mount();
})();
