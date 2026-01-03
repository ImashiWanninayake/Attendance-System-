<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mizuho Art Academy - Login</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      
      background: #fefae0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      width: 820px;
      height: 520px;
      display: flex;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 25px 50px rgba(88, 92, 63, 0.35);
      background-color: #fefae0;
    }

    .login-image {
      flex: 1;
      background-image: url('{{ asset('images/M1.png') }}');
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
      position: relative;
    }

    .login-image::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(
        rgba(96, 108, 56, 0.45),
        rgba(40, 54, 24, 0.65)
      );
    }

    .login-form {
      flex: 1;
      background-color: #fefae0;
      padding: 60px 45px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      border-left: 5px solid #bc6c25;
    }

    .login-form h2 {
      font-size: 30px;
      color: #283618;
      margin-bottom: 35px;
      text-align: center;
      letter-spacing: 0.5px;
    }

    .login-form input[type="text"],
    .login-form input[type="password"] {
      padding: 14px;
      margin-bottom: 22px;
      border: 2px solid #dda15e;
      border-radius: 12px;
      font-size: 15px;
      background-color: #fefae0;
      transition: all 0.3s ease;
      color: #283618;
    }

    .login-form input[type="text"]::placeholder,
    .login-form input[type="password"]::placeholder {
      color: #606c38;
    }

    .login-form input[type="text"]:focus,
    .login-form input[type="password"]:focus {
      outline: none;
      border-color: #bc6c25;
      box-shadow: 0 0 0 3px rgba(188, 108, 37, 0.25);
    }

    .login-form input[type="submit"] {
      background: linear-gradient(135deg, #dda15e, #bc6c25);
      color: #fefae0;
      border: none;
      padding: 14px;
      border-radius: 14px;
      font-size: 16px;
      cursor: pointer;
      letter-spacing: 0.5px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-form input[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(188, 108, 37, 0.45);
    }

    .quote {
      font-size: 14px;
      font-style: italic;
      color: #606c38;
      margin-top: 28px;
      text-align: center;
      opacity: 0.85;
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="login-image"></div>

    <div class="login-form">
      <h2>Welcome to Mizuho Art Academy</h2>

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="text" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="submit" value="Login" />
      </form>

      <div class="quote">“Every artist was first an amateur.” – Emerson</div>
    </div>
  </div>
</body>
</html>
