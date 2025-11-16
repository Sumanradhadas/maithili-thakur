<?php 
include('includes/config.php'); 
$active_page = 'home';
$page_title = $nav_home;
include('includes/components/header.php'); 
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-background"></div>
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $welcome_title; ?></h1>
        <p class="hero-subtitle"><?php echo $welcome_subtitle; ?></p>
        <div class="hero-cta">
            <a href="biography.php?lang=<?php echo $current_lang; ?>" class="btn btn-primary" style="background: #FFFFFF !important; color: #FF6B00 !important; border: 4px solid #FFFFFF !important; font-weight: 900 !important; font-size: 1.1rem !important; padding: 1rem 2rem !important; box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important; opacity: 1 !important;">
                <i class="fas fa-book-open" style="margin-right: 0.5rem;"></i>
                <?php echo $current_lang == 'english' ? 'Read Biography' : ($current_lang == 'maithili' ? 'जीवनी पढ़ू' : 'जीवनी पढ़ें'); ?>
            </a>
            <a href="media.php?lang=<?php echo $current_lang; ?>" class="btn btn-secondary" style="background: transparent !important; color: #FFFFFF !important; border: 4px solid #FFFFFF !important; font-weight: 900 !important; font-size: 1.1rem !important; padding: 1rem 2rem !important; box-shadow: 0 10px 40px rgba(0,0,0,0.5) !important; opacity: 1 !important;">
                <?php echo $current_lang == 'english' ? 'Latest News' : ($current_lang == 'maithili' ? 'ताज़ा समाचार' : 'ताज़ा समाचार'); ?>
            </a>
        </div>
    </div>
</section>

<!-- Quick Stats Section -->
<section class="section">
    <div class="grid-4">
        <div class="card" style="text-align: center; background: var(--bg-gradient-1); color: white;">
            <h3 style="font-size: 3rem; font-weight: 800;" data-count="25">25</h3>
            <p style="font-size: 1.2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'Years Old' : ($current_lang == 'maithili' ? 'वर्ष' : 'वर्ष'); ?></p>
        </div>
        <div class="card" style="text-align: center; background: var(--bg-gradient-2); color: white;">
            <h3 style="font-size: 3rem; font-weight: 800;" data-count="84915">84,915</h3>
            <p style="font-size: 1.2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'Votes Received' : ($current_lang == 'maithili' ? 'प्राप्त मत' : 'प्राप्त मत'); ?></p>
        </div>
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #000080 0%, #000050 100%); color: white;">
            <h3 style="font-size: 3rem; font-weight: 800;" data-count="11730">11,730</h3>
            <p style="font-size: 1.2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'Victory Margin' : ($current_lang == 'maithili' ? 'जीतक अंतर' : 'जीत का अंतर'); ?></p>
        </div>
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white;">
            <h3 style="font-size: 3rem; font-weight: 800;">5.15M+</h3>
            <p style="font-size: 1.2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'YouTube Subscribers' : ($current_lang == 'maithili' ? 'YouTube सब्सक्राइबर' : 'YouTube सब्सक्राइबर'); ?></p>
        </div>
    </div>
</section>

<!-- Highlights Section -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Key Highlights' : ($current_lang == 'maithili' ? 'प्रमुख विशेषताएं' : 'प्रमुख विशेषताएं'); ?></h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'From folk singer to political leader' : ($current_lang == 'maithili' ? 'लोक गायिकासँ राजनीतिक नेता धरि' : 'लोक गायिका से राजनीतिक नेता तक'); ?></p>
    
    <div class="grid-3">
        <div class="card">
            <h3 style="color: var(--saffron); margin-bottom: 1rem;">🎵 <?php echo $current_lang == 'english' ? 'Musical Journey' : ($current_lang == 'maithili' ? 'संगीत यात्रा' : 'संगीत यात्रा'); ?></h3>
            <p><?php echo $about_career; ?></p>
        </div>
        <div class="card">
            <h3 style="color: var(--green); margin-bottom: 1rem;">🏆 <?php echo $current_lang == 'english' ? 'Historic Victory' : ($current_lang == 'maithili' ? 'ऐतिहासिक जीत' : 'ऐतिहासिक जीत'); ?></h3>
            <p><?php echo $campaign_victory; ?></p>
        </div>
        <div class="card">
            <h3 style="color: var(--dark-blue); margin-bottom: 1rem;">🎯 <?php echo $current_lang == 'english' ? 'Vision & Mission' : ($current_lang == 'maithili' ? 'दृष्टिकोण आ मिशन' : 'दृष्टिकोण और मिशन'); ?></h3>
            <p><?php echo $about_vision; ?></p>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<?php include('data/news.php'); ?>
<section class="section" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <h2 class="section-title">
        <i class="fas fa-newspaper" style="margin-right: 0.5rem;"></i>
        <?php echo $current_lang == 'english' ? 'Latest News & Press' : ($current_lang == 'maithili' ? 'ताज़ा समाचार आ प्रेस' : 'ताज़ा समाचार और प्रेस'); ?>
    </h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'Featured coverage from leading news publications' : ($current_lang == 'maithili' ? 'प्रमुख समाचार प्रकाशनक सँ विशेष कवरेज' : 'प्रमुख समाचार प्रकाशनों से विशेष कवरेज'); ?></p>
    
    <div class="grid-3">
        <?php 
        $featured_news = array_slice($news_articles, 0, 3);
        foreach($featured_news as $article): 
            $title_key = 'title_' . ($current_lang == 'english' ? 'en' : ($current_lang == 'maithili' ? 'mai' : 'hi'));
            $excerpt_key = 'excerpt_' . ($current_lang == 'english' ? 'en' : ($current_lang == 'maithili' ? 'mai' : 'hi'));
        ?>
        <div class="news-card" onclick="window.open('<?php echo $article['url']; ?>', '_blank')">
            <img src="assets/images/<?php echo $article['image']; ?>" alt="<?php echo $article[$title_key]; ?>" class="news-image">
            <div class="news-content">
                <span class="news-category"><?php echo $article['source']; ?></span>
                <h3 class="news-title"><?php echo $article[$title_key]; ?></h3>
                <p class="news-excerpt"><?php echo $article[$excerpt_key]; ?></p>
                <div class="news-meta">
                    <span class="news-date"><i class="far fa-calendar"></i> <?php echo date('M d, Y', strtotime($article['date'])); ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div style="text-align: center; margin-top: 2.5rem;">
        <a href="media.php?lang=<?php echo $current_lang; ?>" class="btn btn-primary">
            <i class="fas fa-newspaper" style="margin-right: 0.5rem;"></i>
            <?php echo $current_lang == 'english' ? 'View All News' : ($current_lang == 'maithili' ? 'सब समाचार देखू' : 'सभी समाचार देखें'); ?>
        </a>
    </div>
</section>

<!-- Manifesto Preview -->
<section class="section">
    <h2 class="section-title"><?php echo $manifesto_title; ?></h2>
    <p class="section-subtitle"><?php echo $manifesto_subtitle; ?></p>
    
    <div class="grid-2">
        <div class="card" style="border-left: 5px solid var(--saffron);">
            <h3 style="color: var(--saffron); margin-bottom: 1rem;">📍 <?php echo $promise_1_title; ?></h3>
            <p><?php echo $promise_1_desc; ?></p>
        </div>
        <div class="card" style="border-left: 5px solid var(--green);">
            <h3 style="color: var(--green); margin-bottom: 1rem;">🎨 <?php echo $promise_2_title; ?></h3>
            <p><?php echo $promise_2_desc; ?></p>
        </div>
        <div class="card" style="border-left: 5px solid var(--dark-blue);">
            <h3 style="color: var(--dark-blue); margin-bottom: 1rem;">📚 <?php echo $promise_3_title; ?></h3>
            <p><?php echo $promise_3_desc; ?></p>
        </div>
        <div class="card" style="border-left: 5px solid #FF6B35;">
            <h3 style="color: #FF6B35; margin-bottom: 1rem;">💼 <?php echo $promise_4_title; ?></h3>
            <p><?php echo $promise_4_desc; ?></p>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 3rem;">
        <a href="manifesto.php?lang=<?php echo $current_lang; ?>" class="btn btn-primary">
            <?php echo $current_lang == 'english' ? 'View Full Manifesto' : ($current_lang == 'maithili' ? 'पूर्ण घोषणापत्र देखू' : 'पूर्ण घोषणापत्र देखें'); ?>
        </a>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background: var(--bg-gradient-1); color: white; text-align: center;">
    <h2 style="font-size: 3rem; margin-bottom: 1.5rem;"><?php echo $connect_title; ?></h2>
    <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.95;">
        <?php echo $current_lang == 'english' ? 'Stay updated with the latest news and initiatives' : 
            ($current_lang == 'maithili' ? 'नवीनतम समाचार आ पहलक संग अपडेट रहू' : 
            'नवीनतम समाचार और पहलों के साथ अपडेट रहें'); ?>
    </p>
    <div class="hero-cta">
        <a href="media.php?lang=<?php echo $current_lang; ?>" class="btn btn-primary">
            <?php echo $current_lang == 'english' ? 'Media & News' : ($current_lang == 'maithili' ? 'मीडिया आ समाचार' : 'मीडिया और समाचार'); ?>
        </a>
        <a href="<?php echo $social_links['instagram']; ?>" target="_blank" class="btn btn-secondary">
            <?php echo $current_lang == 'english' ? 'Follow on Instagram' : ($current_lang == 'maithili' ? 'Instagram पर फॉलो करू' : 'Instagram पर फ़ॉलो करें'); ?>
        </a>
    </div>
</section>

<?php include('includes/components/footer.php'); ?>
