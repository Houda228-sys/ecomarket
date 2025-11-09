<?php
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - EcoTunisie</title>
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
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1400px;
            margin: 0 auto;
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
            color: var(--primary);
            background-color: var(--white);
        }

        .nav-links a.active {
            color: var(--primary);
            background-color: var(--white);
        }

        .profile-menu {
            position: relative;
            display: inline-block;
        }

        .profile-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: var(--white);
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .profile-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background-color: var(--white);
            min-width: 200px;
            box-shadow: var(--box-shadow);
            border-radius: var(--border-radius);
            z-index: 1000;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .profile-dropdown a {
            color: var(--dark);
            padding: 12px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
            border-bottom: 1px solid var(--light-gray);
        }

        .profile-dropdown a:last-child {
            border-bottom: none;
        }

        .profile-dropdown a:hover {
            background-color: var(--light);
            color: var(--primary);
        }

        .profile-menu:hover .profile-dropdown {
            display: block;
        }

        /* Main Content */
        main {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 2rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
        }

        .welcome-section h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .user-info {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.2);
            padding: 1rem 1.5rem;
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
        }

        .info-card .label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .info-card .value {
            font-size: 1.2rem;
            font-weight: 600;
        }

        /* Stats Section */
        .stats-section {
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .stat-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            color: var(--primary);
            font-size: 1.2rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Articles Section */
        .articles-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .articles-section {
                grid-template-columns: 1fr;
            }
        }

        .article-category {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
        }

        .article-list {
            list-style: none;
            margin-top: 1rem;
        }

        .article-item {
            padding: 1rem;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .article-item:last-child {
            border-bottom: none;
        }

        .article-title {
            font-weight: 500;
            flex: 1;
        }

        .article-coins {
            background: var(--accent);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .article-status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background: var(--warning);
            color: var(--white);
        }

        /* Notifications Section */
        .notifications-section {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .notification-list {
            list-style: none;
            margin-top: 1rem;
        }

        .notification-item {
            padding: 1rem;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-message {
            margin-bottom: 0.3rem;
        }

        .notification-time {
            color: var(--gray);
            font-size: 0.8rem;
        }

        /* Quick Actions */
        .quick-actions {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.8rem;
            padding: 1.5rem 1rem;
            background: var(--light);
            border-radius: var(--border-radius);
            text-decoration: none;
            color: var(--dark);
            transition: var(--transition);
            text-align: center;
        }

        .action-btn:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
        }

        .action-btn i {
            font-size: 1.5rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .user-info {
                flex-direction: column;
                gap: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar">
            <a href="/home" class="logo">
                <i class="fas fa-hands-helping"></i>
                <span>EcoTunisie</span>
            </a>
            
            <ul class="nav-links">
                <li><a href="/home">Accueil</a></li>
                <li><a href="/dashboard" class="active">Dashboard</a></li>
                <li><a href="/activities">Activités</a></li>
                <li><a href="/market">EcoMarket</a></li>
                <li><a href="/ranking">Classement</a></li>
            </ul>

            <!-- Profil cliquable -->
            <div class="profile-menu">
                <button class="profile-btn">
                    <i class="fas fa-user-circle"></i>
                    <?= htmlspecialchars($user['nom_utilisateur']); ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="profile-dropdown">
                    <a href="/profile">
                        <i class="fas fa-user"></i>
                        Voir mon profil
                    </a>
                    <a href="/settings">
                        <i class="fas fa-cog"></i>
                        Paramètres
                    </a>
                    <a href="/my-activities">
                        <i class="fas fa-tasks"></i>
                        Mes activités
                    </a>
                    <a href="/logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- Section de bienvenue -->
        <section class="welcome-section">
            <h1>Bienvenue, <?= htmlspecialchars($user['nom_utilisateur']); ?> !</h1>
            <p>Suivez votre impact et gérez vos activités citoyennes</p>
            
            <div class="user-info">
                <div class="info-card">
                    <div class="label">Rôle</div>
                    <div class="value"><?= htmlspecialchars($user['role']); ?></div>
                </div>
                <div class="info-card">
                    <div class="label">Coins d'impact</div>
                    <div class="value"><?= htmlspecialchars($user['coins_impact']); ?> <i class="fas fa-coins" style="color: var(--accent);"></i></div>
                </div>
                <div class="info-card">
                    <div class="label">Membre depuis</div>
                    <div class="value">
    <?= isset($user['date_creation']) ? date('d/m/Y', strtotime($user['date_creation'])) : 'Non spécifié'; ?>
</div>

                </div>;
            </div>
        </section>

        <!-- Statistiques -->
        <section class="stats-section">
            <h2 class="section-title">
                <i class="fas fa-chart-line"></i>
                Mes statistiques
            </h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-value"><?= $stats['activities_participated'] ?></div>
                    <div class="stat-label">Activités participées</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-globe-africa"></i>
                    </div>
                    <div class="stat-value"><?= $stats['odd_contributed'] ?></div>
                    <div class="stat-label">ODD contribués</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?= $stats['projects_completed'] ?></div>
                    <div class="stat-label">Projets terminés</div>
                </div>
                
                <?php if ($user['role'] === 'citoyen'): ?>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="stat-value"><?= $stats['ranking_score'] ?></div>
                    <div class="stat-label">Score de classement</div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <div class="articles-section">
            <!-- Articles achetés -->
            <section class="article-category">
                <h2 class="section-title">
                    <i class="fas fa-shopping-bag"></i>
                    Articles achetés
                </h2>
                
                <ul class="article-list">
                    <?php foreach($articles_purchased as $article): ?>
                    <li class="article-item">
                        <span class="article-title"><?= htmlspecialchars($article['title']) ?></span>
                        <span class="article-coins">-<?= htmlspecialchars($article['coins_spent']) ?> coins</span>
                    </li>
                    <?php endforeach; ?>
                    
                    <?php if (empty($articles_purchased)): ?>
                    <li class="article-item">
                        <span class="article-title">Aucun article acheté</span>
                    </li>
                    <?php endif; ?>
                </ul>
            </section>

            <!-- Articles en attente -->
            <section class="article-category">
                <h2 class="section-title">
                    <i class="fas fa-clock"></i>
                    Articles en attente
                </h2>
                
                <ul class="article-list">
                    <?php foreach($articles_pending as $article): ?>
                    <li class="article-item">
                        <span class="article-title"><?= htmlspecialchars($article['title']) ?></span>
                        <span class="article-status status-pending">En attente</span>
                    </li>
                    <?php endforeach; ?>
                    
                    <?php if (empty($articles_pending)): ?>
                    <li class="article-item">
                        <span class="article-title">Aucun article en attente</span>
                    </li>
                    <?php endif; ?>
                </ul>
            </section>
        </div>

        <!-- Notifications -->
        <section class="notifications-section">
            <h2 class="section-title">
                <i class="fas fa-bell"></i>
                Notifications récentes
            </h2>
            
            <ul class="notification-list">
                <?php foreach($notifications as $note): ?>
                <li class="notification-item">
                    <div class="notification-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-message"><?= htmlspecialchars($note['message']); ?></div>
                        <div class="notification-time"><?= date('d/m/Y H:i', strtotime($note['created_at'])) ?></div>
                    </div>
                </li>
                <?php endforeach; ?>
                
                <?php if (empty($notifications)): ?>
                <li class="notification-item">
                    <div class="notification-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-message">Aucune nouvelle notification</div>
                        <div class="notification-time">Vous êtes à jour !</div>
                    </div>
                </li>
                <?php endif; ?>
            </ul>
        </section>

        <!-- Actions rapides -->
        <section class="quick-actions">
            <h2 class="section-title">
                <i class="fas fa-bolt"></i>
                Actions rapides
            </h2>
            
            <div class="actions-grid">
                <a href="/activities" class="action-btn">
                    <i class="fas fa-search"></i>
                    <span>Découvrir des activités</span>
                </a>
                
                <a href="/market" class="action-btn">
                    <i class="fas fa-store"></i>
                    <span>Visiter l'EcoMarket</span>
                </a>
                
                <a href="/create-activity" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Créer une activité</span>
                </a>
                
                <a href="/ranking" class="action-btn">
                    <i class="fas fa-trophy"></i>
                    <span>Voir le classement</span>
                </a>
            </div>
        </section>
    </main>

    <script>
        // Animation pour les cartes de statistiques
        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            
            statCards.forEach((card, index) => {
                // Animation d'apparition en cascade
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Mise à jour en temps réel des coins (simulation)
            const coinsElement = document.querySelector('.user-info .value');
            let currentCoins = <?= $user['coins_impact'] ?>;
            
            // Simuler l'ajout de coins (à remplacer par des vraies mises à jour)
            setInterval(() => {
                // Cette partie serait normalement gérée par le backend
                // C'est juste pour la démonstration
            }, 30000);
        });
    </script>
</body>
</html>