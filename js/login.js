document.getElementById("loginForm").addEventListener("submit", function(e){

    e.preventDefault(); // stop page refresh

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const errorMsg = document.getElementById("errorMsg");

    errorMsg.textContent = "";

    // basic validation
    if(email === "" || password === ""){
        errorMsg.textContent = "Please fill all fields.";
        return;
    }

    // send data to PHP backend
    fetch("backend/login.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
    })
    .then(response => response.json())
    .then(data => {

        if(data.status === "success"){

            // save login time (optional)
            localStorage.setItem("lastLogin", new Date().toLocaleString());

            // role based redirect
            if(data.role === "admin"){
                window.location.href = "admin/dashboard.html";
            } 
            else if(data.role === "employee"){
                window.location.href = "employees/dashboard.html";
            }

        }else{
            errorMsg.textContent = data.message;
        }

    })
    .catch(() => {
        errorMsg.textContent = "Server error. Try again.";
    });

});
