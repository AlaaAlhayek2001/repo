// ========================
// File: add-hostel.js
// Description: JS for Add Hostel page
// ========================

document.addEventListener("DOMContentLoaded", function () {
    // Create preview containers for images
    for (let i = 1; i <= 4; i++) {
        const input = document.querySelector(`input[name="image${i}"]`);
        const previewContainer = document.createElement("div");
        previewContainer.classList.add("preview");
        input.insertAdjacentElement("afterend", previewContainer);

        // Show preview when selecting an image
        input.addEventListener("change", function () {
            previewContainer.innerHTML = ""; // clear old previews
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Confirm before submitting form
    const form = document.querySelector("form");
    form.addEventListener("submit", function (e) {
        const confirmSubmit = confirm("Are you sure you want to save this hostel?");
        if (!confirmSubmit) {
            e.preventDefault();
        }
    });
});
