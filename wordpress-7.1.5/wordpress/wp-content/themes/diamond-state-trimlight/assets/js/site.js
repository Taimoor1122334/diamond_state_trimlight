(function () {
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  let lightbox = null;
  let viewer = { items: [], index: 0, opener: null };

  function boot() {
    initReveal();
    document.querySelectorAll("[data-dsl-hero]").forEach(initHero);
    document.querySelectorAll("[data-dsl-nav]").forEach(initNav);
    document.querySelectorAll("[data-dsl-portfolio]").forEach(initPortfolio);
    initPhones(document);
    document.addEventListener("keydown", onKeydown);
  }

  function initReveal() {
    const nodes = document.querySelectorAll(".reveal");
    if (reduce || !("IntersectionObserver" in window)) {
      nodes.forEach((node) => node.classList.add("in"));
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("in");
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.18, rootMargin: "0px 0px -40px 0px" });
    nodes.forEach((node) => observer.observe(node));
  }

  function initHero(root) {
    const slides = Array.from(root.querySelectorAll("[data-slide]"));
    const dots = Array.from(root.querySelectorAll("[data-dot]"));
    const live = root.querySelector("[data-live]");
    if (slides.length < 2) return;
    let index = 0;
    let shown = 0;
    let timer = 0;

    function apply(next) {
      slides.forEach((slide, slideIndex) => {
        const active = slideIndex === next;
        slide.classList.toggle("is-active", active);
        slide.classList.remove("is-drift");
        if (active) slide.removeAttribute("aria-hidden");
        else slide.setAttribute("aria-hidden", "true");
      });
      const slide = slides[next];
      void slide.offsetWidth;
      slide.classList.add("is-drift");
      shown = next;
      const image = slide.querySelector("img");
      if (live && image) {
        const title = image.getAttribute("data-title") || "";
        const tag = image.getAttribute("data-tag") || "";
        live.textContent = title + (tag ? ", " + tag : "");
      }
    }

    function show(next) {
      const image = slides[next].querySelector("img");
      if (!image) {
        apply(next);
        return;
      }
      const go = () => apply(next);
      if (image.complete && image.naturalWidth > 0) go();
      else image.addEventListener("load", go, { once: true });
    }

    function goTo(next) {
      index = (next + slides.length) % slides.length;
      dots.forEach((dot, dotIndex) => {
        const active = dotIndex === index;
        dot.classList.toggle("is-active", active);
        dot.setAttribute("aria-selected", active ? "true" : "false");
      });
      if (index !== shown) show(index);
      window.clearInterval(timer);
      timer = window.setInterval(() => goTo(index + 1), 4000);
    }

    dots.forEach((dot, dotIndex) => {
      dot.addEventListener("click", () => goTo(dotIndex));
    });
    timer = window.setInterval(() => goTo(index + 1), 4000);
  }

  function initNav(root) {
    const openButton = root.querySelector("[data-menu-open]");
    const closeButton = root.querySelector("[data-menu-close]");
    const panel = root.querySelector("[data-menu-panel]");
    if (!openButton || !panel) return;

    function setOpen(open) {
      panel.hidden = !open;
      openButton.setAttribute("aria-expanded", open ? "true" : "false");
      openButton.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      document.body.style.overflow = open ? "hidden" : "";
      if (open && closeButton) closeButton.focus();
    }

    openButton.addEventListener("click", () => setOpen(panel.hidden));
    if (closeButton) closeButton.addEventListener("click", () => setOpen(false));
    panel.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => setOpen(false));
    });
    root._dslClose = () => {
      if (panel.hidden) return false;
      setOpen(false);
      openButton.focus();
      return true;
    };
  }

  function ensureLightbox() {
    if (lightbox) return lightbox;
    lightbox = document.createElement("div");
    lightbox.className = "dsl-lightbox";
    lightbox.hidden = true;
    lightbox.innerHTML = [
      '<div class="dsl-lightbox__dialog" role="dialog" aria-modal="true" aria-label="Project photo">',
      '<div class="dsl-lightbox__bar"><span data-lb-count></span><button type="button" data-lb-close>Close</button></div>',
      '<img data-lb-img alt="">',
      '<div class="dsl-lightbox__nav">',
      '<button type="button" data-lb-prev aria-label="Previous image">Previous</button>',
      '<div class="dsl-lightbox__meta"><p data-lb-title></p><p data-lb-tag></p></div>',
      '<button type="button" data-lb-next aria-label="Next image">Next</button>',
      "</div></div>",
    ].join("");
    document.body.appendChild(lightbox);
    const dialog = lightbox.querySelector(".dsl-lightbox__dialog");
    lightbox.addEventListener("click", closeLightbox);
    dialog.addEventListener("click", (event) => event.stopPropagation());
    lightbox.querySelector("[data-lb-close]").addEventListener("click", closeLightbox);
    lightbox.querySelector("[data-lb-prev]").addEventListener("click", () => step(-1));
    lightbox.querySelector("[data-lb-next]").addEventListener("click", () => step(1));
    return lightbox;
  }

  function visibleItems(root) {
    return Array.from(root.querySelectorAll("[data-item]")).filter((item) => !item.hidden);
  }

  function renderViewer() {
    const box = ensureLightbox();
    const item = viewer.items[viewer.index];
    if (!item) return;
    const image = box.querySelector("[data-lb-img]");
    const src = item.getAttribute("data-full") || "";
    image.classList.add("is-dim");
    const loader = new Image();
    const done = () => {
      image.src = src;
      image.alt = item.getAttribute("data-title") || "";
      image.classList.remove("is-dim");
    };
    loader.onload = done;
    loader.onerror = done;
    loader.src = src;
    box.querySelector("[data-lb-count]").textContent = (viewer.index + 1) + " of " + viewer.items.length;
    box.querySelector("[data-lb-title]").textContent = item.getAttribute("data-title") || "";
    box.querySelector("[data-lb-tag]").textContent = item.getAttribute("data-tag") || "";
  }

  function openViewer(items, index, opener) {
    viewer = { items: items, index: index, opener: opener };
    const box = ensureLightbox();
    renderViewer();
    box.hidden = false;
    document.body.style.overflow = "hidden";
    box.querySelector("[data-lb-close]").focus();
  }

  function closeLightbox() {
    if (!lightbox || lightbox.hidden) return false;
    lightbox.hidden = true;
    document.body.style.overflow = "";
    if (viewer.opener) viewer.opener.focus();
    return true;
  }

  function step(direction) {
    if (!viewer.items.length) return;
    viewer.index = (viewer.index + direction + viewer.items.length) % viewer.items.length;
    renderViewer();
  }

  function initPortfolio(root) {
    const buttons = Array.from(root.querySelectorAll("[data-filter]"));
    const items = Array.from(root.querySelectorAll("[data-item]"));
    const count = root.querySelector("[data-count]");

    function apply(tag) {
      let visible = 0;
      items.forEach((item) => {
        const show = tag === "All" || item.getAttribute("data-tag") === tag;
        item.hidden = !show;
        if (show) visible += 1;
      });
      buttons.forEach((button) => {
        button.classList.toggle("is-active", button.getAttribute("data-filter") === tag);
      });
      if (count) count.textContent = visible + " " + (visible === 1 ? "project" : "projects");
    }

    buttons.forEach((button) => {
      button.addEventListener("click", () => apply(button.getAttribute("data-filter") || "All"));
    });
    items.forEach((item) => {
      item.addEventListener("click", () => {
        const current = visibleItems(root);
        openViewer(current, Math.max(0, current.indexOf(item)), item);
      });
    });
  }

  function fmtPhone(value) {
    let digits = value.replace(/\D/g, "");
    if (digits[0] === "1") digits = digits.slice(1);
    digits = digits.slice(0, 10);
    if (digits.length > 6) return "(" + digits.slice(0, 3) + ") " + digits.slice(3, 6) + "-" + digits.slice(6);
    if (digits.length > 3) return "(" + digits.slice(0, 3) + ") " + digits.slice(3);
    return digits;
  }

  function initPhones(scope) {
    scope.querySelectorAll("[data-dsl-phone]").forEach((input) => {
      if (input.dataset.dslReady) return;
      input.dataset.dslReady = "1";
      input.addEventListener("input", () => {
        input.value = fmtPhone(input.value);
      });
    });
  }

  function onKeydown(event) {
    if (event.key === "Escape") {
      if (closeLightbox()) return;
      const navs = document.querySelectorAll("[data-dsl-nav]");
      for (let i = navs.length - 1; i >= 0; i -= 1) {
        if (navs[i]._dslClose && navs[i]._dslClose()) return;
      }
    }
    if (!lightbox || lightbox.hidden) return;
    if (event.key === "ArrowRight") step(1);
    if (event.key === "ArrowLeft") step(-1);
  }

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
