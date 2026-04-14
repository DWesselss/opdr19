<?php
session_start();

$_SESSION['kleur'] = 'lila';
?>

<!DOCTYPE html>
<html>
<head>
<title>Session check</title>
</head>
<body>

<h1>Session test</h1>

<p>Mijn opgeslagen waarde is: <?= $_SESSION['kleur'] ?></p>

</body>
</html>