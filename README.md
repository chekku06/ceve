# 📄 Générateur de CV Professionnel — PHP

## Structure
```
cv_generator/
├── index.php     ← Formulaire multi-étapes + rendu CV
├── cv.css        ← Design complet (formulaire + CV)
├── cv.js         ← Navigation, aperçu photo, animations
└── uploads/      ← Recupère la photo (photos de profil)
```

## Installation (XAMPP)
1. Copiez le dossier dans `htdocs/ceve/`
2. Démarrez Apache
3. Ouvrez `http://localhost/cv_generator/`

## Fonctionnalités

### Formulaire
- ✅ Navigation multi-étapes (6 sections)
- ✅ Sidebar avec indicateur de progression
- ✅ Aperçu photo en temps réel + drag & drop
- ✅ Données conservées en session (retour édition sans tout resaisir)
- ✅ Validation avant génération

### CV Généré
- ✅ Mise en page deux colonnes (colonne sombre gauche + blanche droite)
- ✅ Parsing intelligent des expériences/formations (titre | date)
- ✅ Bouton "Modifier" → retour au formulaire avec données pré-remplies
- ✅ Bouton "Imprimer / PDF"
- ✅ Effet tilt 3D au survol
- ✅ Animations d'apparition des sections

