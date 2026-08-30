
document.addEventListener("DOMContentLoaded", function () {

    // Registration
    const registerForm = document.getElementById("registerForm");

    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const admissionNo = document.getElementById("admissionNo").value;
const className = document.getElementById("class").value;
const fullName = document.getElementById("fullName").value;
const email = document.getElementById("email").value;
const password = document.getElementById("password").value;
const photo = studentPhotoPreview.src || "";
            const student = {
    admissionNo,
    className,
    fullName,
    email,
    password,
    photo
};

            let students = JSON.parse(localStorage.getItem("students")) || [];

            if (!students.some(s => s.admissionNo === student.admissionNo)) {
    students.push(student);
} else {
    alert("Admission number already exists.");
    return;
}

            localStorage.setItem("students", JSON.stringify(students));

            document.getElementById("message").textContent =
                "Student registered successfully!";

            registerForm.reset();
        });
    }

    // Login
    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const email = document.getElementById("loginEmail").value;
            const password = document.getElementById("loginPassword").value;

            let students = JSON.parse(localStorage.getItem("students")) || [];

            const student = students.find(
                s => s.email === email && s.password === password
            );

            if (student) {
                document.getElementById("loginMessage").textContent =
                    "Login successful! Redirecting...";

                setTimeout(() => {
                   window.location.href = "admin.html"; 
                }, 1000);

            } else {
                document.getElementById("loginMessage").textContent =
                    "Invalid email or password!";
            }
        });
    }

});
// Display registered students
const studentsTable = document.querySelector("#studentsTable tbody");

if (studentsTable) {
    let students = JSON.parse(localStorage.getItem("students")) || [];

    students.forEach((student, index) => {
     let row = `
<tr>
    <td>
        <img
            src="${student.photo || 'images/default-user.png'}"
            width="60"
            height="60"
            style="border-radius:50%; object-fit:cover; border:1px solid #ccc;">
    </td>

    <td>${student.admissionNo}</td>
    <td>${student.fullName}</td>
    <td>${student.className}</td>
    <td>${student.email}</td>
    <td>
        <button onclick="editStudent(${index})">Edit</button>
        <button onclick="deleteStudent(${index})">Delete</button>
    </td>
</tr>
`; 
        studentsTable.insertAdjacentHTML("beforeend", row);
    });
}
  function logout() {
    window.location.href = "login.html";
}function deleteStudent(index) {
    let students = JSON.parse(localStorage.getItem("students")) || [];

    students.splice(index, 1);

    localStorage.setItem("students", JSON.stringify(students));

    location.reload();
}
function editStudent(index) {

    let students = JSON.parse(localStorage.getItem("students")) || [];

    let newAdmissionNo = prompt(
        "Enter Admission Number:",
        students[index].admissionNo
    );

    let newClass = prompt(
        "Enter Class:",
        students[index].className
    );

    let newName = prompt(
        "Enter Full Name:",
        students[index].fullName
    );

    let newEmail = prompt(
        "Enter Email:",
        students[index].email
    );

    let newPassword = prompt(
        "Enter Password:",
        students[index].password
    );

    if (
        newAdmissionNo &&
        newClass &&
        newName &&
        newEmail &&
        newPassword
    ) {

        students[index].admissionNo = newAdmissionNo;
        students[index].className = newClass;
        students[index].fullName = newName;
        students[index].email = newEmail;
        students[index].password = newPassword;

        localStorage.setItem("students", JSON.stringify(students));

        alert("Student updated successfully!");

        location.reload();

    }

}
function searchStudents() {
    let input = document.getElementById("searchInput");
    let filter = input.value.toLowerCase();

    let table = document.getElementById("studentsTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        if (text.indexOf(filter) > -1) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}
// Teacher Registration
const teacherForm = document.getElementById("teacherForm");

if (teacherForm) {
    teacherForm.addEventListener("submit", function (e) {
        e.preventDefault();

    const teacherId = document.getElementById("teacherId").value;
const teacherPhone = document.getElementById("teacherPhone").value;
const teacherPosition = document.getElementById("teacherPosition").value;
const teacherClass = document.getElementById("teacherClass").value;
const teacherName = document.getElementById("teacherName").value;
const teacherSubject1 = document.getElementById("teacherSubject1").value;
const teacherSubject2 = document.getElementById("teacherSubject2").value;
const teacherSubject3 = document.getElementById("teacherSubject3").value;
const teacherEmail = document.getElementById("teacherEmail").value;

        const teacher = {
    teacherId,
    teacherPhone,
    teacherPosition,
    teacherClass,
    teacherName,
    teacherSubjects: [
    teacherSubject1,
    teacherSubject2,
    teacherSubject3
].filter(subject => subject !== ""),
    teacherEmail
};

        let teachers = JSON.parse(localStorage.getItem("teachers")) || [];

        if (!teachers.some(t => t.teacherId === teacher.teacherId)) {
    teachers.push(teacher);
} else {
    alert("Teacher ID already exists.");
    return;
}

        localStorage.setItem("teachers", JSON.stringify(teachers));

        teacherForm.reset();

        location.reload();
    });
}

// Display Teachers
const teachersTable = document.querySelector("#teachersTable tbody");

if (teachersTable) {
    let teachers = JSON.parse(localStorage.getItem("teachers")) || [];

    teachers.forEach((teacher, index) => {
      let row = `
<tr>
    <td>${teacher.teacherId}</td>
    <td>${teacher.teacherName}</td>
    <td>${teacher.teacherPhone}</td>
    <td>${teacher.teacherPosition}</td>
    <td>${teacher.teacherClass}</td>
    <td>${Array.isArray(teacher.teacherSubjects) ? teacher.teacherSubjects.join(", ") : (teacher.teacherSubject || "")}</td>
    <td>${teacher.teacherEmail}</td>
    <td>
    <button onclick="editTeacher(${index})">Edit</button>
    <button onclick="deleteTeacher(${index})">Delete</button>
</td>
</tr>
`;  

    teachersTable.insertAdjacentHTML("beforeend", row);
    });
}
// Subject Registration
const subjectForm = document.getElementById("subjectForm");

if (subjectForm) {
    subjectForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const subjectCode = document.getElementById("subjectCode").value;
        const subjectName = document.getElementById("subjectName").value;
        const subjectTeacher = document.getElementById("subjectTeacher").value;
       const selectedClasses = [...document.querySelectorAll(".classBox:checked")];
const selectedStreams = [...document.querySelectorAll(".streamBox:checked")];

if (selectedClasses.length === 0 || selectedStreams.length === 0) {
    alert("Please select at least one class and one stream.");
    return;
}

let subjects = JSON.parse(localStorage.getItem("subjects")) || [];

selectedClasses.forEach(classItem => {

    selectedStreams.forEach(streamItem => {

        const subject = {
            subjectCode,
            subjectName,
            subjectTeacher,
    subjectClass: `${classItem.value} ${streamItem.value}`
        };

        if (!subjects.some(s =>
            s.subjectCode === subject.subjectCode &&
            s.subjectClass === subject.subjectClass
        )) {
            subjects.push(subject);
        }

    });

});

localStorage.setItem("subjects", JSON.stringify(subjects));
        subjectForm.reset();

        location.reload();
    });
}

// Display Subjects
const subjectsTable = document.querySelector("#subjectsTable tbody");

if (subjectsTable) {
    let subjects = JSON.parse(localStorage.getItem("subjects")) || [];

    subjects.forEach((subject, index) => {
        let row = `
            <tr>
    <td>${subject.subjectCode}</td>
    <td>${subject.subjectName}</td>
    <td>${subject.subjectTeacher}</td>
    <td>${subject.subjectClass}</td>
    <td>
        <button onclick="editSubject(${index})">Edit</button>
        <button onclick="deleteSubject(${index})">Delete</button>
    </td>
</tr>
        `;

        subjectsTable.insertAdjacentHTML("beforeend", row);
    });
}
document.addEventListener("DOMContentLoaded", function () {

    const studentCount = document.getElementById("studentCount");
    const teacherCount = document.getElementById("teacherCount");
    const subjectCount = document.getElementById("subjectCount");

    if (studentCount) {
    studentCount.textContent =
        (JSON.parse(localStorage.getItem("students")) || []).length;
}

if (teacherCount) {
    teacherCount.textContent =
        (JSON.parse(localStorage.getItem("teachers")) || []).length;
}

if (subjectCount) {
    subjectCount.textContent =
        (JSON.parse(localStorage.getItem("subjects")) || []).length;
}

});
function deleteTeacher(index) {
    let teachers = JSON.parse(localStorage.getItem("teachers")) || [];

    if (confirm("Are you sure you want to delete this teacher?")) {
        teachers.splice(index, 1);
        localStorage.setItem("teachers", JSON.stringify(teachers));
        window.location.reload();
    }
}
function searchTeachers() {
    let input = document.getElementById("teacherSearch");
    let filter = input.value.toLowerCase();

    let table = document.getElementById("teachersTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        if (text.indexOf(filter) > -1) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}
function editTeacher(index) {
    let teachers = JSON.parse(localStorage.getItem("teachers")) || [];

    let newName = prompt("Enter new teacher name:", teachers[index].teacherName);
    let newPhone = prompt("Enter new phone number:", teachers[index].teacherPhone);
    let newEmail = prompt("Enter new email:", teachers[index].teacherEmail);

    if (newName && newPhone && newEmail) {
        teachers[index].teacherName = newName;
        teachers[index].teacherPhone = newPhone;
        teachers[index].teacherEmail = newEmail;

        localStorage.setItem("teachers", JSON.stringify(teachers));

        location.reload();
    }
}
function deleteSubject(index) {
    let subjects = JSON.parse(localStorage.getItem("subjects")) || [];

    if (confirm("Are you sure you want to delete this subject?")) {
        subjects.splice(index, 1);
        localStorage.setItem("subjects", JSON.stringify(subjects));
        location.reload();
    }
}

function editSubject(index) {
    let subjects = JSON.parse(localStorage.getItem("subjects")) || [];

    let newCode = prompt("Enter new subject code:", subjects[index].subjectCode);
    let newName = prompt("Enter new subject name:", subjects[index].subjectName);
    let newTeacher = prompt("Enter new teacher:", subjects[index].subjectTeacher);
    let newClass = prompt("Enter new class:", subjects[index].subjectClass);

    if (newCode && newName && newTeacher && newClass) {
        subjects[index].subjectCode = newCode;
        subjects[index].subjectName = newName;
        subjects[index].subjectTeacher = newTeacher;
        subjects[index].subjectClass = newClass;

        localStorage.setItem("subjects", JSON.stringify(subjects));
        location.reload();
    }
}

function searchSubjects() {
    let input = document.getElementById("subjectSearch");
    let filter = input.value.toLowerCase();

    let table = document.getElementById("subjectsTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        if (text.indexOf(filter) > -1) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}
// Class Registration
const classForm = document.getElementById("classForm");

if (classForm) {
    classForm.addEventListener("submit", function (e) {
      console.log("Class form submitted");  
        e.preventDefault();

        const className = document.getElementById("className").value;
        const stream = document.getElementById("stream").value;
        const classTeacher = document.getElementById("classTeacher").value;
        const roomNumber = document.getElementById("roomNumber").value;

        const schoolClass = {
            className,
            stream,
            classTeacher,
            roomNumber
        };

        let classes = JSON.parse(localStorage.getItem("classes")) || [];

        if (
    !classes.some(c =>
        c.className === schoolClass.className &&
        c.stream === schoolClass.stream
    )
) {
    classes.push(schoolClass);
} else {
    alert("This class already exists.");
    return;
}

        localStorage.setItem("classes", JSON.stringify(classes));

        classForm.reset();

        location.reload();
    });
}

// Display Classes
const classesTable = document.querySelector("#classesTable tbody");

if (classesTable) {
    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    classes.forEach((schoolClass, index) => {
        let row = `
        <tr>
            <td>${schoolClass.className}</td>
            <td>${schoolClass.stream}</td>
            <td>${schoolClass.classTeacher}</td>
            <td>${schoolClass.roomNumber}</td>
            <td>
                <button onclick="editClass(${index})">Edit</button>
                <button onclick="deleteClass(${index})">Delete</button>
            </td>
        </tr>
        `;
classesTable.insertAdjacentHTML("beforeend", row);
        
    });
}
function deleteClass(index) {
    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    if (confirm("Are you sure you want to delete this class?")) {
        classes.splice(index, 1);
        localStorage.setItem("classes", JSON.stringify(classes));
        location.reload();
    }   
}

function editClass(index) {
    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    let newClass = prompt("Enter new class:", classes[index].className);
    let newStream = prompt("Enter new stream:", classes[index].stream);
    let newTeacher = prompt("Enter new class teacher:", classes[index].classTeacher);
    let newRoom = prompt("Enter new room number:", classes[index].roomNumber);

    if (newClass && newStream && newTeacher && newRoom) {
        classes[index].className = newClass;
        classes[index].stream = newStream;
        classes[index].classTeacher = newTeacher;
        classes[index].roomNumber = newRoom;

        localStorage.setItem("classes", JSON.stringify(classes));
        location.reload();
    }
}

function searchClasses() {
    let input = document.getElementById("classSearch");
    let filter = input.value.toLowerCase();

    let table = document.getElementById("classesTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        rows[i].style.display = text.includes(filter) ? "" : "none";
    }
}

// Display Attendance
const attendanceTable = document.querySelector("#attendanceTable tbody");

if (attendanceTable) {
    let attendanceList = JSON.parse(localStorage.getItem("attendance")) || [];

    attendanceList.forEach((record, index) => {
        let row = `
        <tr>
            <td>${record.attendanceDate}</td>
            <td>${record.attendanceClass}</td>
            <td>${record.admissionNo}</td>
            <td>${record.studentName}</td>
            <td>${record.attendanceStatus}</td>
            <td>
                <button onclick="editAttendance(${index})">Edit</button>
                <button onclick="deleteAttendance(${index})">Delete</button>
            </td>
        </tr>
        `;

        attendanceTable.innerHTML += row;
    });
}
function deleteAttendance(index) {
    let attendanceList = JSON.parse(localStorage.getItem("attendance")) || [];

    if (confirm("Delete this attendance record?")) {
        attendanceList.splice(index, 1);
        localStorage.setItem("attendance", JSON.stringify(attendanceList));
        location.reload();
    }
}

function editAttendance(index) {
    let attendanceList = JSON.parse(localStorage.getItem("attendance")) || [];

    let newStatus = prompt(
        "Enter status (Present, Absent, Late):",
        attendanceList[index].attendanceStatus
    );

    if (newStatus) {
        attendanceList[index].attendanceStatus = newStatus;
        localStorage.setItem("attendance", JSON.stringify(attendanceList));
        location.reload();
    }
}

function searchAttendance(){
    let input = document.getElementById("attendanceSearch");
    let filter = input.value.toLowerCase();

let table = document.getElementById("savedAttendanceTable");    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        rows[i].style.display = text.includes(filter) ? "" : "none";
    }
}
// Exam Registration
const examForm = document.getElementById("examForm");

if (examForm) {
    examForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const examName = document.getElementById("examName").value;
const examClass = document.getElementById("examFormLevel") ? document.getElementById("examFormLevel").value : "";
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

// Display Exams
const examsTable = document.querySelector("#examsTable tbody");

if (examsTable) {
    let exams = JSON.parse(localStorage.getItem("exams")) || [];

    exams.forEach((exam, index) => {
        let row = `
        <tr>
            <td>${exam.examName}</td>
            <td>${exam.examClass}</td>
            <td>${exam.examDate}</td>
            <td>
                <button onclick="editExam(${index})">Edit</button>
                <button onclick="deleteExam(${index})">Delete</button>
            </td>
        </tr>
        `;

        examsTable.innerHTML += row;
    });
}
function deleteExam(index) {
    let exams = JSON.parse(localStorage.getItem("exams")) || [];

    if (confirm("Delete this exam?")) {
        exams.splice(index, 1);
        localStorage.setItem("exams", JSON.stringify(exams));
        location.reload();
    }
}

function editExam(index) {
    let exams = JSON.parse(localStorage.getItem("exams")) || [];

    let newName = prompt("Exam Name:", exams[index].examName);
    let newClass = prompt("Class:", exams[index].examClass);
    let newDate = prompt("Exam Date:", exams[index].examDate);

    if (newName && newClass && newDate) {
        exams[index].examName = newName;
        exams[index].examClass = newClass;
        exams[index].examDate = newDate;

        localStorage.setItem("exams", JSON.stringify(exams));
        location.reload();
    }
}

function searchExams() {
    let input = document.getElementById("examSearch");
    let filter = input.value.toLowerCase();

    let table = document.getElementById("examsTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].textContent.toLowerCase();

        rows[i].style.display = text.includes(filter) ? "" : "none";
    }
}
// Load Classes into Registration Form
const classSelect = document.getElementById("class");

if (classSelect) {
    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    classes.forEach((schoolClass) => {
        let option = document.createElement("option");
        option.value = schoolClass.className + " " + schoolClass.stream;
        option.textContent = schoolClass.className + " " + schoolClass.stream;
        classSelect.appendChild(option);
    });
}

// Load Classes into Teacher Form
const teacherClassSelect = document.getElementById("teacherClass");

if (teacherClassSelect) {
    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    classes.forEach((schoolClass) => {
        let option = document.createElement("option");

        option.value = schoolClass.className + " " + schoolClass.stream;
        option.textContent = schoolClass.className + " " + schoolClass.stream;

        teacherClassSelect.appendChild(option);
    });
}
// ================================
// Teaching Assignments
// ================================

// Load Teachers
const assignmentTeacher = document.getElementById("assignmentTeacher");

if (assignmentTeacher) {
    let teachers = JSON.parse(localStorage.getItem("teachers")) || [];

    teachers.forEach((teacher) => {
        let option = document.createElement("option");
        option.value = teacher.teacherName;
        option.textContent = teacher.teacherName;
        assignmentTeacher.appendChild(option);
    });
}

// Load Subjects
const assignmentSubject = document.getElementById("assignmentSubject");

if (assignmentSubject) {
    let subjects = JSON.parse(localStorage.getItem("subjects")) || [];

    subjects.forEach((subject) => {
        let option = document.createElement("option");
        option.value = subject.subjectName;
        option.textContent = subject.subjectName;
        assignmentSubject.appendChild(option);
    });
}

// Load Classes
const assignmentClass = document.getElementById("assignmentClass");

if (assignmentClass) {
    let classes = JSON.parse(localStorage.getItem("classes")) || [];

    classes.forEach((schoolClass) => {
        let option = document.createElement("option");

        option.value = schoolClass.className + " " + schoolClass.stream;
        option.textContent = schoolClass.className + " " + schoolClass.stream;

        assignmentClass.appendChild(option);
    });
}
// Save Teaching Assignment
const assignmentForm = document.getElementById("assignmentForm");

if (assignmentForm) {

    assignmentForm.addEventListener("submit", function(e){

        e.preventDefault();

        const teacher = assignmentTeacher.value;
        const subject = assignmentSubject.value;
        const className = assignmentClass.value;

        const assignment = {
            teacher,
            subject,
            className
        };

        let assignments =
            JSON.parse(localStorage.getItem("assignments")) || [];

        assignments.push(assignment);

        localStorage.setItem(
            "assignments",
            JSON.stringify(assignments)
        );

        assignmentForm.reset();

        location.reload();

    });

}
// Display Teaching Assignments
const assignmentTable =
document.querySelector("#assignmentTable tbody");

if (assignmentTable){

    let assignments =
    JSON.parse(localStorage.getItem("assignments")) || [];

    assignments.forEach((assignment,index)=>{

        assignmentTable.innerHTML += `
        <tr>
            <td>${assignment.teacher}</td>
            <td>${assignment.subject}</td>
            <td>${assignment.className}</td>
            <td>
                <button onclick="deleteAssignment(${index})">
                    Delete
                </button>
            </td>
        </tr>
        `;

    });

}

function deleteAssignment(index){

    let assignments =
    JSON.parse(localStorage.getItem("assignments")) || [];

    assignments.splice(index,1);

    localStorage.setItem(
        "assignments",
        JSON.stringify(assignments)
    );

    location.reload();

}
function loadTeacherSubjects() {

    const subjectList = JSON.parse(localStorage.getItem("subjects")) || [];

    ["teacherSubject1","teacherSubject2","teacherSubject3"].forEach(id => {

        const select = document.getElementById(id);

        if (!select) return;

        subjectList.forEach(subject => {

            const option = document.createElement("option");

            option.value = subject.subjectName;
            option.textContent = subject.subjectName;

            select.appendChild(option);

        });

    });

}

loadTeacherSubjects();
// Prevent selecting the same subject twice
function validateTeacherSubjects() {

    const s1 = document.getElementById("teacherSubject1");
    const s2 = document.getElementById("teacherSubject2");
    const s3 = document.getElementById("teacherSubject3");

    if (!s1 || !s2 || !s3) return;

    function checkDuplicates() {

        const selected = [
            s1.value,
            s2.value,
            s3.value
        ].filter(value => value !== "");

        const unique = new Set(selected);

        if (selected.length !== unique.size) {
            alert("A teacher cannot be assigned the same subject more than once.");

            this.value = "";
        }

    }

    s1.addEventListener("change", checkDuplicates);
    s2.addEventListener("change", checkDuplicates);
    s3.addEventListener("change", checkDuplicates);
}

validateTeacherSubjects();
// ===============================
// FEES MANAGEMENT
// ===============================

// Load Students into Fees Form
const feeStudent = document.getElementById("feeStudent");

if (feeStudent) {

    let students = JSON.parse(localStorage.getItem("students")) || [];

    students.forEach((student) => {

        let option = document.createElement("option");

        option.value = student.fullName;
        option.textContent = student.fullName;

        feeStudent.appendChild(option);

    });

}
// Record Fee Payment

const feesForm = document.getElementById("feesForm");

if (feesForm) {

    feesForm.addEventListener("submit", function(e){

        e.preventDefault();

        const student = feeStudent.value;
        const amount = document.getElementById("feeAmount").value;
        const date = document.getElementById("paymentDate").value;
        const method = document.getElementById("paymentMethod").value;

        const payment = {

            student,
            amount,
            date,
            method

        };

        let payments =
            JSON.parse(localStorage.getItem("payments")) || [];

        payments.push(payment);

        localStorage.setItem(
            "payments",
            JSON.stringify(payments)
        );

        feesForm.reset();

        location.reload();

    });

}
// Display Payments

const feesTable =
document.querySelector("#feesTable tbody");

if (feesTable){

    let payments =
    JSON.parse(localStorage.getItem("payments")) || [];

    payments.forEach((payment,index)=>{

        feesTable.innerHTML += `
        <tr>
            <td>${payment.student}</td>
            <td>${payment.amount}</td>
            <td>${payment.date}</td>
            <td>${payment.method}</td>
            <td>
                <button onclick="deletePayment(${index})">
                Delete
                </button>
            </td>
        </tr>
        `;

    });

}
function deletePayment(index){

    let payments =
    JSON.parse(localStorage.getItem("payments")) || [];

    if(confirm("Delete this payment record?")){

        payments.splice(index,1);

        localStorage.setItem(
            "payments",
            JSON.stringify(payments)
        );

        location.reload();

    }

}

function searchFees(){

    let input =
    document.getElementById("feeSearch");

    let filter =
    input.value.toLowerCase();

    let rows =
    document.querySelectorAll("#feesTable tbody tr");

    rows.forEach(row=>{

        row.style.display =
        row.textContent.toLowerCase().includes(filter)
        ? ""
        : "none";

    });

}
  
    
// ===============================
// STUDENT PASSPORT PREVIEW
// ===============================

const studentPhoto = document.getElementById("studentPhoto");
const studentPhotoPreview = document.getElementById("studentPhotoPreview");

if (studentPhoto && studentPhotoPreview) {

    studentPhoto.addEventListener("change", function () {

        const file = this.files[0];

        if (!file) return;

        const reader = new FileReader();

        reader.onload = function (e) {

            studentPhotoPreview.src = e.target.result;
            studentPhotoPreview.style.display = "block";

        };

        reader.readAsDataURL(file);

    });

}

  

    
