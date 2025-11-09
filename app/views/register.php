<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - EcoTunisie</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e70013;
            --primary-dark: #c4000f;
            --secondary: #ffffff;
            --accent: #d4af37;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #27ae60;
            --white: #ffffff;
            --border-radius: 12px;
            --box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e70013 0%, #ff6b6b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Éléments décoratifs tunisiens */
        .tunisian-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 2%, transparent 2.5%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 2%, transparent 2.5%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 2%, transparent 2.5%);
            background-size: 100px 100px;
            z-index: -1;
        }

        .register-container {
            display: flex;
            max-width: 1100px;
            width: 100%;
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            position: relative;
        }

        .register-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .register-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1%, transparent 1%);
            background-size: 50px 50px;
            transform: rotate(30deg);
            animation: float 20s infinite linear;
        }

        @keyframes float {
            0% { transform: rotate(30deg) translateX(0); }
            100% { transform: rotate(30deg) translateX(-50px); }
        }

        .register-right {
            flex: 1.2;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--white);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 2rem;
            font-size: 1.5rem;
            font-weight: 700;
            position: relative;
        }

        .tunisia-flag {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .flag-circle {
            width: 24px;
            height: 24px;
            background-color: var(--primary);
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flag-circle::before {
            content: '✯';
            color: white;
            font-size: 12px;
        }

        .welcome-text h1 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .welcome-text h1::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--accent);
            border-radius: 2px;
        }

        .welcome-text p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .benefit-item:hover {
            transform: translateX(5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .benefit-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .benefit-content h3 {
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }

        .benefit-content p {
            font-size: 0.9rem;
            opacity: 0.8;
            margin: 0;
        }

        .register-form {
            width: 100%;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            color: var(--dark);
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--gray);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .form-group {
            position: relative;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            transition: var(--transition);
        }

        .form-control {
            width: 100%;
            padding: 1.2rem 1rem 1.2rem 3rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(231, 0, 19, 0.1);
        }

        .form-control:focus + i {
            color: var(--primary);
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '▼';
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            pointer-events: none;
        }

        .role-select {
            width: 100%;
            padding: 1.2rem 3rem 1.2rem 1rem;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-size: 1rem;
            background-color: var(--light);
            appearance: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .role-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(231, 0, 19, 0.1);
        }

        .role-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            transition: var(--transition);
        }

        .role-select:focus + .role-icon {
            color: var(--primary);
        }

        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            background: var(--light-gray);
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-meter {
            height: 100%;
            width: 0%;
            background: var(--success);
            transition: var(--transition);
        }

        .btn {
            padding: 1.2rem 2rem;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            width: 100%;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(231, 0, 19, 0.3);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            color: var(--gray);
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .login-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Animation pour les nouveaux inscrits */
        @keyframes celebrate {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .celebrate {
            animation: celebrate 0.5s ease-in-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
                max-width: 500px;
            }
            
            .register-left {
                padding: 2rem;
            }
            
            .register-right {
                padding: 2rem;
            }
            
            .welcome-text h1 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            .register-left, .register-right {
                padding: 1.5rem;
            }
            
            .benefit-item {
                flex-direction: column;
                text-align: center;
            }
            
            .form-control {
                padding: 1rem 1rem 1rem 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="tunisian-pattern"></div>
    
    <div class="register-container">
        <!-- Section gauche - Informations -->
        <div class="register-left">
            <div class="logo">
                <div class="tunisia-flag">
                    <div class="flag-circle"></div>
                    <span>EcoTunisie</span>
                </div>
            </div>
            
            <div class="welcome-text">
                <h1>Rejoignez la communauté</h1>
                <p>Inscrivez-vous sur EcoTunisie et participez à la construction d'une Tunisie plus durable et solidaire.</p>
            </div>
            
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <div class="benefit-content">
                        <h3>Impact Communautaire</h3>
                        <p>Participez à des activités qui transforment votre communauté</p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="benefit-content">
                        <h3>Points d'Impact</h3>
                        <p>Gagnez des récompenses pour vos actions citoyennes</p>
                    </div>
                </div>
                
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="benefit-content">
                        <h3>Réseau Engagé</h3>
                        <p>Connectez-vous avec des citoyens et organisations partageant les mêmes valeurs</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section droite - Formulaire -->
        <div class="register-right">
            <form class="register-form" method="post" action="/register" id="registerForm">
                <div class="form-header">
                    <h2>Créer un compte</h2>
                    <p>Rejoignez la plateforme citoyenne tunisienne</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="username" class="form-control" placeholder="Nom d'utilisateur" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Adresse email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" class="form-control" placeholder="Mot de passe" id="password" required>
                        </div>
                        <div class="password-strength">
                            <div class="strength-meter" id="strengthMeter"></div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="select-wrapper">
                            <i class="fas fa-user-tag role-icon"></i>
                            <select name="role" class="role-select" required>
                                <option value="">Choisir votre profil</option>
                                <option value="citoyen">Citoyen engagé</option>
                                <option value="organisation">Organisation</option>
                                <option value="entreprise">Entreprise partenaire</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <span>Créer mon compte</span>
                </button>
                
                <div class="login-link">
                    <p>Vous avez déjà un compte ? <a href="/login">Se connecter</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Animation et validation du formulaire
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const passwordInput = document.getElementById('password');
            const strengthMeter = document.getElementById('strengthMeter');
            const submitBtn = document.getElementById('submitBtn');
            
            // Animation de la force du mot de passe
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/[0-9]/.test(password)) strength += 25;
                if (/[^A-Za-z0-9]/.test(password)) strength += 25;
                
                strengthMeter.style.width = strength + '%';
                
                if (strength < 50) {
                    strengthMeter.style.background = '#e74c3c';
                } else if (strength < 75) {
                    strengthMeter.style.background = '#f39c12';
                } else {
                    strengthMeter.style.background = '#27ae60';
                }
            });
            
            // Animation de soumission
            form.addEventListener('submit', function(e) {
                
                
                // Animation de célébration
                submitBtn.classList.add('celebrate');
                setTimeout(() => {
                    submitBtn.classList.remove('celebrate');
                    // Ici vous pouvez soumettre le formulaire normalement
                    // form.submit();
                }, 500);
                
                // Simulation d'envoi (à remplacer par votre logique réelle)
                setTimeout(() => {
                    alert('Inscription réussie ! Bienvenue sur EcoTunisie 🇹🇳');
                    form.submit();
                }, 1000);
            });
            
            // Effet de focus sur les champs
            const inputs = document.querySelectorAll('.form-control, .role-select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.parentElement.classList.remove('focused');
                });
            });
        });
    </script>
</body>
</html>