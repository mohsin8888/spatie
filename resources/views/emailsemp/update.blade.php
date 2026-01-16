<!DOCTYPE html>
<html>
<body>
    <h2>Hello {{ $employeeData['name'] }}</h2>

    <p>Your profile has been updated successfully.</p>

    <p><strong>Updated Details:</strong></p>
    <ul>
         <li>Name: {{ $employeeData['name'] }}</li>
        <li>Email: {{ $employeeData['email'] }}</li>
        <li>Phone: {{ $employeeData['phone'] }}</li>
    </ul>

    <p>Thank you!</p>
</body>
</html>
