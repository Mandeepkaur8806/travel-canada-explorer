<?php
include 'Database/config.php';

$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';
$category_id = $_GET['category_id'];

$sql = "SELECT * FROM destinations WHERE category_id = $category_id";
$result = mysqli_query($conn, $sql);

// FIX: Get province_id to prevent warnings
$firstRow = mysqli_fetch_assoc($result);
$province_id = $firstRow['province_id'];
mysqli_data_seek($result, 0);
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title><?php echo ($lang == 'en') ? 'Destinations' : 'Destinations'; ?></title>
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

        <a href="category.php?province_id=<?php echo $province_id; ?>&lang=<?php echo ($lang == 'en') ? 'fr' : 'en'; ?>">
            <?php echo ($lang == 'en') ? 'Français' : 'English'; ?>
        </a>
    </nav>
</header>

<main>

<h1><?php echo ($lang == 'en') ? 'Destinations' : 'Destinations'; ?></h1>

<div class="destination-grid">

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">

        <img src="<?php echo $row['image']; ?>" width="250"
             alt="<?php echo ($lang == 'en') ? $row['name_en'] : $row['name_fr']; ?>">

        <h2><?php echo ($lang == 'en') ? $row['name_en'] : $row['name_fr']; ?></h2>

        <p><?php echo ($lang == 'en') ? $row['description_en'] : $row['description_fr']; ?></p>

    </div>
<?php } ?>

</div>
</main>

<footer>
    <p>&copy; 2026 Travel Canada Explorer</p>
    <p>
        <?php echo ($lang == 'en') ? 'Last updated on:' : 'Dernière mise à jour:'; ?>
        <script>document.write(document.lastModified)</script>
    </p>
</footer>

</body>
</html>
