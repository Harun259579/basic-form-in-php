<?php
// Exception Handleing means error solving,,akhane sohoj a error khuje pawa jay

//try ar modde main logic catch ar modde error showing
$n=-10;
try
{
	if($n<=0)
	{
		throw new Exception("InValid Number!Number cant 0 or Negative Number");
		
	}
	else
	{
		echo "Number is Valid";
	}

}
catch(Exception $e)
{
	echo $e->getMessage();

}



?>