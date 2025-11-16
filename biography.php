<?php 
include('includes/config.php'); 
$active_page = 'biography';
$page_title = $about_title;
include('includes/components/header.php'); 
?>

<!-- Page Header -->
<section class="hero-section" style="min-height: 60vh;">
    <div class="hero-background" style="background-image: url('assets/images/maithili-portrait.jpg');"></div>
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $about_title; ?></h1>
        <p class="hero-subtitle"><?php echo $about_intro; ?></p>
    </div>
</section>

<!-- Biography Content -->
<section class="section">
    <div class="grid-2" style="align-items: start;">
        <div>
            <img src="assets/images/maithili-portrait.jpg" alt="Maithili Thakur" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow-xl);">
        </div>
        <div>
            <h2 style="color: var(--saffron); font-size: 2.5rem; margin-bottom: 1.5rem;">
                <?php echo $current_lang == 'english' ? 'Early Life & Education' : ($current_lang == 'maithili' ? 'प्रारंभिक जीवन आ शिक्षा' : 'प्रारंभिक जीवन और शिक्षा'); ?>
            </h2>
            <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem;"><?php echo $about_text; ?></p>
            <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem;"><?php echo $about_career; ?></p>
            
            <div class="card" style="background: var(--bg-gradient-1); color: white; margin-top: 2rem;">
                <h3 style="font-size: 1.8rem; margin-bottom: 1rem;">
                    <?php echo $current_lang == 'english' ? 'Key Facts' : ($current_lang == 'maithili' ? 'प्रमुख तथ्य' : 'प्रमुख तथ्य'); ?>
                </h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <strong><?php echo $current_lang == 'english' ? 'Born:' : ($current_lang == 'maithili' ? 'जन्म:' : 'जन्म:'); ?></strong> <?php echo $current_lang == 'english' ? 'July 25, 2000, Benipatti, Madhubani' : ($current_lang == 'maithili' ? '25 जुलाई 2000, बेनीपट्टी, मधुबनी' : '25 जुलाई 2000, बेनीपट्टी, मधुबनी'); ?>
                    </li>
                    <li style="padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <strong><?php echo $current_lang == 'english' ? 'Age:' : ($current_lang == 'maithili' ? 'उम्र:' : 'उम्र:'); ?></strong> 25 <?php echo $current_lang == 'english' ? 'years' : ($current_lang == 'maithili' ? 'वर्ष' : 'वर्ष'); ?>
                    </li>
                    <li style="padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <strong><?php echo $current_lang == 'english' ? 'Profession:' : ($current_lang == 'maithili' ? 'पेशा:' : 'पेशा:'); ?></strong> <?php echo $current_lang == 'english' ? 'Folk Singer, MLA' : ($current_lang == 'maithili' ? 'लोक गायिका, विधायक' : 'लोक गायिका, विधायक'); ?>
                    </li>
                    <li style="padding: 0.8rem 0;">
                        <strong><?php echo $current_lang == 'english' ? 'Party:' : ($current_lang == 'maithili' ? 'पार्टी:' : 'पार्टी:'); ?></strong> <?php echo $current_lang == 'english' ? 'Bharatiya Janata Party (BJP)' : ($current_lang == 'maithili' ? 'भारतीय जनता पार्टी (भाजपा)' : 'भारतीय जनता पार्टी (भाजपा)'); ?>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Career Timeline -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Career Journey' : ($current_lang == 'maithili' ? 'कैरियर यात्रा' : 'करियर यात्रा'); ?></h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'From musical stages to political arena' : ($current_lang == 'maithili' ? 'संगीत मंचसँ राजनीतिक मैदान धरि' : 'संगीत मंच से राजनीतिक मैदान तक'); ?></p>
    
    <div class="grid-2">
        <div class="card" style="border-top: 4px solid var(--saffron);">
            <h4 style="color: var(--saffron); margin-bottom: 0.5rem;">2019</h4>
            <h3 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Brand Ambassador of Madhubani' : ($current_lang == 'maithili' ? 'मधुबनीक ब्रांड एंबेसडर' : 'मधुबनी की ब्रांड एंबेसडर'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Appointed as the official brand ambassador to promote Mithila culture and art.' : ($current_lang == 'maithili' ? 'मिथिला संस्कृति आ कलाक प्रचारक लेल आधिकारिक ब्रांड एंबेसडर नियुक्त।' : 'मिथिला संस्कृति और कला के प्रचार के लिए आधिकारिक ब्रांड एंबेसडर नियुक्त।'); ?></p>
        </div>
        
        <div class="card" style="border-top: 4px solid var(--green);">
            <h4 style="color: var(--green); margin-bottom: 0.5rem;">2021</h4>
            <h3 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Ustad Bismillah Khan Yuva Puraskar' : ($current_lang == 'maithili' ? 'उस्ताद बिस्मिल्लाह खान युवा पुरस्कार' : 'उस्ताद बिस्मिल्लाह खान युवा पुरस्कार'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Received India\'s prestigious Sangeet Natak Akademi award at just 21 years old.' : ($current_lang == 'maithili' ? 'मात्र 21 वर्षक उम्रमे भारतक प्रतिष्ठित संगीत नाटक अकादमी पुरस्कार प्राप्त केलनि।' : 'केवल 21 वर्ष की उम्र में भारत का प्रतिष्ठित संगीत नाटक अकादमी पुरस्कार प्राप्त किया।'); ?></p>
        </div>
        
        <div class="card" style="border-top: 4px solid var(--dark-blue);">
            <h4 style="color: var(--dark-blue); margin-bottom: 0.5rem;">2024 - <?php echo $current_lang == 'english' ? 'October 14' : ($current_lang == 'maithili' ? '14 अक्टूबर' : '14 अक्टूबर'); ?></h4>
            <h3 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Joined BJP' : ($current_lang == 'maithili' ? 'भाजपामे सम्मिलित' : 'भाजपा में शामिल'); ?></h3>
            <p><?php echo $event_1; ?></p>
        </div>
        
        <div class="card" style="border-top: 4px solid #FF6B35;">
            <h4 style="color: #FF6B35; margin-bottom: 0.5rem;">2024 - <?php echo $current_lang == 'english' ? 'November 15' : ($current_lang == 'maithili' ? '15 नवंबर' : '15 नवंबर'); ?></h4>
            <h3 style="margin-bottom: 1rem;"><?php echo $event_4; ?></h3>
            <p><?php echo $campaign_victory; ?></p>
        </div>
    </div>
</section>

<!-- Vision Section -->
<section class="section">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Vision for Alinagar' : ($current_lang == 'maithili' ? 'अलीनगरक लेल दृष्टिकोण' : 'अलीनगर के लिए दृष्टिकोण'); ?></h2>
    <div class="card" style="background: var(--bg-gradient-2); color: white; padding: 3rem; text-align: center;">
        <p style="font-size: 1.4rem; line-height: 1.8;"><?php echo $about_vision; ?></p>
    </div>
</section>

<!-- Facebook Feed Section -->
<section class="section" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <h2 class="section-title">
        <i class="fab fa-facebook" style="margin-right: 0.5rem;"></i>
        <?php echo $current_lang == 'english' ? 'Latest Updates' : ($current_lang == 'maithili' ? 'नवीनतम अपडेट' : 'नवीनतम अपडेट'); ?>
    </h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'Follow Maithili Thakur on Facebook for daily updates' : ($current_lang == 'maithili' ? 'दैनिक अपडेटक लेल Facebook पर मैथिली ठाकुर केँ फॉलो करू' : 'दैनिक अपडेट के लिए Facebook पर मैथिली ठाकुर को फ़ॉलो करें'); ?></p>
    
    <div class="twitter-embed-container" style="max-width: 500px; margin: 0 auto;">
        <div id="fb-root"></div>
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0" nonce="randomstring"></script>
        <div class="fb-page" 
             data-href="https://www.facebook.com/maithilithakurofficial" 
             data-tabs="timeline" 
             data-width="500" 
             data-height="600" 
             data-small-header="false" 
             data-adapt-container-width="true" 
             data-hide-cover="false" 
             data-show-facepile="true">
            <blockquote cite="https://www.facebook.com/maithilithakurofficial" class="fb-xfbml-parse-ignore">
                <a href="https://www.facebook.com/maithilithakurofficial">Maithili Thakur</a>
            </blockquote>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 2rem;">
        <a href="https://www.facebook.com/maithilithakurofficial" target="_blank" rel="noopener" class="btn btn-primary">
            <i class="fab fa-facebook" style="margin-right: 0.5rem;"></i>
            <?php echo $current_lang == 'english' ? 'Follow on Facebook' : ($current_lang == 'maithili' ? 'Facebook पर फॉलो करू' : 'Facebook पर फ़ॉलो करें'); ?>
        </a>
    </div>
</section>

<?php include('includes/components/footer.php'); ?>
