document.addEventListener('DOMContentLoaded', () => {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    console.log("Sistema SANAR+ listo. Token CSRF configurado.");
});