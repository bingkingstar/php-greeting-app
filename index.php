<?php
$message = getenv('HELLO_MESSAGE') ?: 'Hello';
$audience = getenv('HELLO_AUDIENCE') ?: 'World';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Greeting Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        h1 {
            font-size: 4em;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1><?php echo htmlspecialchars($message) . ' ' . htmlspecialchars($audience); ?>!</h1>
    <p>This greeting is brought to you by OpenShift Templates</p>
</body>
</html>
