// Rotation 3D des photos : le survol et le glissement font tourner le cube.
// La rotation reste en place quand la souris quitte la carte.
document.querySelectorAll('.photo3d').forEach((zone) => {
    const cube = zone.querySelector('.photo3d-inner');
    if (!cube) return;

    let angle = 0;        // angle courant en degrés
    let glisse = false;   // vrai pendant un clic maintenu
    let dernierX = 0;
    let distance = 0;     // distance parcourue pendant le clic

    zone.querySelectorAll('img').forEach((img) => (img.draggable = false));

    function appliquer() {
        cube.style.transform = `rotateY(${angle}deg)`;
    }

    // Survol : le cube tourne selon le déplacement horizontal de la souris
    zone.addEventListener('mousemove', (e) => {
        if (glisse) return;
        angle += e.movementX * 0.6;
        appliquer();
    });

    // Clic maintenu : rotation plus rapide
    zone.addEventListener('pointerdown', (e) => {
        glisse = true;
        distance = 0;
        dernierX = e.clientX;
        cube.classList.add('dragging');
        zone.setPointerCapture(e.pointerId);
    });

    zone.addEventListener('pointermove', (e) => {
        if (!glisse) return;
        const dx = e.clientX - dernierX;
        dernierX = e.clientX;
        distance += Math.abs(dx);
        angle += dx * 0.8;
        appliquer();
    });

    const finDeGlissement = () => {
        glisse = false;
        cube.classList.remove('dragging');
    };
    zone.addEventListener('pointerup', finDeGlissement);
    zone.addEventListener('pointercancel', finDeGlissement);

    // Après un glissement, on ne suit pas le lien du produit
    zone.addEventListener('click', (e) => {
        if (distance > 5) {
            e.preventDefault();
            distance = 0;
        }
    });
});