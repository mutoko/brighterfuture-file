fetch('homeemployee2.php')
    .then(response => response.json())
    .then(data => {
        console.log("Fetched data:", data);

        if (data.error) {
            document.getElementById('full_name').textContent = "Guest";
            document.getElementById('last_login').textContent = "N/A";
            document.getElementById('status').textContent = "N/A";
            return;
        }

        document.getElementById('full_name').textContent = data.full_name;
        document.getElementById('last_login').textContent = data.last_login;
        document.getElementById('status').textContent = data.status;

    })
    .catch(error => {
        console.error("Fetch error:", error);
        document.getElementById('full_name').textContent = "Error";
        document.getElementById('last_login').textContent = "N/A";
        document.getElementById('status').textContent = "N/A";
    });
