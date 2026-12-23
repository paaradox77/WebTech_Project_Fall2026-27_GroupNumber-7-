<?php
include "../../Controller/ModeratorLoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>SkillBridge BD </title>
        <link rel="stylesheet" href="../Design/Moderator.css">
    </head>

    <body>

        <div class="layout" id="LoginPage">

            <div class="picture">
                <img src="onelink.jpg" id="LoginImage" alt="">
            </div>

            <div class="panel">
                <h1>SkillBridge BD </h1>
                <p id="LoginMessage"> <?php echo $LoginMessage ?> </p>

                <form method="post" action="">
                    <table>
                        <tr>
                            <td> <label for="LoginId"> Moderator ID: </label> </td>
                        </tr>
                        <tr>
                            <td> <input type="text" id="LoginId" name="LoginId" for="LoginId" placeholder="Example: MOD-1234" value="<?php echo $LoginId ?>">
                            <p id="LoginIdError"> <?php echo $LoginIdError ?> </p> </td>
                        </tr>
                        <tr>
                            <td> <label for="LoginPassword"> Password: </label> </td>
                        </tr>
                        <tr>
                            <td> <input type="password" id="LoginPassword" name="LoginPassword" for="LoginPassword">
                            <p id="LoginPasswordError"> <?php echo $LoginPasswordError ?> </p> </td>
                        </tr>
                        <tr>
                            <td> <input type="checkbox" id="Remember" name="Remember" <?php if($Remember) echo "checked" ?>> <label for="Remember"> Remember Moderator-ID </label> </td>
                        </tr>
                    </table>

                    <div id="LoginButtons">
                        <input type="submit" id="LoginSubmit" for="LoginSubmit" value="Log In">
                        <a href="ModeratorRegistration.php" id="LoginToRegister">Register</a>
                    </div>
                </form>
            </div>

        </div>

    </body>
</html>
