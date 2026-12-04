</head>
<body>

<nav>
    <?php
    $url1 = "index.php";
    $url2 = "granvia.php";
    $url3 = "cibeles.php";
    $url4 = "plazamayor.php";

    echo "<a href=$url1";
    if($url1 == $_SERVER['PHP_SELF']) {
        echo " class='actual'";
    }
    echo ">Gran Vía</a>";
    ?>
</nav>