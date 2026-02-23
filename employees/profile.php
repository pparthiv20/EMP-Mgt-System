<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Employee Profile</title>
<style>
/* ===============================
   EMPLOYEE PROFILE
================================*/
.employee-profile{
    max-width:1200px;
    margin:auto;
}

/* HEADER */
.employee-profile .emp-profile-header h1{
    font-size:32px;
}

.employee-profile .emp-profile-header p{
    color:#94a3b8;
    margin-top:6px;
}

/* ===============================
   LAYOUT
================================*/
.employee-profile .emp-profile-wrapper{
    display:grid;
    grid-template-columns:320px 1fr;
    gap:30px;
    margin-top:30px;
}

/* ===============================
   LEFT CARD
================================*/
.employee-profile .emp-profile-card{
    background:linear-gradient(145deg,#06152b,#020c1f);
    border-radius:18px;
    padding:40px 20px;
    text-align:center;
    border:1px solid rgba(0,255,255,.08);
    height:max-content;
}

.employee-profile .emp-avatar{
    width:120px;
    height:120px;
    margin:auto;
    border-radius:50%;
    background:linear-gradient(135deg,#19d4ff,#1d6bff);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    font-weight:700;
    margin-bottom:20px;
}

.employee-profile .emp-profile-card h2{
    margin:10px 0 5px;
}

.employee-profile .emp-role{
    color:#9fb3d9;
    display:block;
    margin-bottom:20px;
}

.employee-profile .emp-status{
    display:inline-block;
    padding:10px 18px;
    border-radius:10px;
    background:#063b2a;
    color:#28ff9c;
}

/* ===============================
   RIGHT PANEL
================================*/
.employee-profile .emp-info-panel{
    background:linear-gradient(145deg,#06152b,#020c1f);
    border-radius:18px;
    padding:30px;
    border:1px solid rgba(0,255,255,.08);
}

.employee-profile .emp-info-panel h2{
    margin-bottom:25px;
}

/* INFO BOX */
.employee-profile .emp-info-box{
    display:flex;
    align-items:center;
    gap:18px;
    padding:20px;
    margin-bottom:18px;
    border-radius:14px;
    background:rgba(255,255,255,.04);
}

.employee-profile .emp-info-box .icon{
    width:46px;
    height:46px;
    border-radius:10px;
    background:#0f2a3f;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    color:#19d4ff;
}

.employee-profile .emp-info-box p{
    color:#8fa3c4;
    font-size:14px;
    margin-bottom:3px;
}

.employee-profile .emp-info-box h4{
    margin:0;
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
        <a href="profile.php" class="menu-item active">👤 Profile</a>
        <a href="tasks.php" class="menu-item">✅ Tasks</a>
    </div>

    <div class="logout">
        <button class="logout-btn" onclick="logout()">↩ Logout</button>
    </div>
</div>

<!-- ===== MAIN ===== -->
 <div class="main">

<section class="employee-profile">

    <!-- PAGE TITLE -->
    <div class="emp-profile-header">
        <h1>Profile</h1>
        <p>Manage your account information.</p>
    </div>

    <div class="emp-profile-wrapper">

        <!-- LEFT CARD -->

    <div class="emp-profile-card">
        <div class="emp-avatar" id="empAvatar">--</div>
        <h2 id="empProfileName">---</h2>
        <span class="emp-role" id="empProfileRole">---</span>
        <div class="emp-status" id="empProfileStatus">---</div>
    </div>


        <!-- RIGHT PANEL -->
        <div class="emp-info-panel">

            <h2>Personal Information</h2>

            <div class="emp-info-box">
                <div class="icon">👤</div>
                <div>
                    <p>Full Name</p>
                    <h4 id="empName">---</h4>
                </div>
            </div>

            <div class="emp-info-box">
                <div class="icon">✉</div>
                <div>
                    <p>Email Address</p>
                    <h4 id="empEmail">---</h4>
                </div>
            </div>

            <div class="emp-info-box">
                <div class="icon">🪪</div>
                <div>
                    <p>Employee ID</p>
                    <h4 id="empCode">---</h4>
                </div>
            </div>

            <div class="emp-info-box">
                <div class="icon">🏢</div>
                <div>
                    <p>Department</p>
                    <h4 id="empDept">---</h4>
                </div>
            </div>

            <div class="emp-info-box">
                <div class="icon">💼</div>
                <div>
                    <p>Role</p>
                    <h4 id="empRole">---</h4>
                </div>
            </div>

        </div>

    </div>

</section>
</div>

<script src="../js/profile.js"></script>
<script src="../js/script.js"></script>
</body>
</html>
