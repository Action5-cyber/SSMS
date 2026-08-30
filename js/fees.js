// ==========================================
// FEE & FINANCIAL MANAGEMENT LOGIC
// Sequential Auto-Receipt Generation Included
// ==========================================

document.addEventListener("DOMContentLoaded", function () {
    initFeeModule();
});

function initFeeModule() {
    loadClassDropdowns();
    renderStructureTable();
    updateFinancialSummary();
    renderDefaultersTable();
    displayNextReceiptNumber(); // Auto-fills receipt number on load

    // Attach form submit handlers
    const structureForm = document.getElementById("structureForm");
    if (structureForm) {
        structureForm.onsubmit = function (e) {
            e.preventDefault();
            saveFeeStructure();
        };
    }

    const paymentForm = document.getElementById("paymentForm");
    if (paymentForm) {
        paymentForm.onsubmit = function (e) {
            e.preventDefault();
            recordPayment();
        };
    }
}

// ------------------------------------------
// AUTO-INCREMENT RECEIPT NUMBER GENERATOR
// ------------------------------------------
function getNextReceiptNumber() {
    let lastNo = Number(localStorage.getItem("lastReceiptNo"));

    // If system is starting fresh, begin counting from 1000
    if (!lastNo || isNaN(lastNo)) {
        lastNo = 1000;
    }

    let nextNo = lastNo + 1;
    return "REC-" + nextNo;
}

function displayNextReceiptNumber() {
    const input = document.getElementById("payReceiptNo");
    if (input) {
        input.value = getNextReceiptNumber();
    }
}

// ------------------------------------------
// TAB SWITCHING
// ------------------------------------------
function switchFeeTab(tabId, btnElement) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));

    document.getElementById(tabId).classList.add('active');
    btnElement.classList.add('active');

    if (tabId === 'defaultersTab') renderDefaultersTable();
    if (tabId === 'recordTab') {
        updateFinancialSummary();
        displayNextReceiptNumber();
    }
}

// ------------------------------------------
// HELPER: EXTRACT FORM LEVEL FROM CLASS NAME
// ------------------------------------------
function getFormLevel(className) {
    if (!className) return "";
    let str = className.trim();

    if (str.toLowerCase().includes("form 1") || str.startsWith("1")) return "Form 1";
    if (str.toLowerCase().includes("form 2") || str.startsWith("2")) return "Form 2";
    if (str.toLowerCase().includes("form 3") || str.startsWith("3")) return "Form 3";
    if (str.toLowerCase().includes("form 4") || str.startsWith("4")) return "Form 4";

    return str;
}

// ------------------------------------------
// LOAD CLASS DROPDOWNS
// ------------------------------------------
function loadClassDropdowns() {
    const payClass = document.getElementById("payClassSelect");
    const ledgerClass = document.getElementById("ledgerClassSelect");

    let classSet = new Set();

    let classes = JSON.parse(localStorage.getItem("classes")) || [];
    classes.forEach(c => {
        let name = "";
        if (typeof c === "string") {
            name = c.trim();
        } else if (typeof c === "object") {
            name = ((c.className || c.name || "") + " " + (c.stream || "")).trim();
        }
        if (name) classSet.add(name);
    });

    const students = JSON.parse(localStorage.getItem("students")) || [];
    students.forEach(s => {
        if (s.className && s.className.trim()) {
            classSet.add(s.className.trim());
        }
    });

    let optionsHtml = '<option value="">-- Choose Class --</option>';
    if (classSet.size === 0) {
        optionsHtml += '<option value="" disabled>No classes found. Add students first.</option>';
    } else {
        Array.from(classSet).sort().forEach(cls => {
            optionsHtml += `<option value="${cls}">${cls}</option>`;
        });
    }

    if (payClass) payClass.innerHTML = optionsHtml;
    if (ledgerClass) ledgerClass.innerHTML = optionsHtml;
}

function loadStudentsForPayment() {
    const className = document.getElementById("payClassSelect").value;
    const studentSelect = document.getElementById("payStudentSelect");
    const students = JSON.parse(localStorage.getItem("students")) || [];

    const filtered = students.filter(s => (s.className || "").trim() === className.trim());

    let options = '<option value="">-- Choose Student --</option>';
    filtered.forEach(s => {
        options += `<option value="${s.admissionNo}">${s.fullName} (Adm: ${s.admissionNo})</option>`;
    });

    studentSelect.innerHTML = options;
    document.getElementById("balanceBanner").style.display = "none";
}

function loadStudentsForLedger() {
    const className = document.getElementById("ledgerClassSelect").value;
    const studentSelect = document.getElementById("ledgerStudentSelect");
    const students = JSON.parse(localStorage.getItem("students")) || [];

    const filtered = students.filter(s => (s.className || "").trim() === className.trim());

    let options = '<option value="">-- Choose Student --</option>';
    filtered.forEach(s => {
        options += `<option value="${s.admissionNo}">${s.fullName} (Adm: ${s.admissionNo})</option>`;
    });

    studentSelect.innerHTML = options;
    document.getElementById("statementView").style.display = "none";
}

// ------------------------------------------
// CALCULATE STUDENT FEE SUMMARY
// ------------------------------------------
function getStudentFeeSummary(admissionNo, className) {
    const structures = JSON.parse(localStorage.getItem("feeStructures")) || {};
    const payments = JSON.parse(localStorage.getItem("feePayments")) || [];

    const formLevel = getFormLevel(className);

    let expectedFee = 0;
    if (structures[className] !== undefined) {
        expectedFee = Number(structures[className]);
    } else if (structures[formLevel] !== undefined) {
        expectedFee = Number(structures[formLevel]);
    }

    const studentPayments = payments.filter(p => String(p.admissionNo) === String(admissionNo));
    const paid = studentPayments.reduce((sum, p) => sum + Number(p.amount), 0);
    const due = Math.max(0, expectedFee - paid);

    return { expectedFee, paid, due, studentPayments, formLevel };
}

function updateStudentBalanceDisplay() {
    const className = document.getElementById("payClassSelect").value;
    const admNo = document.getElementById("payStudentSelect").value;
    const banner = document.getElementById("balanceBanner");

    if (!admNo || !className) {
        banner.style.display = "none";
        return;
    }

    const { expectedFee, paid, due } = getStudentFeeSummary(admNo, className);

    document.getElementById("dispTotal").textContent = "KES " + expectedFee.toLocaleString();
    document.getElementById("dispPaid").textContent = "KES " + paid.toLocaleString();
    document.getElementById("dispDue").textContent = "KES " + due.toLocaleString();
    banner.style.display = "flex";
}

// ------------------------------------------
// SAVE FORM FEE STRUCTURE
// ------------------------------------------
function saveFeeStructure() {
    const formLevel = document.getElementById("structClassSelect").value;
    const amount = document.getElementById("structAmount").value;

    if (!formLevel || !amount) {
        alert("Please select a Form and enter the fee amount.");
        return;
    }

    let structures = JSON.parse(localStorage.getItem("feeStructures")) || {};
    structures[formLevel] = Number(amount);
    localStorage.setItem("feeStructures", JSON.stringify(structures));

    alert(`Fee structure saved for ${formLevel}: KES ${Number(amount).toLocaleString()}`);
    renderStructureTable();
    updateFinancialSummary();
}

function renderStructureTable() {
    const structures = JSON.parse(localStorage.getItem("feeStructures")) || {};
    const tbody = document.getElementById("structureTableBody");
    if (!tbody) return;

    tbody.innerHTML = "";
    Object.keys(structures).forEach(form => {
        tbody.innerHTML += `
            <tr>
                <td><b>${form}</b></td>
                <td>All streams in ${form} (e.g. Red, Blue, Green, Yellow)</td>
                <td>KES ${Number(structures[form]).toLocaleString()}</td>
            </tr>
        `;
    });
}

// ------------------------------------------
// RECORD PAYMENT & ISSUE RECEIPT
// ------------------------------------------
function recordPayment() {
    const className = document.getElementById("payClassSelect").value;
    const admNo = document.getElementById("payStudentSelect").value;
    const amount = Number(document.getElementById("payAmount").value);
    const method = document.getElementById("payMethod").value;
    const ref = document.getElementById("payRef").value || "N/A";

    // Auto generated receipt number
    const receiptNo = getNextReceiptNumber();

    if (!admNo || !amount || amount <= 0) {
        alert("Please select a student and enter a valid payment amount.");
        return;
    }

    const students = JSON.parse(localStorage.getItem("students")) || [];
    const student = students.find(s => String(s.admissionNo) === String(admNo));

    const newPayment = {
        receiptNo: receiptNo,
        admissionNo: admNo,
        studentName: student ? student.fullName : "Unknown",
        className: className,
        amount: amount,
        method: method,
        ref: ref,
        date: new Date().toLocaleString()
    };

    // 1. Save payment
    let payments = JSON.parse(localStorage.getItem("feePayments")) || [];
    payments.push(newPayment);
    localStorage.setItem("feePayments", JSON.stringify(payments));

    // 2. Increment receipt counter in storage
    let currentLastNo = Number(localStorage.getItem("lastReceiptNo")) || 1000;
    localStorage.setItem("lastReceiptNo", currentLastNo + 1);

    // 3. Update Printable Receipt View
    const summary = getStudentFeeSummary(admNo, className);

    document.getElementById("recNo").textContent = newPayment.receiptNo;
    document.getElementById("recDate").textContent = newPayment.date;
    document.getElementById("recStudent").textContent = newPayment.studentName;
    document.getElementById("recAdm").textContent = admNo;
    document.getElementById("recClass").textContent = className;
    document.getElementById("recMethod").textContent = method;
    document.getElementById("recAmount").textContent = amount.toLocaleString();
    document.getElementById("recRef").textContent = ref;
    document.getElementById("recTotalFee").textContent = summary.expectedFee.toLocaleString();
    document.getElementById("recTotalPaid").textContent = summary.paid.toLocaleString();
    document.getElementById("recBalance").textContent = summary.due.toLocaleString();

    alert(`Payment saved! Receipt ${receiptNo} issued successfully.`);
    window.print();

    // Reset Form and prepare next receipt number
    document.getElementById("paymentForm").reset();
    document.getElementById("balanceBanner").style.display = "none";
    displayNextReceiptNumber();
    updateFinancialSummary();
}

// ------------------------------------------
// STUDENT STATEMENT VIEW
// ------------------------------------------
function renderStudentStatement() {
    const className = document.getElementById("ledgerClassSelect").value;
    const admNo = document.getElementById("ledgerStudentSelect").value;
    const stmtView = document.getElementById("statementView");

    if (!admNo) {
        stmtView.style.display = "none";
        return;
    }

    const students = JSON.parse(localStorage.getItem("students")) || [];
    const student = students.find(s => String(s.admissionNo) === String(admNo));
    const { expectedFee, paid, due, studentPayments } = getStudentFeeSummary(admNo, className);

    document.getElementById("stmtStudentName").textContent = student ? student.fullName : "Student Statement";
    document.getElementById("stmtStudentDetails").textContent = `Adm: ${admNo} | Class: ${className} | Total Fee: KES ${expectedFee.toLocaleString()} | Paid: KES ${paid.toLocaleString()} | Balance: KES ${due.toLocaleString()}`;

    const tbody = document.getElementById("stmtTableBody");
    tbody.innerHTML = "";

    if (studentPayments.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" style="text-align:center; color:gray;">No payment records found.</td></tr>`;
    } else {
        studentPayments.forEach(p => {
            tbody.innerHTML += `
                <tr>
                    <td>${p.date}</td>
                    <td>${p.method} (${p.ref}) [Receipt: ${p.receiptNo}]</td>
                    <td><b>KES ${Number(p.amount).toLocaleString()}</b></td>
                </tr>
            `;
        });
    }

    stmtView.style.display = "block";
}

// ------------------------------------------
// DEFAULTERS & FINANCIAL SUMMARY
// ------------------------------------------
function renderDefaultersTable() {
    const students = JSON.parse(localStorage.getItem("students")) || [];
    const tbody = document.getElementById("defaultersTableBody");
    if (!tbody) return;

    tbody.innerHTML = "";

    students.forEach(s => {
        const cls = (s.className || "").trim();
        const { expectedFee, paid, due } = getStudentFeeSummary(s.admissionNo, cls);

        let badge = `<span class="badge badge-paid">Fully Paid</span>`;
        if (due > 0 && paid > 0) badge = `<span class="badge badge-partial">Partial Balance</span>`;
        if (due > 0 && paid === 0) badge = `<span class="badge badge-unpaid">No Payment</span>`;

        tbody.innerHTML += `
            <tr>
                <td>${s.admissionNo}</td>
                <td><b>${s.fullName}</b></td>
                <td>${cls}</td>
                <td>KES ${expectedFee.toLocaleString()}</td>
                <td style="color:green;">KES ${paid.toLocaleString()}</td>
                <td style="color:red; font-weight:bold;">KES ${due.toLocaleString()}</td>
                <td>${badge}</td>
            </tr>
        `;
    });
}

function updateFinancialSummary() {
    const students = JSON.parse(localStorage.getItem("students")) || [];
    let totalExp = 0, totalColl = 0;

    students.forEach(s => {
        const cls = (s.className || "").trim();
        const { expectedFee, paid } = getStudentFeeSummary(s.admissionNo, cls);
        totalExp += expectedFee;
        totalColl += paid;
    });

    const pending = Math.max(0, totalExp - totalColl);

    const elExp = document.getElementById("statExpected");
    const elColl = document.getElementById("statCollected");
    const elPend = document.getElementById("statPending");

    if (elExp) elExp.textContent = "KES " + totalExp.toLocaleString();
    if (elColl) elColl.textContent = "KES " + totalColl.toLocaleString();
    if (elPend) elPend.textContent = "KES " + pending.toLocaleString();
}
// ------------------------------------------
// PARENT M-PESA & SMS SIMULATION LOGIC
// ------------------------------------------

// Attach submission listener for parent payment form
document.addEventListener("DOMContentLoaded", function () {
    const parentForm = document.getElementById("parentPayForm");
    if (parentForm) {
        parentForm.onsubmit = function (e) {
            e.preventDefault();
            processParentPayment();
        };
    }
});

// Lookup student details & passport as parent types admission number
function lookupStudentForParentPay() {
    const admNo = document.getElementById("parentAdmNo").value.trim();
    const previewCard = document.getElementById("studentPreviewCard");
    const students = JSON.parse(localStorage.getItem("students")) || [];

    const student = students.find(s => String(s.admissionNo) === String(admNo));

    if (student) {
        const cls = (student.className || "").trim();
        const summary = getStudentFeeSummary(admNo, cls);

        document.getElementById("parentStudentName").textContent = student.fullName;
        document.getElementById("parentStudentMeta").textContent = `Class: ${cls} | Adm: ${student.admissionNo}`;
        document.getElementById("parentBalanceMeta").textContent = `Current Balance Due: KES ${summary.due.toLocaleString()}`;

        // Load photo if saved, otherwise load default avatar
        const photoEl = document.getElementById("parentStudentPhoto");
        photoEl.src = student.photo || student.passport || "https://via.placeholder.com/80?text=Student";

        previewCard.style.display = "flex";
    } else {
        previewCard.style.display = "none";
    }
}

// Process Parent Payment, Auto-Save Receipt, and Dispatch to Phone
function processParentPayment() {
    const admNo = document.getElementById("parentAdmNo").value.trim();
    const phone = document.getElementById("parentPhone").value.trim();
    const amount = Number(document.getElementById("parentAmount").value);

    const students = JSON.parse(localStorage.getItem("students")) || [];
    const student = students.find(s => String(s.admissionNo) === String(admNo));

    if (!student) {
        alert("Student not found! Please check the Admission Number.");
        return;
    }

    const receiptNo = getNextReceiptNumber();
    const className = (student.className || "").trim();
    const ref = "MPESA-" + Math.floor(100000 + Math.random() * 900000);
    const currentDate = new Date().toLocaleString();

    // 1. AUTO-SAVE RECEIPT IN SYSTEM DATABASE
    const newPayment = {
        receiptNo: receiptNo,
        admissionNo: admNo,
        studentName: student.fullName,
        className: className,
        amount: amount,
        method: "M-Pesa (Mobile)",
        ref: ref,
        phone: phone,
        date: currentDate
    };

    let payments = JSON.parse(localStorage.getItem("feePayments")) || [];
    payments.push(newPayment);
    localStorage.setItem("feePayments", JSON.stringify(payments));

    // Increment receipt sequence
    let currentLastNo = Number(localStorage.getItem("lastReceiptNo")) || 1000;
    localStorage.setItem("lastReceiptNo", currentLastNo + 1);

    // Calculate balance
    const summary = getStudentFeeSummary(admNo, className);

    // 2. BUILD RECEIPT URL & SMS MESSAGE
    const baseUrl = window.location.origin + "/SSMS";
    const receiptUrl = `${baseUrl}/receipt.html?id=${receiptNo}`;
    const smsMessage = `Dear Parent, fee payment of KES ${amount.toLocaleString()} for ${student.fullName} (Adm: ${admNo}, ${className}) was received. Receipt No: ${receiptNo}. Ref: ${ref}. Balance: KES ${summary.due.toLocaleString()}. View official receipt & passport here: ${receiptUrl}`;
    showSmsModal(smsMessage);

    fetch('send_sms.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            phone: phone,
            message: smsMessage
        })
    })
        .then(res => res.json())
        .then(data => console.log("SMS Status:", data))
        .catch(err => console.error("SMS Error:", err));
    // 3. DISPLAY SMS MODAL WITH DIRECT SEND BUTTONS TO PARENT'S PHONE
    document.getElementById("smsBodyText").innerHTML = `
        ${smsMessage}
        <div style="margin-top:15px; display:flex; gap:10px; flex-wrap:wrap;">
            <a href="sms:${phone}?body=${encodeURIComponent(smsMessage)}" class="btn-primary" style="background:#27ae60; text-decoration:none; padding:8px 12px; font-size:12px; display:inline-block;">📲 Send Direct SMS to ${phone}</a>
            <a href="https://wa.me/${phone.replace(/^0/, '254')}?text=${encodeURIComponent(smsMessage)}" target="_blank" class="btn-primary" style="background:#25D366; text-decoration:none; padding:8px 12px; font-size:12px; display:inline-block;">💬 Send via WhatsApp</a>
            <a href="${receiptUrl}" target="_blank" class="btn-primary" style="background:#3498db; text-decoration:none; padding:8px 12px; font-size:12px; display:inline-block;">👁️ Open Digital Receipt</a>
        </div>
    `;

    document.getElementById("smsModal").style.display = "flex";

    // Reset Form
    document.getElementById("parentPayForm").reset();
    document.getElementById("studentPreviewCard").style.display = "none";

    updateFinancialSummary();
    displayNextReceiptNumber();
}
// Function to close the SMS preview modal
function closeSmsModal() {
    const modal = document.getElementById('smsModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Function to open the modal and show the dynamic SMS text
function showSmsModal(messageText) {
    const modal = document.getElementById('smsModal');
    const smsTextElem = document.getElementById('smsBodyText');

    if (smsTextElem) {
        smsTextElem.innerText = messageText;
    }

    if (modal) {
        modal.style.display = 'flex';
    }
}