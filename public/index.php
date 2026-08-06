<?php

declare(strict_types=1);

$name = trim($_GET['name'] ?? 'sinh viên');

$safeName = htmlspecialchars(
    $name,
    ENT_QUOTES,
    'UTF-8'
);

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>StudentHub</title>

    <link
        rel="stylesheet"
        href="../assets/css/style.css"
    >
</head>

<body>
    <main class="container">
        <h1>Xin chào, <?= $safeName ?>! Đây là buổi thực hành đầu tiên.OK</h1>

        <p>
            Project StudentHub đang chạy thành công bằng PHP.
        </p>

        <p>
            <a href="?name=Phuong">
                Thử truyền tên qua query string
            </a>
        </p>

        <p class="path">
            File đang chạy: public/index.php
        </p>
    </main>
</body>
</html>
