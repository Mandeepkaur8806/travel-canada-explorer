<?php
include 'Database/config.php';
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';

$province_id = $_GET['province_id'];

$sql = "SELECT * FROM categories WHERE province_id = $province_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title><?php echo ($lang == 'en') ? 'Categories' : 'Catégories'; ?></title>
</head>

<body>

<header>
    <nav>
        <a href="index.php?lang=<?php echo $lang; ?>">
            <?php echo ($lang == 'en') ? 'Home' : 'Accueil'; ?>
        </a>
        <a href="contact.php?lang=<?php echo $lang; ?>" >
            <?php echo ($lang == 'en') ? 'Contact Us' : 'Contactez-nous'; ?>
        </a>

        
        <a href="documentation.php?lang=<?php echo $lang; ?>">
            <?php echo ($lang == 'en') ? 'Documentation' : 'Documentation'; ?>
        </a>

       
        <a href="category.php?province_id=<?php echo $province_id; ?>&lang=<?php echo ($lang == 'en') ? 'fr' : 'en'; ?>">
             <?php echo ($lang == 'en') ? 'Français' : 'English'; ?>
        </a>

    </nav>
</header>

<main>
<h1>
    <?php echo ($lang == 'en') ? 'Categories' : 'Catégories'; ?>
</h1>

<div class="category-grid">
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <a href="destination.php?category_id=<?php echo $row['id']; ?>">

            <?php 
            
            $altText = ($lang == 'fr') ? $row['name_fr'] : $row['name_en']; 
            ?>
            <img src="images/<?php echo $row['image']; ?>" width="200" alt="<?php echo $altText; ?>">

        </a>

        <h2>
            <a href="destination.php?category_id=<?php echo $row['id']; ?>">
                <?php echo ($lang == 'fr') ? $row['name_fr'] : $row['name_en']; ?>
            </a>
        </h2>
    </div>
<?php } ?>

</div>
</main>
<footer>
    <p>&copy; 2026 Travel Canada Explorer</p>
    <p> Last updated on 
            <script>document.write(document.lastModified)</script> 
    </p>
</footer>
</body>
</html>
