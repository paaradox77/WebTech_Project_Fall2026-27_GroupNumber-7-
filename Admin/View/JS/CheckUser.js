console.log("CheckUser.js Connected");

function CheckUser()
{
    let username = document.getElementById("adminId").value.trim();
    let response = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();

    if (username === "")
    {
        response.innerHTML = "";
        return;
    }

    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Error " + this.responseText;
        }
    };

    xhttp.open("POST", "../../Controller/AdminRegistrationController.php", false);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}
