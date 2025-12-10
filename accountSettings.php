
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="https://www.lucusdm.com/lucus/images/tiles/pointerLogo.ico">
    <title>TilePainter</title>
</head>
    <body>
        <?php include "../tilesDev/pageElements/navbar.php"; ?>

        <div id="loadingOverlay">
            <img src="../images/tiles/tileUI/loading.gif" style="height: 64px;">
        </div>

        <section class="form credentials">
            <h2>Edit Account</h2>

            <input type="submit" name="loginSubmit" id="loginSubmit" value="Log In" onclick="login()"><br>

            <a href="register.php">Create an Account</a>
        </section>
        
        <footer>
            
        </footer>
    </body>
    <script>
        if(userId){
            document.getElementById("usernameDisplay").innerText = userName;
        }

        document.getElementById("loadingOverlay").style.display = "none";
    </script>
    <script src="accountHandlers/handleAccounts.js"></script>
</html>a