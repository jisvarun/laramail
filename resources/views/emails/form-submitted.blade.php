<!DOCTYPE html>
<html>

<head>
    <title>Form Submitted</title>
</head>

<body>

    <h2>Hello {{ $user->name }},</h2>

    <p>Thank you for submitting the form.</p>

    <p>We have received your details successfully.</p>

    <p>Regards,<br>
    {{ config('app.name') }}</p>

</body>

</html>