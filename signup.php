<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TechGiants – Sign Up</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div id="authPage">
  <div class="auth-card">
    <div class="auth-left">
      <div class="auth-logo">
        <span>TechGiants</span>
      </div>

      <!-- SIGNUP FORM -->
      <div id="signupForm">
        <div class="auth-title">Create account</div>
        <div class="auth-sub">Join TechGiants today</div>
        <div class="form-row">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" id="signFirst" placeholder="First name">
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" id="signLast" placeholder="Last name">
          </div>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" id="signEmail" placeholder="Enter your email">
        </div>
        <div class="form-group">
          <label>Username</label>
          <input type="text" id="signUser" placeholder="Choose a username">
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" id="signPass" placeholder="Choose a password">
        </div>
        <div class="auth-error" id="signupError"></div>
        <button class="btn-primary" style="margin-top:10px" onclick="doSignup()">Create Account</button>
        <div class="auth-toggle">
          Already have an account? <a href="index.html">Log In</a>
        </div>
      </div>
    </div>

    <div class="auth-right">
      <div style="text-align:center">
        <div class="book-deco">
          <div class="book-row">
            <div class="bk-s color-3" style="height:90px"></div>
            <div class="bk-s color-1" style="height:110px;width:32px"></div>
            <div class="bk-s color-5" style="height:95px"></div>
            <div class="bk-s color-2" style="height:105px;width:30px"></div>
          </div>
          <div class="book-row">
            <div class="bk-s color-7" style="height:85px"></div>
            <div class="bk-s color-4" style="height:100px;width:34px"></div>
            <div class="bk-s color-6" style="height:92px"></div>
          </div>
          <div class="book-row">
            <div class="bk-s color-8" style="height:80px;width:34px"></div>
            <div class="bk-s color-1" style="height:95px"></div>
            <div class="bk-s color-3" style="height:88px;width:30px"></div>
            <div class="bk-s color-5" style="height:78px"></div>
          </div>
        </div>
        <div class="stars">★★★★★</div>
        <p>"Your personal library,<br>beautifully organised."</p>
        <div class="plants">🌿</div>
      </div>
    </div>
  </div>
</div>

<script>
function doSignup() {
  const first = document.getElementById('signFirst').value.trim();
  const last  = document.getElementById('signLast').value.trim();
  const email = document.getElementById('signEmail').value.trim();
  const user  = document.getElementById('signUser').value.trim();
  const pass  = document.getElementById('signPass').value.trim();
  const err   = document.getElementById('signupError');

  if (!first || !last || !email || !user || !pass) {
    err.textContent = 'All fields are required.';
    err.style.display = 'block';
    return;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    err.textContent = 'Please enter a valid email address.';
    err.style.display = 'block';
    return;
  }
  if (pass.length < 6) {
    err.textContent = 'Password must be at least 6 characters.';
    err.style.display = 'block';
    return;
  }

  err.style.display = 'none';
  // TODO: Submit form data to the server via PHP/AJAX
  alert('Account created for ' + first + ' ' + last + '!');
}
</script>

</body>
</html>