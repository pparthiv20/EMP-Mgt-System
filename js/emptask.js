/* ===============================
   PAGE LOAD
================================*/
document.addEventListener("DOMContentLoaded", () => {
    console.log("Employee task page loaded ✅");
    loadEmployeeTasks();
});


/* ===============================
   LOAD EMPLOYEE TASKS
================================*/
function loadEmployeeTasks(){

    console.log("Fetching employee tasks...");

    fetch("../backend/gettasks.php", {
        method: "GET",
        credentials: "include"
    })
    .then(response => {

        // check server response
        if(!response.ok){
            throw new Error("Server error: " + response.status);
        }

        return response.text(); // safer than json()
    })
    .then(text => {

        console.log("RAW RESPONSE:", text);

        let tasks;
        try{
            tasks = JSON.parse(text);
        }catch(e){
            console.error("JSON Parse Error ❌");
            return;
        }

        const container = document.querySelector(".taskContainer");

        if(!container){
            console.error("taskContainer not found ❌");
            return;
        }

        container.innerHTML = "";

        // no tasks case
        if(!Array.isArray(tasks) || tasks.length === 0){
            container.innerHTML =
                `<p style="color:#94a3b8">No tasks assigned.</p>`;
            return;
        }

        // render tasks
        tasks.forEach(task => {
                // decide what to show
        const actionButton =
        task.status === "completed"
        ? `<button class="complete-btn completed-btn" disabled>
                ✔ Completed
           </button>`
        : `<button class="complete-btn">
                ✔ Mark as Completed
           </button>`;

    const card = `
        <div class="emp-task-card" data-id="${task.task_id}">

            <div class="task-top">
                <div>
                    <h3>${task.title}</h3>
                    <p>${task.description ?? ""}</p>
                </div>

                <span class="status ${task.status}">
                    ${task.status}
                </span>
            </div>

            <div class="task-actions">
                <button class="view-btn">
                    View Details
                </button>

                <button class="complete-btn"
                    ${task.status === "completed" ? "disabled" : ""}>
                    ${
                        task.status === "completed"
                        ? "Completed ✔"
                        : "✔ Mark as Completed"
                    }
                </button>
            </div>

        </div>
    `;

    container.insertAdjacentHTML("beforeend", card);
});


    })
    .catch(error => {
        console.error("Fetch failed ❌", error);
    });
}


/* ===============================
   MARK TASK COMPLETED
================================*/
document.addEventListener("click", function(e){

    const btn = e.target.closest(".complete-btn");
    if(!btn) return;

    const card = btn.closest(".emp-task-card");
    if(!card) return;

    const taskId = card.dataset.id;

    console.log("Completing task:", taskId);

    fetch("../backend/completeTask.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "task_id=" + taskId
    })
    .then(res => res.json())
    .then(data => {

        console.log(data);

        if(data.status === "success"){

            // ✅ update UI instantly
            const statusEl = card.querySelector(".status");

            statusEl.className = "status completed";
            statusEl.textContent = "completed";

            btn.textContent = "Completed ✔";
            btn.disabled = true;
        }
        else{
            alert("Failed to update task");
        }
    })
    .catch(err => console.log("Update error:", err));
});


function loadEmployeeStats(){

    fetch("../backend/getEmployeeStats.php", {
        credentials:"include"
    })
    .then(res => res.json())
    .then(data => {

        console.log("Stats:", data);

        document.getElementById("totalTasks").textContent =
            data.total ?? 0;

        document.getElementById("completedTasks").textContent =
            data.completed ?? 0;

        document.getElementById("pendingTasks").textContent =
            data.pending ?? 0;

        document.getElementById("overdueTasks").textContent =
            data.overdue ?? 0;
    });
}


document.addEventListener("DOMContentLoaded", () => {
    loadEmployeeStats();
});
