document.addEventListener("DOMContentLoaded", () => {
  const menu = document.querySelector('button[aria-label="Open menu"]');
  const closeDropdowns = () => {
    document.querySelectorAll(".navigation-item").forEach((item) => {
      item.classList.remove("is-open");
      const link = item.querySelector(".nav-link");
      if (link) link.setAttribute("aria-expanded", "false");
      const dropdown = item.querySelector(".nav-dropdown");
      if (dropdown) dropdown.style.display = "";
    });
  };

  if (menu)
    menu.addEventListener("click", () => {
      const nav = document.querySelector(".navigation-row");
      if (nav) {
        const open = menu.getAttribute("aria-expanded") === "true";
        menu.setAttribute("aria-expanded", String(!open));
        nav.classList.toggle("is-open", !open);
        nav.style.display = open ? "" : "block";
        if (!open) closeDropdowns();
      }
    });

  document.querySelectorAll(".navigation-item").forEach((item) => {
    const link = item.querySelector(".nav-link");
    const dropdown = item.querySelector(".nav-dropdown");
    if (!link || !dropdown) return;

    link.addEventListener("click", (event) => {
      if (window.innerWidth > 1100) return;

      const isOpen = item.classList.contains("is-open");
      event.preventDefault();

      document.querySelectorAll(".navigation-item").forEach((otherItem) => {
        if (otherItem === item) return;
        otherItem.classList.remove("is-open");
        const otherLink = otherItem.querySelector(".nav-link");
        if (otherLink) otherLink.setAttribute("aria-expanded", "false");
        const otherDropdown = otherItem.querySelector(".nav-dropdown");
        if (otherDropdown) otherDropdown.style.display = "";
      });

      item.classList.toggle("is-open", !isOpen);
      const nextOpen = item.classList.contains("is-open");
      link.setAttribute("aria-expanded", String(nextOpen));
      dropdown.style.display = nextOpen ? "block" : "";
    });
  });
});
