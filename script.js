// Lock select boxes after selection
// document.querySelectorAll('select.blank').forEach(select => {
//     select.addEventListener('change', function() {
//         if (this.value !== '') {
//             this.disabled = true;
//         }
//     });
// });

// Photo upload preview
const photoInput = document.getElementById("photoInput");
const photoImg = document.getElementById("photoImg");

photoInput.addEventListener("change", function () {
    const file = this.files[0];
    if (file) {
        photoImg.src = URL.createObjectURL(file);
        photoImg.style.display = "block";
    }
});

// Remove photo
document.getElementById("removePhotoBtn").addEventListener("click", function () {
    photoInput.value = "";
    photoImg.src = "";
    photoImg.style.display = "none";
});

// Reset all fields
function resetAll() {
    if (confirm("Are you sure you want to clear all fields?")) {
        // Reset text inputs
        document.querySelectorAll("input[type=text]").forEach(input => {
            input.value = "";
        });

        // Reset selects (unlock and reset to default)
        document.querySelectorAll("select.blank").forEach(select => {
            select.disabled = false;
            select.selectedIndex = 0;
        });

        // Uncheck declaration
        document.getElementById("declaration").checked = false;

        // Optional: keep photo or remove it too
        // photoInput.value = "";
        // photoImg.src = "";
        // photoImg.style.display = "none";
    }
};
