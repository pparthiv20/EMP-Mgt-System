<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../style.css">
<title>Admin Dashboard</title>

<style>

/* ===============================
   PROFILE WRAPPER
================================*/
.profile-wrapper{
    max-width:1100px;
    margin-top:30px;
    display:grid;
    grid-template-columns:320px 1fr;
    gap:30px;
}

/* ===============================
   LEFT PROFILE CARD
================================*/
.profile-card{
    background:linear-gradient(145deg,#06152b,#020c1f);
    border-radius:18px;
    padding:40px 20px;
    text-align:center;
    border:1px solid rgba(0,255,255,.08);
    height:max-content;
}

.profile-avatar{
    width:120px;
    height:120px;
    margin:auto;
    border-radius:50%;
    background:linear-gradient(135deg,#19d4ff,#1d6bff);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:42px;
    font-weight:600;
    margin-bottom:20px;
}

.profile-card h2{
    margin:10px 0 5px;
}

.profile-card .role{
    color:#9fb3d9;
    margin-bottom:18px;
}

/* STATUS */
.profile-card .status{
    background:#063b2a;
    color:#28ff9c;
    padding:10px 18px;
    border-radius:10px;
    font-size:14px;
}

/* ===============================
   RIGHT INFO PANEL
================================*/
.info-panel{
    background:linear-gradient(145deg,#06152b,#020c1f);
    border-radius:18px;
    padding:30px;
    border:1px solid rgba(0,255,255,.08);
}

/* INFO BOX */
.info-box{
    display:flex;
    align-items:center;
    gap:18px;
    padding:18px;
    margin-bottom:18px;
    border-radius:14px;
    background:rgba(255,255,255,.04);
}

.icon{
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

.label{
    color:#8fa3c4;
    font-size:14px;
    margin-bottom:3px;
}

.info-box h4{
    margin:0;
}

/* ===============================
   SECURITY PANEL
================================*/
.security-panel{
    margin-top:30px;
    background:linear-gradient(145deg,#06152b,#020c1f);
    border-radius:18px;
    padding:28px;
    border:1px solid rgba(0,255,255,.08);
}

.panel-title{
    margin-bottom:20px;
    font-size:22px;
}

/* SECURITY ITEM */
.security-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px;
    margin-bottom:18px;
    border-radius:14px;
    background:rgba(255,255,255,.04);
    cursor: pointer;
}

.sec-left{
    display:flex;
    align-items:center;
    gap:16px;
}

.sec-icon{
    width:46px;
    height:46px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

/* ICON COLORS */
.sec-icon.lock{
    background:#0f2a3f;
    color:#19d4ff;
}

.sec-icon.success{
    background:#0f3b2c;
    color:#28ff9c;
}

.security-item h4{
    margin:0;
}

.security-item p{
    margin:3px 0 0;
    color:#8fa3c4;
    font-size:14px;
}

.arrow{
    color:#19d4ff;
    font-size:20px;
}
/* ===============================
   PASSWORD MODAL
================================*/
.task-modal{
    position:fixed;
    inset:0;
    background:rgba(2,12,28,.75);
    backdrop-filter:blur(6px);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}

/* show modal */
.task-modal.show{
    display:flex;
}

/* modal box */
.task-modal-content{
    width:520px;
    max-width:90%;
    padding:35px;
    border-radius:20px;
    background:linear-gradient(145deg,#071a2e,#041425);
    border:1px solid rgba(255,255,255,.08);
    box-shadow:
        0 20px 60px rgba(0,0,0,.6),
        inset 0 0 0 1px rgba(255,255,255,.03);
    animation:modalPop .25s ease;
}

/* animation */
@keyframes modalPop{
    from{
        transform:translateY(20px) scale(.96);
        opacity:0;
    }
    to{
        transform:translateY(0) scale(1);
        opacity:1;
    }
}

/* header */
.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.modal-header h2{
    font-size:24px;
}

.modal-header span{
    cursor:pointer;
    font-size:22px;
    opacity:.7;
    transition:.2s;
}

.modal-header span:hover{
    opacity:1;
    transform:scale(1.1);
}

/* ===============================
   FORM
================================*/
#changePasswordForm{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

/* inputs */
#changePasswordForm input{
    width:100%;
    padding:14px 16px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,.08);
    background:#081a2f;
    color:white;
    outline:none;
    transition:.25s;
}

#changePasswordForm input:focus{
    border-color:#20d4ff;
    box-shadow:0 0 0 2px rgba(32,212,255,.15);
}

/* make confirm password full width */
#changePasswordForm input[name="confirm_password"]{
    grid-column:span 2;
}

/* button */
#changePasswordForm button{
    grid-column:span 2;
    margin-top:10px;
    padding:14px;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    color:white;
    background:linear-gradient(90deg,#1ec8ff,#2563ff);
    transition:.25s;
}

#changePasswordForm button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(37,99,255,.35);
}

/* ===============================
   LOGIN ACTIVITY CARD
================================*/
.security-item-lastlogin{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:22px;
    border-radius:16px;
    background:linear-gradient(145deg,#071a2e,#041425);
    border:1px solid rgba(255,255,255,.06);
    margin-top:18px;
    transition:.25s ease;
}

/* hover effect same feel */
.security-item-lastlogin:hover{
    transform:translateY(-3px);
    border-color:rgba(32,212,255,.35);
    box-shadow:0 10px 25px rgba(0,0,0,.45);
}

/* left section */
.security-item-lastlogin .sec-left{
    display:flex;
    align-items:center;
    gap:16px;
}

/* icon box */
.security-item-lastlogin .sec-icon{
    width:48px;
    height:48px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

/* success icon style */
.security-item-lastlogin .sec-icon.success{
    background:#0f3b2c;
    color:#22ff9c;
}

/* text */
.security-item-lastlogin h4{
    margin:0;
    font-size:16px;
    font-weight:600;
}

.security-item-lastlogin p{
    margin-top:4px;
    color:#8fa3c4;
    font-size:14px;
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
                <h1>Profile</h1>
                <p>Create, assign, and track tasks across your team.</p>
            </div>
    
            <button class="create-btn">+ Create Task</button>
        </div>
        
        <div class="profile-wrapper">

    <!-- LEFT PROFILE CARD -->
    <!-- <div class="profile-card">

        <div class="profile-avatar">SC</div>

        <h2>Sarah Chen</h2>
        <p class="role">Admin</p>

        <span class="status">Active</span>

    </div> -->
    <div class="profile-card">
        <div class="profile-avatar" id="empAvatar">--</div>
        <h2 id="empProfileName">---</h2>
        <p class="role" id="empProfileRole">---</p>
        <span class="status" id="empProfileStatus">---</span>
    </div>


    <!-- RIGHT INFO PANEL -->
    <div class="info-panel">

        <div class="info-box">
            <div class="icon">👤</div>
            <div>
                <p class="label">Full Name</p>
                <h4 id="profileName">--</h4>
            </div>
        </div>

        <div class="info-box">
            <div class="icon">✉</div>
            <div>
                <p class="label">Email Address</p>
                <h4 id="profileEmail">--</h4>
            </div>
        </div>

        <div class="info-box">
            <div class="icon">🪪</div>
            <div>
                <p class="label">Employee ID</p>
                <h4 id="profileCode">--</h4>
            </div>
        </div>

        <div class="info-box">
            <div class="icon">🏢</div>
            <div>
                <p class="label">Department</p>
                <h4 id="profileDept">--</h4>
            </div>
        </div>

        <div class="info-box">
            <div class="icon">💼</div>
            <div>
                <p class="label">Role</p>
                <h4 id="profileRole">--</h4>
            </div>
        </div>

    </div>
    <div class="security-panel">

    <h3 class="panel-title">Security</h3>

    <!-- Change Password -->
    <div class="security-item" onclick="openPasswordModal()">
    <div class="sec-left">
        <div class="sec-icon lock">🔒</div>

        <div>
            <h4>Change Password</h4>
            <p>Update your account password</p>
        </div>
    </div>

    <span class="arrow">→</span>
    </div>
    <!-- Login Activity -->
    <div class="security-item-lastlogin">
        <div class="sec-left">
            <div class="sec-icon success">✓</div>

            <div>
                <h4>Login Activity</h4>
                <p id="loginTime">Last login: --</p>

            </div>
        </div>
    </div>
</div>
</div>
</section>
</div>
<div class="task-modal" id="passwordModal">

    <div class="task-modal-content">

        <div class="modal-header">
            <h2>Change Password</h2>
            <span onclick="closePasswordModal()">✕</span>
        </div>

        <form id="changePasswordForm">

            <input type="password" name="current_password"
                   placeholder="Current Password" required>

            <input type="password" name="new_password"
                   placeholder="New Password" required>

            <input type="password" name="confirm_password"
                   placeholder="Confirm Password" required>

            <button type="submit" class="create-btn">
                Update Password
            </button>

        </form>

    </div>
</div>
</body>
<script src="../js/script.js"></script>
<script src="../js/profile.js"></script>
</html>
