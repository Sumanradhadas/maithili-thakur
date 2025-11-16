<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Official website of Maithili Thakur - Youngest MLA of Alinagar, Bihar">
    <meta name="keywords" content="Maithili Thakur, Alinagar MLA, Bihar MLA, BJP, Youngest MLA">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Maithili Thakur - Youngest MLA of Alinagar</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@300;400;600;700;800&family=Noto+Sans:wght@300;400;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="css/modern-style.css">
    
    <!-- GSAP for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
</head>
<body>
    <!-- Fixed Navigation Header -->
    <header class="main-header" id="main-header">
        <nav class="navbar">
            <div class="nav-container">
                <!-- Profile Badge with Maithili's Image -->
                <div class="profile-badge">
                    <img src="assets/images/maithili-headshot.jpg" alt="Maithili Thakur" class="profile-img">
                    <div class="profile-info">
                        <span class="profile-name">Maithili Thakur</span>
                        <span class="profile-designation"><?php echo $current_lang == 'english' ? 'MLA, Alinagar' : ($current_lang == 'maithili' ? 'विधायक, अलीनगर' : 'विधायक, अलीनगर'); ?></span>
                    </div>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <!-- Navigation Links -->
                <ul class="nav-links" id="nav-links">
                    <li><a href="index.php?lang=<?php echo $current_lang; ?>" class="nav-link <?php echo ($active_page == 'home') ? 'active' : ''; ?>"><?php echo $nav_home; ?></a></li>
                    <li><a href="biography.php?lang=<?php echo $current_lang; ?>" class="nav-link <?php echo ($active_page == 'biography') ? 'active' : ''; ?>"><?php echo $nav_about; ?></a></li>
                    <li><a href="manifesto.php?lang=<?php echo $current_lang; ?>" class="nav-link <?php echo ($active_page == 'manifesto') ? 'active' : ''; ?>"><?php echo $nav_manifesto; ?></a></li>
                    <li><a href="constituency.php?lang=<?php echo $current_lang; ?>" class="nav-link <?php echo ($active_page == 'constituency') ? 'active' : ''; ?>"><?php echo $nav_constituency; ?></a></li>
                    <li><a href="media.php?lang=<?php echo $current_lang; ?>" class="nav-link <?php echo ($active_page == 'media') ? 'active' : ''; ?>">
                        <?php echo $current_lang == 'english' ? 'Media & News' : ($current_lang == 'maithili' ? 'मीडिया आ समाचार' : 'मीडिया और समाचार'); ?>
                    </a></li>
                    <li><a href="gallery.php?lang=<?php echo $current_lang; ?>" class="nav-link <?php echo ($active_page == 'gallery') ? 'active' : ''; ?>"><?php echo $nav_gallery; ?></a></li>
                    
                    <!-- Language Switcher in Mobile Menu -->
                    <li style="list-style: none;">
                        <div class="language-switcher">
                            <a href="?lang=hindi" class="lang-btn <?php echo $current_lang == 'hindi' ? 'active' : ''; ?>">हिं</a>
                            <a href="?lang=english" class="lang-btn <?php echo $current_lang == 'english' ? 'active' : ''; ?>">En</a>
                            <a href="?lang=maithili" class="lang-btn <?php echo $current_lang == 'maithili' ? 'active' : ''; ?>">मैथ</a>
                        </div>
                    </li>
                </ul>

                <!-- Language Switcher Desktop -->
                <div class="language-switcher language-switcher-desktop">
                    <a href="?lang=hindi" class="lang-btn <?php echo $current_lang == 'hindi' ? 'active' : ''; ?>">हिं</a>
                    <a href="?lang=english" class="lang-btn <?php echo $current_lang == 'english' ? 'active' : ''; ?>">En</a>
                    <a href="?lang=maithili" class="lang-btn <?php echo $current_lang == 'maithili' ? 'active' : ''; ?>">मैथ</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Side Quick Actions Ribbon -->
    <div class="quick-actions-ribbon">
        <a href="#volunteer" class="quick-action" title="<?php echo $current_lang == 'english' ? 'Volunteer' : ($current_lang == 'maithili' ? 'स्वयंसेवक' : 'स्वयंसेवक'); ?>">
            <i class="fas fa-heart"></i>
        </a>
        <a href="#contact" class="quick-action" title="<?php echo $current_lang == 'english' ? 'Contact' : ($current_lang == 'maithili' ? 'संपर्क' : 'संपर्क'); ?>">
            <i class="fas fa-envelope"></i>
        </a>
        <div class="social-quick">
            <a href="<?php echo $social_links['facebook']; ?>" target="_blank" rel="noopener" class="quick-action" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="<?php echo $social_links['twitter']; ?>" target="_blank" rel="noopener" class="quick-action" title="X (Twitter)">
                <i class="fab fa-x-twitter"></i>
            </a>
            <a href="<?php echo $social_links['instagram']; ?>" target="_blank" rel="noopener" class="quick-action" title="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="<?php echo $social_links['youtube']; ?>" target="_blank" rel="noopener" class="quick-action" title="YouTube">
                <i class="fab fa-youtube"></i>
            </a>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <main class="main-content">
