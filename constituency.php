<?php 
include('includes/config.php'); 
$active_page = 'constituency';
$page_title = $constituency_title;
include('includes/components/header.php'); 
?>

<!-- Page Header -->
<section class="hero-section" style="min-height: 50vh; background: var(--bg-gradient-2);">
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $constituency_title; ?></h1>
        <p class="hero-subtitle"><?php echo $constituency_subtitle; ?></p>
    </div>
</section>

<!-- About Constituency -->
<section class="section">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'About Alinagar' : ($current_lang == 'maithili' ? 'अलीनगरक बारे मे' : 'अलीनगर के बारे में'); ?></h2>
    <div class="card" style="padding: 3rem; text-align: center;">
        <p style="font-size: 1.3rem; line-height: 1.8; color: var(--text-dark);"><?php echo $constituency_about; ?></p>
    </div>
</section>

<!-- Constituency Stats -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Key Statistics' : ($current_lang == 'maithili' ? 'प्रमुख आँकड़ा' : 'प्रमुख आंकड़े'); ?></h2>
    
    <div class="grid-4">
        <div class="card" style="text-align: center; background: var(--bg-gradient-1); color: white;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">🏘️</div>
            <h3 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">250+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Villages' : ($current_lang == 'maithili' ? 'गाम' : 'गांव'); ?></p>
        </div>
        
        <div class="card" style="text-align: center; background: var(--bg-gradient-2); color: white;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">👥</div>
            <h3 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">3L+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Population' : ($current_lang == 'maithili' ? 'जनसंख्या' : 'जनसंख्या'); ?></p>
        </div>
        
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #000080 0%, #000050 100%); color: white;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">🗳️</div>
            <h3 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">2L+</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Voters' : ($current_lang == 'maithili' ? 'मतदाता' : 'मतदाता'); ?></p>
        </div>
        
        <div class="card" style="text-align: center; background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">🌾</div>
            <h3 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">75%</h3>
            <p style="font-size: 1.1rem; opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Agriculture Based' : ($current_lang == 'maithili' ? 'कृषि आधारित' : 'कृषि आधारित'); ?></p>
        </div>
    </div>
</section>

<!-- Development Plans -->
<section class="section">
    <h2 class="section-title"><?php echo $development_title; ?></h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'Our roadmap for transforming Alinagar' : ($current_lang == 'maithili' ? 'अलीनगर केँ रूपांतरित करबाक हमर रोडमैप' : 'अलीनगर को रूपांतरित करने का हमारा रोडमैप'); ?></p>
    
    <div class="grid-2">
        <div class="card" style="background: linear-gradient(135deg, rgba(255,153,51,0.1) 0%, rgba(255,153,51,0.05) 100%); border-left: 5px solid var(--saffron);">
            <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1rem;">
                <div style="font-size: 3rem;">🛣️</div>
                <h3 style="font-size: 1.8rem; color: var(--saffron);"><?php echo $dev_1; ?></h3>
            </div>
            <p style="font-size: 1.1rem; line-height: 1.8; padding-left: 4.5rem;"><?php echo $current_lang == 'english' ? 'Upgrading main roads, connecting rural areas, and ensuring all-weather connectivity for farmers and businesses.' : ($current_lang == 'maithili' ? 'मुख्य सड़क केँ उन्नत करनाय, ग्रामीण क्षेत्र केँ जोड़नाय, आ किसान आ व्यवसाय केलेल सभ मौसम कनेक्टिविटी सुनिश्चित करनाय।' : 'मुख्य सड़कों को उन्नत करना, ग्रामीण क्षेत्रों को जोड़ना, और किसानों और व्यवसायों के लिए सभी मौसम कनेक्टिविटी सुनिश्चित करना।'); ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, rgba(19,136,8,0.1) 0%, rgba(19,136,8,0.05) 100%); border-left: 5px solid var(--green);">
            <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1rem;">
                <div style="font-size: 3rem;">🏥</div>
                <h3 style="font-size: 1.8rem; color: var(--green);"><?php echo $dev_2; ?></h3>
            </div>
            <p style="font-size: 1.1rem; line-height: 1.8; padding-left: 4.5rem;"><?php echo $current_lang == 'english' ? 'Building new health centers, upgrading existing facilities, and ensuring specialist doctors visit regularly.' : ($current_lang == 'maithili' ? 'नव स्वास्थ्य केंद्रक निर्माण, मौजूदा सुविधा केँ उन्नत करनाय, आ विशेषज्ञ डॉक्टर केँ नियमित रूपसँ आबय सुनिश्चित करनाय।' : 'नए स्वास्थ्य केंद्रों का निर्माण, मौजूदा सुविधाओं को उन्नत करना, और विशेषज्ञ डॉक्टरों को नियमित रूप से आने को सुनिश्चित करना।'); ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, rgba(0,0,128,0.1) 0%, rgba(0,0,128,0.05) 100%); border-left: 5px solid var(--dark-blue);">
            <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1rem;">
                <div style="font-size: 3rem;">🏫</div>
                <h3 style="font-size: 1.8rem; color: var(--dark-blue);"><?php echo $dev_3; ?></h3>
            </div>
            <p style="font-size: 1.1rem; line-height: 1.8; padding-left: 4.5rem;"><?php echo $current_lang == 'english' ? 'New classrooms, digital learning centers, qualified teachers, and scholarship programs for students.' : ($current_lang == 'maithili' ? 'नव कक्षा कक्ष, डिजिटल शिक्षा केंद्र, योग्य शिक्षक, आ छात्र केलेल छात्रवृत्ति कार्यक्रम।' : 'नई कक्षाएं, डिजिटल शिक्षा केंद्र, योग्य शिक्षक, और छात्रों के लिए छात्रवृत्ति कार्यक्रम।'); ?></p>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, rgba(255,107,53,0.1) 0%, rgba(255,107,53,0.05) 100%); border-left: 5px solid #FF6B35;">
            <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1rem;">
                <div style="font-size: 3rem;">🏛️</div>
                <h3 style="font-size: 1.8rem; color: #FF6B35;"><?php echo $dev_4; ?></h3>
            </div>
            <p style="font-size: 1.1rem; line-height: 1.8; padding-left: 4.5rem;"><?php echo $current_lang == 'english' ? 'Protecting Mithila art, promoting local artisans, and establishing cultural centers to showcase our rich heritage.' : ($current_lang == 'maithili' ? 'मिथिला कलाक संरक्षण, स्थानीय कारीगर केँ बढ़ावा देनाय, आ हमर समृद्ध विरासत केँ प्रदर्शित करबाक लेल सांस्कृतिक केंद्रक स्थापना।' : 'मिथिला कला की रक्षा, स्थानीय कारीगरों को बढ़ावा देना, और हमारी समृद्ध विरासत को प्रदर्शित करने के लिए सांस्कृतिक केंद्रों की स्थापना।'); ?></p>
        </div>
    </div>
</section>

<!-- Major Villages -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Major Areas' : ($current_lang == 'maithili' ? 'प्रमुख क्षेत्र' : 'प्रमुख क्षेत्र'); ?></h2>
    <div class="grid-3">
        <?php
        $villages = [
            ['name' => 'Alinagar', 'type' => 'Town', 'population' => '35,000+'],
            ['name' => 'Benipatti', 'type' => 'Village', 'population' => '12,000+'],
            ['name' => 'Singhwara', 'type' => 'Village', 'population' => '8,500+'],
            ['name' => 'Basopatti', 'type' => 'Village', 'population' => '7,200+'],
            ['name' => 'Pandaul', 'type' => 'Village', 'population' => '9,800+'],
            ['name' => 'Keotiranwe', 'type' => 'Village', 'population' => '6,500+']
        ];
        foreach($villages as $village): ?>
        <div class="card">
            <h3 style="color: var(--saffron); margin-bottom: 0.5rem;"><?php echo $village['name']; ?></h3>
            <p style="opacity: 0.7; margin-bottom: 0.5rem;"><?php echo $village['type']; ?></p>
            <p style="font-weight: 600;"><?php echo $village['population']; ?> <?php echo $current_lang == 'english' ? 'residents' : ($current_lang == 'maithili' ? 'निवासी' : 'निवासी'); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Contact & Office -->
<section class="section">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Get in Touch' : ($current_lang == 'maithili' ? 'संपर्क करू' : 'संपर्क करें'); ?></h2>
    <div class="card" style="background: var(--bg-gradient-1); color: white; padding: 3rem; text-align: center;">
        <h3 style="font-size: 2rem; margin-bottom: 1.5rem;"><?php echo $current_lang == 'english' ? 'MLA Office, Alinagar' : ($current_lang == 'maithili' ? 'विधायक कार्यालय, अलीनगर' : 'विधायक कार्यालय, अलीनगर'); ?></h3>
        <p style="font-size: 1.2rem; margin-bottom: 1rem; opacity: 0.95;"><?php echo $constituency_subtitle; ?></p>
        <p style="font-size: 1.1rem; opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Office Hours: Monday - Saturday, 10:00 AM - 5:00 PM' : ($current_lang == 'maithili' ? 'कार्यालय समय: सोमवार - शनिवार, सुबह 10:00 बजे - शाम 5:00 बजे' : 'कार्यालय समय: सोमवार - शनिवार, सुबह 10:00 बजे - शाम 5:00 बजे'); ?></p>
    </div>
</section>

<?php include('includes/components/footer.php'); ?>
