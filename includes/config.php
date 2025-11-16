<?php
session_start();

// Language configuration
$default_lang = 'hindi';
$available_langs = ['hindi', 'english', 'maithili'];

// Get language from URL parameter, session, or default
if (isset($_GET['lang']) && in_array($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
    $current_lang = $_GET['lang'];
} elseif (isset($_SESSION['lang'])) {
    $current_lang = $_SESSION['lang'];
} else {
    $current_lang = $default_lang;
}

// Load language file
$lang_file = __DIR__ . '/../lang/lang_' . $current_lang . '.php';
if (file_exists($lang_file)) {
    include($lang_file);
} else {
    include(__DIR__ . '/../lang/lang_hindi.php');
}

// Social media links
$social_links = [
    'instagram' => 'https://www.instagram.com/maithilithakur/',
    'facebook' => 'https://www.facebook.com/maithilithakurofficial/',
    'youtube' => 'https://youtube.com/c/maithilithakur',
    'twitter' => 'https://twitter.com/maithilithakur'
];

// BJP Leaders Links
$bjp_leaders = [
    'modi' => [
        'name' => 'PM Narendra Modi',
        'url' => 'https://www.narendramodi.in/'
    ],
    'nadda' => [
        'name' => 'JP Nadda',
        'url' => 'https://www.bjp.org/shri-jagat-prakash-nadda'
    ],
    'shah' => [
        'name' => 'Amit Shah',
        'url' => 'https://www.bjp.org/shri-amit-shah'
    ],
    'bjp' => [
        'name' => 'BJP Official',
        'url' => 'https://www.bjp.org/'
    ]
];
?>
