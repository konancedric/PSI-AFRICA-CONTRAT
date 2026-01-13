<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page non trouvée | PSI AFRICA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --psi-blue: #0A2463;
            --psi-gold: #D4AF37;
            --psi-light: #F8F9FA;
            --psi-purple: #6366F1;
            --psi-purple-light: #818CF8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--psi-purple) 0%, var(--psi-purple-light) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            overflow: hidden;
            position: relative;
        }

        /* Animated background circles */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite;
        }

        .bg-circle-1 {
            width: 300px;
            height: 300px;
            background: white;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .bg-circle-2 {
            width: 200px;
            height: 200px;
            background: white;
            bottom: 20%;
            right: 15%;
            animation-delay: 5s;
        }

        .bg-circle-3 {
            width: 150px;
            height: 150px;
            background: white;
            top: 60%;
            left: 70%;
            animation-delay: 10s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            25% { transform: translateY(-30px) translateX(20px); }
            50% { transform: translateY(0) translateX(40px); }
            75% { transform: translateY(30px) translateX(20px); }
        }

        .error-container {
            position: relative;
            z-index: 10;
            text-align: center;
            background: white;
            padding: 3rem 2rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 90%;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-code {
            font-size: 8rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--psi-purple), var(--psi-purple-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 1rem;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .error-icon {
            font-size: 3rem;
            color: var(--psi-purple);
            margin-bottom: 1rem;
        }

        .error-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .error-message {
            font-size: 1rem;
            color: #718096;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .search-box {
            position: relative;
            margin-bottom: 2rem;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 3rem 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--psi-purple);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .search-btn {
            position: absolute;
            right: 0.5rem;
            top: 50%;
            transform: translateY(-50%);
            background: var(--psi-purple);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: var(--psi-purple-light);
            transform: translateY(-50%) scale(1.1);
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .btn-custom {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary-custom {
            background: var(--psi-purple);
            color: white;
        }

        .btn-primary-custom:hover {
            background: var(--psi-purple-light);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .btn-outline-custom {
            background: white;
            color: var(--psi-purple);
            border: 2px solid var(--psi-purple);
        }

        .btn-outline-custom:hover {
            background: var(--psi-purple);
            color: white;
            transform: translateY(-2px);
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .quick-link-card {
            background: #f7fafc;
            padding: 1.5rem 1rem;
            border-radius: 12px;
            text-decoration: none;
            color: #4a5568;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .quick-link-card:hover {
            background: white;
            border-color: var(--psi-purple);
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            color: var(--psi-purple);
        }

        .quick-link-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--psi-purple);
        }

        .quick-link-title {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .quick-link-desc {
            font-size: 0.75rem;
            color: #a0aec0;
            margin-top: 0.25rem;
        }

        .logo {
            position: absolute;
            top: 2rem;
            left: 2rem;
            z-index: 100;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 900;
            background: white;
            color: var(--psi-purple);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .error-code {
                font-size: 5rem;
            }

            .error-title {
                font-size: 1.5rem;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }

            .logo {
                position: static;
                text-align: center;
                margin-bottom: 2rem;
            }
        }

        /* Loading animation for search */
        .searching {
            pointer-events: none;
            opacity: 0.6;
        }

        .searching .search-btn {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: translateY(-50%) rotate(0deg); }
            to { transform: translateY(-50%) rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Background circles -->
    <div class="bg-circle bg-circle-1"></div>
    <div class="bg-circle bg-circle-2"></div>
    <div class="bg-circle bg-circle-3"></div>

    <!-- Logo -->
    <div class="logo">
        <div class="logo-text">PSI AFRICA</div>
    </div>

    <!-- Error container -->
    <div class="error-container">
        <div class="error-icon">
            <i class="bi bi-search"></i>
        </div>
        
        <div class="error-code">404</div>
        
        <h1 class="error-title">Page non trouvée</h1>
        
        <p class="error-message">
            Désolé, la page que vous recherchez n'existe pas ou a été déplacée.<br>
            Mais ne vous inquiétez pas, nous pouvons vous aider à trouver ce que vous cherchez !
        </p>

        <!-- Search box -->
        <div class="search-box">
            <form action="{{ route('dashboard') }}" method="GET" id="searchForm">
                <input 
                    type="text" 
                    class="search-input" 
                    name="search"
                    placeholder="Rechercher une page, un service, ou des informations..."
                    id="searchInput"
                >
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        <!-- Action buttons -->
        <div class="action-buttons">
            <a href="{{ route('dashboard') }}" class="btn-custom btn-primary-custom">
                <i class="bi bi-house-door-fill"></i>
                Retour à l'accueil
            </a>
            
            @auth
            <a href="{{ route('crm.index') }}" class="btn-custom btn-outline-custom">
                <i class="bi bi-box-arrow-in-right"></i>
                Aller au CRM
            </a>
            @else
            <a href="{{ route('login') }}" class="btn-custom btn-outline-custom">
                <i class="bi bi-box-arrow-in-right"></i>
                Se connecter
            </a>
            @endauth
        </div>

        <!-- Quick links -->
        <div class="quick-links">
            <a href="{{ route('dashboard') }}" class="quick-link-card">
                <div class="quick-link-icon">
                    <i class="bi bi-passport"></i>
                </div>
                <div class="quick-link-title">Profils Visa</div>
                <div class="quick-link-desc">Gérez vos demandes de visa en ligne facilement</div>
            </a>

            <a href="{{ route('dashboard') }}" class="quick-link-card">
                <div class="quick-link-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="quick-link-title">Rendez-vous</div>
                <div class="quick-link-desc">Prenez rendez-vous pour vos démarches</div>
            </a>
        </div>
    </div>

    <script>
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion de la recherche
            const searchForm = document.getElementById('searchForm');
            const searchInput = document.getElementById('searchInput');
            const searchBox = document.querySelector('.search-box');

            searchForm.addEventListener('submit', function(e) {
                if (searchInput.value.trim() === '') {
                    e.preventDefault();
                    searchInput.focus();
                    return;
                }
                
                // Animation de recherche
                searchBox.classList.add('searching');
            });

            // Focus automatique sur le champ de recherche
            searchInput.focus();

            // Animation au survol des boutons
            const buttons = document.querySelectorAll('.btn-custom');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Suggestions de recherche (optionnel)
            const suggestions = [
                'contrats',
                'clients',
                'factures',
                'profil visa',
                'rendez-vous',
                'dashboard',
                'paramètres'
            ];

            searchInput.addEventListener('input', function() {
                const value = this.value.toLowerCase();
                if (value.length >= 2) {
                    const matches = suggestions.filter(s => s.includes(value));
                    // Vous pouvez afficher les suggestions ici
                    console.log('Suggestions:', matches);
                }
            });
        });

        // Gestion des erreurs de navigation
        window.addEventListener('popstate', function(event) {
            // Vous pouvez ajouter une logique personnalisée ici
        });
    </script>
</body>
</html>