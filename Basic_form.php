<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		Basic Form Process
	</title>
</head>
<body>
	<!-- php te form a method and action attribute lagba must
	method ,,,,jokon data submit kry tokon data server/php ar kache nia jay ,ai kajta kibabe korbo ta likbo method a 
	action,,,,, data pawar por kothay kaj korba tar thikana divo action a
	methode jodi POST hoy thaola data gia $_POST[ ] atay store hoy
	methode jodi GET hoy thaola data gia $_GET[ ] atay store hoy,data patay url ar maddom a -->
	<form method="POST" action="process.php">
		Name:<input type="text" name="fname">
		<input type="submit" name="submit" value="Send">
		
	</form>

</body>
</html>