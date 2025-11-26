// ========================
// File: manage-hostel.js
// Description: Full JS for Manage Hostel page
// ========================

document.addEventListener("DOMContentLoaded", function () {
    // 1️⃣ Confirm before deleting hostel
    const deleteLinks = document.querySelectorAll("a.btn-danger");

    deleteLinks.forEach(link => {
        link.addEventListener("click", function (event) {
            const confirmDelete = confirm("Are you sure you want to delete this hostel?");
            if (!confirmDelete) {
                event.preventDefault();
            }
        });
    });

    // 2️⃣ Highlight table row on hover
    const rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        row.addEventListener("mouseenter", () => {
            row.style.backgroundColor = "#eaf2f8";
        });
        row.addEventListener("mouseleave", () => {
            row.style.backgroundColor = "";
        });
    });

    // 3️⃣ Search / filter hostels
    const searchInput = document.createElement("input");
    searchInput.setAttribute("type", "text");
    searchInput.setAttribute("placeholder", "Search hostels...");
    searchInput.style.margin = "10px 0";
    searchInput.style.padding = "8px";
    searchInput.style.width = "30%";
    document.body.insertBefore(searchInput, document.querySelector("table"));

    searchInput.addEventListener("keyup", function () {
        const filter = searchInput.value.toLowerCase();
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });

    // 4️⃣ Sort table columns when clicking headers
    const table = document.querySelector("table");
    const headers = table.querySelectorAll("th");

    headers.forEach((header, index) => {
        header.style.cursor = "pointer";
        header.addEventListener("click", () => {
            sortTable(table, index);
        });
    });

    function sortTable(table, colIndex) {
        const rowsArray = Array.from(table.tBodies[0].rows);
        const isAscending = table.getAttribute("data-sort-dir") === "asc";
        const multiplier = isAscending ? -1 : 1;

        rowsArray.sort((a, b) => {
            const cellA = a.cells[colIndex].innerText.trim().toLowerCase();
            const cellB = b.cells[colIndex].innerText.trim().toLowerCase();

            if (!isNaN(cellA) && !isNaN(cellB)) {
                return (parseFloat(cellA) - parseFloat(cellB)) * multiplier;
            }
            return cellA.localeCompare(cellB) * multiplier;
        });

        rowsArray.forEach(row => table.tBodies[0].appendChild(row));

        table.setAttribute("data-sort-dir", isAscending ? "desc" : "asc");
    }
});
