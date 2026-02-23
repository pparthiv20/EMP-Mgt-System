<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Employee Dashboard</title>
<style>
/* ===============================
   EMPLOYEE DASHBOARD
================================*/
.employee-dashboard{
    max-width:1200px;
    margin:auto;
}

/* HEADER */
.employee-dashboard .emp-header h1{
    font-size:32px;
}

.employee-dashboard .emp-header p{
    color:#94a3b8;
    margin-top:6px;
}

/* ===============================
   STATS GRID
================================*/
.employee-dashboard .emp-stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
    margin:30px 0;
}

.employee-dashboard .emp-card{
    padding:28px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,.05);
}

.employee-dashboard .emp-card .icon{
    font-size:22px;
    margin-bottom:15px;
    opacity:.9;
}

.employee-dashboard .emp-card p{
    color:#9fb3c8;
}

.employee-dashboard .emp-card h2{
    font-size:34px;
    margin-top:6px;
}

/* CARD COLORS */
.employee-dashboard .blue{
    background:linear-gradient(135deg,#0f3b5f,#0a4d6e);
}

.employee-dashboard .green{
    background:linear-gradient(135deg,#064e3b,#065f46);
}

.employee-dashboard .orange{
    background:linear-gradient(135deg,#5a3a0a,#7c4a10);
}

.employee-dashboard .red{
    background:linear-gradient(135deg,#5a1a2b,#3f1220);
}

/* ===============================
   RECENT TASKS
================================*/
.employee-dashboard .recent-tasks{
    background:#071a2e;
    padding:28px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,.05);
}

.employee-dashboard .recent-tasks h2{
    margin-bottom:20px;
}

/* TASK ITEM */
.employee-dashboard .emp-task{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:22px;
    border-radius:14px;
    background:#0b223d;
    margin-bottom:15px;
}

.employee-dashboard .emp-task p{
    color:#9fb3c8;
    margin:6px 0;
}

.employee-dashboard .emp-task small{
    color:#7f93b5;
}

/* BADGES */
.employee-dashboard .badges span{
    margin-left:10px;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
}

/* PRIORITY */
.employee-dashboard .priority.high{
    background:#3b0b12;
    color:#ff6b6b;
}

.employee-dashboard .priority.medium{
    background:#3a2a05;
    color:#ffd000;
}

/* STATUS */
.employee-dashboard .status.progress{
    background:#0c3d66;
    color:#3ba4ff;
}

.employee-dashboard .status.pending{
    background:#3a2a05;
    color:#ffd000;
}

.employee-dashboard .status.completed{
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
            <strong id="sidebarName">---</strong><br>
            <small id="sidebarRole">---</small>
        </div>
    </div>

    <div class="menu">
        <a href="dashboard.php" class="menu-item active">🏠 Dashboard</a>
        <a href="profile.php" class="menu-item">👤 Profile</a>
        <a href="tasks.php" class="menu-item">✅ Tasks</a>
    </div>

    <div class="logout">
        <button class="logout-btn" onclick="logout()">↩ Logout</button>
    </div>
</div>

<!-- ===== MAIN ===== -->
 <div class="main">

<section class="employee-dashboard">

    <!-- HEADER -->
    <div class="emp-header">
        <div>
            <h1 id="welcomeText">Welcome back, Michael! 👋</h1>
            <p>Here's your task overview for today.</p>
        </div>
    </div>

    <!-- STATS -->
    <!-- STATS -->
<div class="emp-stats">

    <div class="emp-card blue">
        <div class="icon">📋</div>
        <p>Total Tasks</p>
        <h2 id="totalTasks">0</h2>
    </div>

    <div class="emp-card green">
        <div class="icon">✅</div>
        <p>Completed</p>
        <h2 id="completedTasks">0</h2>
    </div>

    <div class="emp-card orange">
        <div class="icon">⏱</div>
        <p>Pending</p>
        <h2 id="pendingTasks">0</h2>
    </div>

    <div class="emp-card red">
        <div class="icon">⚠</div>
        <p>Overdue</p>
        <h2 id="overdueTasks">0</h2>
    </div>

</div>



    <!-- RECENT TASKS -->
    <div class="recent-tasks">

        <h2>Recent Tasks</h2>

        <!-- TASK -->
        <div id="recentTasksContainer"></div>
    </div>

</section>
</div>
<script src="../js/profile.js"></script>
<script src="../js/emptask.js"></script>
<script src="../js/script.js"></script>
</body>
</html>
