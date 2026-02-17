document.addEventListener('DOMContentLoaded', () => {

    const sections = document.querySelectorAll('.section-formulaire');
    const etapes   = document.querySelectorAll('.liste-etapes .etape');

    function afficherSection(id) {
        sections.forEach(s => s.classList.remove('active'));
        etapes.forEach(e => e.classList.remove('active'));

        const cible = document.getElementById(id);
        if (cible) cible.classList.add('active');

        const etapeActive = document.querySelector(`.etape[data-section="${id}"]`);
        if (etapeActive) etapeActive.classList.add('active');

        document.querySelector('.contenu-principal')?.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.querySelectorAll('.bouton-suivant').forEach(btn => {
        btn.addEventListener('click', () => {
            const suivant = btn.dataset.next;
            if (suivant) afficherSection(suivant);
        });
    });

    document.querySelectorAll('.bouton-precedent').forEach(btn => {
        btn.addEventListener('click', () => {
            const precedent = btn.dataset.prev;
            if (precedent) afficherSection(precedent);
        });
    });

    etapes.forEach(etape => {
        etape.addEventListener('click', () => {
            const cible = etape.dataset.section;
            if (cible) afficherSection(cible);
        });
    });

    const cartesModele = document.querySelectorAll('.carte-modele');
    cartesModele.forEach(carte => {
        carte.addEventListener('click', () => {
            cartesModele.forEach(c => c.classList.remove('selectionne'));
            carte.classList.add('selectionne');
            const radio = carte.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });

    const champPhoto    = document.getElementById('champPhoto');
    const apercuPhoto   = document.getElementById('apercuPhoto');
    const placeholderP  = document.getElementById('placeholderPhoto');

    if (champPhoto) {
        champPhoto.addEventListener('change', (e) => {
            const fichier = e.target.files[0];
            if (!fichier) return;
            const lecteur = new FileReader();
            lecteur.onload = (ev) => {
                if (apercuPhoto) {
                    apercuPhoto.src = ev.target.result;
                    apercuPhoto.style.display = 'block';
                }
                if (placeholderP) placeholderP.style.display = 'none';
            };
            lecteur.readAsDataURL(fichier);
        });
    }

    const formulaireCv = document.getElementById('formulaireCv');
    if (formulaireCv) {
        formulaireCv.addEventListener('submit', (e) => {
            const champNom = formulaireCv.querySelector('input[name="nom"]');
            if (champNom && !champNom.value.trim()) {
                e.preventDefault();
                alert('⚠️ Le champ "Nom complet" est requis pour générer votre CV.');
                afficherSection('identite');
                champNom.focus();
            }
        });
    }

    const barresCompetences = document.querySelectorAll('.cv-competence-remplissage');
    if (barresCompetences.length > 0) {
        requestAnimationFrame(() => {
            barresCompetences.forEach((barre, i) => {
                barre.style.transitionDelay = `${i * 80}ms`;
            });
        });
    }

    const documentCv = document.getElementById('documentCv');
    if (documentCv) {
        const HAUTEUR_A4 = 1123;

        function ajusterEchelle() {
            documentCv.style.transform = '';
            documentCv.style.marginBottom = '';

            const hauteur = documentCv.offsetHeight;
            if (hauteur > HAUTEUR_A4) {
                const echelle = HAUTEUR_A4 / hauteur;
                documentCv.style.transformOrigin = 'top center';
                documentCv.style.transform = `scale(${echelle})`;
                const espaceGagne = hauteur - (hauteur * echelle);
                documentCv.style.marginBottom = `-${espaceGagne}px`;
            }
        }

        window.addEventListener('beforeprint', ajusterEchelle);
        window.addEventListener('afterprint', () => {
            documentCv.style.transform = '';
            documentCv.style.marginBottom = '';
        });
    }
});