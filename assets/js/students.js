
// =======================================
// EduManage - Student Search & Filter
// =======================================


// Get HTML elements

const searchInput = document.getElementById("searchInput");

const courseFilter = document.getElementById("courseFilter");

const studentTable = document.getElementById("studentTable");

const studentCount = document.getElementById("studentCount");

const noResults = document.getElementById("noResults");


// Get all student rows

const rows = studentTable.querySelectorAll("tbody tr");


// Main filter function

function filterStudents() {

    const searchValue = searchInput.value.toLowerCase().trim();

    const selectedCourse = courseFilter.value;

    let visibleCount = 0;


    // Loop through student records

    rows.forEach(function (row) {

        const rowText = row.textContent.toLowerCase();

        const studentCourse = row.dataset.course;


        // Check search condition

        const matchesSearch = rowText.includes(searchValue);


        // Check course condition

        const matchesCourse =
            selectedCourse === "" ||
            studentCourse === selectedCourse;


        // Apply both conditions

        if (matchesSearch && matchesCourse) {

            row.style.display = "";

            visibleCount++;

        } else {

            row.style.display = "none";

        }

    });


    // Update student count

    studentCount.textContent =
        `Showing ${visibleCount} of ${rows.length} students`;


    // Show message if no students found

    noResults.hidden = visibleCount !== 0;

}


// Event listeners

searchInput.addEventListener("input", filterStudents);

courseFilter.addEventListener("change", filterStudents);


// Initial page load

filterStudents();

console.log("Student search and filter initialized.");
