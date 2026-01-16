<!DOCTYPE html>
<html>
<head>
    <title>Account Deleted</title>
</head>
<body>

    <h2>Hello {{ $employeeData['name'] }}</h2>

    <p>
        We want to inform you that your employee account has been
        <strong>successfully deleted</strong> from our system.
    </p>

    <p><strong>Deleted Account Details:</strong></p>

    <ul>
        <li>Name: {{ $employeeData['name'] }}</li>
        <li>Email: {{ $employeeData['email'] }}</li>
        <li>Phone: {{ $employeeData['phone'] }}</li>
    </ul>

    <p>
        If you believe this was a mistake, please contact our support team.
    </p>

    <p>Thank you,<br>
    <strong>Company Team</strong></p>

</body>
</html>
