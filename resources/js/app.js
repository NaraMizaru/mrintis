/*
|--------------------------------------------------------------------------
| JavaScript Mrintis
|--------------------------------------------------------------------------
| Tombol mata untuk menampilkan atau menyembunyikan password.
*/

document.querySelectorAll("[data-toggle-password]").forEach((button) => {
  button.addEventListener("click", () => {
    const input = document.getElementById(button.dataset.togglePassword);

    if (!input) {
      return;
    }

    const showing = input.type === "text";
    input.type = showing ? "password" : "text";

    const eyeOpen = button.querySelector("[data-eye-open]");
    const eyeClosed = button.querySelector("[data-eye-closed]");

    eyeOpen?.classList.toggle("hidden", !showing);
    eyeClosed?.classList.toggle("hidden", showing);

    button.setAttribute(
      "aria-label",
      showing ? "Tampilkan password" : "Sembunyikan password",
    );
  });
});

// Menu avatar: klik untuk membuka, klik di luar atau tekan Escape untuk menutup.
document.querySelectorAll("[data-avatar-menu]").forEach((menu) => {
  const button = menu.querySelector("[data-avatar-button]");
  const dropdown = menu.querySelector("[data-avatar-dropdown]");

  if (!button || !dropdown) return;

  const close = () => {
    dropdown.classList.add("invisible", "translate-y-1", "opacity-0");
    button.setAttribute("aria-expanded", "false");
  };

  const toggle = () => {
    const isOpen = button.getAttribute("aria-expanded") === "true";
    dropdown.classList.toggle("invisible", isOpen);
    dropdown.classList.toggle("translate-y-1", isOpen);
    dropdown.classList.toggle("opacity-0", isOpen);
    button.setAttribute("aria-expanded", String(!isOpen));
  };

  button.addEventListener("click", (event) => {
    event.stopPropagation();
    toggle();
  });

  document.addEventListener("click", (event) => {
    if (!menu.contains(event.target)) close();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") close();
  });
});

// Dropdown akun pada header Marketplace bersama.
document.querySelectorAll('[data-dropdown-akun]').forEach((dropdown) => {
    const tombol = dropdown.querySelector('[data-tombol-dropdown-akun]');
    const menu = dropdown.querySelector('[data-menu-dropdown-akun]');

    if (!tombol || !menu) return;

    const tutup = () => {
        menu.classList.add('hidden');
        tombol.setAttribute('aria-expanded', 'false');
    };

    tombol.addEventListener('click', (event) => {
        event.stopPropagation();
        const terbuka = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden', terbuka);
        tombol.setAttribute('aria-expanded', String(!terbuka));
    });

    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) tutup();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') tutup();
    });
});