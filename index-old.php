<?php include('includes/config.php'); ?>
<!DOCTYPE html>
<html lang="<?php echo $lang_code; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Official website of Maithili Thakur - Youngest MLA of Alinagar, Bihar">
    <meta name="keywords" content="Maithili Thakur, Alinagar MLA, Bihar MLA, BJP, Youngest MLA">
    <title>Maithili Thakur - Youngest MLA of Alinagar</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Language Switcher -->
    <div class="language-switcher">
        <a href="?lang=hindi" class="lang-btn <?php echo $current_lang == 'hindi' ? 'active' : ''; ?>">हिंदी</a>
        <a href="?lang=english" class="lang-btn <?php echo $current_lang == 'english' ? 'active' : ''; ?>">English</a>
        <a href="?lang=maithili" class="lang-btn <?php echo $current_lang == 'maithili' ? 'active' : ''; ?>">मैथिली</a>
    </div>

    <!-- Swiper Container -->
    <div class="swiper-container">
        <div class="swiper-wrapper">
            
            <!-- Slide 1: Landing -->
            <div class="swiper-slide" id="slide-1">
                <div class="slide-content landing-content">
                    <h1 class="landing-title"><?php echo $welcome_title; ?></h1>
                    <p class="landing-subtitle"><?php echo $welcome_subtitle; ?></p>
                    <div class="scroll-hint">↓ <?php echo $scroll_hint; ?> ↓</div>
                </div>
            </div>

            <!-- Slide 2: About -->
            <div class="swiper-slide" id="slide-2">
                <div class="slide-content">
                    <div class="about-container">
                        <div>
                            <img src="assets/images/maithili-portrait.jpg" alt="Maithili Thakur" class="about-image">
                        </div>
                        <div class="about-text">
                            <h2><?php echo $about_title; ?></h2>
                            <h3><?php echo $about_intro; ?></h3>
                            <p><?php echo $about_text; ?></p>
                            <p><?php echo $about_career; ?></p>
                            <p><strong><?php echo $about_vision; ?></strong></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Campaign Journey -->
            <div class="swiper-slide" id="slide-3">
                <div class="slide-content campaign-content">
                    <h2><?php echo $campaign_title; ?></h2>
                    <h3><?php echo $campaign_subtitle; ?></h3>
                    
                    <div class="victory-box">
                        <?php echo $campaign_victory; ?>
                    </div>
                    
                    <h3><?php echo $campaign_timeline_title; ?></h3>
                    <div class="timeline">
                        <div class="timeline-item">
                            <h4><?php echo $event_1; ?></h4>
                        </div>
                        <div class="timeline-item">
                            <h4><?php echo $event_2; ?></h4>
                        </div>
                        <div class="timeline-item">
                            <h4><?php echo $event_3; ?></h4>
                        </div>
                        <div class="timeline-item">
                            <h4><?php echo $event_4; ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4: Manifesto -->
            <div class="swiper-slide" id="slide-4">
                <div class="slide-content manifesto-content">
                    <h2><?php echo $manifesto_title; ?></h2>
                    <h3><?php echo $manifesto_subtitle; ?></h3>
                    
                    <div class="promises-grid">
                        <div class="promise-card">
                            <h4><?php echo $promise_1_title; ?></h4>
                            <p><?php echo $promise_1_desc; ?></p>
                        </div>
                        <div class="promise-card">
                            <h4><?php echo $promise_2_title; ?></h4>
                            <p><?php echo $promise_2_desc; ?></p>
                        </div>
                        <div class="promise-card">
                            <h4><?php echo $promise_3_title; ?></h4>
                            <p><?php echo $promise_3_desc; ?></p>
                        </div>
                        <div class="promise-card">
                            <h4><?php echo $promise_4_title; ?></h4>
                            <p><?php echo $promise_4_desc; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 5: Constituency -->
            <div class="swiper-slide" id="slide-5">
                <div class="slide-content constituency-content">
                    <h2><?php echo $constituency_title; ?></h2>
                    <h3><?php echo $constituency_subtitle; ?></h3>
                    
                    <p style="font-size: 1.2rem; margin-bottom: 30px;"><?php echo $constituency_about; ?></p>
                    
                    <h3><?php echo $development_title; ?></h3>
                    <div class="development-grid">
                        <div class="dev-item">✓ <?php echo $dev_1; ?></div>
                        <div class="dev-item">✓ <?php echo $dev_2; ?></div>
                        <div class="dev-item">✓ <?php echo $dev_3; ?></div>
                        <div class="dev-item">✓ <?php echo $dev_4; ?></div>
                    </div>
                </div>
            </div>

            <!-- Slide 6: Party & Leaders -->
            <div class="swiper-slide" id="slide-6">
                <div class="slide-content party-content">
                    <h2><?php echo $party_title; ?></h2>
                    
                    <div class="leaders-grid">
                        <?php foreach($bjp_leaders as $leader): ?>
                        <div class="leader-card">
                            <h4><?php echo $leader['name']; ?></h4>
                            <a href="<?php echo $leader['url']; ?>" target="_blank" rel="noopener">Visit Website</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div style="text-align: center; margin-top: 50px; font-size: 1.5rem; font-weight: 600;">
                        <?php echo $party_slogan; ?>
                    </div>
                </div>
            </div>

            <!-- Slide 7: Social Media & Credits -->
            <div class="swiper-slide" id="slide-7">
                <div class="slide-content connect-content">
                    <h2><?php echo $connect_title; ?></h2>
                    <h3><?php echo $social_follow; ?></h3>
                    
                    <div class="social-icons">
                        <a href="<?php echo $social_links['instagram']; ?>" target="_blank" rel="noopener" class="social-icon" title="Instagram">
                            <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="<?php echo $social_links['facebook']; ?>" target="_blank" rel="noopener" class="social-icon" title="Facebook">
                            <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                            </svg>
                        </a>
                        <a href="<?php echo $social_links['youtube']; ?>" target="_blank" rel="noopener" class="social-icon" title="YouTube">
                            <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>
                            </svg>
                        </a>
                        <a href="<?php echo $social_links['twitter']; ?>" target="_blank" rel="noopener" class="social-icon" title="X (Twitter)">
                            <svg width="40" height="40" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                    </div>
                    
                    <div class="credits">
                        <h3><?php echo $credits_title; ?></h3>
                        <p><?php echo $credits_text; ?></p>
                        <p style="font-size: 0.9rem; opacity: 0.8;"><?php echo $credits_sources; ?></p>
                    </div>
                </div>
            </div>

            <!-- Slide 8: Gallery -->
            <div class="swiper-slide" id="slide-8">
                <div class="slide-content gallery-content">
                    <h2><?php echo $gallery_title; ?></h2>
                    <h3><?php echo $gallery_subtitle; ?></h3>
                    <p style="text-align: center; margin-bottom: 30px;"><?php echo $gallery_desc; ?></p>
                    
                    <div class="gallery-grid">
                        <div class="gallery-item">
                            <img src="assets/images/gallery-1.jpg" alt="Campaign Rally">
                        </div>
                        <div class="gallery-item">
                            <img src="assets/images/gallery-2.jpg" alt="Public Meeting">
                        </div>
                        <div class="gallery-item">
                            <img src="assets/images/gallery-3.jpg" alt="Constituency Visit">
                        </div>
                        <div class="gallery-item">
                            <img src="assets/images/gallery-4.jpg" alt="Victory Celebration">
                        </div>
                        <div class="gallery-item">
                            <img src="assets/images/gallery-5.jpg" alt="Community Engagement">
                        </div>
                        <div class="gallery-item">
                            <img src="assets/images/gallery-6.jpg" alt="BJP Campaign">
                        </div>
                    </div>
                </div>
            </div>

        </div>
        
        <!-- Navigation -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper-container', {
            direction: 'vertical',
            slidesPerView: 1,
            spaceBetween: 0,
            mousewheel: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            keyboard: {
                enabled: true,
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            speed: 800,
        });
    </script>
</body>
</html>
