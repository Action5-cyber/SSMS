
 // ===============================
// LOAD CLASSES INTO ATTENDANCE
// ===============================

const attendanceClass = document.getElementById("attendanceClass");
console.log("attendanceClass =", attendanceClass);

if (attendanceClass) {

    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    classes.forEach(schoolClass => {

        let option = document.createElement("option");

        option.value = schoolClass.className + " " + schoolClass.stream;

        option.textContent = schoolClass.className + " " + schoolClass.stream;

        attendanceClass.appendChild(option);

    });

}
 // ===============================
// LOAD STUDENTS FOR SELECTED CLASS
// ===============================

const studentSelect = document.getElementById("studentName");

if (attendanceClass && studentSelect) {

    attendanceClass.addEventListener("change", function () {

        studentSelect.innerHTML =
            '<option value="">Select Student</option>';

        let students =
            JSON.parse(localStorage.getItem("students")) || [];

        let selectedClass = attendanceClass.value;
        console.log("Selected class:", selectedClass);
console.log("Students:", students);
  

            if (fullClass === selectedClass) {

                let option =
                    document.createElement("option");

                option.value = student.fullName;

                option.textContent =
                    student.admissionNo +
                    " - " +
                    student.fullName;

                studentSelect.appendChild(option);

            }

        });

    }

{}
// ===============================
// LOAD  INTO TABLE
// ===============================

const loadAttendanceStudents =
    document.getElementById("loadAttendanceStudents");

if (loadAttendanceStudents) {
loadAttendanceStudents.addEventListener("click", function () {
    
       

        const table =
            document.querySelector("#attendanceTable tbody");

        table.innerHTML = "";

    let students =
    JSON.parse(localStorage.getItem("students")) || [];

let selectedClass =
    attendanceClass.value;

students.forEach(student => {

    let fullClass = student.className;

    if (fullClass === selectedClass) {

        table.insertAdjacentHTML("beforeend", `
<tr>
<td>${student.admissionNo}</td>
<td>${student.fullName}</td>
<td><input type="radio" name="${student.admissionNo}" value="Present"></td>
<td><input type="radio" name="${student.admissionNo}" value="Absent"></td>
<td><input type="radio" name="${student.admissionNo}" value="Late"></td>
<td><input type="radio" name="${student.admissionNo}" value="Excused"></td>
</tr>
`);

    }

});


if (fullClass === selectedClass) {

                table.insertAdjacentHTML("beforeend", `
<tr>

<td>${student.admissionNo}</td>

<td>${student.fullName}</td>

<td><input type="radio"
name="${student.admissionNo}"
value="Present"></td>

<td><input type="radio"
name="${student.admissionNo}"
value="Absent"></td>

<td><input type="radio"
name="${student.admissionNo}"
value="Late"></td>

<td><input type="radio"
name="${student.admissionNo}"
value="Excused"></td>

</tr>
`);

            }

        });

    };
    // Save Attendance
const saveAttendanceBtn = document.getElementById("saveAttendance");

if (saveAttendanceBtn) {
    saveAttendanceBtn.addEventListener("click", function () {

        const attendance = [];

document.querySelectorAll("#attendanceTable tbody tr").forEach(row => {

    const admissionNo = row.cells[0].textContent;
    const studentName = row.cells[1].textContent;

    let status = "";

    const present = row.querySelector('input[value="Present"]');
    const absent = row.querySelector('input[value="Absent"]');
    const late = row.querySelector('input[value="Late"]');
    const excused = row.querySelector('input[value="Excused"]');

    if (present && present.checked)
        status = "Present";
    else if (absent && absent.checked)
        status = "Absent";
    else if (late && late.checked)
        status = "Late";
    else if (excused && excused.checked)
        status = "Excused";

    attendance.push({
        admissionNo,
        studentName,
        status
    });
});

    const attendanceDate = document.getElementById("attendanceDate").value;
const attendanceClass = document.getElementById("attendanceClass").value;

localStorage.setItem(
    `attendance_${attendanceDate}_${attendanceClass}`,
    JSON.stringify(attendance)
);

        alert("Attendance saved successfully!");
    });
}
function loadSavedAttendance() {

    const tableBody = document.querySelector("#savedAttendanceTable tbody");

    if (!tableBody) return;

    tableBody.innerHTML = "";
    let present = 0;
let absent = 0;
let late = 0;
let excused = 0;

    for (let key in localStorage) {

        if (key.startsWith("attendance_")) {

            let records = JSON.parse(localStorage.getItem(key));

            let parts = key.split("_");
            let attendanceDate = parts[1];
            let attendanceClass = parts.slice(2).join("_");

          records.forEach(record => {
            console.log("Record:", record);

    if (record.status === "Present") present++;
    else if (record.status === "Absent") absent++;
    else if (record.status === "Late") late++;
    else if (record.status === "Excused") excused++;

    tableBody.insertAdjacentHTML("beforeend", `
<tr>
    <td>${attendanceDate}</td>
    <td>${attendanceClass}</td>
    <td>${record.admissionNo}</td>
    <td>${record.studentName}</td>
    <td>${record.status}</td>
</tr>
    `);

});  

        }

    }
   document.getElementById("presentCount").textContent = present;
document.getElementById("absentCount").textContent = absent;
document.getElementById("lateCount").textContent = late;
document.getElementById("excusedCount").textContent = excused; 

}

loadSavedAttendance();
const attendanceSearch = document.getElementById("attendanceSearch");
console.log(attendanceSearch);
if (attendanceSearch) {

    attendanceSearch.addEventListener("input", function () {
console.log("Searching:", this.value);
        let filter = this.value.toLowerCase();

        let rows = document.querySelectorAll("#savedAttendanceTable tbody tr");

        rows.forEach(row => {

            let text = row.textContent.toLowerCase();

            row.style.display = text.includes(filter) ? "" : "none";

        });

    });
    
   

}
const clearAttendanceBtn = document.getElementById("clearAttendance");

if (clearAttendanceBtn) {
    clearAttendanceBtn.addEventListener("click", function () {

        if (confirm("Are you sure you want to delete ALL attendance records?")) {

            Object.keys(localStorage).forEach(key => {

                if (key.startsWith("attendance_")) {
                    localStorage.removeItem(key);
                }

            });

            alert("All attendance records have been deleted.");

            loadSavedAttendance();
        }

    });
}

const printAttendanceBtn = document.getElementById("printAttendance");

if (printAttendanceBtn) {
    printAttendanceBtn.addEventListener("click", function () {
        window.print();
    });
}