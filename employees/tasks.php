<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Employee Tasks</title>
<style>
/* ===============================
   EMPLOYEE TASK PAGE
================================*/
.employee-tasks{
    max-width:1200px;
    margin:auto;
}

/* HEADER */
.employee-tasks h1{
    font-size:32px;
}

.employee-tasks p{
    color:#94a3b8;
    margin-top:6px;
}

/* ===============================
   FILTER BAR
================================*/
.employee-tasks .emp-task-filters{
    display:flex;
    gap:20px;
    margin:30px 0;
}

.employee-tasks .task-search{
    flex:1;
    padding:14px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,.08);
    background:#081a2f;
    color:#fff;
}

.employee-tasks .status-filter{
    padding:14px 20px;
    border-radius:12px;
    border:1px solid #0ea5e9;
    background:transparent;
    color:#fff;
    cursor:pointer;
}

/* ===============================
   TASK CARD
================================*/
.employee-tasks .emp-task-card{
    background:#071a2e;
    padding:26px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,.05);
    margin-bottom:25px;
}

.employee-tasks .task-top{
    display:flex;
    justify-content:space-between;
    gap:20px;
}

.employee-tasks .task-top p{
    margin:10px 0;
    color:#9fb3c8;
}

/* META */
.employee-tasks .task-meta{
    color:#7f93b5;
    font-size:14px;
    margin-top:10px;
}

.employee-tasks .task-meta span{
    margin-right:20px;
}

/* RIGHT BADGES */
.employee-tasks .right-badges span{
    display:block;
    margin-bottom:10px;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    text-align:center;
}

/* PRIORITY */
.employee-tasks .priority.high{
    /* background:#3b0b12; */
    color:#ff6b6b;
}

.employee-tasks .priority.medium{
    /* background:#3a2a05; */
    color:#ffd000;
}

/* STATUS */
.employee-tasks .status.progress{
    /* background:#0c3d66; */
    color:#3ba4ff;
}

.employee-tasks .status.pending{
    /* background:#3a2a05; */
    color:#ffd000;
}

/* OVERDUE */
.employee-tasks .badge.overdue{
    /* background:#3b0b12; */
    color:#ff5c5c;
    padding:4px 8px;
    border-radius:6px;
    font-size:12px;
    margin-left:10px;
}

/* ===============================
   ACTION BUTTONS
================================*/
.employee-tasks .task-actions{
    margin-top:20px;
    display:flex;
    gap:15px;
}

.employee-tasks .view-btn{
    padding:12px 18px;
    border-radius:10px;
    background:#1e293b;
    color:#fff;
    border:none;
    cursor:pointer;
}

.employee-tasks .complete-btn{
    padding:12px 18px;
    border-radius:10px;
    background:#064e3b;
    color:#22ff9c;
    border:none;
    cursor:pointer;
}
.employee-tasks .status-filter{
    padding:14px 20px;
    border-radius:12px;
    border:1px solid #0ea5e9;
    background:#081a2f;
    color:#fff;
    cursor:pointer;
    outline:none;
    appearance:none;        /* removes default arrow */
    min-width:160px;
}

/* custom dropdown arrow */
.employee-tasks .status-filter{
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5'/%3E%3C/svg%3E");
    background-repeat:no-repeat;
    background-position:right 12px center;
    background-size:18px;
    padding-right:40px;
}

.complete-btn:disabled{
    background:#063d2c;
    color:#22c55e;
    cursor:default;
    opacity:.9;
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
            <strong id="sidebarName">---</strong><br>
            <small id="sidebarRole">---</small>
        </div>
    </div>

    <div class="menu">
        <a href="dashboard.php" class="menu-item">🏠 Dashboard</a>
        <a href="profile.php" class="menu-item">👤 Profile</a>
        <a href="tasks.php" class="menu-item active">✅ Tasks</a>
    </div>

    <div class="logout">
        <button class="logout-btn" onclick="logout()">↩ Logout</button>
    </div>
</div>

<!-- ===== MAIN ===== -->
 <div class="main">

<section class="employee-tasks">

    <!-- HEADER -->
    <div class="emp-task-header">
        <h1>My Tasks</h1>
        <p>Manage and track your assigned tasks.</p>
    </div>

    <!-- SEARCH + FILTER -->
    <div class="emp-task-filters">

        <input type="text" placeholder="Search tasks..." class="task-search">

        <select class="status-filter">
            <option value="all">All Status</option>
            <option value="progress">In Progress</option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
            <option value="overdue">Overdue</option>
        </select>


    </div>

    <div class="taskContainer">
    </div>
</section>
</div>

<script src="../js/profile.js"></script>
<script src="../js/emptask.js"></script>
<script src="../js/script.js"></script>
</body>
</html>
