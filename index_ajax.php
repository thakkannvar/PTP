<?php
if(!isset($_SESSION))
{
    session_start();
}
  


  include ("dbconnection.php");

   if((isset($_POST["submitLogin"])) && $_POST["submitLogin"]=="Login")
	{
		$username = $_POST["username"];
		$password = $_POST["userpassw"];

		
		
		
        //$encr=md5($password);
        //$db=$_SESSION['dbname'];

		//echo"select * from db_user where engg_name = '$username' and pass = '$password'";
		//LOWER(username) = '$username' and (passw = '$encr' OR passw = '$password')
		$q1 = mysql_query("select * from db_user where lower(username) = lower('$username') and passw = '$password'");
		//echo ("select * from db_user where username = '$username' and passw = '$password' and lower(ndept) = 'qc'");
		
		
		//$q1 = pg_query("select * from dba_user where username = '$username' and  password = '$password' and year='$years'");
		if($q1)
		{
			$c1 = mysql_num_rows($q1);
			if($c1==1)
			{
			     $row=mysql_fetch_array($q1);
                 $uname=$row['username'];
                 //$userid=$row['userid'];
                 $_SESSION["fullusername"]=$uname;
                 
                 //$_SESSION["fulluserid"]=$userid;
				 echo"<script language='javascript'>
						window.location.href = 'customermaster.php';
					</script>";

			}
			else
			{
                $_SESSION["fullusername"]="";
				?>
					<script language="javascript">
					  	alert("Please Enter Valid username and password!!")
					  	window.location.href = "index.php?invid=1";
					</script>
				<?php
			}
		}
		else
		{
			?>
				<script language="javascript">
					window.location.href = "index.php?invid=1";

				</script>
			<?php
		}
	}
	else
	{
		?>
			<script language="javascript">
				window.location.href = "index.php";
			</script>
		<?php
	}


	
?>
