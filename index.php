<?php

$url = '/apache-redirection';
$query = $_SERVER['QUERY_STRING'];
$queryArr = explode('=', $query);
$prefix = $queryArr[1];
?>

<html>
<head>
    <title>Home</title>
</head>
<body>
    <br>Home<br>
    <?php echo $url; ?>/main.js
    <?php echo $url . '/main-'.$prefix.'.js'; ?><br>
</body>
    <script src="<?php echo $url; ?>/main.js" differ></script>
    <script src="<?php echo $url . '/main-'.$prefix.'.js'; ?>" differ></script>
</html>
