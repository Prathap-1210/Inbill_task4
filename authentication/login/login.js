/* ==========================================
   InBill Login
========================================== */

const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

/* Toggle Password */

togglePassword.addEventListener("click", () => {

    if (password.type === "password") {

        password.type = "text";
        togglePassword.textContent = "visibility_off";

    } else {

        password.type = "password";
        togglePassword.textContent = "visibility";

    }

});