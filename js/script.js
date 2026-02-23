function login(){
    window.location.href = "admin/dashboard.html";
}

function logout(){
    window.location.href = "/login.html";
}

function openTaskModal(){
    document.getElementById("taskModal").classList.add("active");
    loadEmployeesForDropdown();
}

function closeTaskModal(){
    document.getElementById("taskModal").classList.remove("active");
}

/* close when clicking outside */
document.addEventListener("click", function(e){
    const modal = document.getElementById("taskModal");
    if(e.target === modal){
        closeTaskModal();
    }
});


// Loading Employees from DB
document.addEventListener("DOMContentLoaded", loadEmployees);

function loadEmployees(){

    fetch("../backend/getemp.php")
    .then(res => res.json())
    .then(data => {

        const container = document.getElementById("employeeContainer");
        container.innerHTML = "";

        data.forEach(emp => {

            const initials = emp.full_name
                .split(" ")
                .map(n => n[0])
                .join("")
                .toUpperCase();

            const roleClass = emp.role === "admin" ? "admin" : "employee";

            const card = `
                <div class="card">
                    <div class="card-top">
                        <div class="avatar">${initials}</div>
                        <span class="badge active">${emp.status}</span>
                    </div>

                    <h3>${emp.full_name}</h3>
                    <span class="role ${roleClass}">
                        ${emp.role}
                    </span>

                    <div class="info">
                        <p>✉ ${emp.email}</p>
                        <p>🏢 ${emp.department}</p>
                        <p>🆔 ${emp.employee_code}</p>
                    </div>

                    <div class="actions">
                        <button class="edit">Edit</button>
                        <button class="disable">Disable</button>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML("beforeend", card);
        });

    })
    .catch(() => {
        console.log("Failed to load employees");
    });
}


// Loading Tasks From DB
document.addEventListener("DOMContentLoaded", loadTasks);

function loadTasks(){

    fetch("../backend/getTasks.php")
    .then(res => res.json())
    .then(tasks => {

        const container = document.getElementById("taskContainer");
        container.innerHTML = "";

        tasks.forEach(task => {

            const overdueBadge =
                task.status === "overdue"
                ? `<span class="badge overdue">Overdue</span>`
                : "";

            const card = `
            <div class="task-card" data-id="${task.task_id}">

                <div class="task-top">
                    <h3>
                        ${task.title}
                        ${overdueBadge}
                    </h3>

                    <div class="right-badges">
                        <span class="priority ${task.priority}">
                            ${task.priority}
                        </span>

                        <span class="status ${task.status}">
                            ${task.status}
                        </span>
                    </div>
                </div>

                <p class="desc">
                    ${task.description}
                </p>

                <div class="task-meta">
                    <span>👤 ${task.full_name}</span>
                    <span>📅 Due: ${task.deadline}</span>
                </div>

                <div class="task-actions">
                    <button class="edit" >Edit</button>
                    <button class="delete">Delete</button>
                </div>

            </div>
            `;

            container.insertAdjacentHTML("beforeend", card);
        });

    })
    .catch(() => {
        console.log("Failed to load tasks");
    });
}

/* DELETE TASK */
document.addEventListener("click", function(e){

    if(e.target.classList.contains("delete")){

        const card = e.target.closest(".task-card");
        const taskId = card.dataset.id;

        if(!confirm("Delete this task?")) return;

        fetch("../backend/deleteTask.php", {
            method:"POST",
            credentials:"include",
            headers:{
                "Content-Type":"application/x-www-form-urlencoded"
            },
            body:`task_id=${taskId}`
        })
        .then(res => res.json())
        .then(data => {

            if(data.status === "success"){
                card.remove(); // remove from UI instantly
            }else{
                alert(data.message);
            }

        })
        .catch(()=>alert("Server error"));
    }

});



// Loading reports from DB
document.addEventListener("DOMContentLoaded", loadReports);

function loadReports(){

    fetch("../backend/getReports.php")
    .then(res => res.json())
    .then(data => {

        // ===== COUNTS =====
        document.getElementById("empCount").textContent = data.employees;
        document.getElementById("totalTasks").textContent = data.totalTasks;

        document.getElementById("completedTasks").textContent = data.stats.completed;
        document.getElementById("progressTasks").textContent = data.stats.progress;
        document.getElementById("pendingTasks").textContent = data.stats.pending;
        document.getElementById("overdueTasks").textContent = data.stats.overdue;
        document.getElementById("overdueCount").textContent = data.stats.overdue;


        // completion %
        const percent = data.totalTasks === 0
            ? 0
            : Math.round((data.stats.completed / data.totalTasks) * 100);

        document.getElementById("completionRate").textContent = percent + "%";
        document.getElementById("progressBar").style.width = percent + "%";

        document.getElementById("completedStat").textContent = data.stats.completed;
        document.getElementById("progressStat").textContent = data.stats.progress;
        document.getElementById("pendingStat").textContent = data.stats.pending;

        // ===== OVERDUE TASKS =====
        const container = document.getElementById("overdueContainer");
        container.innerHTML = "";

        data.overdue.forEach(task => {

            const card = `
            <div class="overdue-card">

                <div class="task-top">
                    <h3>${task.title}</h3>
                    <span class="priority ${task.priority}">
                        ${task.priority}
                    </span>
                </div>

                <p class="task-desc">
                    ${task.description}
                </p>

                <div class="task-meta">
                    Assigned to: ${task.full_name}
                    <span>Due: ${task.deadline}</span>
                </div>

            </div>
            `;

            container.insertAdjacentHTML("beforeend", card);
        });

    })
    .catch(() => console.log("Report load failed"));
}


//Load Profile
document.addEventListener("DOMContentLoaded", loadProfile);

function loadProfile(){

    fetch("../backend/getProfile.php")
    .then(res => res.json())
    .then(user => {

        if(user.error) return;

        document.getElementById("profileName").textContent = user.full_name;
        document.getElementById("profileEmail").textContent = user.email;
        document.getElementById("profileCode").textContent = user.employee_code;
        document.getElementById("profileDept").textContent = user.department;
        document.getElementById("profileRole").textContent = user.role;

    })
    .catch(() => console.log("Profile load failed"));
}


//Load Sidebar

document.addEventListener("DOMContentLoaded", loadSidebar);

function loadSidebar(){

    fetch("../backend/getProfile.php")
    .then(res => res.json())
    .then(user => {

        if(user.error) return;

        // name
        document.getElementById("sidebarName").textContent =
            user.full_name;

        // role
        document.getElementById("sidebarRole").textContent =
            user.role.charAt(0).toUpperCase() + user.role.slice(1);

        // avatar initials
        const initials = user.full_name
            .split(" ")
            .map(n => n[0])
            .join("")
            .toUpperCase();

        document.getElementById("sidebarAvatar").textContent =
            initials;

    })
    .catch(() => console.log("Sidebar load failed"));
}
document.addEventListener("DOMContentLoaded", loadDashboardStats);

function loadDashboardStats(){

    fetch("../backend/getDashboard.php", {
        credentials:"include"
    })
    .then(res => res.json())
    .then(data => {

        // percentage text
        document.getElementById("progressPercent")
            .textContent = data.percent + "%";

        // progress bar width
        document.getElementById("progressBar")
            .style.width = data.percent + "%";

    })
    .catch(() => console.log("Dashboard stats failed"));
}


//creating Task from admin side
document.getElementById("createTaskForm").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../backend/createTask.php", {
        method:"POST",
        credentials:"include",
        body:formData
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.status === "success"){
            alert("Task Created ✅");

            closeTaskModal();

            // reload task list automatically
            loadTasks();
        }else{
            alert(data.message);
        }

    })
    .catch(()=>alert("Server error"));
});


//DD in Taskmodal
function loadEmployeesForDropdown(){

    fetch("../backend/getemp.php", {
        credentials:"include"
    })
    .then(res=>res.json())
    .then(data=>{

        const select = document.getElementById("employeeSelect");
        select.innerHTML = '<option value="">Select Employee</option>';

        data.forEach(emp=>{
            if(emp.role === "employee"){
                select.innerHTML +=
                    `<option value="${emp.user_id}">
                        ${emp.full_name}
                     </option>`;
            }
        });

    });
}


/* OPEN EDIT */
document.addEventListener("click", function(e){

    if(e.target.classList.contains("edit")){

        const card = e.target.closest(".task-card");
        const taskId = card.dataset.id;

        fetch("../backend/getSingleTask.php?task_id="+taskId,{
            credentials:"include"
        })
        .then(res=>res.json())
        .then(task=>{

            document.getElementById("editTaskId").value = task.task_id;
            document.getElementById("editTitle").value = task.title;
            document.getElementById("editDescription").value = task.description;
            document.getElementById("editPriority").value = task.priority;
            document.getElementById("editStatus").value = task.status;
            document.getElementById("editDeadline").value = task.deadline;

            document
              .getElementById("editTaskModal")
              .classList.add("active");
        });
    }
});

function closeEditModal(){
    document.getElementById("editTaskModal")
        .classList.remove("active");
}


document
.getElementById("editTaskForm")
.addEventListener("submit", function(e){

    e.preventDefault();

    const formData = new FormData(this);

    fetch("../backend/updateTask.php",{
        method:"POST",
        credentials:"include",
        body:formData
    })
    .then(res=>res.json())
    .then(data=>{

        if(data.status==="success"){
            closeEditModal();
            loadTasks(); // reload list
        }else{
            alert(data.message);
        }
    });
});


document.addEventListener("DOMContentLoaded", loadRecentTasks);

function loadRecentTasks(){

    fetch("../backend/gettasks.php", {
        credentials: "include"
    })
    .then(res => res.json())
    .then(tasks => {

        const container =
            document.getElementById("recentTasksContainer");

        if(!container) return;

        container.innerHTML = "";

        // show only latest 3 tasks
        tasks.slice(0,3).forEach(task => {

            const card = `
            <div class="emp-task">

                <div>
                    <h3>${task.title}</h3>

                    <p>${task.description ?? ""}</p>

                    <small>
                        Deadline: ${task.deadline}
                    </small>
                </div>

                <div class="badges">
                    <span class="priority ${task.priority}">
                        ${task.priority}
                    </span>

                    <span class="status ${task.status}">
                        ${formatStatus(task.status)}
                    </span>
                </div>

            </div>
            `;

            container.insertAdjacentHTML("beforeend", card);
        });

    })
    .catch(() => console.log("Failed to load recent tasks"));
}


/* prettier status text */
function formatStatus(status){

    if(status === "progress") return "In Progress";
    if(status === "pending") return "Pending";
    if(status === "completed") return "Completed";
    if(status === "overdue") return "Overdue";

    return status;
}


function logout(){

    fetch("../backend/logout.php", {
        method: "POST",
        credentials: "include"
    })
    .then(res => res.json())
    .then(data => {

        if(data.status === "success"){
            // redirect to login page
            window.location.href = "../login.html";
        }

    })
    .catch(err => console.log("Logout error:", err));
}




function openPasswordModal(){
    document.getElementById("passwordModal").style.display="flex";
}

function closePasswordModal(){
    document.getElementById("passwordModal").style.display="none";
}


/* submit password change */
document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("changePasswordForm");
    if(!form) return;

    form.addEventListener("submit", function(e){

        e.preventDefault();

        const formData = new FormData(this);

        fetch("../backend/changePassword.php",{
            method:"POST",
            credentials:"include",
            body:formData
        })
        .then(res=>res.json())
        .then(data=>{

            if(data.status==="success"){
                alert("Password updated ✅");
                closePasswordModal();
                form.reset();
            }else{
                alert(data.message);
            }
        });
    });
});

/* ===============================
   OPEN MODALS
================================*/

