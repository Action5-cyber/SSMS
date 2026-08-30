// ===============================
// EXAMS MODULE
// ===============================

console.log("Exams Module Loaded");

document.addEventListener("DOMContentLoaded", function () {
    loadExamClasses();
    displayExams();
});

function loadExamClasses() {
    const examClassSelect = document.getElementById("examFormLevel");
    if (!examClassSelect) return;

    let classes = JSON.parse(localStorage.getItem("classes")) || [];
    examClassSelect.innerHTML = '<option value="">Select Class</option>';

    classes.forEach(schoolClass => {
        let option = document.createElement("option");
        let fullClassName = (schoolClass.className + " " + schoolClass.stream).trim();
        option.value = fullClassName;
        option.textContent = fullClassName;
        examClassSelect.appendChild(option);
    });
}

const examForm = document.getElementById("examForm");

if (examForm) {
    examForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const examName = document.getElementById("examName").value;
        const examClassEl = document.getElementById("examFormLevel");
        const examClass = examClassEl ? examClassEl.value : "";
        const examDate = document.getElementById("examDate").value;

        const exam = {
            examName,
            examClass,
            examDate
        };

        let exams = JSON.parse(localStorage.getItem("exams")) || [];
        exams.push(exam);

        localStorage.setItem("exams", JSON.stringify(exams));
        examForm.reset();
        location.reload();
    });
}

function displayExams() {
    const examsTable = document.querySelector("#examsTable tbody");
    if (!examsTable) return;

    let exams = JSON.parse(localStorage.getItem("exams")) || [];
    examsTable.innerHTML = "";

    exams.forEach((exam, index) => {
        let row = `
        <tr>
            <td>${exam.examName}</td>
            <td>${exam.examClass || "-"}</td>
            <td>${exam.examDate}</td>
            <td>
                <button onclick="editExam(${index})">Edit</button>
                <button onclick="deleteExam(${index})">Delete</button>
            </td>
        </tr>
        `;
        examsTable.insertAdjacentHTML("beforeend", row);
    });
}