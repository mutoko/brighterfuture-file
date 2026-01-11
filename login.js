// Password visibility toggle
document.getElementById('togglePassword').addEventListener('click', () => {
  const passwordInput = document.getElementById('password');
  const eyeIcon = document.getElementById('eyeIcon');

  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    eyeIcon.innerHTML = `
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 013.104-4.444M15 12a3 3 0 00-3-3m0 0a3 3 0 00-3 3m3-3v.01M3 3l18 18" />
    `;
  } else {
    passwordInput.type = 'password';
    eyeIcon.innerHTML = `
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
    `;
  }
});

// Handle login form submission
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;

  try {
    const response = await fetch('login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username, password }),
      credentials: 'include' // to support PHP session cookies
    });

    const result = await response.json();

    if (result.success) {
      localStorage.setItem('userid', result.userid);
      localStorage.setItem('Role', result.Role);

       // Set cookies for PHP session 
       document.cookie = `userid=${result.userid}; path=/`;
       document.cookie = `Role=${result.Role}; path=/`;
     

      // Redirect based on role
      switch (result.Role)
      {
        case 'Admin':
          window.location.href = 'indexdashboard.php';
          break;
        case 'Employer':
          window.location.href = 'homeemployer.php';
          break;
        case 'Employee':
          window.location.href = 'homeemployee.php';
          break;
        default:
          window.location.href = 'index.php';
      }
    } else 
    {
      alert(result.message || 'Login failed');
    }
  } catch (err) {
    console.error("Error:", err);
    alert("Server error. Please try again later.");
  }
});
