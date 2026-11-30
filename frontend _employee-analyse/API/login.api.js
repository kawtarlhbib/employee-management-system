import usersApi from "./users.api.js";

const loginBtn = document.getElementById("loginBtn");

loginBtn.addEventListener("click", async (e) => {

    e.preventDefault();

    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    if (!email || !password) {
        alert("Please fill in all fields");
        return;
    }

 
    try {
        const data = await usersApi.login({ email, password });
        console.log("Response data:", data);

       
        if (data.error || data.message === "invalid credentials") {
            alert("Login Failed: " + (data.error || "Invalid credentials"));
            return; // Stop execution here
        }

        // 2. If no error, proceed to check the role safely
        const userRole = data.role ? data.role.toLowerCase() : "";

        if (userRole === "responsable") {
            window.location.href = "dashboard_responsable.html";
        } 
        else if (userRole === "employee") {
            window.location.href = "dashboard_employee.html";
        } 
        else {
            alert("Success, but role is unrecognized: " + data.role);
        }

    } catch (error) {
        console.error("Error:", error.message);
        alert("Network Error: " + error.message);
    }
});
