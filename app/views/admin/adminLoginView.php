<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="./app/views/admin/css/adminLoginView.css">
    </head>
    <body>
        <div id = "pageWrapper">
            <img src = "./public/assets/images/buss.jpeg" id = "forImage">
            <form action="?page=login" method = "POST">
                <div id = "parentContainer">
                    <div id = "trainIcon"> 🚆 </div>
                    <h1 id = "headingContainer"> BusCare Admin Portal </h1>
                    <!-- Display error -->
                    <?php if (!empty($error)) : ?>
                        <div id = "invalidUserError">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <div id = "infoContainer">
                        <div class = "inputContainer">
                            <label class = "labels"> Username </label>
                            <input type = "text" name = "username" placeholder = "Enter Username">
                        </div>
                        <div class = "inputContainer">
                            <label class = "labels"> Password </label>
                            <input type = "password" name = "pass" placeholder = "Enter Password" >
                        </div>

                        <input type = "submit" value = "Login" id = "loginButton">
                        <div id = "footerText">
                            © Bus Management System
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </body>
</html>