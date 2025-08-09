<!-- akhane field value check and pass match korar kaj kora hoisa and value store kora hoisa variable a -->
<?php
if(isset($_POST['submit']))
{
	if((!isset($_POST['fname']))||(!isset($_POST['lname']))||(!isset($_POST['adress']))||(!isset($_POST['email']))||(!isset($_POST['pass']))||(!isset($_POST['sex'])))
	{
		$error ="*"."Please Fill up all Required Filled";

	}
	if($_POST['pass']!=$_POST['cpass'])
	{
		$error = "Password Doesnt Match";
	}
    else
    {
    	$fname = $_POST['fname'];
    	$lname = $_POST['lname'];
    	$adress = $_POST['adress'];
    	$email = $_POST['email'];
    	$pass = $_POST['pass'];
    	$hassed = password_hash($pass, PASSWORD_DEFAULT);
    	$gender = $_POST['sex'];
    }

}



?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		Basic Registration Form
	</title>
</head>
<body>
	
	<h1> Please Enter Your Following Information</h1>
	<fieldset>
		<legend>User Registration</legend>
		<form method="POST" action="">
			<!-- jodi kono Empty field thake and pass match na kre tahola akhane error show korba -->
			<?php
			if(isset($_POST['submit']))
			{
				if(!empty($error))
				{
					echo "<p style='color:red'>".$error."</p>";
				}

			}

			?>





		First Name:<input type="text" name="fname"><span style="color: red;">*</span><br><br>
		Last Name:<input type="text" name="lname"><span style="color: red;">*</span><br><br>
		Adress:<input type="text" name="adress"><span style="color: red;">*</span><br><br>
		Email:<input type="email" name="email"><span style="color: red;">*</span><br><br>
		Password:<input type="Password" name="pass"><span style="color: red;">*</span><br><br>
		Confirm Password:<input type="cpassword" name="cpass"><span style="color: red;">*</span><br><br>
		Gender:<input type="radio" name="sex" value="Male">Male
		<input type="radio" name="sex" value="Female">Female<br><br>

		<input type="submit" name="submit" value="Register">
		</form>
		


	</fieldset>
<!-- akhane data table ar moddde dekano hoisa -->
<table border="1" style="border-collapse: collapse;">
	<tr>
		<th>Feild</th>
		<th>Values</th>
	</tr>
	<tr>
		<td>First Name</td>
		<td><?php echo $fname; ?></td>
	</tr>
	<tr>
		<td>Last Name</td>
		<td><?php echo $lname; ?></td>
	</tr>
	<tr>
		<td>Adress</td>
		<td><?php echo $adress; ?></td>
	</tr>
	<tr>
		<td>Email</td>
		<td><?php echo $email; ?></td>
	</tr>
	<tr>
		<td>Password</td>
		<td><?php echo $hassed; ?></td>
	</tr>
	<tr>
		<td>Gender</td>
		<td><?php echo $gender; ?></td>
	</tr>
	
</table>
</body>
</html>