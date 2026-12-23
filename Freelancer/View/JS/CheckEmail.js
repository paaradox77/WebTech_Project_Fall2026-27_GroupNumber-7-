function checkEmailAvailability() {
    var emailInput = document.getElementById("email");
    var responseEl = document.getElementById("emailAjaxMsg");
    if (!emailInput || !responseEl) {
        return;
    }

    var email = emailInput.value.trim();
    if (email === "") {
        responseEl.innerHTML = "";
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200) {
                responseEl.innerHTML = this.responseText;
            } else {
                responseEl.innerHTML = '<span class="ajax-msg err">Error checking email.</span>';
            }
        }
    };

    xhttp.open("POST", "../../Controller/FreelancerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}

function checkFreelancerIdAvailability() {
    var idInput = document.getElementById("freelancerId");
    var responseEl = document.getElementById("freelancerIdAjaxMsg");
    if (!idInput || !responseEl) {
        return;
    }

    var freelancerId = idInput.value.trim();
    if (freelancerId === "") {
        responseEl.innerHTML = "";
        return;
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200) {
                responseEl.innerHTML = this.responseText;
            } else {
                responseEl.innerHTML = '<span class="ajax-msg err">Error checking Freelancer ID.</span>';
            }
        }
    };

    xhttp.open("POST", "../../Controller/FreelancerRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkFreelancerId=1&freelancerId=" + encodeURIComponent(freelancerId));
}
