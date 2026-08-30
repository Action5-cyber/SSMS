// ===============================
// INITIALIZATION
// ===============================

document.addEventListener("DOMContentLoaded", function () {
    loadReportExams();
    loadReportClasses();
    initReportSummary();
    initReportGenerator();
    initPrintControls();
});

loadReportExams();
loadReportClasses();

function loadReportExams() {
    const reportExam = document.getElementById("reportExam");
    if (!reportExam) return;

    let exams = JSON.parse(localStorage.getItem("exams")) || [];
    reportExam.innerHTML = '<option value="">Select Exam</option>';

    exams.forEach(exam => {
        let option = document.createElement("option");
        let name = exam.examName || exam.name || exam;
        option.value = name;
        option.textContent = name;
        reportExam.appendChild(option);
    });
}

function loadReportClasses() {
    const reportClass = document.getElementById("reportClass");
    if (!reportClass) return;

    let classes = JSON.parse(localStorage.getItem("classes")) || [];
    reportClass.innerHTML = '<option value="">Select Class</option>';

    classes.forEach(schoolClass => {
        let option = document.createElement("option");
        let className = schoolClass.className || "";
        let stream = schoolClass.stream || "";
        let fullClassName = (className + " " + stream).trim();

        option.value = fullClassName;
        option.textContent = fullClassName;
        reportClass.appendChild(option);
    });
}

function getUniqueStudentMarks(studentMarks) {
    const uniqueMap = {};
    studentMarks.forEach(m => {
        const subjKey = (m.subject || "").trim().toLowerCase();
        if (subjKey) {
            uniqueMap[subjKey] = m;
        }
    });
    return Object.values(uniqueMap);
}

// ===============================
// REPORT SUMMARY
// ===============================

function updateReportSummary() {
    const reportExam = document.getElementById("reportExam");
    const reportClass = document.getElementById("reportClass");
    const reportSummary = document.getElementById("reportSummary");

    if (!reportExam || !reportClass || !reportSummary) return;

    if (reportExam.value === "" || reportClass.value === "") {
        reportSummary.style.display = "none";
        return;
    }

    let students = JSON.parse(localStorage.getItem("students")) || [];
    let classStudents = students.filter(s => (s.className || "").trim() === reportClass.value.trim());

    const totalStudentsEl = document.getElementById("totalStudents");
    if (totalStudentsEl) totalStudentsEl.textContent = classStudents.length;

    let marks = JSON.parse(localStorage.getItem("marks")) || [];
    let subjects = JSON.parse(localStorage.getItem("subjects")) || [];

    const classSubjects = subjects
        .filter(s => s.subjectClass && s.subjectClass.trim() === reportClass.value.trim())
        .map(s => (s.subjectName || s.name || "").trim());

    let complete = 0, incomplete = 0, noMarks = 0;

    classStudents.forEach(student => {
        let rawMarks = marks.filter(m =>
            String(m.admissionNo || "").trim() === String(student.admissionNo || "").trim() &&
            m.exam === reportExam.value &&
            (m.className || "").trim() === reportClass.value.trim() &&
            classSubjects.includes((m.subject || "").trim())
        );

        let finalMarks = getUniqueStudentMarks(rawMarks);

        if (finalMarks.length === 0) noMarks++;
        else if (finalMarks.length < classSubjects.length) incomplete++;
        else complete++;
    });

    const completeEl = document.getElementById("completeStudents");
    const incompleteEl = document.getElementById("incompleteStudents");
    const noMarksEl = document.getElementById("noMarksStudents");

    if (completeEl) completeEl.textContent = complete;
    if (incompleteEl) incompleteEl.textContent = incomplete;
    if (noMarksEl) noMarksEl.textContent = noMarks;

    reportSummary.style.display = "block";
}

function initReportSummary() {
    const reportExam = document.getElementById("reportExam");
    const reportClass = document.getElementById("reportClass");

    if (reportExam) reportExam.addEventListener("change", updateReportSummary);
    if (reportClass) reportClass.addEventListener("change", updateReportSummary);
}

// ===============================
// GENERATE PROFESSIONAL REPORT CARDS
// ===============================

function initReportGenerator() {
    const generateBtn = document.getElementById("generateReports");
    if (!generateBtn) return;

    generateBtn.onclick = function () {
        generateReportCards();
    };
}

function generateReportCards(filterType = "all") {
    const reportExam = document.getElementById("reportExam");
    const reportClass = document.getElementById("reportClass");
    const reportContainer = document.getElementById("generatedReports");
    const printControlsBar = document.getElementById("printControlsBar");

    if (!reportExam || !reportClass || !reportContainer) return;

    reportContainer.innerHTML = "";

    const exam = reportExam.value;
    const className = reportClass.value;

    if (!exam || !className) {
        alert("Please select both an Exam and a Class.");
        return;
    }

    const includeIncompleteEl = document.getElementById("includeIncomplete");
    const includeNoMarksEl = document.getElementById("includeNoMarks");

    const includeIncomplete = includeIncompleteEl ? includeIncompleteEl.checked : true;
    const includeNoMarks = includeNoMarksEl ? includeNoMarksEl.checked : true;

    // Retrieve Data
    const students = JSON.parse(localStorage.getItem("students")) || [];
    const marks = JSON.parse(localStorage.getItem("marks")) || [];
    const subjects = JSON.parse(localStorage.getItem("subjects")) || [];
    const classes = JSON.parse(localStorage.getItem("classes")) || [];
    const schoolProfile = JSON.parse(localStorage.getItem("schoolProfile")) || {};

    // School Details
    const schoolName = schoolProfile.schoolName || "EXCELLENCE SECONDARY SCHOOL";
    const schoolAddress = schoolProfile.address || "P.O. BOX 100 - 40200, KISII";
    const schoolMotto = schoolProfile.motto || "Strive for Excellence";
    const principalName = schoolProfile.principal || "Mr. J. Omondi (Principal)";
    const deputyName = schoolProfile.deputy || "Mrs. A. Chebet (Deputy Principal)";

    // Class Details
    const currentClassObj = classes.find(c => {
        let name = (c.className || "" ) + " " + (c.stream || "");
        return name.trim() === className.trim();
    }) || {};
    const classTeacher = currentClassObj.classTeacher || currentClassObj.teacher || "Assigned Class Teacher";

    const classSubjects = subjects
        .filter(s => s.subjectClass && s.subjectClass.trim() === className.trim())
        .map(s => (s.subjectName || s.name || "").trim());

    const classStudents = students.filter(s => (s.className || "").trim() === className.trim());

    // 1. Process All Enrolled Students
    let studentStats = classStudents.map(student => {
        const rawMarks = marks.filter(m =>
            m.exam === exam &&
            (m.className || "").trim() === className.trim() &&
            String(m.admissionNo || "").trim() === String(student.admissionNo || "").trim() &&
            classSubjects.includes((m.subject || "").trim())
        );

        const studentMarks = getUniqueStudentMarks(rawMarks);
        let total = 0;
        studentMarks.forEach(m => total += Number(m.score || m.marks || 0));

        const hasNoMarks = studentMarks.length === 0;
        const isIncomplete = studentMarks.length > 0 && studentMarks.length < classSubjects.length;
        const isComplete = studentMarks.length >= classSubjects.length && classSubjects.length > 0;

        return {
            student,
            studentMarks,
            total,
            hasNoMarks,
            isIncomplete,
            isComplete
        };
    });

    // 2. Separate Active vs Absent Students
    let activeStudents = studentStats.filter(s => !s.hasNoMarks);
    let absentStudents = studentStats.filter(s => s.hasNoMarks);

    // Sort Active Students Descending by Total Score
    activeStudents.sort((a, b) => b.total - a.total);

    // Calculate Positions with Tie Handling for Active Students
    let currentRank = 1;
    activeStudents.forEach((s, index) => {
        if (index > 0 && s.total < activeStudents[index - 1].total) {
            currentRank = index + 1;
        }
        s.position = currentRank + " / " + classStudents.length;
    });

    // Absent Students Tie for the position immediately after active students
    let absentRank = activeStudents.length + 1;
    absentStudents.forEach(s => {
        s.position = absentRank + " / " + classStudents.length;
    });

    // 3. Render Cards
    let countComplete = 0;
    let countIncomplete = 0;
    let countNoMarks = 0;
    let cardsHtml = "";

    studentStats.forEach(item => {
        const { student, studentMarks, total, hasNoMarks, isIncomplete, isComplete, position } = item;

        if (hasNoMarks) countNoMarks++;
        else if (isIncomplete) countIncomplete++;
        else if (isComplete) countComplete++;

        // Filter Checks
        if (hasNoMarks && includeNoMarks === false) return;
        if (isIncomplete && includeIncomplete === false) return;
        if (filterType === "complete" && !isComplete) return;
        if (filterType === "incomplete" && !isIncomplete) return;
        if (filterType === "nomarks" && !hasNoMarks) return;

        const average = studentMarks.length ? (total / studentMarks.length).toFixed(2) : "-";

        const doneSubjectNames = studentMarks.map(m => (m.subject || "").trim().toLowerCase());
        const doneList = studentMarks;
        const notDoneList = classSubjects.filter(sub => !doneSubjectNames.includes(sub.toLowerCase()));

        // Status Badge
        let statusBadge = "";
        if (hasNoMarks) {
            statusBadge = `<span style="color:red; font-weight:bold;">[NO MARKS - ABSENT]</span>`;
        } else if (isIncomplete) {
            statusBadge = `<span style="color:orange; font-weight:bold;">[INCOMPLETE]</span>`;
        } else {
            statusBadge = `<span style="color:green; font-weight:bold;">[COMPLETE]</span>`;
        }

        // Left Box (Subjects Not Done)
        let leftColumnHtml = "";
        if (hasNoMarks) {
            leftColumnHtml += `<h4 style="color:red; margin:0 0 8px 0; border-bottom:1px solid #feb2b2;">Not Done</h4>`;
            leftColumnHtml += `<ul style="color:red; padding-left:20px; margin:0;">`;
            classSubjects.forEach(s => leftColumnHtml += `<li>${s}</li>`);
            leftColumnHtml += `</ul>`;
        } else if (isComplete) {
            leftColumnHtml += `<h4 style="color:green; margin:0 0 8px 0; border-bottom:1px solid #9ae6b4;">Subject Status</h4>`;
            leftColumnHtml += `<p style="color:green; font-weight:bold; margin:10px 0;">Completed All (${classSubjects.length}/${classSubjects.length})</p>`;
        } else {
            leftColumnHtml += `<h4 style="color:red; margin:0 0 8px 0; border-bottom:1px solid #feb2b2;">Subjects Not Done</h4>`;
            leftColumnHtml += `<ul style="color:red; padding-left:20px; margin:0;">`;
            notDoneList.forEach(s => leftColumnHtml += `<li>${s}</li>`);
            leftColumnHtml += `</ul>`;
        }

        // Right Box (Subjects Done)
        let rightColumnHtml = `<h4 style="color:green; margin:0 0 8px 0; border-bottom:1px solid #9ae6b4;">Subjects Done</h4>`;
        if (doneList.length === 0) {
            rightColumnHtml += `<p style="color:gray; font-style:italic; margin:10px 0;">None</p>`;
        } else {
            rightColumnHtml += `<ul style="color:green; padding-left:20px; margin:0;">`;
            doneList.forEach(m => {
                let scoreVal = m.score || m.marks || 0;
                rightColumnHtml += `<li>${m.subject}: <b>${scoreVal}</b></li>`;
            });
            rightColumnHtml += `</ul>`;
        }

        // Remarks Generator
        let teacherRemark = "Good effort. Keep aiming higher.";
        let principalRemark = "Satisfactory progress. Approved for next term.";

        if (hasNoMarks) {
            teacherRemark = "Did not sit for exams. Medical/Administrative record required.";
            principalRemark = "Absent. Please report to the Principal's office.";
        } else if (average < 50) {
            teacherRemark = "Below average. Needs serious improvement and regular revision.";
            principalRemark = "Work harder to meet the required pass mark.";
        } else if (average >= 75) {
            teacherRemark = "Excellent performance! Keep up the outstanding standard.";
            principalRemark = "Commendable result. Academic award recommended.";
        }

        // Complete Card Template
        cardsHtml += `
            <div class="student-report-card">
                <!-- 1. SCHOOL HEADER -->
                <div style="text-align:center; border-bottom:2px solid #333; padding-bottom:10px; margin-bottom:15px;">
                    <h2 style="margin:0; text-transform:uppercase; color:#2c3e50;">${schoolName}</h2>
                    <p style="margin:3px 0; font-size:14px;">${schoolAddress} | Motto: <i>"${schoolMotto}"</i></p>
                    <h3 style="margin:8px 0 0 0; background:#f4f4f4; display:inline-block; padding:4px 15px; border-radius:4px;">
                        STUDENT REPORT FORM — ${exam.toUpperCase()}
                    </h3>
                </div>

                <!-- 2. STUDENT & CLASS INFORMATION -->
                <table style="width:100%; margin-bottom:15px; border-collapse:collapse; font-size:14px;">
                    <tr>
                        <td style="padding:4px; width:50%;"><b>Student Name:</b> ${student.fullName || 'N/A'}</td>
                        <td style="padding:4px; width:50%;"><b>Class & Stream:</b> ${className}</td>
                    </tr>
                    <tr>
                        <td style="padding:4px;"><b>Admission No:</b> ${student.admissionNo}</td>
                        <td style="padding:4px;"><b>Class Teacher:</b> ${classTeacher}</td>
                    </tr>
                    <tr>
                        <td style="padding:4px;"><b>Exam Status:</b> ${statusBadge}</td>
                        <td style="padding:4px;"><b>Overall Position:</b> <span style="font-weight:bold; color:#d35400;">${position}</span></td>
                    </tr>
                </table>

                <!-- 3. MARKS & SUMMARY BANNER -->
                <div style="display:flex; justify-content:space-between; background:#eef2f5; padding:10px 15px; border-radius:6px; margin-bottom:15px; font-weight:bold;">
                    <span>Subjects Entered: ${studentMarks.length}/${classSubjects.length}</span>
                    <span>Total Marks: ${hasNoMarks ? 'N/A' : total}</span>
                    <span>Average Score: ${average}</span>
                </div>

                <!-- 4. SUBJECT BREAKDOWN (LEFT/RIGHT) -->
                <div style="display:flex; justify-content:space-between; gap:20px; margin-bottom:20px;">
                    <div style="flex:1; background:#fff5f5; padding:12px; border-radius:6px; border:1px solid #feb2b2;">
                        ${leftColumnHtml}
                    </div>
                    <div style="flex:1; background:#f0fff4; padding:12px; border-radius:6px; border:1px solid #9ae6b4;">
                        ${rightColumnHtml}
                    </div>
                </div>

                <!-- 5. REMARKS & SIGNATURES BLOCK -->
                <div style="border-top:2px solid #eee; padding-top:10px; font-size:13px;">
                    <div style="margin-bottom:8px;">
                        <b>Class Teacher's Remarks (${classTeacher}):</b> 
                        <span style="font-style:italic;">${teacherRemark}</span>
                    </div>

                    <div style="margin-bottom:8px;">
                        <b>Deputy Principal's Remarks (${deputyName}):</b> 
                        <span style="font-style:italic;">Conduct and discipline are good. Continuous revision recommended.</span>
                    </div>

                    <div style="margin-bottom:15px;">
                        <b>Principal's Remarks (${principalName}):</b> 
                        <span style="font-style:italic;">${principalRemark}</span>
                    </div>

                    <!-- SIGNATURE LINES -->
                    <div style="display:flex; justify-content:space-between; margin-top:25px; padding-top:10px; border-top:1px dashed #ccc;">
                        <div>
                            ________________________<br>
                            <b>Class Teacher Signature</b>
                        </div>
                        <div>
                            ________________________<br>
                            <b>Deputy Principal Signature</b>
                        </div>
                        <div>
                            ________________________<br>
                            <b>Principal Signature & Stamp</b>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    // Summary Header
    const summaryBar = `
        <div class="summary-bar-header" style="background:#eef2f5; padding:12px 15px; margin-bottom:20px; border-radius:6px; border-left:5px solid #3498db;">
            <strong>Generated Report Breakdown:</strong> 
            Total Enrolled: <b>${classStudents.length}</b> | 
            <span style="color:green; font-weight:bold;">Complete: ${countComplete}</span> | 
            <span style="color:orange; font-weight:bold;">Incomplete: ${countIncomplete}</span> | 
            <span style="color:red; font-weight:bold;">No Marks: ${countNoMarks}</span>
        </div>
    `;

    reportContainer.innerHTML = summaryBar + cardsHtml;

    if (printControlsBar) {
        printControlsBar.style.display = "block";
    }
}

// ===============================
// PRINT CONTROLS
// ===============================

function initPrintControls() {
    const printBtn = document.getElementById("printReportCardsBtn");
    const printFilterSelect = document.getElementById("printFilterSelect");

    if (printBtn && printFilterSelect) {
        printBtn.onclick = function () {
            generateReportCards(printFilterSelect.value);
            setTimeout(() => {
                window.print();
            }, 300);
        };

        printFilterSelect.onchange = function () {
            generateReportCards(printFilterSelect.value);
        };
    }
}

initReportGenerator();