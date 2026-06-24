<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>Галактический вестник</title>
</head>
<body>
    <header>
        <div class="news_logo">
            <img src="images/logo 1.png" alt="">
            <span>ГАЛАКТИЧЕСКИЙ ВЕСТНИК</span>
        </div>
        <?php if(explode('?', explode('/', $_SERVER['REQUEST_URI'])[2])[0] == 'news.php'):?>
            <hr>
        <?php endif?>
    </header>
    <main>
    <?php include 'app/view/' . $content_view;?>
    </main>
    <footer>
        <hr color="#6C6E7B" size="1px">
        <span>© 2023 — 2412 «Галактический вестник»</span>
    </footer>
</body>
</html>