console.log("Faculty dashboard active");

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("btn-save")) {
        if (!confirm("Save this grade?")) {
            e.preventDefault();
        }
    }
});
