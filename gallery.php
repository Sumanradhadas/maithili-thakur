<?php 
include('includes/config.php'); 
$active_page = 'gallery';
$page_title = $gallery_title;
include('includes/components/header.php'); 
?>

<!-- Page Header -->
<section class="hero-section" style="min-height: 50vh; background: var(--bg-gradient-2);">
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $gallery_title; ?></h1>
        <p class="hero-subtitle"><?php echo $gallery_subtitle; ?></p>
    </div>
</section>

<!-- Gallery Section -->
<section class="section">
    <p class="section-subtitle"><?php echo $gallery_desc; ?></p>
    
    <div class="grid-3">
        <?php 
        $gallery_images = [
            ['file' => 'gallery-1.jpg', 'title' => $current_lang == 'english' ? 'Campaign Rally' : ($current_lang == 'maithili' ? 'चुनाव रैली' : 'चुनाव रैली'), 'desc' => $current_lang == 'english' ? 'Public gathering during election campaign' : ($current_lang == 'maithili' ? 'चुनाव अभियानक दौरान जनसभा' : 'चुनाव अभियान के दौरान जनसभा')],
            ['file' => 'gallery-2.jpg', 'title' => $current_lang == 'english' ? 'Public Meeting' : ($current_lang == 'maithili' ? 'जनसभा' : 'जनसभा'), 'desc' => $current_lang == 'english' ? 'Connecting with constituents' : ($current_lang == 'maithili' ? 'मतदाताक संग जुड़नाय' : 'मतदाताओं के साथ जुड़ना')],
            ['file' => 'gallery-3.jpg', 'title' => $current_lang == 'english' ? 'Constituency Visit' : ($current_lang == 'maithili' ? 'निर्वाचन क्षेत्र दौरा' : 'निर्वाचन क्षेत्र दौरा'), 'desc' => $current_lang == 'english' ? 'Visiting rural areas of Alinagar' : ($current_lang == 'maithili' ? 'अलीनगरक ग्रामीण क्षेत्रक दौरा' : 'अलीनगर के ग्रामीण क्षेत्रों का दौरा')],
            ['file' => 'gallery-4.jpg', 'title' => $current_lang == 'english' ? 'Victory Celebration' : ($current_lang == 'maithili' ? 'जीतक जश्न' : 'जीत का जश्न'), 'desc' => $current_lang == 'english' ? 'Celebrating historic win with supporters' : ($current_lang == 'maithili' ? 'समर्थक केलोकक संग ऐतिहासिक जीतक जश्न' : 'समर्थकों के साथ ऐतिहासिक जीत का जश्न')],
            ['file' => 'gallery-5.jpg', 'title' => $current_lang == 'english' ? 'Community Engagement' : ($current_lang == 'maithili' ? 'समुदाय जुड़ाव' : 'समुदाय जुड़ाव'), 'desc' => $current_lang == 'english' ? 'Meeting with local communities' : ($current_lang == 'maithili' ? 'स्थानीय समुदायक संग भेंट' : 'स्थानीय समुदायों के साथ मुलाकात')],
            ['file' => 'gallery-6.jpg', 'title' => $current_lang == 'english' ? 'BJP Campaign' : ($current_lang == 'maithili' ? 'भाजपा अभियान' : 'भाजपा अभियान'), 'desc' => $current_lang == 'english' ? 'Party workers and volunteers' : ($current_lang == 'maithili' ? 'पार्टी कार्यकर्ता आ स्वयंसेवक' : 'पार्टी कार्यकर्ता और स्वयंसेवक')],
            ['file' => 'maithili-portrait.jpg', 'title' => $current_lang == 'english' ? 'Official Portrait' : ($current_lang == 'maithili' ? 'आधिकारिक चित्र' : 'आधिकारिक चित्र'), 'desc' => $current_lang == 'english' ? 'Official MLA portrait' : ($current_lang == 'maithili' ? 'आधिकारिक विधायक चित्र' : 'आधिकारिक विधायक चित्र')],
            ['file' => 'maithili-headshot.jpg', 'title' => $current_lang == 'english' ? 'Maithili Thakur' : ($current_lang == 'maithili' ? 'मैथिली ठाकुर' : 'मैथिली ठाकुर'), 'desc' => $current_lang == 'english' ? 'Folk singer turned political leader' : ($current_lang == 'maithili' ? 'लोक गायिका सँ राजनीतिक नेता' : 'लोक गायिका से राजनीतिक नेता')],
            ['file' => 'news-1.jpg', 'title' => $current_lang == 'english' ? 'Media Coverage' : ($current_lang == 'maithili' ? 'मीडिया कवरेज' : 'मीडिया कवरेज'), 'desc' => $current_lang == 'english' ? 'Press and media highlights' : ($current_lang == 'maithili' ? 'प्रेस आ मीडिया हाइलाइट' : 'प्रेस और मीडिया हाइलाइट्स')],
        ];
        
        foreach($gallery_images as $image): 
        ?>
        <div class="card" style="padding: 0; overflow: hidden; cursor: pointer;" data-image="assets/images/<?php echo $image['file']; ?>">
            <img src="assets/images/<?php echo $image['file']; ?>" alt="<?php echo $image['title']; ?>" style="width: 100%; height: 300px; object-fit: cover; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
            <div style="padding: 1.5rem;">
                <h3 style="color: var(--saffron); margin-bottom: 0.5rem;"><?php echo $image['title']; ?></h3>
                <p style="color: var(--text-dark); opacity: 0.8;"><?php echo $image['desc']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Musical Journey Section -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Musical Journey' : ($current_lang == 'maithili' ? 'संगीत यात्रा' : 'संगीत यात्रा'); ?></h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'From folk stages to YouTube sensation' : ($current_lang == 'maithili' ? 'लोक मंचसँ YouTube सेंसेशन धरि' : 'लोक मंचों से YouTube सेंसेशन तक'); ?></p>
    
    <div class="grid-2">
        <div class="card" style="background: var(--bg-gradient-1); color: white; padding: 3rem;">
            <h3 style="font-size: 2rem; margin-bottom: 1.5rem;">🎵 <?php echo $current_lang == 'english' ? 'Achievements' : ($current_lang == 'maithili' ? 'उपलब्धि' : 'उपलब्धियां'); ?></h3>
            <ul style="list-style: none; padding: 0;">
                <li style="padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    ✓ <?php echo $current_lang == 'english' ? '5.15M+ YouTube Subscribers' : ($current_lang == 'maithili' ? '5.15M+ YouTube सब्सक्राइबर' : '5.15M+ YouTube सब्सक्राइबर'); ?>
                </li>
                <li style="padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    ✓ <?php echo $current_lang == 'english' ? 'Ustad Bismillah Khan Yuva Puraskar (2021)' : ($current_lang == 'maithili' ? 'उस्ताद बिस्मिल्लाह खान युवा पुरस्कार (2021)' : 'उस्ताद बिस्मिल्लाह खान युवा पुरस्कार (2021)'); ?>
                </li>
                <li style="padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    ✓ <?php echo $current_lang == 'english' ? 'State Icon of Bihar' : ($current_lang == 'maithili' ? 'बिहारक राज्य आइकन' : 'बिहार की राज्य आइकन'); ?>
                </li>
                <li style="padding: 1rem 0;">
                    ✓ <?php echo $current_lang == 'english' ? 'Brand Ambassador of Madhubani (2019)' : ($current_lang == 'maithili' ? 'मधुबनीक ब्रांड एंबेसडर (2019)' : 'मधुबनी की ब्रांड एंबेसडर (2019)'); ?>
                </li>
            </ul>
        </div>
        
        <div class="card" style="background: var(--bg-gradient-2); color: white; padding: 3rem;">
            <h3 style="font-size: 2rem; margin-bottom: 1.5rem;">📺 <?php echo $current_lang == 'english' ? 'Social Media Reach' : ($current_lang == 'maithili' ? 'सोशल मीडिया पहुँच' : 'सोशल मीडिया पहुंच'); ?></h3>
            <ul style="list-style: none; padding: 0;">
                <li style="padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    ✓ <?php echo $current_lang == 'english' ? '6M+ Instagram Followers' : ($current_lang == 'maithili' ? '6M+ Instagram फॉलोअर' : '6M+ Instagram फ़ॉलोअर्स'); ?>
                </li>
                <li style="padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    ✓ <?php echo $current_lang == 'english' ? '2M+ Facebook Likes' : ($current_lang == 'maithili' ? '2M+ Facebook लाइक' : '2M+ Facebook लाइक्स'); ?>
                </li>
                <li style="padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.2);">
                    ✓ <?php echo $current_lang == 'english' ? '1M+ Twitter Followers' : ($current_lang == 'maithili' ? '1M+ Twitter फॉलोअर' : '1M+ Twitter फ़ॉलोअर्स'); ?>
                </li>
                <li style="padding: 1rem 0;">
                    ✓ <?php echo $current_lang == 'english' ? '699M+ YouTube Views' : ($current_lang == 'maithili' ? '699M+ YouTube विúव' : '699M+ YouTube व्यूज'); ?>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- YouTube Channel -->
<section class="section">
    <div class="card" style="background: var(--bg-gradient-1); color: white; padding: 4rem; text-align: center;">
        <h2 style="font-size: 3rem; margin-bottom: 1.5rem;">🎬 <?php echo $current_lang == 'english' ? 'Watch on YouTube' : ($current_lang == 'maithili' ? 'YouTube पर देखू' : 'YouTube पर देखें'); ?></h2>
        <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'Explore Maithili\'s musical journey and cultural performances' : ($current_lang == 'maithili' ? 'मैथिलीक संगीत यात्रा आ सांस्कृतिक प्रदर्शनक अन्वेषण करू' : 'मैथिली की संगीत यात्रा और सांस्कृतिक प्रदर्शनों को देखें'); ?></p>
        <a href="<?php echo $social_links['youtube']; ?>" target="_blank" class="btn btn-primary" style="background: white; color: var(--saffron); font-size: 1.2rem; padding: 1.2rem 3rem;">
            <?php echo $current_lang == 'english' ? 'Visit YouTube Channel' : ($current_lang == 'maithili' ? 'YouTube चैनल देखू' : 'YouTube चैनल देखें'); ?>
        </a>
    </div>
</section>

<?php include('includes/components/footer.php'); ?>
