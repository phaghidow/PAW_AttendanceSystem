function updateAttendance() {
  const rows = document.querySelectorAll("#attendanceTable tr");

  rows.forEach((row, index) => {
    if (index < 2) return;

    const pBoxes = row.querySelectorAll('input.P');
    const paBoxes = row.querySelectorAll('input.Pa');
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

    paBoxes.forEach(box => {
      if (box.checked) participations++;
    });

    const absCell = row.querySelector(".absences");
    const parCell = row.querySelector(".participation");
    const msgCell = row.querySelector(".message");

    absCell.textContent = absences + " Abs";
    parCell.textContent = participations + " Par";

    if (absences < 2) {
      msgCell.textContent = "Excellent 🎯";
      row.style.backgroundColor = "#c8f7c5";
    } else if (absences < 4) {
      msgCell.textContent = "Présence à améliorer ⚠️";
      row.style.backgroundColor = "#fff7c2";
    } else {
      msgCell.textContent = "Trop d'absences ❌";
      row.style.backgroundColor = "#f9b0b0";
    }
  });
}

function attachCheckboxEvents() {
  document.querySelectorAll('input[type="checkbox"]').forEach(box => {
    box.addEventListener("change", updateAttendance);
  });
}

function showToast(message) {
  const toast = document.getElementById("toast");
  toast.textContent = message;
  toast.classList.add("show");
  setTimeout(() => toast.classList.remove("show"), 3000);
}

document.getElementById("studentForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const id = studentId.value.trim();
  const last = lastName.value.trim();
  const first = firstName.value.trim();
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

  if (!/^[0-9]+$/.test(id)) {
    idError.textContent = "L'ID doit contenir uniquement des chiffres.";
    valid = false;
  }

  const idsExistants = Array.from(document.querySelectorAll("#attendanceTable tr td:first-child"))
    .map(td => td.textContent);
  if (idsExistants.includes(id)) {
    idError.textContent = "Cet ID existe déjà.";
    valid = false;
  }

  if (!/^[A-Za-zÀ-ÖØ-öø-ÿ]+$/.test(last)) {
    lastError.textContent = "Le nom doit contenir uniquement des lettres.";
    valid = false;
  }

  if (!/^[A-Za-zÀ-ÖØ-öø-ÿ]+$/.test(first)) {
    firstError.textContent = "Le prénom doit contenir uniquement des lettres.";
    valid = false;
  }

  if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}$/.test(email)) {
    emailError.textContent = "Format d'email invalide.";
    valid = false;
  }

  if (!valid) return;

  const table = document.getElementById("attendanceTable");
  const newRow = document.createElement("tr");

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

  showToast("✅ Étudiant ajouté avec succès !");
  this.reset();
});

window.onload = function() {
  attachCheckboxEvents();
  updateAttendance();
};
