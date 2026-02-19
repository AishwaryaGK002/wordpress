document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactform");

    if (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault(); // stop page reload

            alert("✅ Thank you! Your message has been sent successfully.");

            form.reset(); // clear form
        });
    }
});
