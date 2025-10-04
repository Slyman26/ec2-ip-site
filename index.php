<!DOCTYPE html>
<html>
<head>
    <title>EC2 Instance Page</title>
</head>
<body>
    <h1>Hello from my EC2 instance!</h1>
    <p><strong>Private IP:</strong> <?php echo file_get_contents("http://169.254.169.254/latest/meta-data/local-ipv4"); ?></p>
    <p><strong>Public IP:</strong> <?php echo file_get_contents("http://169.254.169.254/latest/meta-data/public-ipv4"); ?></p>
</body>
</html>
