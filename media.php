<?php 
include('includes/config.php'); 
include('data/news.php');
$active_page = 'media';
$page_title = $current_lang == 'english' ? 'Media & News' : ($current_lang == 'maithili' ? 'मीडिया आ समाचार' : 'मीडिया और समाचार');
include('includes/components/header.php'); 
?>

<!-- Page Header -->
<section class="hero-section" style="min-height: 50vh; background: linear-gradient(135deg, #000080 0%, #FF9933 100%);">
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $current_lang == 'english' ? 'Media & News' : ($current_lang == 'maithili' ? 'मीडिया आ समाचार' : 'मीडिया और समाचार'); ?></h1>
        <p class="hero-subtitle"><?php echo $current_lang == 'english' ? 'Latest coverage and press articles about Maithili Thakur' : ($current_lang == 'maithili' ? 'मैथिली ठाकुरक बारे मे नवीनतम कवरेज आ प्रेस लेख' : 'मैथिली ठाकुर के बारे में नवीनतम कवरेज और प्रेस लेख'); ?></p>
    </div>
</section>

<!-- Filter Section -->
<section class="section">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Press Coverage' : ($current_lang == 'maithili' ? 'प्रेस कवरेज' : 'प्रेस कवरेज'); ?></h2>
    
    <div class="filter-container">
        <?php
        $lang_key = ($current_lang == 'english' ? 'en' : ($current_lang == 'maithili' ? 'mai' : 'hi'));
        ?>
        <button class="filter-btn active" data-filter="all">
            <?php echo isset($news_categories['all'][$lang_key]) ? $news_categories['all'][$lang_key] : $news_categories['all']['hi']; ?>
        </button>
        <button class="filter-btn" data-filter="election">
            <?php echo isset($news_categories['election'][$lang_key]) ? $news_categories['election'][$lang_key] : $news_categories['election']['hi']; ?>
        </button>
        <button class="filter-btn" data-filter="profile">
            <?php echo isset($news_categories['profile'][$lang_key]) ? $news_categories['profile'][$lang_key] : $news_categories['profile']['hi']; ?>
        </button>
        <button class="filter-btn" data-filter="awards">
            <?php echo isset($news_categories['awards'][$lang_key]) ? $news_categories['awards'][$lang_key] : $news_categories['awards']['hi']; ?>
        </button>
        <button class="filter-btn" data-filter="politics">
            <?php echo isset($news_categories['politics'][$lang_key]) ? $news_categories['politics'][$lang_key] : $news_categories['politics']['hi']; ?>
        </button>
        <button class="filter-btn" data-filter="manifesto">
            <?php echo isset($news_categories['manifesto'][$lang_key]) ? $news_categories['manifesto'][$lang_key] : $news_categories['manifesto']['hi']; ?>
        </button>
        <button class="filter-btn" data-filter="social">
            <?php echo isset($news_categories['social'][$lang_key]) ? $news_categories['social'][$lang_key] : $news_categories['social']['hi']; ?>
        </button>
    </div>
    
    <!-- News Grid -->
    <div class="grid-3">
        <?php 
        $title_key = 'title_' . ($current_lang == 'english' ? 'en' : ($current_lang == 'maithili' ? 'mai' : 'hi'));
        $excerpt_key = 'excerpt_' . ($current_lang == 'english' ? 'en' : ($current_lang == 'maithili' ? 'mai' : 'hi'));
        
        foreach($news_articles as $article): 
        ?>
        <div class="news-card" data-category="<?php echo $article['category']; ?>">
            <img src="assets/images/<?php echo $article['image']; ?>" alt="<?php echo $article[$title_key]; ?>" class="news-image">
            <div class="news-content">
                <span class="news-category"><?php echo isset($news_categories[$article['category']][$lang_key]) ? $news_categories[$article['category']][$lang_key] : $article['source']; ?></span>
                <h3 class="news-title"><?php echo $article[$title_key]; ?></h3>
                <p class="news-excerpt"><?php echo $article[$excerpt_key]; ?></p>
                <div class="news-meta">
                    <span class="news-date"><?php echo date('d M Y', strtotime($article['date'])); ?></span>
                    <span class="news-source"><?php echo $article['source']; ?></span>
                </div>
                <?php if($article['url'] != '#'): ?>
                <a href="<?php echo $article['url']; ?>" target="_blank" class="btn btn-primary" style="margin-top: 1rem; display: inline-block; padding: 0.6rem 1.5rem; font-size: 0.9rem;">
                    <?php echo $current_lang == 'english' ? 'Read More' : ($current_lang == 'maithili' ? 'बेसी पढ़ू' : 'और पढ़ें'); ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Social Media Section -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $social_follow; ?></h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'Stay connected across all platforms' : ($current_lang == 'maithili' ? 'सभ प्लेटफॉर्म पर जुड़ल रहू' : 'सभी प्लेटफार्मों पर जुड़े रहें'); ?></p>
    
    <div class="grid-4">
        <a href="<?php echo $social_links['instagram']; ?>" target="_blank" class="card" style="text-decoration: none; color: inherit; background: linear-gradient(135deg, #833AB4 0%, #FD1D1D 50%, #F77737 100%); color: white; text-align: center;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">
                <svg width="80" height="80" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
            </div>
            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">6M+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;">Instagram</p>
        </a>
        
        <a href="<?php echo $social_links['facebook']; ?>" target="_blank" class="card" style="text-decoration: none; color: inherit; background: linear-gradient(135deg, #4267B2 0%, #1877F2 100%); color: white; text-align: center;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">
                <svg width="80" height="80" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                </svg>
            </div>
            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">2M+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;">Facebook</p>
        </a>
        
        <a href="<?php echo $social_links['youtube']; ?>" target="_blank" class="card" style="text-decoration: none; color: inherit; background: linear-gradient(135deg, #FF0000 0%, #CC0000 100%); color: white; text-align: center;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">
                <svg width="80" height="80" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>
                </svg>
            </div>
            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">5.15M+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;">YouTube</p>
        </a>
        
        <a href="<?php echo $social_links['twitter']; ?>" target="_blank" class="card" style="text-decoration: none; color: inherit; background: linear-gradient(135deg, #1DA1F2 0%, #0C85D0 100%); color: white; text-align: center;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">
                <svg width="80" height="80" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                </svg>
            </div>
            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">1M+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;">X (Twitter)</p>
        </a>
    </div>
</section>

<!-- Press Contact -->
<section class="section">
    <div class="card" style="background: var(--bg-gradient-1); color: white; padding: 3rem; text-align: center;">
        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;"><?php echo $current_lang == 'english' ? 'Press & Media Inquiries' : ($current_lang == 'maithili' ? 'प्रेस आ मीडिया पूछताछ' : 'प्रेस और मीडिया पूछताछ'); ?></h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'For interviews, press releases, or media collaboration opportunities' : ($current_lang == 'maithili' ? 'साक्षात्कार, प्रेस विज्ञप्ति, या मीडिया सहयोगक अवसर केलेल' : 'साक्षात्कार, प्रेस विज्ञप्ति, या मीडिया सहयोग के अवसरों के लिए'); ?></p>
        <a href="#contact" class="btn btn-primary" style="background: white; color: var(--saffron);">
            <?php echo $current_lang == 'english' ? 'Contact Press Office' : ($current_lang == 'maithili' ? 'प्रेस कार्यालयसँ संपर्क करू' : 'प्रेस कार्यालय से संपर्क करें'); ?>
        </a>
    </div>
</section>

<?php include('includes/components/footer.php'); ?>
