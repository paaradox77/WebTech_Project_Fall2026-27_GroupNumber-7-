function checkEmailAvailability() {
    var emailInput = document.getElementById("email");
    var responseEl = document.getElementById("emailAjaxMsg");
    if (!emailInput || !responseEl) {
        return;
    }

    var email = emailInput.value.trim();
    if (email === "") {
        responseEl.textContent = "";
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200) {
                try {
                    var data = JSON.parse(this.responseText);
                    responseEl.textContent = data.message || "";
                    responseEl.className = data.available ? "ajax-msg ok" : "ajax-msg err";
                } catch (e) {
                    responseEl.textContent = "Invalid server response.";
                    responseEl.className = "ajax-msg err";
                }
            } else {
                responseEl.textContent = "Error checking email.";
                responseEl.className = "ajax-msg err";
            }
        }
    };

    xhttp.open("POST", "../../Controller/FreelancerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}
