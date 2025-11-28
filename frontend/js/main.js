/* ==========================================================
   main.js — Version Pro & Modulaire pour PAW Attendance System
   Auteur: Moncef Bensaid (2025)
========================================================== */

/* ========================
      0. CONSTANTES & API
======================== */
const API = {
    login: "../../backend/login.php",
    getCourses: "../../backend/get_courses.php",
    getJustifications: "../../backend/get_justifications.php",
    updateJustification: "../../backend/update_justification.php",
    getStudents: "../../backend/get_students.php",
    updateAttendance: "../../backend/take_attendance.php"
};

const TOAST_DURATION = 3000; // ms
const toastQueue = [];

/* ========================
      1. TOAST SYSTEM
======================== */
window.showToast = function(message, success = true) {
    const toast = document.getElementById("toast");
    if(!toast) return;

    toastQueue.push({message, success});

    if(!toast.classList.contains("show")) {
        displayNextToast();
    }
};

function displayNextToast() {
    if(toastQueue.length === 0) return;
    const toast = document.getElementById("toast");
    const {message, success} = toastQueue.shift();

    toast.textContent = message;
    toast.style.backgroundColor = success ? "#4BB543" : "#e74c3c";
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
        setTimeout(displayNextToast, 300);
    }, TOAST_DURATION);
}

/* ========================
      2. AJAX HELPERS
======================== */
window.ajaxGet = function(url, params = {}, onSuccess, onError){
    $.ajax({ url, method: "GET", data: params, dataType: "json" })
        .done(onSuccess)
        .fail(xhr => {
            console.error("GET ERROR:", xhr.responseText);
            if(onError) onError?.(xhr);
            else showToast("Erreur réseau (GET)", false);
        });
};

window.ajaxPost = function(url, data = {}, onSuccess, onError){
    const isFormData = data instanceof FormData;
    $.ajax({
        url,
        method: "POST",
        data,
        processData: !isFormData,
        contentType: isFormData ? false : "application/x-www-form-urlencoded; charset=UTF-8"
    })
    .done(onSuccess)
    .fail(xhr => {
        console.error("POST ERROR:", xhr.responseText);
        if(onError) onError?.(xhr);
        else showToast("Erreur réseau (POST)", false);
    });
};

/* ========================
      3. TABLE ROWS ANIMATIONS
======================== */
window.activateRowEvents = function(selector = ".student-row") {
    $(selector).off();

    $(selector)
        .hover(
            function(){ $(this).addClass("highlight"); },
            function(){ $(this).removeClass("highlight"); }
        )
        .click(function() {
            const name = $(this).find("td.name").text() || "—";
            const status = $(this).find("td.status").text() || "—";
            alert(`Étudiant : ${name}\nStatut : ${status}`);
        });
};

/* ========================
      4. URL PARAM PARSER
======================== */
window.getQueryParam = function(key) {
    return new URLSearchParams(window.location.search).get(key);
};

/* ========================
      5. NAVIGATION HELPERS
======================== */
window.Navigation = {
    setBreadcrumb: function(currentPage) {
        const homeSpan = document.getElementById('breadcrumb-home');
        const currentSpan = document.getElementById('breadcrumb-current');
        if (homeSpan && currentSpan) {
            homeSpan.innerHTML = '<a href="' + this.getHomeUrl() + '">Home</a>';
            currentSpan.textContent = ' > ' + currentPage;
        }
    },

    getHomeUrl: function() {
        const role = this.getUserRole();
        return role + '/home.html';
    },

    getUserRole: function() {
        // Try to get from session or URL
        const path = window.location.pathname;
        if (path.includes('/admin/')) return 'admin';
        if (path.includes('/professor/')) return 'professor';
        if (path.includes('/student/')) return 'student';
        return 'student'; // default
    },

    goBack: function() {
        if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = this.getHomeUrl();
        }
    },

    loadPage: function(url, container = '#content') {
        $(container).load(url, function() {
            // Update breadcrumb after loading
            const pageName = url.split('/').pop().split('.')[0];
            Navigation.setBreadcrumb(pageName.charAt(0).toUpperCase() + pageName.slice(1));
        });
    }
};

/* ========================
      5. PAGE LOADERS
======================== */
const PageLoader = {

    /* === Student Pages === */
    loadStudentCourses() {
        const container = $("#coursesList");
        if(container.length === 0) return;

        container.html("<p>Chargement des cours…</p>");

        ajaxGet(API.getCourses, {}, data => {
            if(!data?.length) { container.html("<p>Aucun cours trouvé.</p>"); return; }

            let html = '<div class="courses-grid">';
            data.forEach(c => {
                html += `
                    <div class="card course-card">
                        <h3>${c.course_name || c.course_id}</h3>
                        <p>Groupe : ${c.group || c.group_name || "—"}</p>
                        <div class="button-group">
                            <a class="btn" href="attendance.html?course=${encodeURIComponent(c.course_id)}">
                                Voir la présence
                            </a>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            container.html(html);
        });
    },

    loadTeacherJustifications() {
        const container = $("#justifyList");
        if(container.length === 0) return;

        container.html("<p>Chargement des justifications…</p>");

        ajaxGet(API.getJustifications, {}, data => {
            if(!data?.length) { container.html("<p>Aucune justification.</p>"); return; }

            let html = '<table><thead><tr><th>ID Étudiant</th><th>Cours</th><th>Date</th><th>Motif</th><th>Fichier</th><th>Statut</th><th>Actions</th></tr></thead><tbody>';
            data.forEach(j => {
                html += `
                    <tr>
                        <td>${j.student_id}</td>
                        <td>${j.course_id}</td>
                        <td>${j.date}</td>
                        <td>${j.reason}</td>
                        <td><a href="../../data/justifs/${j.file}" target="_blank">Voir</a></td>
                        <td class="${j.status}">${j.status}</td>
                        <td>
                            <button class="btn-action btn-accept" data-id="${j.id}">Accepter</button>
                            <button class="btn-action btn-reject" data-id="${j.id}">Refuser</button>
                        </td>
                    </tr>
                `;
            });
            html += '</tbody></table>';
            container.html(html);

            // Attacher events
            $(document).off("click", ".btn-accept, .btn-reject");
            $(document).on("click", ".btn-accept", function(){
                ajaxPost(API.updateJustification, {id: $(this).data("id"), action: "accept"}, () => {
                    showToast("Justification acceptée ✅");
                    PageLoader.loadTeacherJustifications();
                });
            });
            $(document).on("click", ".btn-reject", function(){
                ajaxPost(API.updateJustification, {id: $(this).data("id"), action: "reject"}, () => {
                    showToast("Justification refusée ❌", false);
                    PageLoader.loadTeacherJustifications();
                });
            });
        });
    },

    /* === Admin Pages === */
    loadAdminStudents() {
        const container = $("#studentList");
        if(container.length === 0) return;

        container.html("<p>Chargement des étudiants…</p>");
        ajaxGet(API.getStudents, {}, data => {
            if(!data?.length) { container.html("<p>Aucun étudiant.</p>"); return; }

            let html = "<table><thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Role</th></tr></thead><tbody>";
            data.forEach(u => {
                html += `<tr><td>${u.id}</td><td>${u.name}</td><td>${u.email}</td><td>${u.role}</td></tr>`;
            });
            html += "</tbody></table>";
            container.html(html);

            activateRowEvents("#studentList tbody tr");
        });
    }
};

/* ========================
      6. LOGIN HANDLER
======================== */
$("#loginForm").submit(function(e){
    e.preventDefault();

    const email = $("#email").val().trim();
    const password = $("#password").val().trim();

    if(!email || !password) { showToast("Veuillez remplir tous les champs.", false); return; }

    ajaxPost(API.login, {email, password}, res => {
        if(!res?.success){ showToast(res?.msg || "Échec login", false); return; }

        switch(res.role){
            case "admin": window.location = "./admin/home.html"; break;
            case "professor": window.location = "./professor/home.html"; break;
            case "student": window.location = "./student/home.html"; break;
            default: showToast("Rôle inconnu", false);
        }
    });
});

/* ========================
      7. AUTO INITIALISATION
======================== */
$(document).ready(function(){
    console.log("main.js chargé ✔");

    // Activation globale des lignes
    activateRowEvents();

    // Charger automatiquement modules selon page
    PageLoader.loadStudentCourses();
    PageLoader.loadTeacherJustifications();
    PageLoader.loadAdminStudents();
});
