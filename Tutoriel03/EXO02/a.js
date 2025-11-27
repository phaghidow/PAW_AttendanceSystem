/* ==========================================================
   1. LOGIQUE PRÉSENCE + PARTICIPATION
========================================================== */
function updateAttendance() {
  const rows = document.querySelectorAll("#attendanceTable tr.student-row");

  rows.forEach((row) => {
    const pBoxes = row.querySelectorAll("input.P");
    const paBoxes = row.querySelectorAll("input.Pa");

    let absences = 0, participations = 0;

    pBoxes.forEach((box, i) => {
      if (!box.checked) {
        absences++;
        paBoxes[i].checked = false;
        paBoxes[i].disabled = true;
      } else {
        paBoxes[i].disabled = false;
      }
    });

    paBoxes.forEach(box => { if (box.checked) participations++; });

    row.querySelector(".absences").textContent = absences + " Abs";
    row.querySelector(".participation").textContent = participations + " Par";

    // Couleurs messages
    if (absences < 2) {
      row.querySelector(".message").textContent = "Excellent 🎯";
      row.style.backgroundColor = "#c8f7c5";
    } else if (absences < 4) {
      row.querySelector(".message").textContent = "Présence à améliorer ⚠️";
      row.style.backgroundColor = "#fff7c2";
    } else {
      row.querySelector(".message").textContent = "Trop d'absences ❌";
      row.style.backgroundColor = "#f9b0b0";
    }
  });
}

/* ==========================================================
   2. CHECKBOX EVENTS
========================================================== */
function attachCheckboxEvents() {
  document.querySelectorAll('input[type="checkbox"]').forEach(box => {
    box.addEventListener("change", () => {
      updateAttendance();
      activateRowEvents();
    });
  });
}

/* ==========================================================
   3. TOAST
========================================================== */
function showToast(msg) {
  const toast = document.getElementById("toast");
  toast.textContent = msg;
  toast.classList.add("show");
  setTimeout(() => toast.classList.remove("show"), 3000);
}

/* ==========================================================
   4. AJOUT ÉTUDIANT AU TABLEAU
========================================================== */
document.getElementById("studentForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const id = document.getElementById("studentId").value.trim();
  const last = document.getElementById("lastName").value.trim();
  const first = document.getElementById("firstName").value.trim();
  const email = document.getElementById("email").value.trim();

  const idError = document.getElementById("idError");
  const lastError = document.getElementById("lastError");
  const firstError = document.getElementById("firstError");
  const emailError = document.getElementById("emailError");

  idError.textContent = "";
  lastError.textContent = "";
  firstError.textContent = "";
  emailError.textContent = "";

  let valid = true;

  // Validation ID
  if (!/^[0-9]+$/.test(id)) {
    idError.textContent = "L'ID doit contenir uniquement des chiffres.";
    valid = false;
  }

  // Vérifier doublon ID
  const idsExistants = Array.from(document.querySelectorAll("#attendanceTable tr.student-row td:first-child"))
    .map(td => td.textContent);
  if (idsExistants.includes(id)) {
    idError.textContent = "Cet ID existe déjà.";
    valid = false;
  }

  // Validation Nom
  if (!/^[A-Za-zÀ-ÖØ-öø-ÿ]+$/.test(last)) {
    lastError.textContent = "Le nom doit contenir uniquement des lettres.";
    valid = false;
  }

  // Validation Prénom
  if (!/^[A-Za-zÀ-ÖØ-öø-ÿ]+$/.test(first)) {
    firstError.textContent = "Le prénom doit contenir uniquement des lettres.";
    valid = false;
  }

  // Validation email
  if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}$/.test(email)) {
    emailError.textContent = "Format d'email invalide.";
    valid = false;
  }

  if (!valid) return;

  // Ajouter étudiant au tableau
  const table = document.getElementById("attendanceTable");
  const newRow = document.createElement("tr");
  newRow.classList.add("student-row");

  let cells = `<td>${id}</td><td>${last}</td><td>${first}</td>`;
  for (let i = 0; i < 6; i++) {
    cells += `
      <td><input type="checkbox" class="P"></td>
      <td><input type="checkbox" class="Pa"></td>
    `;
  }
  cells += `
    <td class="absences">0 Abs</td>
    <td class="participation">0 Par</td>
    <td class="message">Nouvel étudiant ajouté</td>
  `;

  newRow.innerHTML = cells;
  table.appendChild(newRow);

  attachCheckboxEvents();
  updateAttendance();
  activateRowEvents();

  showToast("✅ Étudiant ajouté avec succès !");
  this.reset();
});

/* ==========================================================
   5. BOUTON RAPPORT
========================================================== */
document.getElementById("showReportBtn").addEventListener("click", () => {
  const rows = document.querySelectorAll("#attendanceTable tr.student-row");

  let total = 0, present = 0, participant = 0;

  rows.forEach((row) => {
    total++;

    const pBoxes = row.querySelectorAll("input.P");
    const paBoxes = row.querySelectorAll("input.Pa");

    if ([...pBoxes].some(b => b.checked)) present++;
    if ([...paBoxes].some(b => b.checked)) participant++;
  });

  totalStudents.textContent = total;
  presentCount.textContent = present;
  participantCount.textContent = participant;

  drawChart(total, present, participant);
  reportSection.classList.remove("hidden");
});

/* ==========================================================
   6. CHART
========================================================== */
function drawChart(total, present, participant) {
  const canvas = reportChart;
  const ctx = canvas.getContext("2d");

  ctx.clearRect(0, 0, canvas.width, canvas.height);

  const labels = ["Total", "Présents", "Participants"];
  const values = [total, present, participant];

  const barWidth = 90;
  const gap = 50;
  const xStart = 50;
  const maxValue = Math.max(...values) || 1;
  const scale = 180 / maxValue;

  labels.forEach((label, i) => {
    const h = values[i] * scale;
    const x = xStart + i * (barWidth + gap);
    const y = canvas.height - h - 30;

    ctx.fillStyle = "#0078d7";
    ctx.fillRect(x, y, barWidth, h);

    ctx.fillStyle = "#333";
    ctx.font = "16px Segoe UI";
    ctx.fillText(values[i], x + 30, y - 10);
    ctx.fillText(label, x + 5, canvas.height - 5);
  });
}

/* ==========================================================
   7. EXERCICE 5 : HOVER + CLICK ROW
========================================================== */
function activateRowEvents() {
  $(".student-row").off();

  $(".student-row")
    .hover(
      function() { $(this).addClass("highlight"); },
      function() { $(this).removeClass("highlight"); }
    )
    .click(function () {
      const name = $(this).find("td:nth-child(2)").text() + " " +
                   $(this).find("td:nth-child(3)").text();
      const abs = $(this).find(".absences").text();
      alert("Étudiant : " + name + "\nAbsences : " + abs);
    });
}

/* ==========================================================
   8. EXERCICE 6 : HIGHLIGHT EXCELLENT STUDENTS
========================================================== */
$("#highlightBtn").click(function() {
  $(".student-row").removeClass("excellent");

  $("#attendanceTable tr.student-row").each(function() {
    const absText = $(this).find(".absences").text();
    const absCount = parseInt(absText);

    if (absCount < 3) {
      $(this).addClass("excellent");
    }
  });
});

$("#resetBtn").click(function() {
  $(".student-row").removeClass("excellent");
  updateAttendance();
});

/* ==========================================================
   INIT
========================================================== */
window.onload = () => {
  attachCheckboxEvents();
  updateAttendance();
  activateRowEvents();
};
