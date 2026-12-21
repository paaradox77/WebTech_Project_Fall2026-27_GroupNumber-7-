<?php
include "../../Controller/ModeratorRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>SkillBridge BD </title>
        <link rel="stylesheet" href="../Design/Moderator.css">
        <script src="../JS/CheckUser.js"></script>
    </head>

    <body>

        <div class="layout" id="RegisterPage">

            <div class="picture"> 
                <img src="onelink02.jpg" id="RegisterImage" alt="">
            </div>

            <div class="panel">
                <h1> SkillBridge BD </h1>

                <form method="post" action="">
                    <table>
                        <tr>
                            <td> <label for="RegName"> Full Name: </label> </td>
                            <td> <input type="text" id="RegName" name="RegName" for="RegName" placeholder="Enter Your Name" value="<?php echo $RegName ?>">
                            <p id="RegNameError"> <?php echo $RegNameError ?> </p> </td>
                        </tr>
                        <tr>
                            <td> <label for="RegEmail"> Official Email: </label> </td>
                            <td> <input type="email" id="RegEmail" name="RegEmail" for="RegEmail" placeholder="name@sbd.com" value="<?php echo $RegEmail ?>">
                            <p id="RegEmailError"> <?php echo $RegEmailError ?> </p> </td>
                        </tr>
                        <tr>
                            <td> <label for="RegId"> Moderator ID: </label> </td>
                            <td> <input type="text" id="RegId" name="RegId" for="RegId" onkeyup="CheckUser()" placeholder="Example: MOD-1234" value="<?php echo $RegId ?>">
                            <p id="RegIdError"> <?php echo $RegIdError ?> </p>
                            <p id="RegIdResponse"></p> </td>
                        </tr>
                        <tr>
                            <td> <label for="RegPassword"> Password: </label> </td>
                            <td> <input type="password" id="RegPassword" name="RegPassword" for="RegPassword" placeholder="6 or more characters">
                            <p id="RegPasswordError"> <?php echo $RegPasswordError ?> </p> </td>
                        </tr>
                        <tr>
                            <td> <label for="RegConfirm"> Confirm Password: </label> </td>
                            <td> <input type="password" id="RegConfirm" name="RegConfirm" for="RegConfirm" placeholder="Enter the Password again">
                            <p id="RegConfirmError"> <?php echo $RegConfirmError ?> </p> </td>
                        </tr>
                    </table>

                    <div id="RegisterButtons">
                        <input type="submit" id="RegisterSubmit" for="RegisterSubmit" value="Register">
                        <a href="ModeratorLogin.php" id="RegisterToLogin">Back to Login</a>
                    </div>
                </form>
            </div>

        </div>

    </body>
</html>
