<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Admin Dashboard</title>

<style>

/* ===============================
   TASK PAGE WRAPPER
================================*/
.task-page{
    max-width:1100px;
    margin:auto;
}

/* ===============================
   HEADER
================================*/
.task-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.task-header p{
    color:#94a3b8;
    margin-top:6px;
}

/* ===============================
   FILTER BAR
================================*/
.task-filters{
    display:flex;
    gap:20px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.search{
    flex:1;
    min-width:260px;
}

/* ===============================
   TASK CARD
================================*/
.task-card{
    background:#071a2e;
    padding:25px;
    border-radius:16px;
    margin-bottom:25px;
    border:1px solid rgba(255,255,255,.05);
}

/* TOP SECTION */
.task-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

/* RIGHT BADGES CONTAINER */
.right-badges span{
    margin-left:10px;
}

/* DESCRIPTION */
.desc{
    color:#9fb3c8;
    margin:12px 0 18px;
    line-height:1.6;
}

/* META */
.task-meta{
    display:flex;
    gap:25px;
    color:#8aa0b8;
    margin-bottom:18px;
    font-size:14px;
}

/* ACTION BUTTONS */
.task-actions button{
    padding:10px 18px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    margin-right:10px;
    font-weight:600;
}

.edit{
    background:#1e293b;
    color:#fff;
}

.delete{
    background:#3b0b12;
    color:#ff5c5c;
}

/* ===============================
   BADGES
================================*/
.badge{
    margin-left:10px;
    padding:4px 8px;
    border-radius:6px;
    font-size:12px;
}

/* OVERDUE */
.badge.overdue{
    background:#3b0b12;
    color:#ff5c5c;
}

/* PRIORITY */
.priority{
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.priority.high{
    background:#3b0b12;
    color:#ff6b6b;
}

/* STATUS BADGES */
.status{
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.status.progress{
    background:#0c3d66;
    color:#3ba4ff;
}

.status.completed{
    background:#063d2c;
    color:#22c55e;
}


</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">

    <div class="logo">UX <span>Pacific</span></div>

    <div class="profile">
        <div class="avatar" id="sidebarAvatar">--</div>
        <div>
            <strong id="sidebarName">Loading...</strong><br>
            <small id="sidebarRole">--</small>
        </div>
    </div>

    <div class="menu">
        <a href="dashboard.php" class="menu-item active">🏠 Dashboard</a>
        <a href="tasks.php" class="menu-item">✅ Tasks</a>
        <a href="employees.php" class="menu-item">👥 Employees</a>
        <a href="reports.php" class="menu-item">📊 Reports</a>
        <a href="profile.php" class="menu-item">👤 Profile</a>
    </div>

    <div class="logout">
        <button class="logout-btn" onclick="logout()">↩ Logout</button>
    </div>
</div>

<!-- ===== MAIN ===== -->
<div class="main">

    <section class="task-page">

        <!-- HEADER -->
        <div class="task-header">
            <div>
                <h1>Task Management</h1>
                <p>Create, assign, and track tasks across your team.</p>
            </div>
    
            <button class="create-btn" onclick="openTaskModal()">+ Create Task</button>
        </div>
    
        <!-- FILTER BAR -->
        <div class="task-filters">
    
            <input type="text" placeholder="Search tasks..." class="search">
    
            <select class="filter">
                <option>All Status</option>
                <option>Completed</option>
                <option>Pending</option>
                <option>In Progress</option>
            </select>
    
            <select class="filter">
                <option>All Employees</option>
            </select>
    
        </div>
    
        <!-- TASK CARD -->
        <div id="taskContainer"></div>

    </section>
</div>

<!-- create TASK -->
<div class="task-modal" id="taskModal">

    <div class="task-modal-content">

        <div class="modal-header">
            <h2>Create New Task</h2>
            <span class="close-modal" onclick="closeTaskModal()">✕</span>
        </div>

        <form id="createTaskForm">

            <div class="form-group">
                <label>Task Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4"></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Assign Employee</label>
                    <select name="assigned_to" id="employeeSelect" required>
                        <option value="">Select Employee</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Priority</label>
                    <select name="priority">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="pending">Pending</option>
                        <option value="progress">In Progress</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Deadline</label>
                    <input type="date" name="deadline" required>
                </div>

            </div>

            <button type="submit" class="create-btn">Create Task</button>

        </form>

    </div>
</div>

<!-- EDIT TASK MODAL -->
<div class="task-modal" id="editTaskModal">

    <div class="task-modal-content">

        <div class="modal-header">
            <h2>Edit Task</h2>
            <span class="close-modal" onclick="closeEditModal()">✕</span>
        </div>

        <form id="editTaskForm">

            <input type="hidden" name="task_id" id="editTaskId">

            <div class="form-group">
                <label>Task Title</label>
                <input type="text" name="title" id="editTitle" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="editDescription"></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Priority</label>
                    <select name="priority" id="editPriority">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="editStatus">
                        <option value="pending">Pending</option>
                        <option value="progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Deadline</label>
                <input type="date" name="deadline" id="editDeadline">
            </div>

            <button type="submit" class="create-btn">Save Changes</button>

        </form>
    </div>
</div>

</body>
<script>

</script>
<script src="../js/script.js"></script>



</html>
