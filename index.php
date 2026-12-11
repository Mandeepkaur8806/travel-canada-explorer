<?php
require 'Database/database.php';
$lang = $_GET['lang'] ?? 'en';

$pdo = db_connect();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <title>Travel Canada Explorer</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php?lang=<?php echo $lang; ?>">
            <?php echo ($lang == 'en') ? 'Home' : 'Accueil'; ?>
        </a>

        <a href="contact.php?lang=<?php echo $lang; ?>">
            <?php echo ($lang == 'en') ? 'Contact Us' : 'Contactez-nous'; ?>
        </a>

        <a href="documentation.php?lang=<?php echo $lang; ?>">
            Documentation
        </a>

        <!-- Language Switcher -->
        <a href="index.php?lang=<?php echo ($lang == 'en') ? 'fr' : 'en'; ?>">
            <?php echo ($lang == 'en') ? 'Français' : 'English'; ?>
        </a>
    </nav>
</header>

<main>
<h1><?php echo ($lang == 'en') ? 'Travel Canada Explorer' : 'Explorez le Canada'; ?></h1>
</main>

<div class="province-grid">
<?php
$sql = "SELECT * FROM provinces";
$result = $pdo->query($sql);

while ($row = $result->fetch_assoc()) {

    echo "<div class='card'>";
    echo "<a href='category.php?province_id=".$row['id']."&lang=".$lang."'>";

    // FIXED: dynamic alt text
    $altText = ($lang == 'fr') ? $row['name_fr'] : $row['name_en'];
    echo "<img src='images/".$row['image']."' width='300' alt='$altText'>";

    if ($lang == 'fr') {
        echo "<h2>".$row['name_fr']."</h2>";
    } else {
        echo "<h2>".$row['name_en']."</h2>";
    }

    echo "</a>";
    echo "</div>";
}
?>
</div>

<footer>
    <p>&copy; 2026 Travel Canada Explorer</p>
    <p>Last updated on 
        <script>document.write(document.lastModified)</script>
    </p>
</footer>

</body>
</html>
