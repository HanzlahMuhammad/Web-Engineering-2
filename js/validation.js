document.getElementById("email").addEventListener("blur", function () {
    let email = this.value;

    fetch(`php/check_email.php?email=${email}`)
        .then(res => res.text())
        .then(data => {
            document.getElementById("emailMsg").innerText = data;
        });
});

document.getElementById("regForm").addEventListener("submit", function (e) {
    
    let password = document.querySelector("[name='password']").value;
    let confirm = document.querySelector("[name='confirm_password']").value;

    let regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if (!regex.test(password)) {
        alert("Weak password!");
        e.preventDefault();
    }

    if (password !== confirm) {
        alert("Passwords do not match!");
        e.preventDefault();
    }
});