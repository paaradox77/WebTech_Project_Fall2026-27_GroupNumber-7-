function CheckUser()
{
    let username = document.getElementById("RegId").value;
    let reponse = document.getElementById("RegIdResponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200)
        {
            reponse.innerHTML = this.responseText;
        }
        else if (this.readyState ==4)
        {
            reponse.innerHTML = "Error" +this.responseText;
        }
            
    }
    xhttp.open("POST", "ModeratorRegistration.php", false);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username="+encodeURIComponent(username));
}
