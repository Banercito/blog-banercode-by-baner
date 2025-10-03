<?php
include 'includes/database.php';
include 'includes/funciones.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BanerCode Blog | PHP & Desarrollo Web</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="images/logo-de-baner-3.png">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-code"></i>
                <span>BanerCode</span>
            </div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Inicio</a></li>
                <li><a href="#posts" class="nav-link">Artículos</a></li>
                <li><a href="#about" class="nav-link">Sobre Mí</a></li>
                <li><a href="#contact" class="nav-link">Contacto</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="gradient-text">Bienvenido a Mi Blog Técnico</span>
                </h1>
                <p class="hero-subtitle">
                    Explorando PHP, Desarrollo Web y Tecnologías Modernas
                </p>
                <div class="hero-stats">
                    <div class="stat">
                        <i class="fas fa-file-code"></i>
                        <span>+10 Artículos</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-calendar"></i>
                        <span>Desde 2024</span>
                    </div>
                    <div class="stat">
                        <i class="fas fa-heart"></i>
                        <span>100% PHP</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Featured Posts -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Artículos Destacados</h2>
            <div class="featured-grid">
                <?php
                $posts = obtenerPosts();
                if (!empty($posts)) {
                    $featuredPosts = array_slice($posts, 0, 3);
                    foreach ($featuredPosts as $index => $post) {
                        $badgeClass = $index == 0 ? 'badge-hot' : ($index == 1 ? 'badge-new' : 'badge-trending');
                        $badgeText = $index == 0 ? '🔥 HOT' : ($index == 1 ? '🆕 NUEVO' : '📈 TRENDING');
                        
                        echo "
                        <article class='featured-card'>
                            <div class='card-badge $badgeClass'>$badgeText</div>
                            <div class='card-content'>
                                <h3>{$post['titulo']}</h3>
                                <p class='card-excerpt'>" . substr($post['contenido'], 0, 120) . "...</p>
                                <div class='card-meta'>
                                    <span class='meta-date'><i class='far fa-calendar'></i> " . date('d M Y', strtotime($post['fecha'])) . "</span>
                                    <span class='meta-read'><i class='far fa-clock'></i> " . ceil(str_word_count($post['contenido']) / 200) . " min read</span>
                                </div>
                                <a href='#' class='card-btn'>Leer Más <i class='fas fa-arrow-right'></i></a>
                            </div>
                        </article>";
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- All Posts Section -->
    <main class="container" id="posts">
        <section class="posts-section">
            <h2 class="section-title">Todos los Artículos</h2>
            <div class="posts-grid">
                <?php
                if (!empty($posts)) {
                    foreach ($posts as $post) {
                        echo "
                        <article class='post-card'>
                            <div class='post-header'>
                                <h3>{$post['titulo']}</h3>
                                <span class='post-date'><i class='far fa-calendar'></i> " . date('d M Y', strtotime($post['fecha'])) . "</span>
                            </div>
                            <div class='post-content'>
                                <p>" . substr($post['contenido'], 0, 200) . "...</p>
                            </div>
                            <div class='post-footer'>
                                <div class='post-tags'>
                                    <span class='tag'>PHP</span>
                                    <span class='tag'>Web Dev</span>
                                    <span class='tag'>Backend</span>
                                </div>
                                <a href='#' class='read-more'>
                                    Leer más <i class='fas fa-arrow-right'></i>
                                </a>
                            </div>
                        </article>";
                    }
                }
                ?>
            </div>
        </section>
    </main>

    <!-- About Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-content">
                    <h2>Sobre el Desarrollador</h2>
                    <p>Desarrollador Full-Stack apasionado por PHP y tecnologías web. Especializado en crear soluciones robustas y escalables con código limpio y mejores prácticas.</p>
                    <div class="skills">
                        <span class="skill">PHP 8+</span>
                        <span class="skill">Laravel</span>
                        <span class="skill">JavaScript</span>
                        <span class="skill">MySQL</span>
                        <span class="skill">Git</span>
                        <span class="skill">API REST</span>
                    </div>
                </div>
                <div class="about-image">
                    <div class="code-terminal">
                        <div class="terminal-header">
                            <div class="terminal-buttons">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <span>terminal</span>
                        </div>
                        <div class="terminal-content">
                            <p><span class="prompt">$</span> php --version</p>
                            <p>PHP 8.3.0 (cli)</p>
                            <p><span class="prompt">$</span> git status</p>
                            <p>On branch main - Blog PHP</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>BanerCode Blog</h3>
                    <p>Desarrollado con 💻 y ☕ usando PHP puro.</p>
                </div>
                <div class="footer-section">
                    <h4>Conecta</h4>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-github"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Tecnologías</h4>
                    <p>PHP • HTML5 • CSS3 • JavaScript • MySQL</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 BanerCode Blog. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>