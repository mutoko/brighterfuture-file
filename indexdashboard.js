document.addEventListener("DOMContentLoaded", () => {
    const contentFrame = document.getElementById('content-frame');

    document.getElementById('adminjobposted-btn')?.addEventListener('click', () => {
        contentFrame.src = 'adminjobposted.html';
    });

    document.getElementById('dashboard-btn')?.addEventListener('click', () => {
        contentFrame.src = 'dashboard.html';
    });
    
    document.getElementById('jobapplied-btn')?.addEventListener('click', () => {
        contentFrame.src = 'adminjobapplied.html';
    });

    document.getElementById('employee-btn')?.addEventListener('click', () => {
        contentFrame.src = 'adminemployee.html';
    });

    document.getElementById('employer-btn')?.addEventListener('click', () => {
        contentFrame.src = 'adminemployer.html';
    });

    document.getElementById('Admin-btn')?.addEventListener('click', () => {
        contentFrame.src = 'register.html';
    });

     document.getElementById('analyst-btn')?.addEventListener('click', () => {
        contentFrame.src = 'analystdashboard.html';
    });

    const menuItems = document.querySelectorAll('.side-menu a');
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            menuItems.forEach(link => link.classList.remove('active'));
            item.classList.add('active');
        });
    });

    document.getElementById("logout-btn")?.addEventListener("click", function() {
        window.location.href = "login.html";
    });

 

  
});
