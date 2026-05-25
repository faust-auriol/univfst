<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>accueil</title>
    <style>
        /* ===== BASE STYLES ===== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 16px;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ===== HEADER STYLES ===== */
        .header {
            background-color: #2c3e50;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0.5rem 0;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        /* Logo Styles */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: white;
            padding: 0.5rem 0;
        }
        
        .logo-container img {
            height: 35px;
            width: auto;
            filter: drop-shadow(0 0 0.5px currentColor);
        }
        
        .logo-text {
            font-weight: 700;
            font-size: 1.3rem;
            text-shadow: 0.5px 0 0 currentColor;
        }

        /* Navigation Desktop */
        .navbar ul {
            display: flex;
            list-style: none;
            gap: 1.2rem;
        }

        .navbar a {
            color: #ecf0f1;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            padding: 0.5rem 0;
            position: relative;
            transition: color 0.3s;
        }

        .navbar a:hover {
            color: #3498db;
        }

        .navbar a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #3498db;
            transition: width 0.3s;
        }

        .navbar a:hover::after {
            width: 100%;
        }

        /* Menu Toggle (Mobile) */
        .menu-toggle {
            display: none;
            cursor: pointer;
            padding: 0.75rem;
            z-index: 1001;
            background: transparent;
            border: none;
        }

        .menu-toggle span {
            display: block;
            width: 25px;
            height: 2px;
            background-color: #fff;
            margin: 5px 0;
            transition: all 0.3s ease;
        }

        /* Checkbox Hack */
        #mobile-toggle {
            display: none;
        }

        /* ===== MOBILE STYLES ===== */
        @media (max-width: 768px) {
            .container {
                padding: 0 0.5rem;
            }

            /* Logo adjustment */
            .logo-container img {
                height: 30px;
            }
            
            .logo-text {
                font-size: 1.1rem;
            }

            /* Menu Toggle */
            .menu-toggle {
                display: block;
                order: 2; /* Place à droite */
            }

            /* Navigation */
            .navbar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 85%;
                max-width: 300px;
                height: 100vh;
                background-color: #2c3e50;
                padding: 5rem 1.5rem 2rem;
                box-shadow: 2px 0 15px rgba(0, 0, 0, 0.2);
                transition: left 0.4s cubic-bezier(0.23, 1, 0.32, 1);
                z-index: 1000;
                overflow-y: auto;
            }

            #mobile-toggle:checked ~ .navbar {
                left: 0;
            }

            .navbar ul {
                flex-direction: column;
                gap: 0;
            }

            .navbar li {
                width: 100%;
            }

            .navbar a {
                display: block;
                padding: 1rem 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                font-size: 1.1rem;
            }

            .navbar a:hover {
                background-color: rgba(255, 255, 255, 0.05);
                color: #3498db;
            }

            .navbar a::after {
                display: none;
            }

            /* Burger Animation */
            #mobile-toggle:checked + .menu-toggle span:nth-child(1) {
                transform: translateY(7px) rotate(45deg);
                background-color: #3498db;
            }
            
            #mobile-toggle:checked + .menu-toggle span:nth-child(2) {
                opacity: 0;
            }
            
            #mobile-toggle:checked + .menu-toggle span:nth-child(3) {
                transform: translateY(-7px) rotate(-45deg);
                background-color: #3498db;
            }

            /* Backdrop */
            .navbar::before {
                content: '';
                position: fixed;
                top: 0;
                right: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.5);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s;
                z-index: -1;
            }

            #mobile-toggle:checked ~ .navbar::before {
                opacity: 1;
                pointer-events: auto;
            }
        }

        /* Active Page Indicator */
        .navbar a[aria-current="page"] {
            color: #3498db;
        }

        .navbar a[aria-current="page"]::after {
            width: 100%;
        }

        /* Utility Classes */
        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* Smooth transitions */
        .navbar a,
        .menu-toggle span,
        .navbar {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
<header class="header">
    <div class="container">
        <input type="checkbox" id="mobile-toggle" class="visually-hidden">
        <label for="mobile-toggle" class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </label>
        
        <div class="logo">
            <a href="index.php" class="logo-container">
                <img src="fst.png" alt="Logo FST">
                <span class="logo-text">UNIV-MARIEN-NGOUABI</span>
            </a>
        </div>
        
        <nav class="navbar">
            <ul>
                <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'aria-current="page"' : ''; ?>>Accueil</a></li>
                <li><a href="parcours.php" <?php echo basename($_SERVER['PHP_SELF']) == 'parcours.php' ? 'aria-current="page"' : ''; ?>>Parcours</a></li>
                <li><a href="ressources.php" <?php echo basename($_SERVER['PHP_SELF']) == 'ressources.php' ? 'aria-current="page"' : ''; ?>>Ressources</a></li>
                <li><a href="login.php" <?php echo basename($_SERVER['PHP_SELF']) == 'login.php' ? 'aria-current="page"' : ''; ?>>Connexion</a></li>
            </ul>
        </nav>
    </div>
</header>
<script>
// Fermer le menu quand on clique sur un lien
document.querySelectorAll('.navbar a').forEach(link => {
    link.addEventListener('click', () => {
        document.getElementById('mobile-toggle').checked = false;
    });
});

// Empêcher le scroll quand le menu est ouvert
document.getElementById('mobile-toggle').addEventListener('change', function() {
    document.body.style.overflow = this.checked ? 'hidden' : '';
});
</script>
</body>
</html>