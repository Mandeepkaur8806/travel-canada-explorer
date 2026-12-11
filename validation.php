<?php
$valid = false;
$val_messages = [];

function validate($conn) {
    global $valid, $val_messages;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Language detection
        $lang = $_GET['lang'] ?? 'en';

        // Bilingual messages
        $msg = [
            'lastname' => [
                'en' => "Last name is required.",
                'fr' => "Le nom de famille est requis."
            ],
            'firstname' => [
                'en' => "First name is required.",
                'fr' => "Le prénom est requis."
            ],
            'email' => [
                'en' => "Please enter a valid email address.",
                'fr' => "Veuillez entrer une adresse e-mail valide."
            ],
            'message' => [
                'en' => "Message must be at least 10 characters.",
                'fr' => "Le message doit contenir au moins 10 caractères."
            ]
        ];

        // Last name
        if (empty($_POST['lastname'])) {
            $val_messages['lastname'] = $msg['lastname'][$lang];
        } else {
            $val_messages['lastname'] = "";
        }

        // First name
        if (empty($_POST['firstname'])) {
            $val_messages['firstname'] = $msg['firstname'][$lang];
        } else {
            $val_messages['firstname'] = "";
        }

        // Email validation
        $email_pattern = '#^(.+)@([^\.].*)\.([a-z]{2,})$#';
        if (!preg_match($email_pattern, $_POST['email'])) {
            $val_messages['email'] = $msg['email'][$lang];
        } else {
            $val_messages['email'] = "";
        }

        // Message validation
        if (empty($_POST['message']) || strlen($_POST['message']) < 10) {
            $val_messages['message'] = $msg['message'][$lang];
        } else {
            $val_messages['message'] = "";
        }

        // Check if all fields are valid
        $valid = !array_filter($val_messages);

        // If valid, save to database
        if ($valid) {
            //include("Database/database.php");

            $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
            $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $message = mysqli_real_escape_string($conn, $_POST['message']);

            $sql = "INSERT INTO contact_form (lastname, firstname, email, message)
                    VALUES ('$lastname', '$firstname', '$email', '$message')";

            mysqli_query($conn, $sql);
        }
    }
}

function the_validation_message($type) {
    global $val_messages;

    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($val_messages[$type])) {
        echo '<div class="failure-message">' . $val_messages[$type] . '</div>';
    }
}

function the_results() {
    global $valid;

    if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid) {
        echo '<div class="results">';
        echo '<h3>Form Submitted Successfully</h3>';
        echo '<p><strong>Last Name:</strong> ' . htmlspecialchars($_POST['lastname']) . '</p>';
        echo '<p><strong>First Name:</strong> ' . htmlspecialchars($_POST['firstname']) . '</p>';
        echo '<p><strong>Email:</strong> ' . htmlspecialchars($_POST['email']) . '</p>';
        echo '<p><strong>Message:</strong><br>' . nl2br(htmlspecialchars($_POST['message'])) . '</p>';
        echo '</div>';
    }
}
?>
