<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
    <script>
        (function(){
            var t = localStorage.getItem('bonotes-theme') || 'light';
            if (t === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle ?? APP_NAME) ?></title>
    <link rel="icon" type="image/png" href="/assets/images/LOGO2.png">
    <link rel="apple-touch-icon" href="/assets/images/LOGO2.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800;1,14..32,400&family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/fonts/phosphor-bold.css">
    <link rel="stylesheet" href="/assets/fonts/phosphor-fill.css">
</head>
<body>
    <div class="app-layout">
        <div class="topbar">
            <div class="topbar-search">
                <i class="ph-bold ph-magnifying-glass topbar-search-icon"></i>
                <input type="text" id="globalSearch" placeholder="Search notes, tags, or categories..." autocomplete="off">
            </div>
            <div class="topbar-actions">
                <button class="topbar-icon-btn theme-toggle-btn" title="Toggle theme" id="themeToggleBtn"><i class="ph-fill ph-sun" id="themeIcon"></i></button>
                <button class="topbar-icon-btn" title="Notifications"><i class="ph-fill ph-bell"></i></button>
                <button class="topbar-icon-btn" title="Help"><i class="ph-fill ph-question"></i></button>
                <a href="/notes/create" class="btn-new-note"><i class="ph-bold ph-plus"></i> New Note <span class="btn-new-note-caret"><i class="ph-bold ph-caret-down"></i></span></a>
            </div>
        </div>
