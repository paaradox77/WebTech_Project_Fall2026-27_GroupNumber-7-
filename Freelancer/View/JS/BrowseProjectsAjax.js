function filterProjectsAjax(event) {
    if (event) {
        event.preventDefault();
    }

    var form = document.getElementById("filterForm");
    var resultsEl = document.getElementById("projectsResults");
    var minErrEl = document.getElementById("minErr");
    var maxErrEl = document.getElementById("maxErr");
    if (!form || !resultsEl) {
        return;
    }

    if (minErrEl) minErrEl.textContent = "";
    if (maxErrEl) maxErrEl.textContent = "";

    var params = new URLSearchParams(new FormData(form));
    params.set("ajax", "1");

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200 || this.status === 401) {
                resultsEl.innerHTML = this.responseText;
            } else {
                resultsEl.innerHTML = '<p class="error-msg">Failed to load projects.</p>';
            }
        }
    };

    xhttp.open("GET", "../../Controller/BrowseProjectsController.php?" + params.toString(), true);
    xhttp.send();
}
