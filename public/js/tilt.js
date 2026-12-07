// Chaque carte se retourne seulement selon la position de SA souris.
document.querySelectorAll('.carte').forEach((carte) => {
    const zone = carte.querySelector('.retournement');
    if (!zone) return;

    zone.querySelectorAll('img').forEach((img) => (img.draggable = false));

    // Quand la souris passe dans la moitié gauche ou droite, la face change
    zone.addEventListener('mousemove', (e) => {
        const r = zone.getBoundingClientRect();
        const moitieDroite = (e.clientX - r.left) / r.width > 0.5;
        zone.classList.toggle('retourne', moitieDroite);
    });

    // Quand la souris quitte la carte, on revient à l'avant
    zone.addEventListener('mouseleave', () => {
        zone.classList.remove('retourne');
    });
});