<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Admin Dashboard</title>
<style>
/* ===== MAIN AREA ===== */
.main{
    margin-left:240px;   /* IMPORTANT */
    width:calc(100% - 240px);
    padding:35px;
}

/* ===== PAGE WRAPPER ===== */
.employee-grid{
    width:100%;
    max-width:1200px;
    margin:auto;
}

/* ===== HEADER ===== */
.task-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.task-header h1{
    font-size:32px;
}

.task-header p{
    color:#9bb3c9;
    margin-top:6px;
}

.create-btn{
    background:linear-gradient(135deg,#25c6ff,#2f6fff);
    border:none;
    padding:12px 20px;
    border-radius:12px;
    color:#fff;
    cursor:pointer;
    font-weight:600;
}

/* ===== FILTER BAR ===== */
.task-filters{
    display:flex;
    gap:18px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.search{
    flex:1;
    min-width:280px;
    padding:14px;
    border-radius:12px;
    border:1px solid #12324a;
    background:#08233a;
    color:#fff;
}

.filter{
    padding:14px;
    border-radius:12px;
    border:1px solid #12324a;
    background:#08233a;
    color:#fff;
}

/* ===== CARDS GRID ===== */
.emp-cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
    gap:25px;
}

/* ===== CARD ===== */
.card{
    background:linear-gradient(180deg,#071f34,#041829);
    padding:25px;
    border-radius:18px;
    border:1px solid #0d314b;
}

.card-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
}

.badge.active{
    background:#0e3d2e;
    color:#19ff9c;
}

.card h3{
    margin-bottom:6px;
}

.role{
    color:#00ffd0;
    font-size:14px;
}

.info{
    margin-top:15px;
    color:#a9c0d4;
    line-height:1.8;
}

/* ===== ACTION BUTTONS ===== */
.actions{
    margin-top:20px;
    display:flex;
    gap:15px;
}

.actions button{
    flex:1;
    padding:12px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:600;
}

.edit{
    background:#1b2f46;
    color:#fff;
}

.disable{
    background:#3a0f16;
    color:#ff4d4d;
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
        <button class="logout-btn" onclick="">↩ Logout</button>
    </div>
</div>

<!-- ===== MAIN ===== -->
<div class="main">

    <section class="task-page">
    <div class="employee-grid">
        <!-- HEADER -->
        <div class="task-header">
            <div>
                <h1>Employee Management</h1>
                <p>Create, assign, and track tasks across your team.</p>
            </div>
    
            <button type="submit" class="create-btn" onclick="openEmployeeModal()">+ Add Employee</button>
        </div>
    
        <!-- FILTER BAR -->
        <div class="task-filters">
    
            <input type="text" placeholder="Search Employee..." class="search">
    
            <!-- <select class="filter">
                <option>All Status</option>
                <option>Completed</option>
                <option>Pending</option>
                <option>In Progress</option>
            </select>
    
            <select class="filter">
                <option>All Employees</option>
            </select> -->
    
        </div>
        
        <!-- Employee cards -->
        <div class="emp-cards" id="employeeContainer">
            
        </div>

    </div>
    </section>
</div>

<!-- ADD EMPLOYEE MODAL -->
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
<script src="../js/addemp.js"></script>
<script src="../js/script.js"></script>

</body>
</html>