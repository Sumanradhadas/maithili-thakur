    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <!-- About Section -->
            <div class="footer-section">
                <h3><?php echo $about_title; ?></h3>
                <p><?php echo $current_lang == 'english' ? 
                    "Bihar's youngest MLA, representing Alinagar constituency. Folk singer, cultural icon, and youth leader." : 
                    ($current_lang == 'maithili' ? 
                        "बिहारक सभसँ युवा विधायक, अलीनगर निर्वाचन क्षेत्रक प्रतिनिधित्व करैत। लोक गायिका, सांस्कृतिक आइकन, आ युवा नेता।" : 
                        "बिहार की सबसे युवा विधायक, अलीनगर निर्वाचन क्षेत्र का प्रतिनिधित्व करती हैं। लोक गायिका, सांस्कृतिक आइकन, और युवा नेता।"); 
                ?></p>
            </div>

            <!-- Quick Links -->
            <div class="footer-section">
                <h3><?php echo $current_lang == 'english' ? 'Quick Links' : ($current_lang == 'maithili' ? 'त्वरित लिंक' : 'त्वरित लिंक'); ?></h3>
                <ul class="footer-links">
                    <li><a href="index.php?lang=<?php echo $current_lang; ?>"><?php echo $nav_home; ?></a></li>
                    <li><a href="biography.php?lang=<?php echo $current_lang; ?>"><?php echo $nav_about; ?></a></li>
                    <li><a href="manifesto.php?lang=<?php echo $current_lang; ?>"><?php echo $nav_manifesto; ?></a></li>
                    <li><a href="media.php?lang=<?php echo $current_lang; ?>">
                        <?php echo $current_lang == 'english' ? 'Media & News' : ($current_lang == 'maithili' ? 'मीडिया आ समाचार' : 'मीडिया और समाचार'); ?>
                    </a></li>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="footer-section">
                <h3><?php echo $social_follow; ?></h3>
                <div class="footer-social">
                    <a href="<?php echo $social_links['instagram']; ?>" target="_blank" rel="noopener" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="<?php echo $social_links['facebook']; ?>" target="_blank" rel="noopener" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?php echo $social_links['youtube']; ?>" target="_blank" rel="noopener" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="<?php echo $social_links['twitter']; ?>" target="_blank" rel="noopener" title="X (Twitter)">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="footer-section">
                <h3><?php echo $current_lang == 'english' ? 'Contact' : ($current_lang == 'maithili' ? 'संपर्क' : 'संपर्क'); ?></h3>
                <p><strong><?php echo $constituency_title; ?></strong></p>
                <p><?php echo $constituency_subtitle; ?></p>
                <p><?php echo $current_lang == 'english' ? 'Office Hours: Mon-Sat, 10 AM - 5 PM' : ($current_lang == 'maithili' ? 'कार्यालय समय: सोम-शनि, सुबह 10 बजे - शाम 5 बजे' : 'कार्यालय समय: सोम-शनि, सुबह 10 बजे - शाम 5 बजे'); ?></p>
            </div>
        </div>

        <!-- BJP Links Section -->
        <div class="footer-container" style="border-top: 2px solid rgba(255,153,51,0.3); padding-top: 2rem; margin-top: 2rem;">
            <div class="footer-section" style="grid-column: 1 / -1;">
                <div style="display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
                    <a href="https://www.bjp.org/membership/en/home/login" target="_blank" rel="noopener" class="btn btn-primary" style="display: inline-block; padding: 0.7rem 1.5rem; font-size: 0.95rem;">
                        <i class="fas fa-user" style="margin-right: 0.5rem;"></i>
                        <?php echo $current_lang == 'english' ? 'My BJP' : ($current_lang == 'maithili' ? 'मेरा भाजपा' : 'मेरा भाजपा'); ?>
                    </a>
                    <a href="https://www.bjp.org/membership/en/home" target="_blank" rel="noopener" class="btn btn-secondary" style="display: inline-block; padding: 0.7rem 1.5rem; font-size: 0.95rem;">
                        <i class="fas fa-user-plus" style="margin-right: 0.5rem;"></i>
                        <?php echo $current_lang == 'english' ? 'Join BJP' : ($current_lang == 'maithili' ? 'भाजपा में शामिल हों' : 'भाजपा में शामिल हों'); ?>
                    </a>
                    <a href="https://www.bjp.org/bjp-live" target="_blank" rel="noopener" class="btn btn-primary" style="display: inline-block; padding: 0.7rem 1.5rem; font-size: 0.95rem;">
                        <i class="fas fa-video" style="margin-right: 0.5rem;"></i>
                        <?php echo $current_lang == 'english' ? 'BJP Live' : ($current_lang == 'maithili' ? 'भाजपा लाइव' : 'भाजपा लाइव'); ?>
                    </a>
                    <a href="https://www.narendramodi.in/vikasyatra" target="_blank" rel="noopener" class="btn btn-secondary" style="display: inline-block; padding: 0.7rem 1.5rem; font-size: 0.95rem;">
                        <i class="fas fa-route" style="margin-right: 0.5rem;"></i>
                        <?php echo $current_lang == 'english' ? 'Vikas Yatra' : ($current_lang == 'maithili' ? 'विकास यात्रा' : 'विकास यात्रा'); ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Maithili Thakur - <?php echo $current_lang == 'english' ? 'All rights reserved' : ($current_lang == 'maithili' ? 'सर्वाधिकार सुरक्षित' : 'सर्वाधिकार सुरक्षित'); ?></p>
            <p style="font-size: 0.85rem; opacity: 0.7;"><?php echo $credits_sources; ?></p>
            <div style="margin-top: 1.5rem;">
                <a href="https://webglowx.netlify.app/" target="_blank" rel="noopener" class="btn btn-primary" style="font-size: 0.9rem; padding: 0.7rem 1.5rem;">
                    <i class="fas fa-globe" style="margin-right: 0.5rem;"></i>
                    Developed by WebGlow
                </a>
            </div>
        </div>
    </footer>

    <!-- Floating Download App Button -->
    <div class="floating-download-container" id="downloadAppWidget">
        <a href="https://nm4.in/dnldapp" target="_blank" rel="noopener" class="floating-download-btn" title="<?php echo $current_lang == 'english' ? 'Download NaMo App' : ($current_lang == 'maithili' ? 'NaMo App डाउनलोड करू' : 'NaMo App डाउनलोड करें'); ?>">
            <button class="download-close-btn" onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('downloadAppWidget').classList.add('hidden'); localStorage.setItem('hideDownloadWidget', 'true'); return false;" aria-label="Close">×</button>
            <img src="https://staticmain.narendramodi.in/images/nmApp_img.png" alt="Narendra Modi">
            <span class="download-app-text">
                <i class="fas fa-download"></i>
                <?php echo $current_lang == 'english' ? 'Download app' : ($current_lang == 'maithili' ? 'App डाउनलोड करू' : 'App डाउनलोड करें'); ?>
            </span>
        </a>
    </div>

    <!-- Page Transition Overlay -->
    <div class="page-transition" id="page-transition"></div>

    <!-- Scripts -->
    <script src="js/main.js"></script>
</body>
</html>
