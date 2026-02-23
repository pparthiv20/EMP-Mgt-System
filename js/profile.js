document.addEventListener("DOMContentLoaded", function () {

    console.log("Loading profile...");

    fetch("../backend/getEmployeeProfile.php", {
        credentials: "include"
    })
    .then(res => res.json())
    .then(data => {

        console.log("PROFILE DATA:", data);

        const nameEl  = document.getElementById("empName");
        const emailEl = document.getElementById("empEmail");
        const codeEl  = document.getElementById("empCode");
        const deptEl  = document.getElementById("empDept");
        const roleEl  = document.getElementById("empRole");

        if(nameEl)  nameEl.textContent  = data.full_name;
        if(emailEl) emailEl.textContent = data.email;
        if(codeEl)  codeEl.textContent  = data.employee_code;
        if(deptEl)  deptEl.textContent  = data.department;
        if(roleEl)  roleEl.textContent  = data.role;

    })
    .catch(err => console.log("Profile error:", err));
});

document.addEventListener("DOMContentLoaded", loadSidebarUser);

function loadSidebarUser(){

    fetch("../backend/getSessionUser.php", {
        credentials: "include"
    })
    .then(res => res.json())
    .then(user => {

        if(user.status !== "success") return;

        // name
        const nameEl = document.getElementById("sidebarName");
        if(nameEl) nameEl.textContent = user.name;

        // role
        const roleEl = document.getElementById("sidebarRole");
        if(roleEl)
            roleEl.textContent =
                user.role.charAt(0).toUpperCase() +
                user.role.slice(1);

        // avatar initials
        const avatarEl = document.getElementById("sidebarAvatar");
        if(avatarEl){
            const initials = user.name
                .split(" ")
                .map(n => n[0])
                .join("")
                .substring(0,2)
                .toUpperCase();

            avatarEl.textContent = initials;
        }

    })
    .catch(err => console.log("Sidebar load error:", err));
}

document.addEventListener("DOMContentLoaded", loadWelcomeUser);

function loadWelcomeUser(){

    fetch("../backend/getSessionUser.php", {
        credentials: "include"
    })
    .then(res => res.json())
    .then(user => {

        if(user.status !== "success") return;

        const heading = document.getElementById("welcomeText");

        if(heading){
            const firstName = user.name.split(" ")[0];
            heading.textContent =
                `Welcome back, ${firstName}! 👋`;
        }
    })
    .catch(err => console.log("User load error:", err));
}

document.addEventListener("DOMContentLoaded", loadEmployeeProfileCard);

function loadEmployeeProfileCard(){

    fetch("../backend/getEmployeeProfile.php", {
        credentials: "include"
    })
    .then(res => res.json())
    .then(user => {

        if(!user || user.error) return;

        // name
        document.getElementById("empProfileName").textContent =
            user.full_name;

        // role
        document.getElementById("empProfileRole").textContent =
            user.role.charAt(0).toUpperCase() + user.role.slice(1);

        // status
        document.getElementById("empProfileStatus").textContent =
            user.status ?? "Active";

        // avatar initials
        const initials = user.full_name
            .split(" ")
            .map(n => n[0])
            .join("")
            .substring(0,2)
            .toUpperCase();

        document.getElementById("empAvatar").textContent = initials;

    })
    .catch(err => console.log("Profile card error:", err));
}

document.addEventListener("DOMContentLoaded", loadSidebarUser);

function loadSidebarUser(){

    fetch("../backend/getSessionUser.php", {
        credentials:"include"
    })
    .then(res => res.json())
    .then(user => {

        if(user.status !== "success") return;

        // name
        const nameEl = document.getElementById("sidebarName");
        if(nameEl) nameEl.textContent = user.name;

        // role
        const roleEl = document.getElementById("sidebarRole");
        if(roleEl)
            roleEl.textContent =
                user.role.charAt(0).toUpperCase() +
                user.role.slice(1);

        // avatar initials
        const avatarEl =
            document.getElementById("sidebarAvatar");

        if(avatarEl){
            const initials = user.name
                .split(" ")
                .map(n => n[0])
                .join("")
                .substring(0,2)
                .toUpperCase();

            avatarEl.textContent = initials;
        }

    })
    .catch(err => console.log("Sidebar error:", err));
}

fetch("../backend/getSessionUser.php", {
    credentials:"include"
})
.then(res => res.json())
.then(user => {

    if(user.status !== "success") return;

    const loginEl = document.getElementById("loginTime");

    if(loginEl && user.last_login){

        const date = new Date(user.last_login);

        loginEl.textContent =
            "Last login: " +
            date.toLocaleDateString() + " " +
            date.toLocaleTimeString([], {
                hour: "2-digit",
                minute: "2-digit"
            });
    }
});

function openTaskModal(){
    const modal = document.getElementById("taskModal");
    if(modal) modal.classList.add("show");
}

function openEmployeeModal(){
    const modal = document.getElementById("employeeModal");
    if(modal) modal.classList.add("show");
}

/* ===============================
   CLOSE MODALS
================================*/

function closeTaskModal(){
    document.getElementById("taskModal")
        ?.classList.remove("show");
}

function closeEmployeeModal(){
    document.getElementById("employeeModal")
        ?.classList.remove("show");
}