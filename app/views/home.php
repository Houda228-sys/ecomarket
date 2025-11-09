<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoTunisie – Plateforme citoyenne pour un avenir meilleur</title>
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
            --info: #3498db;
            --warning: #f39c12;
            --danger: #e74c3c;
            --white: #ffffff;
            --border-radius: 10px;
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
            background-color: var(--light);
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

        .nav-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--white);
            color: var(--primary);
        }

        .btn-primary:hover {
            background-color: var(--light-gray);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--white);
            border: 2px solid var(--white);
        }

        .btn-secondary:hover {
            background-color: var(--white);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .btn-accent {
            background-color: var(--accent);
            color: var(--white);
        }

        .btn-accent:hover {
            background-color: #c19b2c;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--white);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(74, 111, 165, 0.85), rgba(74, 111, 165, 0.7)), 
                        url('https://images.unsplash.com/photo-1559827260-dc66d52bef19?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            color: var(--white);
            padding: 5rem 1rem;
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Features Section */
        .features {
            padding: 5rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        .section-title p {
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--box-shadow);
            text-align: center;
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .feature-card p {
            color: var(--gray);
        }

        /* ODD Section */
        .odd {
            padding: 5rem 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
        }

        .odd-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .odd-intro {
            text-align: center;
            margin-bottom: 3rem;
        }

        .odd-intro h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .odd-intro p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .odd-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .odd-card {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: var(--border-radius);
            padding: 1.5rem 1rem;
            text-align: center;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .odd-card:hover {
            transform: translateY(-5px);
            background-color: rgba(255, 255, 255, 0.25);
        }

        .odd-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--white);
        }

        .odd-card p {
            font-size: 0.9rem;
            color: var(--white);
        }

        /* Categories Section */
        .categories {
            padding: 5rem 1rem;
            background-color: var(--light);
        }

        .categories-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .category-card {
            background-color: var(--white);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--box-shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }

        .category-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.8rem;
            color: var(--white);
        }

        .category-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .category-card p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Stats Section */
        .stats {
            padding: 4rem 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            font-size: 1.1rem;
        }

        /* Testimonials */
        .testimonials {
            padding: 5rem 1rem;
            background-color: var(--white);
        }

        .testimonials-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .testimonial-card {
            background-color: var(--light);
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--box-shadow);
            border-left: 4px solid var(--primary);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: var(--gray);
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: bold;
        }

        .author-info h4 {
            color: var(--dark);
            margin-bottom: 0.2rem;
        }

        .author-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* CTA Section */
        .cta {
            padding: 5rem 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            text-align: center;
        }

        .cta-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: var(--white);
            padding: 3rem 1rem 1rem;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-col h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
            color: var(--white);
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.8rem;
        }

        .footer-col ul li a {
            color: var(--light-gray);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-col ul li a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--light-gray);
            font-size: 0.9rem;
        }

        .tunisia-reference {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .navbar {
                padding: 1rem;
            }
            
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
                flex-direction: column;
                padding: 1rem;
                box-shadow: var(--box-shadow);
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 3rem 1rem;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .features, .categories, .stats, .testimonials {
                padding: 3rem 1rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .odd-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav class="navbar">
            <a href="#" class="logo">
                <div class="tunisia-flag">
                    <div class="flag-circle"></div>
                    <span>EcoTunisie</span>
                </div>
            </a>
            
            <ul class="nav-links">
                <li><a href="#" class="active">Accueil</a></li>
                <li><a href="#">Activités</a></li>
                <li><a href="#">EcoMarket</a></li>
                <li><a href="#">Classement</a></li>
                <li><a href="#">Chat</a></li>
                <li><a href="#">À propos</a></li>
            </ul>
            
            <div class="nav-actions">
                <a href="/login" class="btn btn-secondary">Connexion</a>
                <a href="/register" class="btn btn-primary">Inscription</a>

                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>EcoTunisie – Plateforme citoyenne pour un avenir meilleur</h1>
            <p>Participez à des activités citoyennes dans tous les domaines des Objectifs de Développement Durable. Ensemble, construisons une Tunisie plus durable et solidaire.</p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary">Découvrir les activités</a>
                <a href="#" class="btn btn-secondary">Créer une activité</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="section-title">
            <h2>Comment fonctionne EcoTunisie ?</h2>
            <p>Une plateforme complète pour l'engagement citoyen et le développement durable en Tunisie</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3>Activités variées</h3>
                <p>Participez à des activités dans tous les domaines des ODD : environnement, santé, éducation, solidarité, et bien plus encore.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>Chat communautaire</h3>
                <p>Échangez avec d'autres citoyens engagés et coordonnez vos actions via nos canaux de discussion.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <h3>Points d'Impact</h3>
                <p>Gagnez des points pour chaque action positive et utilisez-les sur notre marketplace éco-responsable.</p>
            </div>
        </div>
    </section>

    <!-- ODD Section -->
    <section class="odd">
        <div class="odd-container">
            <div class="odd-intro">
                <h2>Objectifs de Développement Durable</h2>
                <p>EcoTunisie soutient les 17 ODD des Nations Unies pour un avenir meilleur en Tunisie</p>
            </div>
            
            <div class="odd-grid">
                <div class="odd-card">
                    <div class="odd-number">1</div>
                    <p>Pas de pauvreté</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">2</div>
                    <p>Faim zéro</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">3</div>
                    <p>Bonne santé</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">4</div>
                    <p>Éducation de qualité</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">5</div>
                    <p>Égalité des sexes</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">6</div>
                    <p>Eau propre</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">7</div>
                    <p>Énergie propre</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">8</div>
                    <p>Travail décent</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">9</div>
                    <p>Innovation</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">10</div>
                    <p>Inégalités réduites</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">11</div>
                    <p>Villes durables</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">12</div>
                    <p>Consommation responsable</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">13</div>
                    <p>Climat</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">14</div>
                    <p>Vie aquatique</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">15</div>
                    <p>Vie terrestre</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">16</div>
                    <p>Paix et justice</p>
                </div>
                <div class="odd-card">
                    <div class="odd-number">17</div>
                    <p>Partenariats</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories">
        <div class="categories-container">
            <div class="section-title">
                <h2>Domaines d'action en Tunisie</h2>
                <p>Découvrez tous les domaines dans lesquels vous pouvez vous engager pour un avenir meilleur</p>
            </div>
            
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Environnement</h3>
                    <p>Nettoyage, reboisement, recyclage, protection de la biodiversité</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Santé & Bien-être</h3>
                    <p>Campagnes de sensibilisation, dons de sang, activités sportives</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Éducation</h3>
                    <p>Soutien scolaire, alphabétisation, formations professionnelles</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Alimentation</h3>
                    <p>Lutte contre la faim, distribution de repas, ateliers cuisine</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3>Égalité & Justice</h3>
                    <p>Droits des femmes, inclusion, lutte contre les discriminations</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>Solidarité</h3>
                    <p>Actions caritatives, entraide communautaire, collectes</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h3>+ 0</h3>
                <p>Activités organisées</p>
            </div>
            
            <div class="stat-item">
                <h3>+ 0</h3>
                <p>Citoyens engagés</p>
            </div>
            
            <div class="stat-item">
                <h3>+ 0</h3>
                <p>Organisations partenaires</p>
            </div>
            
            <div class="stat-item">
                <h3>24</h3>
                <p>Gouvernorats couverts</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="testimonials-container">
            <div class="section-title">
                <h2>Témoignages</h2>
                <p>Découvrez ce que disent nos utilisateurs en Tunisie</p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "Grâce à EcoTunisie, j'ai pu participer à des activités de sensibilisation sur la santé et rencontrer des personnes formidables. C'est une plateforme qui change vraiment les choses en Tunisie !"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">S</div>
                        <div class="author-info">
                            <h4>Samia Ben Ali</h4>
                            <p>Citoyenne engagée, Tunis</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "En tant qu'association, EcoTunisie nous a permis de toucher plus de bénévoles et d'organiser des activités dans plusieurs domaines. L'impact est réel et mesurable."
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">M</div>
                        <div class="author-info">
                            <h4>Mohamed Jlassi</h4>
                            <p>Président d'association, Sfax</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "Les Points d'Impact m'ont motivé à m'engager davantage. J'ai utilisé mes points pour acheter des produits écologiques sur l'EcoMarket. Une belle reconnaissance !"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">L</div>
                        <div class="author-info">
                            <h4>Leila Trabelsi</h4>
                            <p>Étudiante et bénévole, Sousse</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-container">
            <h2>Rejoignez la communauté EcoTunisie</h2>
            <p>Inscrivez-vous dès maintenant et commencez à faire la différence dans votre communauté tunisienne</p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary">S'inscrire maintenant</a>
                <a href="#" class="btn btn-secondary">En savoir plus</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>EcoTunisie</h3>
                <p>La plateforme citoyenne pour un avenir meilleur en Tunisie. Ensemble, agissons pour atteindre les Objectifs de Développement Durable.</p>
            </div>
            
            <div class="footer-col">
                <h3>Liens rapides</h3>
                <ul>
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#">Activités</a></li>
                    <li><a href="#">EcoMarket</a></li>
                    <li><a href="#">Classement</a></li>
                    <li><a href="#">Chat</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Ressources</h3>
                <ul>
                    <li><a href="#">Comment ça marche ?</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Témoignages</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> contact@ecotunisie.tn</li>
                    <li><i class="fas fa-phone"></i> +216 12 345 678</li>
                    <li><i class="fas fa-map-marker-alt"></i> Tunis, Tunisie</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 EcoTunisie. Tous droits réservés. | Plateforme citoyenne pour les ODD en Tunisie</p>
        </div>
    </footer>

    <script>
        // Menu toggle for mobile
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.nav-links').classList.toggle('active');
        });
    </script>
</body>
</html>