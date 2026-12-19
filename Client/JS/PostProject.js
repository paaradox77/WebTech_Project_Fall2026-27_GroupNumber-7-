"use strict";

var postProjectForm = document.getElementById("postProjectForm");
var projectTitle = document.getElementById("projectTitle");
var category = document.getElementById("category");
var description = document.getElementById("description");
var budget = document.getElementById("budget");
var deadline = document.getElementById("deadline");
var skillsGroup = document.getElementById("skillsGroup");
var publishButton = document.getElementById("publishButton");
var projectsList = document.getElementById("myProjectsList");

function getSignedInClient() {
    var session = readStorage("sb_client_session", null);
    if (!session) {
        try { session = JSON.parse(sessionStorage.getItem("sb_client_session") || "null"); }
        catch (error) { session = null; }
    }
    var clients = readStorage("sb_clients", []);
    if (!session || !Array.isArray(clients)) return null;
    return clients.find(function (client) { return client.id === session.clientId; }) || null;
}

function selectedSkills() {
    return Array.from(skillsGroup.querySelectorAll('input[name="skills"]:checked')).map(function (item) {
        return item.value;
    });
}

function displayMyProjects() {
    var client = getSignedInClient();
    projectsList.textContent = "";
    var projects = readStorage("sb_projects", []);
    if (!client || !Array.isArray(projects)) return;

    projects.filter(function (project) { return project.clientId === client.id; }).reverse().forEach(function (project) {
        var card = document.createElement("article");
        card.className = "client-project-card";
        var heading = document.createElement("h4");
        heading.textContent = project.title;
        var meta = document.createElement("p");
        var amount = project.budget != null ? project.budget : project.minBudget;
        if (project.maxBudget != null && project.budget == null) amount += "–" + project.maxBudget;
        meta.textContent = project.category + " · BDT " + Number(amount).toLocaleString("en-BD") +
            " · Deadline: " + project.deadline;
        card.appendChild(heading);
        card.appendChild(meta);
        projectsList.appendChild(card);
    });
}

function refreshSession() {
    var client = getSignedInClient();
    publishButton.disabled = !client;
    displayMyProjects();
}

postProjectForm.addEventListener("submit", function (event) {
    event.preventDefault();
    var client = getSignedInClient();
    var skills = selectedSkills();
    if (!client || !postProjectForm.checkValidity() || skills.length === 0) return;

    var projects = readStorage("sb_projects", []);
    if (!Array.isArray(projects)) projects = [];
    projects.push({
        id: "PRJ-" + Date.now(),
        clientId: client.id,
        clientName: client.companyName || client.name,
        title: projectTitle.value.trim(),
        category: category.value,
        description: description.value.trim(),
        skills: skills,
        budget: Number(budget.value),
        deadline: deadline.value,
        status: "Open",
        createdAt: new Date().toISOString()
    });
    if (!writeStorage("sb_projects", projects)) return;

    postProjectForm.reset();
    displayMyProjects();
});

deadline.min = getToday();
refreshSession();
