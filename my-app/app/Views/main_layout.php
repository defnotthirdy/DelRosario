<!DOCTYPE html>
<html>
<head>
    <title>My App</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        header { margin-bottom: 20px; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<header>
    <h1>Dynamic User Feedback System</h1>
    <hr>
</header>

<?= $this->renderSection('content') ?>

</body>
</html>