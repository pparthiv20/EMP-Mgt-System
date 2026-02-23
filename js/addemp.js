
function openEmployeeModal(){
    document
        .getElementById("employeeModal")
        .classList.add("active");
}

function closeEmployeeModal(){
    document
        .getElementById("employeeModal")
        .classList.remove("active");
}

/* close outside click */
document.addEventListener("click", function(e){
    const modal = document.getElementById("employeeModal");
    if(e.target === modal){
        closeEmployeeModal();
    }
});

/* ADD EMPLOYEE FORM SUBMIT */
/* GLOBAL FORM SUBMIT HANDLER */
document.addEventListener("submit", function(e){

    // only run for employee form
    if(e.target.id !== "addEmployeeForm") return;

    e.preventDefault(); // STOP normal submit

    console.log("Form intercepted ✅");

    const formData = new FormData(e.target);

    fetch("../backend/createEmployee.php", {
        method: "POST",
        credentials: "include",
        body: formData
    })
    .then(res => res.text())   // TEMP DEBUG
    .then(data => {
        console.log("SERVER RESPONSE:", data);

        const json = JSON.parse(data);

        if(json.status === "success"){
            alert("Employee Added ✅");
            closeEmployeeModal();
            loadEmployees();
        }else{
            alert(json.message);
        }
    })
    .catch(err => console.log("Fetch error:", err));
});


