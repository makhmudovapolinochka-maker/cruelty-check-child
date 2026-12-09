// Repère le lien du menu qui correspond à la page affichée
// et le marque comme « page actuelle » (aria-current), pour l'accessibilité et le style.
const pageActuelle = window.location.pathname;

document.querySelectorAll('.eco-nav a').forEach((lien) => {
  if (new URL(lien.href).pathname === pageActuelle) {
    lien.setAttribute('aria-current', 'page');
  }
});