<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Admin Dashboard</title>
<style>
    /* ===============================
   STATS CARDS
================================*/
.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin:25px 0;
}

.cards .card{
    padding:25px;
    border-radius:16px;
    border:1px solid rgba(255,255,255,.05);
}

.cards .card h3{
    color:#9fb3c8;
    font-weight:500;
    margin-bottom:10px;
}

.number{
    font-size:32px;
    font-weight:700;
}

/* CARD COLORS */
.purple{
    background:linear-gradient(135deg,#3a1c71,#4a235a);
}

.blue{
    background:linear-gradient(135deg,#0f3b5f,#0a4d6e);
}

.green{
    background:linear-gradient(135deg,#064e3b,#065f46);
}

.orange{
    background:linear-gradient(135deg,#5a3a0a,#7c4a10);
}

/* ===============================
   CONTENT GRID
================================*/
.content{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:25px;
}

/* PANEL */
.panel{
    background:#071a2e;
    border-radius:16px;
    padding:25px;
    border:1px solid rgba(255,255,255,.05);
}

.panel h2{
    margin-bottom:20px;
}

/* ===============================
   PROGRESS BAR
================================*/
.progress{
    height:10px;
    background:#0e223b;
    border-radius:10px;
    overflow:hidden;
    margin:12px 0 25px;
}

.progress div{
    height:100%;
    width:38%;
    background:linear-gradient(90deg,#20d4ff,#2563ff);
}

/* STATUS COUNTS */
.status{
    display:flex;
    justify-content:space-between;
    margin-top:10px;
}

.completed{
    color:#22c55e;
}

.pending2{
    color:#facc15;
}

.overdue{
    color:#ff5c5c;
}

/* ===============================
   QUICK ACTIONS
================================*/
.action{
    padding:18px;
    border-radius:12px;
    margin-bottom:15px;
}

.action strong{
    display:block;
    margin-bottom:4px;
}

.action span{
    color:#9fb3c8;
    font-size:14px;
}

.action.blue{
    background:#0c2f4f;
    cursor: pointer;
}
.action.blue:hover{
    transform:translateY(-3px);
    border-color:rgba(32,212,255,.35);
    box-shadow:0 10px 25px rgba(0,0,0,.45);
}

.action.purple{
    background:#40204d;
    cursor: pointer;
}
.action.purple:hover{
    transform:translateY(-3px);
    border-color:#c38cd9;
    box-shadow:0 10px 25px rgba(0,0,0,.45);
}

.action.green{
    background:#064e3b;
    cursor: pointer;
}

/* ===============================
   RECENT TASK SECTION
================================*/
.dashboard-section{
    margin-top:40px;
    padding:25px;
    border-radius:16px;
    background:#071a2e;
    border:1px solid rgba(255,255,255,.05);
}

.section-title{
    margin-bottom:20px;
}

/* TASK UPDATE */
.task-update{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px;
    margin-bottom:15px;
    border-radius:12px;
    background:#0b223d;
}

/* STATUS BADGES */
.status.progress{
    background:#0c3d66;
    color:#3ba4ff;
    padding:6px 12px;
    border-radius:8px;
}

.status.completed{
    background:#063d2c;
    color:#22c55e;
    padding:6px 12px;
    border-radius:8px;
}

.status.pending{
    background:#3a2a05;
    color:#ffd000;
    padding:6px 12px;
    border-radius:8px;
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

<h1>Admin Dashboard</h1>
<div class="subtitle">Overview of your team's performance and tasks.</div>

<!-- CARDS -->
<div class="cards">
    <div class="card purple">
        <h3>Total Employees</h3>
        <div class="number">4</div>
    </div>

    <div class="card blue">
        <h2>Total Tasks</h2>
        <div class="number">8</div>
    </div>

    <div class="card green">
        <h2>Completed</h2>
        <div class="number">3</div>
    </div>

    <div class="card orange">
        <h2>Pending</h2>
        <div class="number">3</div>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- LEFT -->
    <div class="panel">
        <h2>Task Completion Rate</h2>
        <p>Overall Progress <span id="progressPercent">0%</span></p>
        <div class="progress">
            <div id="progressBar"></div>
        </div>


        <div class="status">
            <div class="completed">
                <h3>3</h3>
                Completed
            </div>
            <div class="pending2">
                <h3>3</h3>
                Pending
            </div>
            <div class="overdue">
                <h3>4</h3>
                Overdue
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="panel">
        <h2>Quick Actions</h2>

        <div class="action blue" onclick="openTaskModal()">
            <strong>Create New Task</strong>
            <span>Assign tasks to employees</span>
        </div>

        <div class="action purple" onclick="openEmployeeModal()">
            <strong>Add Employee</strong>
            <span>Register new team member</span>
        </div>

        <div class="action green">
            <strong>View Reports</strong>
            <span>Analyze team performance</span>
        </div>

    </div>

</div>
<section class="dashboard-section">

    <h2 class="section-title">Recent Task Updates</h2>

    <div class="task-update">
        <div>
            <h3>Design Homepage Mockup</h3>
            <p>Assigned to: Michael Roberts</p>
            <small>Deadline: 2/5/2026</small>
        </div>
        <span class="status progress">In Progress</span>
    </div>

    <div class="task-update">
        <div>
            <h3>Update User Dashboard</h3>
            <p>Assigned to: Emily Thompson</p>
            <small>Deadline: 1/28/2026</small>
        </div>
        <span class="status completed">Completed</span>
    </div>

    <div class="task-update">
        <div>
            <h3>Conduct User Research</h3>
            <p>Assigned to: Michael Roberts</p>
            <small>Deadline: 2/10/2026</small>
        </div>
        <span class="status pending">Pending</span>
    </div>

</section>
</div>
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
<div class="task-modal" id="employeeModal">

    <div class="task-modal-content">

        <div class="modal-header">
            <h2>Add Employee</h2>
            <span class="close-modal" onclick="closeEmployeeModal()">✕</span>
        </div>

        <form id="addEmployeeForm" method ="post">

            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>

                <!-- <div class="form-group">
                    <label>Employee ID</label>
                    <input type="text" name="employee_code" required>
                </div> -->
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="employee">Employee</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <button type="submit" class="create-btn">
                Add Employee
            </button>

        </form>

    </div>
</div>
<script src="../js/profile.js"></script>
<script src="../js/script.js"></script>
</body>
</html>
