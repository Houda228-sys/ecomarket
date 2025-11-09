<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une activité - EcoTunisie</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4a6fa5;
            --primary-dark: #3a5984;
            --secondary: #6b8e23;
            --accent: #d4af37;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --white: #ffffff;
            --border-radius: 12px;
            --box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
            min-height: 100vh;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 1.5rem 0;
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            margin-bottom: 1rem;
        }

        .logo i {
            font-size: 1.8rem;
        }

        .header-content h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .header-content p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        /* Container principal */
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Carte du formulaire */
        .form-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--white);
            font-size: 2rem;
        }

        .form-header h2 {
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--gray);
        }

        /* Formulaire */
        .create-form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--primary);
            width: 20px;
        }

        .form-control {
            padding: 1rem 1.2rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
            background-color: var(--white);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
            line-height: 1.5;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236c757d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
        }

        /* Upload d'image */
        .file-upload {
            position: relative;
        }

        .file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 2rem;
            border: 2px dashed var(--light-gray);
            border-radius: var(--border-radius);
            background: var(--light);
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }

        .file-upload-label:hover {
            border-color: var(--primary);
            background: rgba(74, 111, 165, 0.05);
        }

        .file-upload-icon {
            font-size: 2.5rem;
            color: var(--gray);
        }

        .file-upload-text {
            color: var(--gray);
        }

        .file-upload-text strong {
            color: var(--primary);
        }

        .file-preview {
            display: none;
            margin-top: 1rem;
            text-align: center;
        }

        .file-preview img {
            max-width: 200px;
            max-height: 150px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        /* Boutons */
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
            flex: 1;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(74, 111, 165, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Conseils */
        .tips-section {
            background: linear-gradient(135deg, var(--light) 0%, var(--white) 100%);
            border-radius: var(--border-radius);
            padding: 2rem;
            border-left: 4px solid var(--accent);
        }

        .tips-section h3 {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .tips-list {
            list-style: none;
        }

        .tips-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .tips-list li i {
            color: var(--success);
            margin-top: 0.2rem;
            flex-shrink: 0;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 3rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
            }
            
            .form-card {
                padding: 1.5rem;
            }
            
            .form-header h2 {
                font-size: 1.5rem;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .header-content h1 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            .form-card {
                padding: 1rem;
            }
            
            .form-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-card {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <a href="/home" class="logo">
                <i class="fas fa-hands-helping"></i>
                <span>EcoTunisie</span>
            </a>
            <h1>Créer une nouvelle activité</h1>
            <p>Partagez votre initiative et mobilisez la communauté</p>
        </div>
    </header>

    <div class="container">
        <!-- Carte du formulaire -->
        <div class="form-card">
            <div class="form-header">
                <div class="form-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <h2>Publier une activité</h2>
                <p>Remplissez les informations de votre activité citoyenne</p>
            </div>

            <form class="create-form" action="/activities/store.php" method="POST" enctype="multipart/form-data" id="activityForm">
                <!-- Titre -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-heading"></i>
                        Titre de l'activité
                    </label>
                    <input type="text" name="titre" class="form-control" 
                           placeholder="Ex: Nettoyage de la plage de Sousse, Cours de soutien scolaire..." 
                           required maxlength="100">
                    <small style="color: var(--gray); margin-top: 0.3rem;">Maximum 100 caractères</small>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i>
                        Description détaillée
                    </label>
                    <textarea name="description" class="form-control" 
                              placeholder="Décrivez en détail votre activité : objectifs, déroulement, équipement nécessaire, etc."
                              required></textarea>
                </div>

                <!-- Localisation -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-map-marker-alt"></i>
                        Localisation
                    </label>
                    <input type="text" name="localisation" class="form-control" 
                           placeholder="Ex: Tunis, Sousse, 15 Rue de la République..." 
                           required>
                </div>

                <!-- Date et heure -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar-alt"></i>
                        Date et heure
                    </label>
                    <input type="datetime-local" name="date_heure" class="form-control" required>
                </div>

                <!-- Participants -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-users"></i>
                        Nombre maximum de participants
                    </label>
                    <input type="number" name="max_participants" class="form-control" 
                           placeholder="Ex: 20" min="1" max="1000" required>
                </div>

                <!-- Catégorie -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tag"></i>
                        Catégorie
                    </label>
                    <select name="categorie_id" class="form-control" required>
                        <option value="">Sélectionner une catégorie</option>
                        <option value="1">🌿 Environnement & Climat</option>
                        <option value="2">💊 Santé & Bien-être</option>
                        <option value="3">📚 Éducation & Formation</option>
                        <option value="4">🤝 Solidarité & Entraide</option>
                        <option value="5">🍎 Alimentation & Nutrition</option>
                        <option value="6">⚖️ Égalité & Justice sociale</option>
                        <option value="7">💼 Emploi & Économie</option>
                        <option value="8">🏙️ Villes durables</option>
                    </select>
                </div>

                <!-- Image -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image"></i>
                        Image de l'activité
                    </label>
                    <div class="file-upload">
                        <input type="file" name="image" accept="image/*" required id="imageInput">
                        <div class="file-upload-label" id="fileUploadLabel">
                            <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                            <div class="file-upload-text">
                                <strong>Cliquez pour choisir une image</strong><br>
                                <small>Formats acceptés: JPG, PNG, WEBP (max 5MB)</small>
                            </div>
                        </div>
                    </div>
                    <div class="file-preview" id="filePreview">
                        <img id="previewImage" src="" alt="Aperçu">
                        <p id="fileName"></p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="window.history.back()">
                        <i class="fas fa-arrow-left"></i>
                        Retour
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i>
                        Publier l'activité
                    </button>
                </div>
            </form>
        </div>

        <!-- Section conseils -->
        <div class="tips-section">
            <h3>
                <i class="fas fa-lightbulb"></i>
                Conseils pour une bonne activité
            </h3>
            <ul class="tips-list">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Soyez précis</strong> dans la description pour attirer les participants intéressés
                    </div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Choisissez une image attractive</strong> qui représente bien votre activité
                    </div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Planifiez à l'avance</strong> pour permettre aux participants de s'organiser
                    </div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Respectez la capacité d'accueil</strong> pour garantir une bonne expérience
                    </div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <strong>Pensez aux ODD</strong> que votre activité soutient pour maximiser l'impact
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 EcoTunisie - Plateforme citoyenne pour un avenir meilleur</p>
        <p style="margin-top: 0.5rem; opacity: 0.8; font-size: 0.9rem;">
            Ensemble, nous construisons une Tunisie plus durable et solidaire
        </p>
    </footer>

    <script>
        // Gestion de l'aperçu de l'image
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('filePreview');
            const previewImage = document.getElementById('previewImage');
            const fileName = document.getElementById('fileName');
            const fileUploadLabel = document.getElementById('fileUploadLabel');

            if (file) {
                // Vérification de la taille (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Le fichier est trop volumineux. Maximum 5MB autorisé.');
                    this.value = '';
                    return;
                }

                // Vérification du type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Format de fichier non supporté. Utilisez JPG, PNG ou WEBP.');
                    this.value = '';
                    return;
                }

                // Affichage de l'aperçu
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    fileName.textContent = file.name;
                    preview.style.display = 'block';
                    
                    // Mise à jour du label
                    fileUploadLabel.innerHTML = `
                        <i class="fas fa-check-circle file-upload-icon" style="color: var(--success);"></i>
                        <div class="file-upload-text">
                            <strong>Image sélectionnée</strong><br>
                            <small>Cliquez pour changer</small>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
                fileUploadLabel.innerHTML = `
                    <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                    <div class="file-upload-text">
                        <strong>Cliquez pour choisir une image</strong><br>
                        <small>Formats acceptés: JPG, PNG, WEBP (max 5MB)</small>
                    </div>
                `;
            }
        });

        // Validation du formulaire
        document.getElementById('activityForm').addEventListener('submit', function(e) {
            const title = document.querySelector('input[name="titre"]');
            const date = document.querySelector('input[name="date_heure"]');
            const participants = document.querySelector('input[name="max_participants"]');
            
            // Validation de la date (au moins 1 heure dans le futur)
            const now = new Date();
            const selectedDate = new Date(date.value);
            const minDate = new Date(now.getTime() + 60 * 60 * 1000); // 1 heure plus tard
            
            if (selectedDate < minDate) {
                e.preventDefault();
                alert('Veuillez sélectionner une date au moins 1 heure dans le futur.');
                date.focus();
                return;
            }
            
            // Validation du nombre de participants
            if (participants.value < 1 || participants.value > 1000) {
                e.preventDefault();
                alert('Le nombre de participants doit être entre 1 et 1000.');
                participants.focus();
                return;
            }

            // Animation de soumission
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publication en cours...';
            submitBtn.disabled = true;
        });

        // Compteur de caractères pour le titre
        const titleInput = document.querySelector('input[name="titre"]');
        titleInput.addEventListener('input', function() {
            const counter = this.parentElement.querySelector('small');
            if (counter && !counter.classList.contains('char-counter')) {
                const charCounter = document.createElement('small');
                charCounter.style.color = 'var(--gray)';
                charCounter.style.marginTop = '0.3rem';
                charCounter.classList.add('char-counter');
                this.parentElement.appendChild(charCounter);
            }
            
            const counterElement = this.parentElement.querySelector('.char-counter');
            if (counterElement) {
                const remaining = 100 - this.value.length;
                counterElement.textContent = `${remaining} caractères restants`;
                counterElement.style.color = remaining < 20 ? 'var(--warning)' : 'var(--gray)';
            }
        });
    </script>
</body>
</html>