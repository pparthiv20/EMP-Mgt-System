<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Admin Dashboard</title>

<style>

/* ===============================
   REPORT CONTAINER
================================*/
.reports-container{
    max-width:1100px;
    margin-top:30px;
}

/* ===============================
   TOP STATS GRID
================================*/
.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.stat-card{
    padding:22px;
    border-radius:16px;
    color:#fff;
    border:1px solid rgba(255,255,255,.08);
}

.stat-card p{
    opacity:.85;
    margin-bottom:10px;
}

.stat-card h2{
    font-size:32px;
    font-weight:700;
}

/* CARD COLORS */
.stat-card.blue{
    background:linear-gradient(135deg,#0f3e57,#0a2e47);
}

.stat-card.purple{
    background:linear-gradient(135deg,#3a1f57,#2a1742);
}

.stat-card.green{
    background:linear-gradient(135deg,#0d4b3a,#08382b);
}

.stat-card.indigo{
    background:linear-gradient(135deg,#1f2f5a,#192447);
}

.stat-card.orange{
    background:linear-gradient(135deg,#5a3a16,#3f280f);
}

.stat-card.red{
    background:linear-gradient(135deg,#5a1a2b,#3f1220);
}

/* ===============================
   ANALYTICS CARD
================================*/
.analytics-card{
    background:linear-gradient(145deg,#06152b,#020c1f);
    border-radius:18px;
    padding:30px;
    border:1px solid rgba(0,255,255,.08);
}

.analytics-card h3{
    margin-bottom:25px;
    font-size:22px;
}

/* PROGRESS ROW */
.progress-row{
    display:flex;
    justify-content:space-between;
    margin-bottom:12px;
    color:#9fb3d9;
}

.percent{
    color:#19d4ff;
    font-size:34px;
    font-weight:600;
}

/* PROGRESS BAR */
.progress-bar{
    width:100%;
    height:18px;
    background:#1b2435;
    border-radius:20px;
    overflow:hidden;
    margin-bottom:30px;
}

.progress-fill{
    width:38%;
    height:100%;
    background:linear-gradient(90deg,#19d4ff,#2563ff);
    border-radius:20px;
}

/* COMPLETION STATS */
.completion-stats{
    display:flex;
    justify-content:space-around;
    text-align:center;
    border-top:1px solid rgba(255,255,255,.06);
    padding-top:25px;
}

.completion-stats p{
    color:#9fb3d9;
    margin-top:6px;
}

/* TEXT COLORS */
.green-text{ color:#22ff9c; }
.blue-text{ color:#4ea1ff; }
.yellow-text{ color:#ffd000; }

/* ===============================
   OVERDUE SECTION
================================*/
.overdue-section{
    margin-top:40px;
    padding:28px;
    border-radius:18px;
    border:1px solid rgba(255,60,60,.15);
    background:linear-gradient(145deg,#081427,#050c1f);
}

/* HEADER */
.overdue-header{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:20px;
}

.overdue-header h2{
    font-size:24px;
}

.count{
    background:#2b0f17;
    color:#ff4d5a;
    padding:6px 12px;
    border-radius:20px;
    font-size:14px;
}

/* ===============================
   OVERDUE TASK CARD
================================*/
.overdue-card{
    background:linear-gradient(145deg,#1a1323,#120b18);
    border-radius:14px;
    padding:22px;
    border:1px solid rgba(255,60,60,.25);
    margin-bottom:14px;
}

/* TOP */
.overdue-card .task-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

.overdue-card h3{
    font-size:20px;
}

/* DESCRIPTION */
.task-desc{
    color:#9fb3d9;
    margin-bottom:12px;
    line-height:1.5;
}

/* META */
.overdue-card .task-meta{
    color:#7f93b5;
    font-size:14px;
}

.overdue-card .task-meta span{
    margin-left:15px;
}

/* PRIORITY */
.priority.high{
    background:#2b0f17;
    color:#ff4d5a;
    padding:6px 12px;
    border-radius:6px;
    font-size:13px;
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
                <h1>Reports and analytics</h1>
                <p>Create, assign, and track tasks across your team.</p>
            </div>
    
            <button class="create-btn">+ Generate Report</button>
        </div>

        <div class="reports-container">

    <!-- TOP STATS -->
    <div class="stats-grid">

        <div class="stat-card blue">
            <p>Employees</p>
            <h2 id="empCount">0</h2>
        </div>

        <div class="stat-card purple">
            <p>Total Tasks</p>
            <h2 id="totalTasks">0</h2>
        </div>

        <div class="stat-card green">
            <p>Completed</p>
            <h2 id="completedTasks">0</h2>
        </div>

        <div class="stat-card indigo">
            <p>In Progress</p>
            <h2 id="progressTasks">0</h2>
        </div>

        <div class="stat-card orange">
            <p>Pending</p>
            <h2 id="pendingTasks">0</h2>
        </div>

        <div class="stat-card red">
            <p>Overdue</p>
            <h2 id="overdueTasks">0</h2>
        </div>

    </div>


    <!-- OVERALL TASK COMPLETION -->
    <div class="analytics-card">

        <h3>Overall Task Completion</h3>

        <div class="progress-row">
            <span>Completion Rate</span>
            <span class="percent" id="completionRate">0%</span>
        </div>

        <div class="progress-bar">
            <div class="progress-fill" id="progressBar"></div>
        </div>

        <div class="completion-stats">
            <div>
                <h2 class="green-text" id="completedStat">0</h2>
                <p>Completed</p>
            </div>

            <div>
                <h2 class="blue-text" id="progressStat">0</h2>
                <p>In Progress</p>
            </div>

            <div>
                <h2 class="yellow-text" id="pendingStat">0</h2>
                <p>Pending</p>
            </div>
        </div>

    </div>

</div>
<div class="overdue-section">

    <!-- HEADING -->
    <div class="overdue-header">
        <h2>Overdue Tasks</h2>
        <span class="count" id="overdueCount">0</span>

    </div>

    <!-- TASK CARD -->
    <div id="overdueContainer"></div>

</div>
    </section>
</div>
</body>
<script src="../js/script.js"></script>
</html>
