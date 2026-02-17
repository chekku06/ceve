<?php
session_start();

$afficherCV = false;
$donnees    = [];

$dossier = "uploads/";
if (!file_exists($dossier)) mkdir($dossier, 0777, true);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {

    if ($_POST['action'] === 'generer') {
        $afficherCV = true;

        $champs = ['nom','titre','email','telephone','ville','linkedin',
                   'profil','experiences','formations','competences',
                   'langues','qualites','certificats','hobbies','modele'];
        foreach ($champs as $c) {
            $donnees[$c] = htmlspecialchars(trim($_POST[$c] ?? ''));
        }

        if (empty($donnees['modele'])) $donnees['modele'] = 'classique';

        $donnees['photo'] = $_SESSION['cv_photo'] ?? '';
        if (!empty($_FILES['photo']['name'])) {
            $ext         = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $nomFichier  = 'profil_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . $nomFichier);
            $donnees['photo'] = $dossier . $nomFichier;
            $_SESSION['cv_photo'] = $donnees['photo'];
        }

        $_SESSION['cv_donnees'] = $donnees;

    } elseif ($_POST['action'] === 'modifier') {
        header("Location: index.php");
        exit;
    }
}

if (!$afficherCV && !empty($_SESSION['cv_donnees'])) {
    $donnees = $_SESSION['cv_donnees'];
}

function lignesFiltrees($str) {
    return array_filter(array_map('trim', explode("\n", $str)));
}

$modele = $donnees['modele'] ?? 'classique';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $afficherCV ? (htmlspecialchars($donnees['nom']) . ' — CV') : 'Générateur de CV Professionnel' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@300;400;500;700&family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="cv.css">
</head>
<body class="<?= $afficherCV ? 'page-cv' : 'page-formulaire' ?>">

<?php if (!$afficherCV): ?>

<div class="page-formulaire-conteneur">
    <div class="barre-laterale">
        <div class="barre-laterale-interieur">
            <div class="logo-icone">📄</div>
            <h1 class="titre-app">Créateur<br>de CV</h1>
            <p class="sous-titre-app">Remplissez les sections, générez votre CV professionnel en un clic.</p>
            <div class="liste-etapes">
                <div class="etape active" data-section="choix-modele">🎨 Modèle</div>
                <div class="etape" data-section="identite">① Identité</div>
                <div class="etape" data-section="profil-sec">② Profil</div>
                <div class="etape" data-section="experiences-sec">③ Expériences</div>
                <div class="etape" data-section="formations-sec">④ Formations</div>
                <div class="etape" data-section="competences-sec">⑤ Compétences</div>
                <div class="etape" data-section="extras-sec">⑥ Extras</div>
            </div>
        </div>
    </div>

    <div class="contenu-principal">
        <form method="POST" enctype="multipart/form-data" id="formulaireCv">
            <input type="hidden" name="action" value="generer">

            <div class="section-formulaire active" id="choix-modele">
                <div class="entete-section">
                    <span class="numero-section">00</span>
                    <div>
                        <h2>Choisissez votre modèle</h2>
                        <p>Sélectionnez le design qui vous correspond le mieux</p>
                    </div>
                </div>

                <div class="grille-modeles">
                    <label class="carte-modele <?= ($modele === 'classique') ? 'selectionne' : '' ?>" for="m-classique">
                        <input type="radio" name="modele" id="m-classique" value="classique" <?= ($modele === 'classique') ? 'checked' : '' ?>>
                        <div class="apercu-modele apercu-classique">
                            <div class="mini-gauche">
                                <div class="mini-photo"></div>
                                <div class="mini-ligne courte or"></div>
                                <div class="mini-ligne l80"></div>
                                <div class="mini-ligne l60"></div>
                                <div class="mini-espace"></div>
                                <div class="mini-tags-rangee">
                                    <span class="mini-tag"></span>
                                    <span class="mini-tag"></span>
                                </div>
                                <div class="mini-tags-rangee">
                                    <span class="mini-tag"></span>
                                </div>
                            </div>
                            <div class="mini-droite">
                                <div class="mini-ligne l50 sombre epaisse"></div>
                                <div class="mini-barre rouge"></div>
                                <div class="mini-ligne l100 fine"></div>
                                <div class="mini-ligne l90 fine"></div>
                                <div class="mini-ligne l70 fine"></div>
                                <div class="mini-espace petit"></div>
                                <div class="mini-ligne l50 sombre epaisse"></div>
                                <div class="mini-barre rouge"></div>
                                <div class="mini-experience">
                                    <div class="mini-ligne l70"></div>
                                    <div class="mini-ligne l50 fine"></div>
                                </div>
                            </div>
                        </div>
                        <div class="infos-modele">
                            <span class="nom-modele">Classique</span>
                            <span class="description-modele">Sidebar sombre · Badges compétences · Élégant</span>
                        </div>
                        <div class="coche-selection">✓</div>
                    </label>

                    <label class="carte-modele <?= ($modele === 'moderne') ? 'selectionne' : '' ?>" for="m-moderne">
                        <input type="radio" name="modele" id="m-moderne" value="moderne" <?= ($modele === 'moderne') ? 'checked' : '' ?>>
                        <div class="apercu-modele apercu-moderne">
                            <div class="mini-bandeau-haut">
                                <div class="mini-photo rond"></div>
                                <div class="mini-infos-haut">
                                    <div class="mini-ligne l60 blanc epaisse"></div>
                                    <div class="mini-ligne l40 blanc-fade"></div>
                                    <div class="mini-contacts-rangee">
                                        <span class="mini-contact-pastille"></span>
                                        <span class="mini-contact-pastille"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mini-corps">
                                <div class="mini-colonne">
                                    <div class="mini-ligne l60 bleu epaisse"></div>
                                    <div class="mini-ligne l90 fine"></div>
                                    <div class="mini-ligne l80 fine"></div>
                                    <div class="mini-espace petit"></div>
                                    <div class="mini-ligne l60 bleu epaisse"></div>
                                    <div class="mini-experience clair">
                                        <div class="mini-pastille-date"></div>
                                        <div class="mini-ligne l80"></div>
                                        <div class="mini-ligne l60 fine"></div>
                                    </div>
                                </div>
                                <div class="mini-colonne-etroite">
                                    <div class="mini-ligne l70 bleu epaisse"></div>
                                    <div class="mini-barre-competence"><div style="width:85%"></div></div>
                                    <div class="mini-ligne l50 fine"></div>
                                    <div class="mini-barre-competence"><div style="width:70%"></div></div>
                                    <div class="mini-ligne l50 fine"></div>
                                    <div class="mini-barre-competence"><div style="width:60%"></div></div>
                                </div>
                            </div>
                        </div>
                        <div class="infos-modele">
                            <span class="nom-modele">Moderne</span>
                            <span class="description-modele">Header coloré · Barres de compétences · Épuré</span>
                        </div>
                        <div class="coche-selection">✓</div>
                    </label>
                </div>

                <div class="navigation-section">
                    <button type="button" class="bouton-suivant" data-next="identite">Suivant →</button>
                </div>
            </div>

            <div class="section-formulaire" id="identite">
                <div class="entete-section">
                    <span class="numero-section">01</span>
                    <div>
                        <h2>Informations personnelles</h2>
                        <p>Votre identité et vos coordonnées</p>
                    </div>
                </div>

                <div class="zone-photo">
                    <div class="boite-photo" id="boitePhoto">
                        <?php if (!empty($donnees['photo'])): ?>
                            <img src="<?= $donnees['photo'] ?>" id="apercuPhoto" class="image-profil" alt="Photo">
                        <?php else: ?>
                            <div id="placeholderPhoto">
                                <span class="icone-upload">👤</span>
                                <span class="texte-upload">Photo de profil</span>
                                <span class="sous-texte-upload">Cliquez pour ajouter</span>
                            </div>
                            <img id="apercuPhoto" class="image-profil" style="display:none" alt="Photo">
                        <?php endif; ?>
                        <input type="file" name="photo" id="champPhoto" accept="image/*">
                    </div>
                </div>

                <div class="grille-champs deux-colonnes">
                    <div class="champ">
                        <label>Nom complet <span class="obligatoire">*</span></label>
                        <input type="text" name="nom" value="<?= $donnees['nom'] ?? '' ?>" placeholder="OUATTARA Cheick Aboubacar" required>
                    </div>
                    <div class="champ">
                        <label>Titre / Poste</label>
                        <input type="text" name="titre" value="<?= $donnees['titre'] ?? '' ?>" placeholder="Étudiant en 2ème année EIT">
                    </div>
                    <div class="champ">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= $donnees['email'] ?? '' ?>" placeholder="email@exemple.com">
                    </div>
                    <div class="champ">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="<?= $donnees['telephone'] ?? '' ?>" placeholder="+225 05-55-15-96-90">
                    </div>
                    <div class="champ">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?= $donnees['ville'] ?? '' ?>" placeholder="Abidjan">
                    </div>
                    <div class="champ">
                        <label>LinkedIn / Portfolio</label>
                        <input type="text" name="linkedin" value="<?= $donnees['linkedin'] ?? '' ?>" placeholder="linkedin.com/in/...">
                    </div>
                </div>

                <div class="navigation-section">
                    <button type="button" class="bouton-precedent" data-prev="choix-modele">← Modèle</button>
                    <button type="button" class="bouton-suivant" data-next="profil-sec">Suivant →</button>
                </div>
            </div>

            <div class="section-formulaire" id="profil-sec">
                <div class="entete-section">
                    <span class="numero-section">02</span>
                    <div>
                        <h2>Profil professionnel</h2>
                        <p>Décrivez-vous en quelques lignes percutantes</p>
                    </div>
                </div>
                <div class="champ">
                    <label>Profil / Résumé</label>
                    <textarea name="profil" rows="5" placeholder="Étudiant passionné par le développement logiciel..."><?= $donnees['profil'] ?? '' ?></textarea>
                    <span class="aide-champ">Un bon profil = 3 à 5 lignes claires, concrètes, orientées résultats.</span>
                </div>
                <div class="navigation-section">
                    <button type="button" class="bouton-precedent" data-prev="identite">← Précédent</button>
                    <button type="button" class="bouton-suivant" data-next="experiences-sec">Suivant →</button>
                </div>
            </div>

            <div class="section-formulaire" id="experiences-sec">
                <div class="entete-section">
                    <span class="numero-section">03</span>
                    <div>
                        <h2>Expériences</h2>
                        <p>Stages, projets, missions, hackathons…</p>
                    </div>
                </div>
                <div class="champ">
                    <label>Expériences professionnelles</label>
                    <textarea name="experiences" rows="8" placeholder="BNETD — Stage d'immersion | 08/2025
- Développement d'applications web
- Gestion de bases de données

Junior Achievement — App santé mentale | 12/2023
- Développement mobile et web"><?= $donnees['experiences'] ?? '' ?></textarea>
                    <span class="aide-champ">Format : Entreprise — Poste | Date, puis missions avec •</span>
                </div>
                <div class="navigation-section">
                    <button type="button" class="bouton-precedent" data-prev="profil-sec">← Précédent</button>
                    <button type="button" class="bouton-suivant" data-next="formations-sec">Suivant →</button>
                </div>
            </div>

            <div class="section-formulaire" id="formations-sec">
                <div class="entete-section">
                    <span class="numero-section">04</span>
                    <div>
                        <h2>Formations</h2>
                        <p>Diplômes, cursus, certifications académiques</p>
                    </div>
                </div>
                <div class="champ">
                    <label>Formation</label>
                    <textarea name="formations" rows="6" placeholder="Licence EIT — INP-HB | 2025-2026
Électronique, Informatique, Télécommunications

Baccalauréat série C | 2023-2024"><?= $donnees['formations'] ?? '' ?></textarea>
                    <span class="aide-champ">Format : Diplôme — Établissement | Années</span>
                </div>
                <div class="navigation-section">
                    <button type="button" class="bouton-precedent" data-prev="experiences-sec">← Précédent</button>
                    <button type="button" class="bouton-suivant" data-next="competences-sec">Suivant →</button>
                </div>
            </div>

            <div class="section-formulaire" id="competences-sec">
                <div class="entete-section">
                    <span class="numero-section">05</span>
                    <div>
                        <h2>Compétences</h2>
                        <p>Vos savoir-faire techniques et transversaux</p>
                    </div>
                </div>
                <div class="grille-champs deux-colonnes">
                    <div class="champ">
                        <label>Compétences techniques</label>
                        <textarea name="competences" rows="5" placeholder="Python
Django
MySQL / PostgreSQL
Développement web"><?= $donnees['competences'] ?? '' ?></textarea>
                        <span class="aide-champ">Une compétence par ligne</span>
                    </div>
                    <div class="champ">
                        <label>Qualités personnelles</label>
                        <textarea name="qualites" rows="5" placeholder="Curiosité intellectuelle
Rigueur
Travail en équipe
Adaptabilité"><?= $donnees['qualites'] ?? '' ?></textarea>
                        <span class="aide-champ">Une qualité par ligne</span>
                    </div>
                </div>
                <div class="navigation-section">
                    <button type="button" class="bouton-precedent" data-prev="formations-sec">← Précédent</button>
                    <button type="button" class="bouton-suivant" data-next="extras-sec">Suivant →</button>
                </div>
            </div>

            <div class="section-formulaire" id="extras-sec">
                <div class="entete-section">
                    <span class="numero-section">06</span>
                    <div>
                        <h2>Langues, Certifications & Hobbies</h2>
                        <p>Les petits plus qui font la différence</p>
                    </div>
                </div>
                <div class="grille-champs deux-colonnes">
                    <div class="champ">
                        <label>Langues</label>
                        <textarea name="langues" rows="3" placeholder="Français — Natif
Anglais — Intermédiaire"><?= $donnees['langues'] ?? '' ?></textarea>
                    </div>
                    <div class="champ">
                        <label>Certifications</label>
                        <textarea name="certificats" rows="3" placeholder="English Access Program — US Embassy
Décodez l'ADN de l'innovateur"><?= $donnees['certificats'] ?? '' ?></textarea>
                    </div>
                    <div class="champ pleine-largeur">
                        <label>Hobbies & Centres d'intérêt</label>
                        <textarea name="hobbies" rows="2" placeholder="Musique, Basketball, Jeux vidéo"><?= $donnees['hobbies'] ?? '' ?></textarea>
                    </div>
                </div>
                <div class="navigation-section navigation-finale">
                    <button type="button" class="bouton-precedent" data-prev="competences-sec">← Précédent</button>
                    <button type="submit" class="bouton-generer">
                        <span class="icone-generer">✦</span> Générer mon CV
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<?php else: ?>

<div class="barre-outils-cv sans-impression">
    <div class="barre-outils-gauche">
        <a href="index.php" class="bouton-outil bouton-modifier">✏️ Modifier le CV</a>
    </div>
    <div class="barre-outils-centre">
        <span class="nom-dans-barre"><?= $donnees['nom'] ?></span>
        <span class="badge-modele badge-<?= $modele ?>"><?= $modele === 'classique' ? '🎩 Classique' : '⚡ Moderne' ?></span>
    </div>
    <div class="barre-outils-droite">
        <button onclick="window.print()" class="bouton-outil bouton-imprimer">🖨️ Imprimer / PDF</button>
    </div>
</div>

<?php if ($modele === 'classique'): ?>

<div class="page-cv cv-classique" id="documentCv">

    <div class="cv-colonne-gauche">
        <div class="cv-zone-identite">
            <?php if (!empty($donnees['photo'])): ?>
                <div class="cv-cadre-photo">
                    <img src="<?= $donnees['photo'] ?>" class="cv-photo" alt="Photo profil">
                </div>
            <?php else: ?>
                <div class="cv-cadre-photo">👤</div>
            <?php endif; ?>
            <h1 class="cv-nom"><?= strtoupper($donnees['nom']) ?></h1>
            <?php if (!empty($donnees['titre'])): ?>
                <p class="cv-poste"><?= $donnees['titre'] ?></p>
            <?php endif; ?>
        </div>

        <div class="cv-bloc">
            <h3 class="cv-titre-bloc"><span class="icone-bloc">✉</span> Contact</h3>
            <ul class="liste-contact">
                <?php if (!empty($donnees['email'])): ?><li><span class="icone-contact">📧</span><?= $donnees['email'] ?></li><?php endif; ?>
                <?php if (!empty($donnees['telephone'])): ?><li><span class="icone-contact">📞</span><?= $donnees['telephone'] ?></li><?php endif; ?>
                <?php if (!empty($donnees['ville'])): ?><li><span class="icone-contact">📍</span><?= $donnees['ville'] ?></li><?php endif; ?>
                <?php if (!empty($donnees['linkedin'])): ?><li><span class="icone-contact">🔗</span><?= $donnees['linkedin'] ?></li><?php endif; ?>
            </ul>
        </div>

        <?php if (!empty($donnees['competences'])): ?>
        <div class="cv-bloc">
            <h3 class="cv-titre-bloc"><span class="icone-bloc">⚙</span> Compétences</h3>
            <ul class="liste-competences">
                <?php foreach (lignesFiltrees($donnees['competences']) as $c): ?>
                    <li class="badge-competence"><?= $c ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (!empty($donnees['qualites'])): ?>
        <div class="cv-bloc">
            <h3 class="cv-titre-bloc"><span class="icone-bloc">★</span> Qualités</h3>
            <ul class="liste-qualites">
                <?php foreach (lignesFiltrees($donnees['qualites']) as $q): ?><li><?= $q ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (!empty($donnees['langues'])): ?>
        <div class="cv-bloc">
            <h3 class="cv-titre-bloc"><span class="icone-bloc">🌐</span> Langues</h3>
            <ul class="liste-langues">
                <?php foreach (lignesFiltrees($donnees['langues']) as $l): ?><li><?= $l ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (!empty($donnees['hobbies'])): ?>
        <div class="cv-bloc">
            <h3 class="cv-titre-bloc"><span class="icone-bloc">♥</span> Hobbies</h3>
            <p class="texte-hobbies"><?= $donnees['hobbies'] ?></p>
        </div>
        <?php endif; ?>
    </div>

    <div class="cv-colonne-droite">
        <?php if (!empty($donnees['profil'])): ?>
        <div class="cv-rubrique">
            <h2 class="cv-titre-rubrique">Profil</h2>
            <div class="cv-filet-rubrique"></div>
            <p class="texte-profil"><?= nl2br($donnees['profil']) ?></p>
        </div>
        <?php endif; ?>

        <?php if (!empty($donnees['experiences'])): ?>
        <div class="cv-rubrique">
            <h2 class="cv-titre-rubrique">Expériences</h2>
            <div class="cv-filet-rubrique"></div>
            <?php
            $blocs = array_filter(array_map('trim', preg_split('/\n\s*\n/', $donnees['experiences'])));
            foreach ($blocs as $bloc):
                $lignes = array_values(array_filter(array_map('trim', explode("\n", $bloc))));
                $titreBloc = $lignes[0] ?? '';
                $reste = array_slice($lignes, 1);
            ?>
            <div class="cv-item-experience">
                <div class="entete-experience">
                    <?php
                    if (str_contains($titreBloc, '|')) {
                        [$tit, $date] = array_map('trim', explode('|', $titreBloc, 2));
                        echo '<span class="titre-experience">'.$tit.'</span><span class="date-experience">'.$date.'</span>';
                    } else {
                        echo '<span class="titre-experience">'.$titreBloc.'</span>';
                    }
                    ?>
                </div>
                <?php if (!empty($reste)): ?>
                <ul class="points-experience">
                    <?php foreach ($reste as $r):
                        $r = ltrim($r, '•-– ');
                        if ($r !== ''): ?>
                        <li><?= $r ?></li>
                    <?php endif; endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($donnees['formations'])): ?>
        <div class="cv-rubrique">
            <h2 class="cv-titre-rubrique">Formation</h2>
            <div class="cv-filet-rubrique"></div>
            <?php
            $blocs = array_filter(array_map('trim', preg_split('/\n\s*\n/', $donnees['formations'])));
            foreach ($blocs as $bloc):
                $lignes = array_values(array_filter(array_map('trim', explode("\n", $bloc))));
                $titreBloc = $lignes[0] ?? '';
                $details = array_slice($lignes, 1);
            ?>
            <div class="cv-item-formation">
                <?php
                if (str_contains($titreBloc, '|')) {
                    [$tit, $date] = array_map('trim', explode('|', $titreBloc, 2));
                    echo '<div class="entete-formation"><span class="titre-formation">'.$tit.'</span><span class="date-formation">'.$date.'</span></div>';
                } else {
                    echo '<div class="entete-formation"><span class="titre-formation">'.$titreBloc.'</span></div>';
                }
                ?>
                <?php foreach ($details as $detail): ?>
                    <?php if (!empty($detail)): ?>
                        <p class="detail-formation"><?= $detail ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($donnees['certificats'])): ?>
        <div class="cv-rubrique">
            <h2 class="cv-titre-rubrique">Certifications</h2>
            <div class="cv-filet-rubrique"></div>
            <ul class="liste-certifications">
                <?php foreach (lignesFiltrees($donnees['certificats']) as $cert): ?>
                    <li><?= $cert ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php else: ?>

<div class="page-cv cv-moderne" id="documentCv">

    <div class="cv-bandeau-haut">
        <div class="cv-bandeau-fond"></div>
        <div class="cv-bandeau-contenu">
            <div class="cv-cadre-photo-rond">
                <?php if (!empty($donnees['photo'])): ?>
                    <img src="<?= $donnees['photo'] ?>" class="cv-photo-rond" alt="Photo">
                <?php else: ?>
                    👤
                <?php endif; ?>
            </div>
            <div class="cv-infos-haut">
                <h1 class="cv-nom-moderne"><?= strtoupper($donnees['nom']) ?></h1>
                <?php if (!empty($donnees['titre'])): ?>
                    <p class="cv-poste-moderne"><?= $donnees['titre'] ?></p>
                <?php endif; ?>
                <div class="cv-contacts-modernes">
                    <?php if (!empty($donnees['email'])): ?>
                        <span class="cv-pastille-contact">📧 <?= $donnees['email'] ?></span>
                    <?php endif; ?>
                    <?php if (!empty($donnees['telephone'])): ?>
                        <span class="cv-pastille-contact">📞 <?= $donnees['telephone'] ?></span>
                    <?php endif; ?>
                    <?php if (!empty($donnees['ville'])): ?>
                        <span class="cv-pastille-contact">📍 <?= $donnees['ville'] ?></span>
                    <?php endif; ?>
                    <?php if (!empty($donnees['linkedin'])): ?>
                        <span class="cv-pastille-contact">🔗 <?= $donnees['linkedin'] ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="cv-corps-moderne">

        <div class="cv-colonne-principale">

            <?php if (!empty($donnees['profil'])): ?>
            <div class="cv-section-moderne">
                <div class="cv-entete-section-moderne">
                    <div class="icone-section-moderne">👤</div>
                    <h2 class="titre-section-moderne">Profil</h2>
                </div>
                <p class="texte-profil-moderne"><?= nl2br($donnees['profil']) ?></p>
            </div>
            <?php endif; ?>

            <?php if (!empty($donnees['experiences'])): ?>
            <div class="cv-section-moderne">
                <div class="cv-entete-section-moderne">
                    <div class="icone-section-moderne">💼</div>
                    <h2 class="titre-section-moderne">Expériences</h2>
                </div>
                <?php
                $blocs = array_filter(array_map('trim', preg_split('/\n\s*\n/', $donnees['experiences'])));
                foreach ($blocs as $bloc):
                    $lignes = array_values(array_filter(array_map('trim', explode("\n", $bloc))));
                    $titreBloc = $lignes[0] ?? '';
                    $reste = array_slice($lignes, 1);
                ?>
                <div class="cv-item-experience-moderne">
                    <?php
                    if (str_contains($titreBloc, '|')) {
                        [$tit, $date] = array_map('trim', explode('|', $titreBloc, 2));
                        echo '<div class="entete-experience-moderne"><span class="titre-experience-moderne">'.$tit.'</span><span class="date-experience-moderne">'.$date.'</span></div>';
                    } else {
                        echo '<div class="entete-experience-moderne"><span class="titre-experience-moderne">'.$titreBloc.'</span></div>';
                    }
                    ?>
                    <?php if (!empty($reste)): ?>
                    <ul class="points-experience-moderne">
                        <?php foreach ($reste as $r):
                            $r = ltrim($r, '•-– ');
                            if ($r !== ''): ?>
                            <li><?= $r ?></li>
                        <?php endif; endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($donnees['formations'])): ?>
            <div class="cv-section-moderne">
                <div class="cv-entete-section-moderne">
                    <div class="icone-section-moderne">🎓</div>
                    <h2 class="titre-section-moderne">Formation</h2>
                </div>
                <?php
                $blocs = array_filter(array_map('trim', preg_split('/\n\s*\n/', $donnees['formations'])));
                foreach ($blocs as $bloc):
                    $lignes = array_values(array_filter(array_map('trim', explode("\n", $bloc))));
                    $titreBloc = $lignes[0] ?? '';
                    $details = array_slice($lignes, 1);
                ?>
                <div class="cv-item-formation-moderne">
                    <?php
                    if (str_contains($titreBloc, '|')) {
                        [$tit, $date] = array_map('trim', explode('|', $titreBloc, 2));
                        echo '<div class="entete-formation-moderne"><span class="titre-formation-moderne">'.$tit.'</span><span class="date-formation-moderne">'.$date.'</span></div>';
                    } else {
                        echo '<div class="entete-formation-moderne"><span class="titre-formation-moderne">'.$titreBloc.'</span></div>';
                    }
                    ?>
                    <?php foreach ($details as $detail): ?>
                        <?php if (!empty($detail)): ?>
                            <p class="detail-formation-moderne"><?= $detail ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div>

        <div class="cv-colonne-laterale">

            <?php if (!empty($donnees['competences'])): ?>
            <div class="cv-bloc-lateral">
                <h3 class="cv-titre-lateral">⚙ Compétences</h3>
                <?php
                $comps = lignesFiltrees($donnees['competences']);
                $i = 0;
                foreach ($comps as $c):
                    $i++;
                    $pct = max(55, 95 - ($i - 1) * 7);
                ?>
                <div class="cv-competence-barre">
                    <div class="cv-competence-label"><?= $c ?></div>
                    <div class="cv-competence-fond">
                        <div class="cv-competence-remplissage" style="width:<?= $pct ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($donnees['qualites'])): ?>
            <div class="cv-bloc-lateral">
                <h3 class="cv-titre-lateral">★ Qualités</h3>
                <ul class="liste-qualites-moderne">
                    <?php foreach (lignesFiltrees($donnees['qualites']) as $q): ?><li><?= $q ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (!empty($donnees['langues'])): ?>
            <div class="cv-bloc-lateral">
                <h3 class="cv-titre-lateral">🌐 Langues</h3>
                <ul class="liste-langues-moderne">
                    <?php foreach (lignesFiltrees($donnees['langues']) as $l): ?><li><?= $l ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (!empty($donnees['certificats'])): ?>
            <div class="cv-bloc-lateral">
                <h3 class="cv-titre-lateral">🏅 Certifications</h3>
                <ul class="liste-certifs-moderne">
                    <?php foreach (lignesFiltrees($donnees['certificats']) as $cert): ?><li><?= $cert ?></li><?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (!empty($donnees['hobbies'])): ?>
            <div class="cv-bloc-lateral">
                <h3 class="cv-titre-lateral">♥ Hobbies</h3>
                <p class="texte-hobbies-moderne"><?= $donnees['hobbies'] ?></p>
            </div>
            <?php endif; ?>

        </div>
    </div>

</div>
<?php endif; ?>

<div class="actions-bas-page sans-impression">
    <a href="index.php" class="bouton-outil bouton-modifier">✏️ Retour édition</a>
    <button onclick="window.print()" class="bouton-outil bouton-imprimer">🖨️ Imprimer</button>
</div>

<?php endif; ?>

<script src="cv.js"></script>
</body>
</html>