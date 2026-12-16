
<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BEN Formation | Formation CATIA en ligne</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #090D19;
            color: #E8EDF7;
            font-family: Arial, sans-serif;
        }

        /* HEADER */

        header {
            background: #090D19;
            border-bottom: 1px solid #1B2940;
        }

        .topbar {
            height: 95px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
        }

        .logo {
            background: #F5F7FA;
            color: #2563EB;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 22px;
            font-weight: bold;
        }

        .language {
            background: #141D30;
            color: white;
            border: 1px solid #303C52;
            padding: 12px 22px;
            border-radius: 30px;
        }

        nav {
            border-top: 1px solid #1B2940;
            border-bottom: 1px solid #263650;
            display: flex;
            justify-content: center;
            gap: 35px;
            padding: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: #A8B4C8;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #78A9FF;
        }

        /* HERO */

        .hero {
            display: flex;
            align-items: center;
            gap: 55px;
            padding: 65px 7%;
        }

        .hero-content {
            flex: 1;
        }

        .number {
            color: #80B5FF;
            margin-bottom: 25px;
            font-weight: bold;
        }

        h1 {
            font-size: 48px;
            line-height: 1.4;
            margin-bottom: 20px;
        }

        h1 span {
            color: #78A9FF;
        }

        .description {
            color: #AAB6C8;
            font-size: 19px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 35px;
        }

        .tags span {
            background: #112640;
            color: #8FC9FF;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .buttons a {
            text-decoration: none;
            padding: 19px 27px;
            border-radius: 14px;
            font-weight: bold;
            transition: 0.3s;
        }

        .primary {
            background: #2865E9;
            color: white;
        }

        .primary:hover {
            background: #174BC0;
        }

        .secondary {
            background: #141D30;
            color: white;
            border: 1px solid #263650;
        }

        .secondary:hover {
            border-color: #78A9FF;
        }

        /* HERO IMAGE */

        .hero-image {
            flex: 1;
            min-height: 440px;
            border: 2px solid #168C83;
            border-radius: 25px;
            background: radial-gradient(
                circle at center,
                #203B57,
                #101A30 65%,
                #090D19
            );
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-image::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(#31516A33 1px, transparent 1px),
                linear-gradient(90deg, #31516A33 1px, transparent 1px);
            background-size: 35px 35px;
            transform: perspective(400px) rotateX(50deg) scale(1.5);
        }

        .model {
            font-size: 100px;
            position: relative;
            z-index: 1;
        }

        .live {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #111B30;
            padding: 12px 20px;
            border: 1px solid #168C83;
            border-radius: 30px;
            font-size: 13px;
        }

        .live span {
            color: #20C997;
        }

        /* COMMON SECTION HEADER */

        .section-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-header .number {
            color: #78A9FF;
            font-weight: bold;
        }

        .section-header h2 {
            font-size: 38px;
            margin: 20px 0;
        }

        .section-header p {
            color: #AAB6C8;
            line-height: 1.8;
            font-size: 17px;
        }

        /* PROGRAMME */

        .programme {
            padding: 85px 7%;
            background: #0D1423;
        }

        .programme-details {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 30px 0 45px;
        }

        .programme-details span {
            background: #112640;
            color: #8FC9FF;
            padding: 13px 20px;
            border-radius: 8px;
            border: 1px solid #263650;
        }

        .programme-table-container {
            overflow-x: auto;
            border: 1px solid #263650;
            border-radius: 15px;
            background: #111B30;
        }

        .programme-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .programme-table th {
            background: #172944;
            color: #78A9FF;
            padding: 20px;
            text-align: left;
        }

        .programme-table td {
            padding: 20px;
            border-top: 1px solid #263650;
            color: #AAB6C8;
            line-height: 1.7;
        }

        .programme-table td:first-child {
            color: #78A9FF;
            font-weight: bold;
            white-space: nowrap;
        }

        .programme-table td:nth-child(2) {
            color: #E8EDF7;
            font-weight: bold;
            min-width: 190px;
        }

        .programme-table tbody tr:hover {
            background: #172944;
        }

        .programme-note {
            margin-top: 30px;
            padding: 22px;
            background: #112640;
            border-left: 4px solid #2865E9;
            border-radius: 8px;
            color: #AAB6C8;
            line-height: 1.8;
        }

        .programme-note strong {
            color: #78A9FF;
        }

        /* METHODE */

        .methode {
            padding: 85px 7%;
            background: #090D19;
        }

        .methode-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .methode-card {
            background: #111B30;
            border: 1px solid #263650;
            border-radius: 18px;
            padding: 30px;
            transition: 0.3s;
        }

        .methode-card:hover {
            transform: translateY(-6px);
            border-color: #2865E9;
        }

        .methode-icon {
            width: 55px;
            height: 55px;
            background: #112640;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 22px;
        }

        .methode-card h3 {
            font-size: 21px;
            margin-bottom: 15px;
        }

        .methode-card p {
            color: #AAB6C8;
            line-height: 1.8;
            font-size: 15px;
        }

        .methode-footer {
            margin-top: 35px;
            padding: 25px;
            background: #112640;
            border-left: 4px solid #2865E9;
            border-radius: 8px;
            text-align: center;
            color: #AAB6C8;
            line-height: 1.8;
        }

        .methode-footer strong {
            color: #78A9FF;
        }

        /* FOOTER */

        footer {
            background: #090D19;
            border-top: 1px solid #263650;
            padding: 30px 7%;
            text-align: center;
            color: #AAB6C8;
            font-size: 14px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            .hero {
                flex-direction: column;
                padding: 35px 5%;
            }

            h1 {
                font-size: 34px;
            }

            .hero-image {
                width: 100%;
                min-height: 300px;
            }

            nav {
                gap: 20px;
            }

            .programme,
            .methode {
                padding: 55px 5%;
            }

            .section-header h2 {
                font-size: 29px;
            }

            .programme-details {
                flex-direction: column;
                align-items: center;
            }

            .methode-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {

            .topbar {
                padding: 0 5%;
            }

            .logo {
                font-size: 18px;
            }

            nav {
                gap: 15px;
                font-size: 13px;
            }

            .buttons a {
                width: 100%;
                text-align: center;
            }
        }

    
/* OFFRES SECTION */

.offres {
    padding: 85px 7%;
    background: #0D1423;
}

.offres-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.offre-card {
    background: #111B30;
    border: 1px solid #263650;
    border-radius: 18px;
    padding: 32px;
    transition: 0.3s;
}

.offre-card:hover {
    transform: translateY(-7px);
    border-color: #2865E9;
}

.offre-number {
    color: #78A9FF;
    font-weight: bold;
    font-size: 14px;
}

.offre-card h3 {
    font-size: 24px;
    margin: 20px 0 12px;
}

.offre-card p {
    color: #AAB6C8;
    line-height: 1.8;
    margin-bottom: 20px;
}

.offre-price {
    color: #78A9FF;
    font-size: 25px;
    font-weight: bold;
    margin: 25px 0;
}

.offre-card ul {
    list-style: none;
    margin-bottom: 25px;
}

.offre-card li {
    color: #AAB6C8;
    padding: 10px 0;
    border-bottom: 1px solid #263650;
}

.offre-card a {
    display: block;
    text-align: center;
    background: #2865E9;
    color: white;
    padding: 14px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

.offre-card a:hover {
    background: #174BC0;
}

@media (max-width: 850px) {
    .offres-grid {
        grid-template-columns: 1fr;
    }
}

/* RESERVATION SECTION */

.reservation {
    padding: 85px 7%;
    background: #090D19;
}

.reservation-container {
    max-width: 750px;
    margin: auto;
    background: #111B30;
    border: 1px solid #263650;
    border-radius: 20px;
    padding: 40px;
}

.reservation-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.form-group label {
    color: #E8EDF7;
    font-weight: bold;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 15px;
    background: #090D19;
    border: 1px solid #303C52;
    border-radius: 9px;
    color: white;
    font-size: 15px;
    outline: none;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2865E9;
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.reservation-form button {
    background: #2865E9;
    color: white;
    border: none;
    padding: 17px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.reservation-form button:hover {
    background: #174BC0;
}

.form-error {
    color: #FF7777;
    font-size: 13px;
}

.success-message {
    background: #123D36;
    color: #6EE7B7;
    padding: 15px;
    border-radius: 9px;
    margin-bottom: 20px;
}

@media (max-width: 600px) {
    .reservation-container {
        padding: 25px 18px;
    }
}


    </style>

</head>

<body>

    <!-- HEADER -->

    <header>

        <div class="topbar">

            <div class="logo">BEN Formation</div>

            <button class="language">🌐 FR</button>

        </div>

        <nav>
            <a href="#accueil">Accueil</a>
            <a href="#programme">Programme</a>
            <a href="#methode">Méthode de formation</a>
            <a href="#offres">Offres</a>
            <a href="#reservation">Réservation</a>
           
        </nav>

    </header>


    <!-- 01 PRESENTATION -->

    <main class="hero" id="accueil">

        <div class="hero-content">

            <div class="number">01 — PRÉSENTATION</div>

            <h1>
                Un programme <span>professionnel</span>
                adapté à vos objectifs
            </h1>

            <p class="description">
                Développez vos compétences et acquérez une
                expérience pratique grâce à notre programme
                professionnel 100% en ligne.
            </p>

            <div class="tags">
                <span>Apprentissage pratique</span>
                <span>100% en ligne</span>
                <span>Accompagnement</span>
                <span>Compétences professionnelles</span>
            </div>

            <div class="buttons">
                <a href="#reservation" class="primary">
                    Réserver ma place
                </a>

                <a href="#programme" class="secondary">
                    Voir le programme
                </a>
            </div>

        </div>

        <div class="hero-image">

            <div class="live">
                Formation en ligne <span>●</span>
            </div>

            <div class="model">🎓</div>

        </div>

    </main>


    <!-- 02 PROGRAMME -->

    <section class="programme" id="programme">

        <div class="section-header">

            <span class="number">02 — LE PROGRAMME</span>

            <h2>Programme de formation</h2>

            <p>
                Un parcours structuré pour maîtriser les outils
                de conception mécanique avec CATIA.
            </p>

            <div class="programme-details">
                <span>8 semaines</span>
                <span>5 modules techniques</span>
                <span>1 projet final</span>
            </div>

        </div>

        <div class="programme-table-container">

            <table class="programme-table">

                <thead>
                    <tr>
                        <th>Semaine</th>
                        <th>Module</th>
                        <th>Description</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>Sketcher</td>
                        <td>
                            Création de formes 2D précises,
                            entièrement contraintes par des dimensions
                            et des relations géométriques.
                        </td>
                    </tr>

                    <tr>
                        <td>2 – 3</td>
                        <td>Part Design</td>
                        <td>
                            Conception de pièces mécaniques 3D paramétriques :
                            extrusion, évidement, perçage et congés.
                        </td>
                    </tr>

                    <tr>
                        <td>4 – 5</td>
                        <td>Assembly Design</td>
                        <td>
                            Assemblage des pièces à l'aide de contraintes
                            mécaniques et vérification des interférences.
                        </td>
                    </tr>

                    <tr>
                        <td>6</td>
                        <td>Generative Shape Design</td>
                        <td>
                            Conception de surfaces et de formes complexes
                            à l'aide des outils avancés de modélisation surfacique.
                        </td>
                    </tr>

                    <tr>
                        <td>7</td>
                        <td>Drafting</td>
                        <td>
                            Réalisation de dessins techniques avec vues,
                            coupes, cotations et nomenclature (BOM).
                        </td>
                    </tr>

                    <tr>
                        <td>8</td>
                        <td>Projet final</td>
                        <td>
                            Réalisation d'un projet mécanique complet
                            et évaluation finale pour l'obtention du certificat.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="programme-note">

            <strong>Les formules 2 et 3 :</strong>

            Les mêmes modules sont proposés sous forme de vidéos
            préenregistrées, à suivre à votre propre rythme.

        </div>

    </section>


    <!-- 03 METHODE DE FORMATION -->

    <section class="methode" id="methode">

        <div class="section-header">

            <span class="number">03 — NOTRE MÉTHODE DE FORMATION</span>

            <h2>Apprenez à distance, progressez avec confiance.</h2>

            <p>
                Chez BEN Formation, nous proposons des séances de
                formation en ligne pour vous accompagner tout au
                long de votre apprentissage.
            </p>

        </div>


        <div class="methode-grid">

            <!-- CARD 1 -->

            <div class="methode-card">

                <div class="methode-icon">💻</div>

                <h3>Séances en direct sur Zoom</h3>

                <p>
                    Participez à des cours interactifs avec un formateur,
                    suivez les explications et découvrez les outils
                    étape par étape.
                </p>

            </div>


            <!-- CARD 2 -->

            <div class="methode-card">

                <div class="methode-icon">💬</div>

                <h3>Accompagnement via WhatsApp</h3>

                <p>
                    Restez en contact avec le formateur pour recevoir
                    les informations, poser vos questions et échanger
                    pendant votre parcours.
                </p>

            </div>


            <!-- CARD 3 -->

            <div class="methode-card">

                <div class="methode-icon">⚙️</div>

                <h3>Démonstrations pratiques</h3>

                <p>
                    Apprenez à utiliser les outils de CATIA grâce à
                    des démonstrations et des exercices pratiques.
                </p>

            </div>


            <!-- CARD 4 -->

            <div class="methode-card">

                <div class="methode-icon">📈</div>

                <h3>Suivi de votre progression</h3>

                <p>
                    Avancez progressivement, consolidez vos compétences
                    et préparez votre projet final.
                </p>

            </div>

        </div>


        <div class="methode-footer">

            <strong>Notre engagement :</strong>

            Une formation à distance, un accompagnement continu
            et un apprentissage orienté vers la pratique.

        </div>

    </section>


<!-- 04 NOS OFFRES -->

<section class="offres" id="offres">

    <div class="section-header">

        <span class="number">04 — NOS OFFRES</span>

        <h2>Choisissez votre formule</h2>

        <p>
            Découvrez nos différentes formules de formation
            et choisissez celle qui correspond à vos besoins.
        </p>

    </div>

    <div class="offres-grid">

        <!-- FORMULE 1 -->

        <div class="offre-card">

            <span class="offre-number">FORMULE 01</span>

            <h3>Formation en direct</h3>

            <p>
                Apprenez avec un formateur lors de séances
                interactives en ligne.
            </p>

            <div class="offre-price">Sur demande</div>

            <ul>
                <li>✓ Séances en direct sur Zoom</li>
                <li>✓ Accompagnement via WhatsApp</li>
                <li>✓ Démonstrations pratiques</li>
                <li>✓ Échanges avec le formateur</li>
            </ul>

            <a href="#reservation">Choisir cette formule</a>

        </div>


        <!-- FORMULE 2 -->

        <div class="offre-card">

            <span class="offre-number">FORMULE 02</span>

            <h3>Formation vidéo</h3>

            <p>
                Accédez aux contenus de formation
                sous forme de vidéos enregistrées.
            </p>

            <div class="offre-price">Sur demande</div>

            <ul>
                <li>✓ Vidéos préenregistrées</li>
                <li>✓ Apprentissage à votre rythme</li>
                <li>✓ Accès aux modules techniques</li>
                <li>✓ Flexibilité d'apprentissage</li>
            </ul>

            <a href="#reservation">Choisir cette formule</a>

        </div>


        <!-- FORMULE 3 -->

        <div class="offre-card">

            <span class="offre-number">FORMULE 03</span>

            <h3>Formation vidéo</h3>

            <p>
                Suivez les modules enregistrés
                selon votre propre disponibilité.
            </p>

            <div class="offre-price">Sur demande</div>

            <ul>
                <li>✓ Vidéos préenregistrées</li>
                <li>✓ Apprentissage autonome</li>
                <li>✓ Modules techniques CATIA</li>
                <li>✓ Progression à votre rythme</li>
            </ul>

            <a href="#reservation">Choisir cette formule</a>

        </div>

    </div>

</section>

<!-- 05 RESERVATION -->

<section class="reservation" id="reservation">

    <div class="section-header">

        <span class="number">05 — RÉSERVATION</span>

        <h2>Réservez votre formation</h2>

        <p>
            Remplissez le formulaire ci-dessous.
            Notre équipe vous contactera prochainement.
        </p>

    </div>

    <div class="reservation-container">

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('reservations.store') }}"
              method="POST"
              class="reservation-form">

            @csrf

            <div class="form-group">
                <label for="nom">Nom complet</label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="{{ old('nom') }}"
                    placeholder="Votre nom complet"
                    required
                >

                @error('nom')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="exemple@email.com"
                    required
                >

                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone / WhatsApp</label>

                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    value="{{ old('telephone') }}"
                    placeholder="Votre numéro de téléphone"
                    required
                >

                @error('telephone')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="formule">Formule choisie</label>

                <select id="formule" name="formule" required>

                    <option value="">Choisir une formule</option>

                    <option value="Formule 1"
                        {{ old('formule') == 'Formule 1' ? 'selected' : '' }}>
                        Formule 1
                    </option>

                    <option value="Formule 2"
                        {{ old('formule') == 'Formule 2' ? 'selected' : '' }}>
                        Formule 2
                    </option>

                    <option value="Formule 3"
                        {{ old('formule') == 'Formule 3' ? 'selected' : '' }}>
                        Formule 3
                    </option>

                </select>

                @error('formule')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="message">Message (facultatif)</label>

                <textarea
                    id="message"
                    name="message"
                    placeholder="Votre message..."
                >{{ old('message') }}</textarea>

                @error('message')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit">
                Envoyer ma réservation
            </button>

        </form>

    </div>

</section>


    <!-- FOOTER -->

    <footer>

        <p>© 2026 BEN Formation. Tous droits réservés.</p>

    </footer>


</body>

</html>
