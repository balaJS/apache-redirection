<?php

$url = '/apache-redirection';
$query = $_SERVER['QUERY_STRING'];
$queryArr = explode('=', $query);
$prefix = $queryArr[1];
?>

<html>
<head>
    <title>Error 404</title>
</head>
<body>
    <br>Error 404<br>
    <?php echo $url; ?>/main.js<br>
    <?php echo $url . '/main-'.$prefix.'.js'; ?><br>
</body>
    <script src="<?php echo $url; ?>/main.js" differ></script>
    <script src="<?php echo $url . '/main-'.$prefix.'.js'; ?>" differ></script>
</html>
