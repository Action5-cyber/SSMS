<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Report Card</title>
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #2b6cb0;
            --accent-color: #edf2f7;
            --text-dark: #2d3748;
            --border-color: #cbd5e0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            background-color: #f7fafc;
            margin: 0;
            padding: 20px;
        }

        .filter-panel {
            max-width: 950px;
            margin: 0 auto 20px auto;
            background: #ffffff;
            padding: 15px 20px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            display: grid;
            grid-template-columns: repeat(4, 1fr) auto;
            gap: 10px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 12px;
            font-weight: bold;
            color: var(--primary-color);
        }

        .filter-group select {
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 13px;
        }

        .btn-action {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            padding: 9px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
            white-space: nowrap;
        }

        .btn-bulk { background-color: #2b6cb0; }
        .btn-print { background-color: #2f855a; }

        /* Report Card Styling */
        .report-card {
            max-width: 850px;
            margin: 0 auto 30px auto;
            background: #ffffff;
            padding: 30px;
            border: 2px solid var(--primary-color);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .school-header {
            display: flex;
            align-items: center;
            border-bottom: 3px double var(--primary-color);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .passport-photo-container {
            width: 100px;
            height: 110px;
            border: 2px solid var(--primary-color);
            padding: 2px;
            background: #fff;
            flex-shrink: 0;
        }

        .passport-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background-color: #e2e8f0;
        }

        .header-details {
            flex-grow: 1;
            text-align: center;
        }

        .school-name {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .school-contact {
            font-size: 13px;
            color: #4a5568;
            margin-top: 5px;
        }

        .report-title {
            background-color: var(--primary-color);
            color: #ffffff;
            text-align: center;
            padding: 6px 0;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .info-block {
            background-color: var(--accent-color);
            padding: 12px;
            border-left: 4px solid var(--secondary-color);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .label {
            font-weight: bold;
            color: var(--primary-color);
        }

        .marks-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .marks-table th {
            background-color: var(--primary-color);
            color: #ffffff;
            padding: 10px;
            text-align: left;
        }

        .marks-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-row {
            font-weight: bold;
            background-color: var(--accent-color) !important;
            border-top: 2px solid var(--primary-color);
        }

        .signatures {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid var(--border-color);
            font-size: 13px;
        }

        .sig-block {
            text-align: center;
            width: 28%;
        }

        .sig-line {
            border-bottom: 1px dotted var(--text-dark);
            margin-bottom: 5px;
            height: 30px;
        }

        /* PRINT MEDIA STYLES - Handles multi-card page breaks */
        @media print {
            .filter-panel { display: none !important; }
            body { background: none; padding: 0; margin: 0; }
            .report-card { 
                box-shadow: none !important; 
                border: 1px solid #000 !important; 
                width: 100% !important; 
                max-width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
                page-break-after: always !important;
                break-after: page !important;
            }
            .report-card:last-child {
                page-break-after: avoid !important;
                break-after: avoid !important;
            }
        }
    </style>
</head>
<body>

<div class="filter-panel">
    <!-- 1. Select Class -->
    <div class="filter-group">
        <label for="classSelect">1. Select Class:</label>
        <select id="classSelect" onchange="onClassOrStreamChange()">
            <option value="">-- Choose Class --</option>
        </select>
    </div>

    <!-- 2. Select Stream -->
    <div class="filter-group">
        <label for="streamSelect">2. Select Stream:</label>
        <select id="streamSelect" onchange="onClassOrStreamChange()">
            <option value="">-- Choose Stream --</option>
        </select>
    </div>

    <!-- 3. Select Student -->
    <div class="filter-group">
        <label for="studentSelect">3. Select Student:</label>
        <select id="studentSelect">
            <option value="">-- Select Class First --</option>
        </select>
    </div>

    <!-- 4. Select Exam -->
    <div class="filter-group">
        <label for="examSelect">4. Select Exam:</label>
        <select id="examSelect">
            <option value="">-- Choose Exam --</option>
        </select>
    </div>

    <div style="display: flex; gap: 5px;">
        <button type="button" class="btn-action" onclick="generateReportCard()">Single Card</button>
        <button type="button" class="btn-action btn-bulk" onclick="generateClassReportCards()">Whole Class</button>
        <button type="button" class="btn-action btn-print" onclick="window.print()">Print</button>
    </div>
</div>

<!-- Container for single or multiple generated report cards -->
<div id="reportCardContainer"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    initFilters();
    syncDataToServer();
});

function initFilters() {
    const rawStudents = JSON.parse(localStorage.getItem('students')) || [];
    const classesStore = JSON.parse(localStorage.getItem('classes')) || [];
    
    // Clean and gather unique Class Names
    const classSelect = document.getElementById('classSelect');
    classSelect.innerHTML = '<option value="">-- Choose Class --</option>';
    
    const uniqueClasses = new Set();
    
    // Add classes from students array
    rawStudents.forEach(s => {
        let cls = (s.className || s.class_name || s.class || '')
            .replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim().toUpperCase();
        
        ['RED', 'BLUE', 'GREEN', 'YELLOW'].forEach(str => {
            if (cls.endsWith(' ' + str)) cls = cls.replace(' ' + str, '').trim();
        });
        if (cls) uniqueClasses.add(cls);
    });

    // Add classes from classes storage if available
    classesStore.forEach(c => {
        let cls = (c.className || c.class_name || c.name || c || '')
            .replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim().toUpperCase();
        if (cls) uniqueClasses.add(cls);
    });

    Array.from(uniqueClasses).sort().forEach(cls => {
        classSelect.innerHTML += `<option value="${cls}">${cls}</option>`;
    });

    // Load Streams
    const streamSelect = document.getElementById('streamSelect');
    streamSelect.innerHTML = '<option value="">-- All Streams --</option>';
    const defaultStreams = ['BLUE', 'GREEN', 'RED', 'YELLOW'];
    defaultStreams.forEach(str => {
        streamSelect.innerHTML += `<option value="${str}">${str}</option>`;
    });

    // Load Exams
    const exams = JSON.parse(localStorage.getItem('exams')) || [];
    const examSelect = document.getElementById('examSelect');
    examSelect.innerHTML = '<option value="">-- Choose Exam --</option>';
    exams.forEach((ex, idx) => {
        const name = ex.examName || ex.name || ex.title || `Exam ${idx+1}`;
        examSelect.innerHTML += `<option value="${name}">${name}</option>`;
    });
}

function getFilteredStudents() {
    const selectedClass = document.getElementById('classSelect').value.trim().toUpperCase();
    const selectedStream = document.getElementById('streamSelect').value.trim().toUpperCase();
    const students = JSON.parse(localStorage.getItem('students')) || [];

    return students.filter(s => {
        const fullClassStr = (s.className || s.class_name || '')
            .replace(/\u00a0/g, ' ')
            .replace(/\s+/g, ' ')
            .trim()
            .toUpperCase();

        const explicitStream = (s.stream || '').trim().toUpperCase();

        const matchClass = !selectedClass || fullClassStr.includes(selectedClass);
        const matchStream = !selectedStream || 
                            explicitStream === selectedStream || 
                            fullClassStr.includes(selectedStream);

        return matchClass && matchStream;
    });
}

function onClassOrStreamChange() {
    const studentSelect = document.getElementById('studentSelect');
    const filtered = getFilteredStudents();

    studentSelect.innerHTML = '<option value="">-- Choose Student --</option>';

    if (filtered.length === 0) {
        studentSelect.innerHTML = '<option value="">No students match filter</option>';
        return;
    }

    const seenAdmissions = new Set();
    filtered.forEach(s => {
        const adm = s.admissionNo || s.admission_no || s.adm;
        const name = s.fullName || s.studentName || s.name || 'Unknown';

        if (adm && !seenAdmissions.has(adm)) {
            seenAdmissions.add(adm);
            studentSelect.innerHTML += `<option value="${adm}">${adm} - ${name}</option>`;
        }
    });
}

function getGradeAndRemark(score) {
    score = Number(score);
    if (score >= 80) return { grade: 'A', remark: 'Excellent' };
    if (score >= 75) return { grade: 'A-', remark: 'Very Good' };
    if (score >= 70) return { grade: 'B+', remark: 'Good Effort' };
    if (score >= 65) return { grade: 'B', remark: 'Good' };
    if (score >= 60) return { grade: 'B-', remark: 'Fairly Good' };
    if (score >= 55) return { grade: 'C+', remark: 'Satisfactory' };
    if (score >= 50) return { grade: 'C', remark: 'Average' };
    if (score >= 45) return { grade: 'C-', remark: 'Below Average' };
    if (score >= 40) return { grade: 'D+', remark: 'Needs Improvement' };
    if (score >= 35) return { grade: 'D', remark: 'Weak' };
    return { grade: 'E', remark: 'Serious Effort Needed' };
}

// Generates HTML string for a single student's report card
function buildReportCardHTML(student, examName, marksStore) {
    const admNo = student.admissionNo || student.admission_no || student.adm || '-';
    let fullClassStr = (student.className || '').replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim();
    let classVal = fullClassStr;
    let streamVal = student.stream || student.streamName || '';

    if (!streamVal && fullClassStr) {
        const parts = fullClassStr.split(' ');
        if (parts.length > 1) {
            streamVal = parts.pop();
            classVal = parts.join(' ');
        }
    }

    const genderVal = student.gender || student.sex || 'N/A';
    const studentName = student.fullName || student.studentName || student.name || 'N/A';
    const photoSrc = student.photo || 'uploads/default_passport.jpg';

    let rawMarks = marksStore[admNo];
    if (rawMarks && typeof rawMarks === 'object' && !Array.isArray(rawMarks)) {
        if (examName && rawMarks[examName]) {
            rawMarks = rawMarks[examName];
        }
    }

    let rowsHTML = '';
    let totalScore = 0;
    let subjectCount = 0;

    const processSubjectScore = (subjectName, scoreVal) => {
        let numScore = 0;
        let subj = subjectName;

        if (typeof scoreVal === 'number') {
            numScore = scoreVal;
        } else if (typeof scoreVal === 'string' && !isNaN(Number(scoreVal))) {
            numScore = Number(scoreVal);
        } else if (typeof scoreVal === 'object' && scoreVal !== null) {
            subj = scoreVal.subject || scoreVal.subjectName || scoreVal.name || subjectName;
            numScore = Number(scoreVal.score || scoreVal.marks || scoreVal.mark || 0);
        }

        if (isNaN(numScore)) numScore = 0;

        const eval = getGradeAndRemark(numScore);
        totalScore += numScore;
        subjectCount++;

        rowsHTML += `
            <tr>
                <td>${subj}</td>
                <td>${numScore}</td>
                <td><strong>${eval.grade}</strong></td>
                <td>${eval.remark}</td>
            </tr>
        `;
    };

    if (Array.isArray(rawMarks) && rawMarks.length > 0) {
        let filtered = rawMarks;
        if (examName) {
            const examFiltered = rawMarks.filter(m => m.exam === examName || m.examName === examName);
            if (examFiltered.length > 0) filtered = examFiltered;
        }
        filtered.forEach(m => {
            const subj = m.subject || m.subjectName || m.subject_name || 'Subject';
            const score = m.score || m.marks || m.mark || 0;
            processSubjectScore(subj, score);
        });
    } else if (rawMarks && typeof rawMarks === 'object' && Object.keys(rawMarks).length > 0) {
        Object.keys(rawMarks).forEach(key => {
            processSubjectScore(key, rawMarks[key]);
        });
    } else {
        rowsHTML = `<tr><td colspan="4" style="text-align:center;">No examination marks recorded for this student.</td></tr>`;
    }

    const avg = subjectCount > 0 ? (totalScore / subjectCount).toFixed(1) : 0;
    const overallEval = getGradeAndRemark(avg);

    rowsHTML += `
        <tr class="summary-row">
            <td>Total / Average</td>
            <td>${totalScore} Marks</td>
            <td>Mean Grade: ${overallEval.grade} (${avg}%)</td>
            <td>Subjects: ${subjectCount}</td>
        </tr>
    `;

    return `
        <div class="report-card">
            <div class="school-header">
                <div class="passport-photo-container">
                    <img src="${photoSrc}" alt="Passport Photo" class="passport-photo">
                </div>
                <div class="header-details">
                    <h1 class="school-name">EXCELLENCE ACADEMY HIGH SCHOOL</h1>
                    <div class="school-contact">
                        P.O. Box 1234 - 00100, Nairobi, Kenya | Phone: +254 700 000 000
                    </div>
                </div>
            </div>

            <div class="report-title">Academic Student Progress Report</div>

            <div class="info-grid">
                <div class="info-block">
                    <div class="info-row"><span class="label">Student Name:</span> <span>${studentName}</span></div>
                    <div class="info-row"><span class="label">Admission No:</span> <span>${admNo}</span></div>
                    <div class="info-row"><span class="label">Gender:</span> <span>${genderVal}</span></div>
                </div>
                <div class="info-block">
                    <div class="info-row"><span class="label">Class:</span> <span>${classVal || 'N/A'}</span></div>
                    <div class="info-row"><span class="label">Stream:</span> <span>${streamVal || 'N/A'}</span></div>
                    <div class="info-row"><span class="label">Exam:</span> <span>${examName || 'General'}</span></div>
                </div>
            </div>

            <table class="marks-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Score (%)</th>
                        <th>Grade</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    ${rowsHTML}
                </tbody>
            </table>

            <div class="signatures">
                <div class="sig-block">
                    <div class="sig-line"></div>
                    <div><strong>Class Teacher</strong></div>
                </div>
                <div class="sig-block">
                    <div><strong>Official Stamp</strong></div>
                </div>
                <div class="sig-block">
                    <div class="sig-line"></div>
                    <div><strong>Principal Sign</strong></div>
                </div>
            </div>
        </div>
    `;
}

// Single Student Generation
function generateReportCard() {
    const admNo = document.getElementById('studentSelect').value;
    const examName = document.getElementById('examSelect').value;

    if (!admNo) {
        alert('Please select a student.');
        return;
    }

    const students = JSON.parse(localStorage.getItem('students')) || [];
    const student = students.find(s => (s.admissionNo || s.admission_no || s.adm) === admNo);

    if (!student) {
        alert('Student details not found.');
        return;
    }

    const marksStore = JSON.parse(localStorage.getItem('academicMarksStore')) || JSON.parse(localStorage.getItem('marks')) || {};
    const container = document.getElementById('reportCardContainer');
    
    container.innerHTML = buildReportCardHTML(student, examName, marksStore);
}

// Bulk Whole-Class Generation
function generateClassReportCards() {
    const examName = document.getElementById('examSelect').value;
    const filteredStudents = getFilteredStudents();

    if (filteredStudents.length === 0) {
        alert('No students found for the selected Class/Stream.');
        return;
    }

    const marksStore = JSON.parse(localStorage.getItem('academicMarksStore')) || JSON.parse(localStorage.getItem('marks')) || {};
    const container = document.getElementById('reportCardContainer');
    container.innerHTML = '';

    const seenAdmissions = new Set();
    filteredStudents.forEach(student => {
        const adm = student.admissionNo || student.admission_no || student.adm;
        if (adm && !seenAdmissions.has(adm)) {
            seenAdmissions.add(adm);
            container.innerHTML += buildReportCardHTML(student, examName, marksStore);
        }
    });

    alert(`Generated ${seenAdmissions.size} report cards. Click "Print" or press Ctrl+P to print the entire batch.`);
}

// Auto-sync localStorage data to PHP backend
function syncDataToServer() {
    const students = localStorage.getItem('students');
    const marks = localStorage.getItem('academicMarksStore') || localStorage.getItem('marks');

    if (!students && !marks) return;

    fetch('sync_storage.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            students: students ? JSON.parse(students) : [], 
            marks: marks ? JSON.parse(marks) : {} 
        })
    })
    .then(res => res.json())
    .then(data => console.log('Storage synced to server:', data))
    .catch(err => console.error('Sync error:', err));
}
</script>

</body>
</html>