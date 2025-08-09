<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		Same Page Form Process
	</title>
</head>
<body>

	<form method="POST" action=""> <!-- same page ar jonno action empty raklei hoy ...php code ai page e kora ace -->
		User Name:<input type="text" name="user" size="20"><br><br>
		Books in Collection:
		<select name="books[]" size="5" multiple>
			<option>Web Development</option>
			<option>Networking</option>
			<option>ACAD</option>
			<option>Drowing</option>
			
		</select><br><br>
		Comment:<textarea cols="50" rowa="3" name="comment"></textarea><br><br>
		<input type="submit" name="submit" value="submit">

	</form>

</body>
</html>



<?php
if($_POST)
{
	print "<p>Welcome <b>$_POST[user]</b></p>";
	print "<p>Here is Your Comment <i>$_POST[comment]</i></p>";
	//print "<p>Here is Your Books <i>$_POST[books]</i></p>";
	print "Here is Your Books:";
	print "<ol>";
	foreach ($_POST['books'] as $book) {
		print "<li>$book</li>";
	}
	print "</ol>";

}

?>