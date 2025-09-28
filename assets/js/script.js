// Confirmation before delete
function confirmDelete(message = "Are you sure you want to delete this?") {
    return confirm(message);
}

// Example: attach auto-confirm to all delete links
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("a.delete-link").forEach(link => {
        link.addEventListener("click", (e) => {
            if (!confirmDelete("⚠️ This action cannot be undone. Continue?")) {
                e.preventDefault();
            }
        });
    });
});
