document.addEventListener("DOMContentLoaded", () => {
    // Get the email from the URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const email = urlParams.get('email');  // Get the 'email' parameter from the URL

    if (!email) {
        console.error('Email parameter is missing');
        return;  // Exit if email is not provided in the URL
    }

    // Get the profile image element
    const img = document.getElementById("profileImage");

    // Update the image source to include the email as a query parameter
    img.src = `adminprofileemployee2img.php?email=${encodeURIComponent(email)}&ts=${new Date().getTime()}`; // Prevent caching by appending timestamp
});
