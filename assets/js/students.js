
// =======================================
// EduManage - Student Management
// =======================================

document.addEventListener("DOMContentLoaded", function () {

    // Get HTML elements

    const searchInput =
        document.getElementById("searchInput");

    const courseFilter =
        document.getElementById("courseFilter");

    const studentTable =
        document.getElementById("studentTable");

    const studentCount =
        document.getElementById("studentCount");

    const noResults =
        document.getElementById("noResults");

    const resetFilters =
        document.getElementById("resetFilters");


    // Check required HTML elements

    if (!searchInput || !courseFilter || !studentTable) {

        console.error("Required student page elements are missing.");

        return;

    }


    // Get all student rows

    const rows =
        studentTable.querySelectorAll("tbody tr");


    // =======================================
    // 01. Search and Course Filter
    // =======================================

    function filterStudents() {

        const searchValue =
            searchInput.value.toLowerCase().trim();

        const selectedCourse = courseFilter.value;

        let visibleCount = 0;


        rows.forEach(function (row) {

            const rowText =
                row.textContent.toLowerCase();

            const studentCourse =
                row.dataset.course;


            // Check search condition

            const matchesSearch =
                rowText.includes(searchValue);


            // Check course condition

            const matchesCourse =
                selectedCourse === "" ||
                studentCourse === selectedCourse;


            // Show or hide records

            if (matchesSearch && matchesCourse) {

                row.style.display = "";

                visibleCount++;

            } else {

                row.style.display = "none";

            }

        });


        // Update student count

        if (studentCount) {

            studentCount.textContent =
                `Showing ${visibleCount} of ${rows.length} students`;

        }


        // Show no results message

        if (noResults) {

            noResults.hidden = visibleCount !== 0;

        }

    }


    // Search event

    searchInput.addEventListener(
        "input",
        filterStudents
    );


    // Course filter event

    courseFilter.addEventListener(
        "change",
        filterStudents
    );


    // =======================================
    // 02. Reset Search and Course Filter
    // =======================================

    if (resetFilters) {

        resetFilters.addEventListener("click", function () {

            searchInput.value = "";

            courseFilter.value = "";

            filterStudents();

            console.log("Filters reset successfully!");

        });

    } else {

        console.error("Reset button not found.");

    }


    // =======================================
    // 03. Delete Confirmation - NEW FEATURE
    // =======================================

    const deleteButtons =
        studentTable.querySelectorAll(".delete-btn");


    deleteButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            // Get selected student row

            const row = button.closest("tr");


            // Check student row

            if (!row || row.cells.length < 2) {

                console.error("Student information not found.");

                return;

            }


            // Get registration number

            const registrationNo =
                row.cells[0].textContent.trim();


            // Get student name

            const studentName =
                row.cells[1].textContent.trim();


            // Show confirmation dialog

            const confirmed = confirm(

                "Are you sure you want to delete " +

                studentName +

                " (" + registrationNo + ")?"

            );


            // Check user's decision

            if (confirmed) {

                alert(

                    "Delete confirmed for " +

                    studentName +

                    ". Database deletion is not enabled yet."

                );

                console.log(
                    "Delete confirmed:",
                    registrationNo
                );

            } else {

                console.log(
                    "Delete cancelled:",
                    registrationNo
                );

            }

        });

    });


    // Initial page load

    filterStudents();

    console.log("Student management initialized.");

});
