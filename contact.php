<?php
$lang = $_GET['lang'] ?? 'en';
include("Database/database.php");
$conn = db_connect(); 
include("validation.php");
validate($conn);
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <title>Travel Canada Explorer</title>
    <link rel="stylesheet" href="style.css">
    <style>
    label.error {
    color: red;
    font-size: 0.9rem;
}
.failure-message {
    color: red;
    font-size: 0.9rem;
}
span.error {
    color: red;
    font-size: 0.9rem;
    display: block;
    margin-top: -10px;
    margin-bottom: 10px;
}
</style>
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

        <a href="contact.php?lang=<?php echo ($lang == 'en') ? 'fr' : 'en'; ?>">
            <?php echo ($lang == 'en') ? 'Français' : 'English'; ?>
        </a>
    


    </nav>
</header>

<main>
    <button id="toggleInfo" class="infoButton">About this form</button>
    <div id="infoBox" class="infoBox" hidden>
    <p style="color: black;">This form allows visitors to contact Travel Canada Explorer. 
    All submissions are stored securely in our database.</p>
    </div>

    <h1><?php echo ($lang == 'en') ? 'Contact Us' : 'Contactez-nous'; ?></h1>

    <form method="post" action="contact.php" id="contactForm">
        <label for="lastname">
            <?php echo ($lang == 'en') ? 'Last Name:' : 'Nom de famille:'; ?>
        </label>
        <input type="text" id="lastname" name="lastname"><br><br>
        <?php the_validation_message('lastname'); ?>

        <label for="firstname">
            <?php echo ($lang == 'en') ? 'First Name:' : 'Prénom:'; ?>
        </label>
        <input type="text" id="firstname" name="firstname" required><br><br>
        <?php the_validation_message('firstname'); ?>

        <label for="email">
            Email:
        </label>
        <input type="email" id="email" name="email" required><br><br>
        <?php the_validation_message('email'); ?>


        <label for="message">
            <?php echo ($lang == 'en') ? 'Comments:' : 'Commentaires:'; ?>
        </label><br>
        <textarea id="message" name="message" rows="4" cols="50" required></textarea><br><br>
        <?php the_validation_message('message'); ?>

        <input type="submit" value="<?php echo ($lang == 'en') ? 'Submit' : 'Envoyer'; ?>">
    </form>

</main>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script>
$(document).ready(function() {
    $("#contactForm").validate({
        errorClass: "myError",
        rules: {
            lastname: { required: true },
            firstname: { required: true },
            email: { required: true, email: true },
            message: { required: true, minlength: 10 }
        }
    });
});

document.getElementById("toggleInfo").addEventListener("click", function() {
    const box = document.getElementById("infoBox");
    box.hidden = !box.hidden;
});
</script>
<footer>
    <p>&copy; 2026 Travel Canada Explorer</p>
    <p>
        <?php echo ($lang == 'en') ? 'Last updated on:' : 'Dernière mise à jour:'; ?>
        <script>document.write(document.lastModified)</script>
    </p>
</footer>

</body>

</html>
