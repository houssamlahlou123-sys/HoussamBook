<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HoussamBook</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .logo {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: Arial, sans-serif;
    text-decoration: none;
}

.logo-icon {
    width: 34px;
    height: 34px;
    background-color: #241443;
    color: #ffffff;
    font-size: 18px;
    font-weight: 800;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.logo-text {
    font-size: 20px;
    font-weight: 700;
    color: #241443;
    letter-spacing: -0.3px;
}
.welcome-box {
    text-align: center;
    margin: 24px 0;
    font-family: Arial, sans-serif;
}

.welcome-badge {
    display: inline-block;
    background-color: #F5F3FF;
    color: #241443;
    border: 1px solid #DDD6FE;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    margin-bottom: 14px;
}

.welcome-title {
    font-size: 24px;
    font-weight: 700;
    color: #1E293B;
    margin: 0 0 10px 0;
    line-height: 1.3;
}

.welcome-text {
    font-size: 15px;
    color: #475569;
    line-height: 1.6;
    max-width: 420px;
    margin: 0 auto;
}
.otp-info {
    text-align: center;
    margin: 20px auto 14px auto;
    max-width: 400px;
    padding-top: 16px;
    border-top: 1px solid #E2E8F0;
    font-family: Arial, sans-serif;
}

.otp-info-text {
    font-size: 14.5px;
    color: #475569;
    line-height: 1.6;
    margin: 0;
}

.otp-info-text strong {
    color: #241443;
    font-weight: 700;
}

    </style>
</head>
<body>
    <div class="logo">
        <img src="{{asset('images/logo')}}" alt="">
        <span class="logo-text">HoussamBook</span>
    </div>
    <div class="welcome-box">
    <span class="welcome-badge">Welcome to HoussamBook 👋</span>
    <h1 class="welcome-title">We’re excited to have you here!</h1>
    <p class="welcome-text">
        Thanks for signing up. You're just one quick step away from connecting with friends and sharing your moments. Enter the verification code below to confirm your email address.
    </p>
</div>
<div class="otp-info">
    <p class="otp-info-text">
        To complete your registration, please enter the <strong>6-digit verification code</strong> below on the HoussamBook verification page: <strong>{{ $otp }}</strong>
    </p>
</div>

</body>
</html>