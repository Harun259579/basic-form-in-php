<?php


if($_SERVER['REQUEST_METHOD'] == 'POST') //check kora ata post naki get jodi post hoy tahola kaj korba bcz amra form a post diyesy
{
	$name = $_POST['fname'];
	if(empty($name))
	{
		echo " You must Enter Your Name";

	}
	else
	{
		echo "The Name is ".$name;
	}

}
else
{
	echo"No VAlue Postted";
}


?>