
// =======================================
// EduManage - Student Form Validation
// =======================================

document.addEventListener("DOMContentLoaded", function () {

    // Get HTML elements

    const studentForm =
        document.getElementById("studentForm");

    const registrationNumber =
        document.getElementById("registration_number");

    const fullName =
        document.getElementById("full_name");

    const email =
        document.getElementById("email");

    const phone =
        document.getElementById("phone");

    const dateOfBirth =
        document.getElementById("date_of_birth");

    const formMessage =
        document.getElementById("formMessage");

    const validateBtn =
        document.getElementById("validateBtn");


    // Check required HTML elements

    if (
        !studentForm ||
        !registrationNumber ||
        !fullName ||
        !email ||
        !phone ||
        !dateOfBirth ||
        !formMessage ||
        !validateBtn
    ) {

        console.error("Student form elements are missing.");

        return;

    }


    // Get today's local date

    const today = new Date();

    const localDate =
        today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");

    dateOfBirth.max = localDate;


    // Show error message

    function showError(input, message) {

        input.classList.add("invalid-input");

        input.setAttribute("aria-invalid", "true");

        const error = document.createElement("small");

        error.className = "error-message";

        error.id = input.id + "-error";

        error.textContent = message;

        input.setAttribute("aria-describedby", error.id);

        input.parentElement.appendChild(error);

    }


    // Clear all previous errors

    function clearErrors() {

        studentForm.querySelectorAll(".error-message")
            .forEach(function (error) {

                error.remove();

            });

        studentForm.querySelectorAll(".invalid-input")
            .forEach(function (input) {

                input.classList.remove("invalid-input");

                input.removeAttribute("aria-invalid");

                input.removeAttribute("aria-describedby");

            });

        formMessage.hidden = true;

        formMessage.textContent = "";

        formMessage.className = "form-message";

    }


    // Form submission event

    studentForm.addEventListener("submit", function (event) {

        // Stop actual form submission

        event.preventDefault();

        // Remove previous validation errors

        clearErrors();

        let isValid = true;


        // Registration Number Validation

        const registrationPattern = /^STU[0-9]{3}$/;

        if (!registrationPattern.test(
            registrationNumber.value.trim()
        )) {

            showError(
                registrationNumber,
                "Enter a valid registration number (STU001)."
            );

            isValid = false;

        }


        // Full Name Validation

        if (fullName.value.trim() === "") {

            showError(
                fullName,
                "Full name is required."
            );

            isValid = false;

        }


        // Email Validation

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (
            !emailPattern.test(email.value.trim()) ||
            !email.validity.valid
        ) {

            showError(
                email,
                "Enter a valid email address."
            );

            isValid = false;

        }


        // Phone Number Validation

        const phonePattern = /^0[0-9]{9}$/;

        if (
            phone.value.trim() !== "" &&
            !phonePattern.test(phone.value.trim())
        ) {

            showError(
                phone,
                "Enter a valid 10-digit local phone number."
            );

            isValid = false;

        }


        // Date of Birth Validation

        if (
            dateOfBirth.validity.badInput ||
            (
                dateOfBirth.value !== "" &&
                (
                    dateOfBirth.value > localDate ||
                    !dateOfBirth.validity.valid
                )
            )
        ) {

            showError(
                dateOfBirth,
                "Enter a valid date of birth."
            );

            isValid = false;

        }


        // Display final validation result

        formMessage.hidden = false;


        if (isValid) {

            formMessage.className =
                "form-message success-message";

            formMessage.textContent =
                "Validation successful! No data was saved to MySQL.";

            console.log("Student form validation successful.");

        } else {

            formMessage.className =
                "form-message failure-message";

            formMessage.textContent =
                "Please correct the errors before continuing.";

            const firstInvalid =
                studentForm.querySelector(".invalid-input");

            if (firstInvalid) {

                firstInvalid.focus();

            }

        }

    });


    // Reset form validation

    studentForm.addEventListener("reset", function () {

        clearErrors();

    });


    // Enable custom JavaScript validation

    studentForm.noValidate = true;

    validateBtn.disabled = false;


    console.log("Student form validation initialized.");

});
