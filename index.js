// Toggle Navigation for Mobile
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.querySelector(".nav-toggle");
    const navLinks = document.querySelector(".nav-links");

    // Event listener for the navigation toggle button
    toggleBtn.addEventListener("click", () => {
        navLinks.classList.toggle("show");
    });

    // Optional: Close the mobile menu when a navigation link is clicked
    // This is good for single-page navigation where clicking a link scrolls to a section.
    navLinks.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
            // Check if the navLinks currently has the 'show' class (i.e., menu is open)
            if (navLinks.classList.contains("show")) {
                navLinks.classList.remove("show"); // Remove 'show' class to close the menu
            }
        });
    });
});