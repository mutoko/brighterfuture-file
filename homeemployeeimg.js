document.addEventListener("DOMContentLoaded", () => {
    const img = document.getElementById("profileImage");
    img.src = "homeemployeeimg.php?ts=" + new Date().getTime(); // Prevent caching
});
