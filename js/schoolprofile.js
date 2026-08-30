// ===============================
// SCHOOL PROFILE MODULE
// ===============================

console.log("School Profile Module Loaded");

const schoolProfileForm = document.getElementById("schoolProfileForm");

if (schoolProfileForm) {

    // Load saved profile
    const savedProfile = JSON.parse(localStorage.getItem("schoolProfile"));

    if (savedProfile) {

        document.getElementById("schoolName").value = savedProfile.schoolName || "";
        document.getElementById("schoolMotto").value = savedProfile.schoolMotto || "";
        document.getElementById("schoolAddress").value = savedProfile.schoolAddress || "";
        document.getElementById("schoolPhone").value = savedProfile.schoolPhone || "";
        document.getElementById("schoolEmail").value = savedProfile.schoolEmail || "";
        document.getElementById("schoolWebsite").value = savedProfile.schoolWebsite || "";
        document.getElementById("schoolCode").value = savedProfile.schoolCode || "";
        document.getElementById("principalName").value = savedProfile.principalName || "";
        document.getElementById("deputyPrincipal").value = savedProfile.deputyPrincipal || "";

    }

    // Save profile
    schoolProfileForm.addEventListener("submit", function (e) {

        e.preventDefault();

        const schoolProfile = {

            schoolName: document.getElementById("schoolName").value,
            schoolMotto: document.getElementById("schoolMotto").value,
            schoolAddress: document.getElementById("schoolAddress").value,
            schoolPhone: document.getElementById("schoolPhone").value,
            schoolEmail: document.getElementById("schoolEmail").value,
            schoolWebsite: document.getElementById("schoolWebsite").value,
            schoolCode: document.getElementById("schoolCode").value,
            principalName: document.getElementById("principalName").value,
            deputyPrincipal: document.getElementById("deputyPrincipal").value

        };

        localStorage.setItem(
            "schoolProfile",
            JSON.stringify(schoolProfile)
        );

        alert("School Profile Saved Successfully!");

    });

}