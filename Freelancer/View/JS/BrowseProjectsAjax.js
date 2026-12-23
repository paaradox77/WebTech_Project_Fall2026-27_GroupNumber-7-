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

    var params = new URLSearchParams(new FormData(form));
    params.set("ajax", "1");

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            try {
                var data = JSON.parse(this.responseText);
                if (minErrEl) minErrEl.textContent = data.minErr || "";
                if (maxErrEl) maxErrEl.textContent = data.maxErr || "";

                if (!data.projects || data.projects.length === 0) {
                    resultsEl.innerHTML = '<p class="empty-state">No projects found matching your criteria.</p>';
                    return;
                }

                var html = '<table class="projects-table">' +
                    "<tr><th>Title</th><th>Category</th><th>Budget (BDT)</th><th>Deadline</th><th>Action</th></tr>";

                data.projects.forEach(function (p) {
                    html += "<tr>" +
                        "<td>" + escapeHtml(p.title) + "</td>" +
                        "<td>" + escapeHtml(p.category) + "</td>" +
                        "<td>" + escapeHtml(p.min_budget + " - " + p.max_budget) + "</td>" +
                        "<td>" + escapeHtml(p.deadline) + "</td>" +
                        '<td><a class="apply-link" href="SubmitProposal.php?projectId=' + encodeURIComponent(p.id) + '">Apply</a></td>' +
                        "</tr>";
                });
                html += "</table>";
                resultsEl.innerHTML = html;
            } catch (e) {
                resultsEl.innerHTML = "<p>Failed to load projects.</p>";
            }
        }
    };

    xhttp.open("GET", "../../Controller/BrowseProjectsController.php?" + params.toString(), true);
    xhttp.send();
}

function escapeHtml(text) {
    var div = document.createElement("div");
    div.textContent = String(text ?? "");
    return div.innerHTML;
}
