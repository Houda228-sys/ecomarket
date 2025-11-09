<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités - EcoTunisie</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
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
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 1.5rem 0;
            box-shadow: var(--box-shadow);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
        }

        .logo i {
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .nav-links a.active {
            background: var(--white);
            color: var(--primary);
        }

        /* Container principal */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Section création d'activité */
        .create-section {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        .create-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            padding: 1rem;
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
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .file-upload {
            position: relative;
            display: inline-block;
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
            align-items: center;
            gap: 10px;
            padding: 1rem;
            border: 2px dashed var(--light-gray);
            border-radius: var(--border-radius);
            background: var(--light);
            cursor: pointer;
            transition: var(--transition);
        }

        .file-upload-label:hover {
            border-color: var(--primary);
            background: rgba(74, 111, 165, 0.05);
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
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(74, 111, 165, 0.3);
        }

        .btn-secondary {
            background: var(--secondary);
            color: var(--white);
        }

        .btn-secondary:hover {
            background: #5a7a1a;
            transform: translateY(-2px);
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

        /* Barre de recherche et filtres */
        .filters-section {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .search-filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .search-box {
            position: relative;
            grid-column: 1 / -1;
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .search-box input {
            padding-left: 3rem;
            width: 100%;
        }

        /* Liste des activités */
        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .activity-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            position: relative;
        }

        .activity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .activity-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .activity-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--primary);
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .activity-content {
            padding: 1.5rem;
        }

        .activity-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .activity-description {
            color: var(--gray);
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .activity-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--gray);
        }

        .meta-item i {
            color: var(--primary);
        }

        .progress-bar {
            height: 8px;
            background: var(--light-gray);
            border-radius: 4px;
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success), var(--secondary));
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        .activity-actions {
            display: flex;
            gap: 0.5rem;
        }

        .activity-actions .btn {
            flex: 1;
            padding: 0.8rem;
            font-size: 0.9rem;
        }

        .map-container {
            height: 150px;
            margin-top: 1rem;
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 3rem;
        }

        /* Modal pour les détails */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--white);
            border-radius: var(--border-radius);
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
            z-index: 10;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .activities-grid {
                grid-template-columns: 1fr;
            }
            
            .create-form {
                grid-template-columns: 1fr;
            }
            
            .search-filters {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .activity-actions {
                flex-direction: column;
            }
            
            .section-title {
                font-size: 1.3rem;
            }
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
            
            <ul class="nav-links">
                <li><a href="/home">Accueil</a></li>
                <li><a href="/dashboard">Dashboard</a></li>
                <li><a href="/activities" class="active">Activités</a></li>
                <li><a href="/market">EcoMarket</a></li>
                <li><a href="/ranking">Classement</a></li>
            </ul>
        </div>
    </header>

    <div class="container">
        <!-- Section création d'activité -->
        <section class="create-section">
            <h2 class="section-title">
                <i class="fas fa-plus-circle"></i>
                Créer une nouvelle activité
            </h2>
            
            <form class="create-form" action="/activities/create" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">Titre de l'activité</label>
                    <input type="text" name="titre" class="form-control" placeholder="Ex: Nettoyage de la plage de Sousse" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Catégorie</label>
                    <select name="categorie_id" class="form-control" required>
                        <option value="">Sélectionner une catégorie</option>
                        <option value="1">🌿 Environnement</option>
                        <option value="2">💊 Santé & Bien-être</option>
                        <option value="3">📚 Éducation</option>
                        <option value="4">🤝 Solidarité</option>
                        <option value="5">🍎 Alimentation</option>
                        <option value="6">⚖️ Égalité & Justice</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Localisation</label>
                    <input type="text" name="localisation" class="form-control" placeholder="Ville, adresse" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Date et heure</label>
                    <input type="datetime-local" name="date_heure" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nombre maximum de participants</label>
                    <input type="number" name="max_participants" class="form-control" placeholder="Ex: 20" min="1" required>
                </div>
                
                <div class="form-group full-width">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" placeholder="Décrivez votre activité en détail..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Image de l'activité</label>
                    <div class="file-upload">
                        <input type="file" name="image" accept="image/*" required>
                        <div class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Choisir une image</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-rocket"></i>
                        Publier l'activité
                    </button>
                </div>
            </form>
        </section>

        <!-- Barre de recherche et filtres -->
        <section class="filters-section">
            <div class="search-filters">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchTitle" class="form-control" placeholder="Rechercher une activité...">
                </div>
                
                <select id="filterCity" class="form-control">
                    <option value="">📍 Toutes les villes</option>
                    <option value="Tunis">Tunis</option>
                    <option value="Sfax">Sfax</option>
                    <option value="Sousse">Sousse</option>
                    <option value="Monastir">Monastir</option>
                    <option value="Nabeul">Nabeul</option>
                </select>
                
                <select id="filterCategory" class="form-control">
                    <option value="">📂 Toutes les catégories</option>
                    <option value="1">🌿 Environnement</option>
                    <option value="2">💊 Santé & Bien-être</option>
                    <option value="3">📚 Éducation</option>
                    <option value="4">🤝 Solidarité</option>
                </select>
                
                <select id="filterDate" class="form-control">
                    <option value="">📅 Toutes les dates</option>
                    <option value="today">Aujourd'hui</option>
                    <option value="week">Cette semaine</option>
                    <option value="month">Ce mois</option>
                    <option value="future">À venir</option>
                </select>
                
                <button onclick="applyFilters()" class="btn btn-primary">
                    <i class="fas fa-filter"></i>
                    Appliquer les filtres
                </button>
            </div>
        </section>

        <!-- Liste des activités -->
        <section>
            <h2 class="section-title">
                <i class="fas fa-list-ul"></i>
                Activités disponibles
                <span style="font-size: 1rem; color: var(--gray); margin-left: 1rem;">
                    (<?= count($activities) ?> activités)
                </span>
            </h2>
            
            <div class="activities-grid" id="activities-list">
                <?php foreach($activities as $activity): 
                    $progress = ($activity['participants_actuels'] / $activity['max_participants']) * 100;
                    $categoryNames = [
                        1 => '🌿 Environnement',
                        2 => '💊 Santé',
                        3 => '📚 Éducation', 
                        4 => '🤝 Solidarité'
                    ];
                    $categoryName = $categoryNames[$activity['categorie_id']] ?? 'Autre';
                ?>
                    <div class="activity-card" data-city="<?= htmlspecialchars($activity['localisation']) ?>" 
                         data-category="<?= htmlspecialchars($activity['categorie_id']) ?>" 
                         data-date="<?= htmlspecialchars($activity['date_heure']) ?>">
                        
                        <img src="/uploads/<?= htmlspecialchars($activity['image']) ?>" alt="Image activité" class="activity-image">
                        <div class="activity-badge"><?= $categoryName ?></div>
                        
                        <div class="activity-content">
                            <h3 class="activity-title"><?= htmlspecialchars($activity['titre']) ?></h3>
                            <p class="activity-description"><?= htmlspecialchars($activity['description']) ?></p>
                            
                            <div class="activity-meta">
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?= htmlspecialchars($activity['localisation']) ?></span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?= date('d/m/Y H:i', strtotime($activity['date_heure'])) ?></span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-users"></i>
                                    <span><?= $activity['participants_actuels'] ?> / <?= $activity['max_participants'] ?></span>
                                </div>
                            </div>
                            
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $progress ?>%"></div>
                            </div>
                            
                            <div class="activity-actions">
                                <a href="/activities/<?= $activity['id'] ?>" class="btn btn-outline">
                                    <i class="fas fa-info-circle"></i>
                                    Détails
                                </a>
                                <a href="/activities/participate/<?= $activity['id'] ?>" class="btn btn-primary">
                                    <i class="fas fa-user-plus"></i>
                                    Participer
                                </a>
                            </div>
                            
                            <div id="map-<?= $activity['id'] ?>" class="map-container"></div>
                        </div>
                    </div>
                    
                    <script>
                        // Initialisation de la carte pour cette activité
                        var map<?= $activity['id'] ?> = L.map('map-<?= $activity['id'] ?>').setView([36.8065, 10.1815], 12);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap contributors'
                        }).addTo(map<?= $activity['id'] ?>);
                        
                        // Ajouter un marqueur (coordonnées simulées)
                        L.marker([36.8065, 10.1815]).addTo(map<?= $activity['id'] ?>)
                            .bindPopup("<?= htmlspecialchars($activity['titre']) ?>")
                            .openPopup();
                    </script>
                <?php endforeach; ?>
                
                <?php if (empty($activities)): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--white); border-radius: var(--border-radius);">
                        <i class="fas fa-calendar-times" style="font-size: 3rem; color: var(--light-gray); margin-bottom: 1rem;"></i>
                        <h3 style="color: var(--gray); margin-bottom: 1rem;">Aucune activité disponible</h3>
                        <p style="color: var(--gray);">Soyez le premier à créer une activité !</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 EcoTunisie - Plateforme citoyenne pour un avenir meilleur</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <script>
        function applyFilters() {
            const title = document.getElementById('searchTitle').value.toLowerCase();
            const city = document.getElementById('filterCity').value;
            const category = document.getElementById('filterCategory').value;
            const dateFilter = document.getElementById('filterDate').value;

            document.querySelectorAll('.activity-card').forEach(card => {
                const cardTitle = card.querySelector('.activity-title').textContent.toLowerCase();
                const cardCity = card.dataset.city;
                const cardCategory = card.dataset.category;
                const cardDate = new Date(card.dataset.date);
                const today = new Date();
                
                let matchesTitle = cardTitle.includes(title);
                let matchesCity = city === "" || cardCity === city;
                let matchesCategory = category === "" || cardCategory === category;
                let matchesDate = true;

                // Filtre par date
                if (dateFilter !== "") {
                    switch(dateFilter) {
                        case 'today':
                            matchesDate = cardDate.toDateString() === today.toDateString();
                            break;
                        case 'week':
                            const weekAgo = new Date(today);
                            weekAgo.setDate(today.getDate() - 7);
                            matchesDate = cardDate >= weekAgo;
                            break;
                        case 'month':
                            const monthAgo = new Date(today);
                            monthAgo.setMonth(today.getMonth() - 1);
                            matchesDate = cardDate >= monthAgo;
                            break;
                        case 'future':
                            matchesDate = cardDate >= today;
                            break;
                    }
                }

                card.style.display = (matchesTitle && matchesCity && matchesCategory && matchesDate) ? 'block' : 'none';
            });
        }

        // Recherche en temps réel
        document.getElementById('searchTitle').addEventListener('input', applyFilters);

        // Animation des cartes au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.activity-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Gestion de l'upload de fichier
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const label = this.nextElementSibling;
                if (this.files.length > 0) {
                    label.innerHTML = `<i class="fas fa-check"></i> ${this.files[0].name}`;
                } else {
                    label.innerHTML = `<i class="fas fa-cloud-upload-alt"></i> Choisir une image`;
                }
            });
        });
    </script>
</body>
</html>