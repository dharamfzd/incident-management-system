<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <p>Hello {{ $name }},</p>
    <p>You requested a password reset. Click the link below to reset your password:</p>
    <p>
        <a href="{{ route('reset-password', ['token' => $token, 'email' => $email]) }}">
            Reset Password
        </a>

    </p>
    <p>If you did not request this, please ignore this email.</p>
    <p>Thank you!</p>
</body>
</html>
