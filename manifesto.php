<?php 
include('includes/config.php'); 
$active_page = 'manifesto';
$page_title = $manifesto_title;
include('includes/components/header.php'); 
?>

<!-- Page Header -->
<section class="hero-section" style="min-height: 50vh; background: var(--bg-gradient-1);">
    <div class="hero-content">
        <h1 class="hero-title"><?php echo $manifesto_title; ?></h1>
        <p class="hero-subtitle"><?php echo $manifesto_subtitle; ?></p>
    </div>
</section>

<!-- Main Promises -->
<section class="section">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? '4 Key Promises' : ($current_lang == 'maithili' ? '4 प्रमुख वादा' : '4 प्रमुख वादे'); ?></h2>
    <p class="section-subtitle"><?php echo $current_lang == 'english' ? 'Our commitment to the people of Alinagar' : ($current_lang == 'maithili' ? 'अलीनगरक जनताक प्रति हमर प्रतिबद्धता' : 'अलीनगर की जनता के प्रति हमारी प्रतिबद्धता'); ?></p>
    
    <div class="grid-2">
        <div class="card" style="background: linear-gradient(135deg, #FF9933 0%, #FF6B35 100%); color: white; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📍</div>
            <h3 style="font-size: 2rem; margin-bottom: 1.5rem;"><?php echo $promise_1_title; ?></h3>
            <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.95;"><?php echo $promise_1_desc; ?></p>
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(255,255,255,0.3);">
                <h4 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Why This Matters:' : ($current_lang == 'maithili' ? 'ई किएक महत्वपूर्ण अछि:' : 'यह क्यों महत्वपूर्ण है:'); ?></h4>
                <p style="opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Honoring our cultural roots and religious heritage strengthens community identity and pride.' : ($current_lang == 'maithili' ? 'हमर सांस्कृतिक जड़ आ धार्मिक विरासतक सम्मान समुदायक पहचान आ गौरव केँ मजबूत करैत अछि।' : 'हमारी सांस्कृतिक जड़ों और धार्मिक विरासत का सम्मान समुदाय की पहचान और गौरव को मजबूत करता है।'); ?></p>
            </div>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #138808 0%, #0A5D00 100%); color: white; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🎨</div>
            <h3 style="font-size: 2rem; margin-bottom: 1.5rem;"><?php echo $promise_2_title; ?></h3>
            <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.95;"><?php echo $promise_2_desc; ?></p>
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(255,255,255,0.3);">
                <h4 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Why This Matters:' : ($current_lang == 'maithili' ? 'ई किएक महत्वपूर्ण अछि:' : 'यह क्यों महत्वपूर्ण है:'); ?></h4>
                <p style="opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Preserving traditional Mithila art ensures our ancient cultural legacy lives on for future generations.' : ($current_lang == 'maithili' ? 'पारंपरिक मिथिला कलाक संरक्षण सुनिश्चित करैत अछि जे हमर प्राचीन सांस्कृतिक विरासत आगामी पीढ़ीक लेल जीवित रहय।' : 'पारंपरिक मिथिला कला का संरक्षण सुनिश्चित करता है कि हमारी प्राचीन सांस्कृतिक विरासत भावी पीढ़ियों के लिए जीवित रहे।'); ?></p>
            </div>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #000080 0%, #000050 100%); color: white; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📚</div>
            <h3 style="font-size: 2rem; margin-bottom: 1.5rem;"><?php echo $promise_3_title; ?></h3>
            <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.95;"><?php echo $promise_3_desc; ?></p>
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(255,255,255,0.3);">
                <h4 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Why This Matters:' : ($current_lang == 'maithili' ? 'ई किएक महत्वपूर्ण अछि:' : 'यह क्यों महत्वपूर्ण है:'); ?></h4>
                <p style="opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Empowering girls through education creates a more equal and prosperous society for everyone.' : ($current_lang == 'maithili' ? 'शिक्षाक माध्यमसँ बालिका केँ सशक्त बनाएब सभक लेल अधिक समान आ समृद्ध समाजक निर्माण करैत अछि।' : 'शिक्षा के माध्यम से बालिकाओं को सशक्त बनाना सभी के लिए अधिक समान और समृद्ध समाज बनाता है।'); ?></p>
            </div>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%); color: white; padding: 3rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">💼</div>
            <h3 style="font-size: 2rem; margin-bottom: 1.5rem;"><?php echo $promise_4_title; ?></h3>
            <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.95;"><?php echo $promise_4_desc; ?></p>
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid rgba(255,255,255,0.3);">
                <h4 style="margin-bottom: 1rem;"><?php echo $current_lang == 'english' ? 'Why This Matters:' : ($current_lang == 'maithili' ? 'ई किएक महत्वपूर्ण अछि:' : 'यह क्यों महत्वपूर्ण है:'); ?></h4>
                <p style="opacity: 0.9;"><?php echo $current_lang == 'english' ? 'Creating job opportunities for youth builds a stronger economy and reduces migration to cities.' : ($current_lang == 'maithili' ? 'युवा लोकनिक लेल रोजगारक अवसर सृजन करनाय अधिक मजबूत अर्थव्यवस्थाक निर्माण करैत अछि आ शहर दिस पलायन कम करैत अछि।' : 'युवाओं के लिए रोजगार के अवसर पैदा करना मजबूत अर्थव्यवस्था बनाता है और शहरों की ओर पलायन को कम करता है।'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Additional Initiatives -->
<section class="section" style="background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);">
    <h2 class="section-title"><?php echo $current_lang == 'english' ? 'Additional Initiatives' : ($current_lang == 'maithili' ? 'अतिरिक्त पहल' : 'अतिरिक्त पहल'); ?></h2>
    
    <div class="grid-3">
        <div class="card">
            <h3 style="color: var(--saffron); margin-bottom: 1rem;">🏥 <?php echo $current_lang == 'english' ? 'Healthcare' : ($current_lang == 'maithili' ? 'स्वास्थ्य सेवा' : 'स्वास्थ्य सेवा'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Upgrade primary health centers and ensure 24/7 medical facilities in rural areas.' : ($current_lang == 'maithili' ? 'प्राथमिक स्वास्थ्य केंद्र केँ उन्नत करू आ ग्रामीण क्षेत्र मे 24/7 चिकित्सा सुविधा सुनिश्चित करू।' : 'प्राथमिक स्वास्थ्य केंद्रों को उन्नत करें और ग्रामीण क्षेत्रों में 24/7 चिकित्सा सुविधाएं सुनिश्चित करें।'); ?></p>
        </div>
        
        <div class="card">
            <h3 style="color: var(--green); margin-bottom: 1rem;">🛣️ <?php echo $current_lang == 'english' ? 'Infrastructure' : ($current_lang == 'maithili' ? 'बुनियादी ढाँचा' : 'बुनियादी ढांचा'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Modern roads, better drainage systems, and improved public transportation connectivity.' : ($current_lang == 'maithili' ? 'आधुनिक सड़क, बेहतर जल निकासी प्रणाली, आ सुधारल सार्वजनिक परिवहन कनेक्टिविटी।' : 'आधुनिक सड़कें, बेहतर जल निकासी प्रणाली, और बेहतर सार्वजनिक परिवहन कनेक्टिविटी।'); ?></p>
        </div>
        
        <div class="card">
            <h3 style="color: var(--dark-blue); margin-bottom: 1rem;">💧 <?php echo $current_lang == 'english' ? 'Water & Sanitation' : ($current_lang == 'maithili' ? 'पानि आ स्वच्छता' : 'जल और स्वच्छता'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Clean drinking water access and sanitation facilities in every village and household.' : ($current_lang == 'maithili' ? 'हर गाम आ घर मे स्वच्छ पेयजलक पहुँच आ स्वच्छता सुविधा।' : 'हर गांव और घर में साफ पेयजल की पहुंच और स्वच्छता सुविधाएं।'); ?></p>
        </div>
        
        <div class="card">
            <h3 style="color: #FF6B35; margin-bottom: 1rem;">🌾 <?php echo $current_lang == 'english' ? 'Agriculture' : ($current_lang == 'maithili' ? 'कृषि' : 'कृषि'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Modern farming techniques, irrigation support, and fair prices for agricultural produce.' : ($current_lang == 'maithili' ? 'आधुनिक खेती तकनीक, सिंचाई सहायता, आ कृषि उत्पाद के लेल उचित मूल्य।' : 'आधुनिक खेती की तकनीक, सिंचाई सहायता, और कृषि उपज के लिए उचित मूल्य।'); ?></p>
        </div>
        
        <div class="card">
            <h3 style="color: var(--saffron); margin-bottom: 1rem;">👩‍💼 <?php echo $current_lang == 'english' ? 'Women Empowerment' : ($current_lang == 'maithili' ? 'महिला सशक्तिकरण' : 'महिला सशक्तिकरण'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Skill development programs, self-help groups, and entrepreneurship opportunities for women.' : ($current_lang == 'maithili' ? 'महिला लोकनिक लेल कौशल विकास कार्यक्रम, स्व-सहायता समूह, आ उद्यमिता के अवसर।' : 'महिलाओं के लिए कौशल विकास कार्यक्रम, स्व-सहायता समूह, और उद्यमिता के अवसर।'); ?></p>
        </div>
        
        <div class="card">
            <h3 style="color: var(--green); margin-bottom: 1rem;">🎯 <?php echo $current_lang == 'english' ? 'Youth Programs' : ($current_lang == 'maithili' ? 'युवा कार्यक्रम' : 'युवा कार्यक्रम'); ?></h3>
            <p><?php echo $current_lang == 'english' ? 'Sports facilities, digital literacy centers, and vocational training institutes for youth.' : ($current_lang == 'maithili' ? 'युवा लोकनिक लेल खेल सुविधा, डिजिटल साक्षरता केंद्र, आ व्यावसायिक प्रशिक्षण संस्थान।' : 'युवाओं के लिए खेल सुविधाएं, डिजिटल साक्षरता केंद्र, और व्यावसायिक प्रशिक्षण संस्थान।'); ?></p>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section">
    <div class="card" style="background: var(--bg-gradient-1); color: white; padding: 4rem; text-align: center;">
        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;"><?php echo $current_lang == 'english' ? 'Together We Will Build a Better Alinagar' : ($current_lang == 'maithili' ? 'हम सब मिलि एकटा बेहतर अलीनगरक निर्माण करब' : 'हम सब मिलकर एक बेहतर अलीनगर का निर्माण करेंगे'); ?></h2>
        <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.95;"><?php echo $current_lang == 'english' ? 'Your support and participation make these promises possible' : ($current_lang == 'maithili' ? 'अहाँक समर्थन आ भागीदारी ई वादा सभ केँ संभव बनाबैत अछि' : 'आपका समर्थन और भागीदारी इन वादों को संभव बनाती है'); ?></p>
        <a href="constituency.php?lang=<?php echo $current_lang; ?>" class="btn btn-primary">
            <?php echo $current_lang == 'english' ? 'Learn About Your Constituency' : ($current_lang == 'maithili' ? 'अपन निर्वाचन क्षेत्रक बारे मे जानू' : 'अपने निर्वाचन क्षेत्र के बारे में जानें'); ?>
        </a>
    </div>
</section>

<?php include('includes/components/footer.php'); ?>
