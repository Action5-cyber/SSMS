// ===============================
// MARKS MODULE
// ===============================

console.log("Marks Module Loaded");

document.addEventListener("DOMContentLoaded", function () {
    loadExamDropdown();
    loadSubjectDropdown();
});

loadExamDropdown();
loadSubjectDropdown();

// Load Exam Dropdown
function loadExamDropdown() {
    const marksExam = document.getElementById("marksExam");
    if (!marksExam) return;

    let exams = JSON.parse(localStorage.getItem("exams")) || [];
    marksExam.innerHTML = '<option value="">Select Exam</option>';

   exams.forEach(exam => {
        let option = document.createElement("option");
        let name = exam.examName || exam.name || exam;
        
        option.value = name;
        option.textContent = name;
        marksExam.appendChild(option);
    }); 
}

// Load Subject Dropdown
function loadSubjectDropdown() {
    const marksSubject = document.getElementById("marksSubject");
    if (!marksSubject) return;

    let subjects = JSON.parse(localStorage.getItem("subjects")) || [];
    marksSubject.innerHTML = '<option value="">Select Subject</option>';

    let subjectNames = subjects
        .map(s => {
            if (typeof s === "object" && s !== null) {
                return (s.subjectName || s.name || s.subject || "").trim();
            }
            return String(s).trim();
        })
        .filter(Boolean);

    let uniqueSubjectNames = [...new Set(subjectNames)];

    uniqueSubjectNames.forEach(name => {
        let option = document.createElement("option");
        option.value = name;
        option.textContent = name;
        marksSubject.appendChild(option);
    });
}

// Load Students
const loadStudentsBtn = document.getElementById("loadStudents");

if (loadStudentsBtn) {
    loadStudentsBtn.addEventListener("click", function () {
        const formVal = document.getElementById("marksForm") ? document.getElementById("marksForm").value : "";
        const streamVal = document.getElementById("marksStream") ? document.getElementById("marksStream").value : "";
        const selectedClass = (formVal + " " + streamVal).trim();

        let students = JSON.parse(localStorage.getItem("students")) || [];
        const tableBody = document.querySelector("#marksTable tbody");

        if (!tableBody) return;
        tableBody.innerHTML = "";

        students
            .filter(student => student.className === selectedClass)
            .forEach(student => {
                const currentExam = document.getElementById("marksExam") ? document.getElementById("marksExam").value : "";
                const currentSubject = document.getElementById("marksSubject") ? document.getElementById("marksSubject").value : "";
                const savedMarks = JSON.parse(localStorage.getItem("marks")) || [];

                const existingRecord = savedMarks.find(m =>
                    m.exam === currentExam &&
                    m.className === selectedClass &&
                    m.subject === currentSubject &&
                    String(m.admissionNo) === String(student.admissionNo)
                );

                const existingScore = existingRecord ? existingRecord.score : "";

                tableBody.insertAdjacentHTML("beforeend", `
                    <tr>
                        <td>${student.admissionNo}</td>
                        <td>${student.fullName}</td>
                        <td>
                            <input
                                type="number"
                                min="0"
                                max="100"
                                class="marksInput"
                                oninput="calculateGrade(this)"
                                value="${existingScore}"
                            >
                        </td>
                        <td class="gradeCell"></td>
                    </tr>
                `);
            });
    });
}

// Save Marks
const saveMarksBtn = document.getElementById("saveMarks");

if (saveMarksBtn) {
    saveMarksBtn.addEventListener("click", function () {
        const exam = document.getElementById("marksExam") ? document.getElementById("marksExam").value : "";
        const formVal = document.getElementById("marksForm") ? document.getElementById("marksForm").value : "";
        const streamVal = document.getElementById("marksStream") ? document.getElementById("marksStream").value : "";
        const className = (formVal + " " + streamVal).trim();
        const subject = document.getElementById("marksSubject") ? document.getElementById("marksSubject").value : "";

        if (!exam || !subject) {
            alert("Please select both an Exam and a Subject before saving.");
            return;
        }

        let marks = JSON.parse(localStorage.getItem("marks")) || [];

        document.querySelectorAll("#marksTable tbody tr").forEach(row => {
            const admissionNo = row.cells[0].textContent;
            const fullName = row.cells[1].textContent;
            const inputEl = row.cells[2].querySelector("input");
            const score = inputEl ? inputEl.value : "";

            if (score === "") {
                marks = marks.filter(m =>
                    !(
                        m.exam === exam &&
                        m.className === className &&
                        m.subject === subject &&
                        String(m.admissionNo) === String(admissionNo)
                    )
                );
                return;
            }

            const existingIndex = marks.findIndex(m =>
                m.exam === exam &&
                m.className === className &&
                m.subject === subject &&
                String(m.admissionNo) === String(admissionNo)
            );

            if (existingIndex !== -1) {
                marks[existingIndex].score = score;
            } else {
                marks.push({
                    exam,
                    className,
                    subject,
                    admissionNo,
                    fullName,
                    score
                });
            }
        });

        localStorage.setItem("marks", JSON.stringify(marks));
        alert("Marks saved successfully!");
    });
}

// Calculate Grade
function calculateGrade(input) {
    let marks = Number(input.value);
    let grade = "";

    if (input.value === "") {
        grade = "";
    } else if (marks >= 80 && marks <= 100) {
        grade = "A";
    } else if (marks >= 70) {
        grade = "B";
    } else if (marks >= 60) {
        grade = "C";
    } else if (marks >= 50) {
        grade = "D";
    } else if (marks >= 0) {
        grade = "E";
    }

    const gradeCell = input.parentElement.nextElementSibling;
    if (gradeCell) {
        gradeCell.textContent = grade;
    }
}