<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>

	<style type="text/css">
		 body{
      min-height:100vh;
      background:linear-gradient(135deg,#0f172a,#1e3a8a 40%,#e0f2fe 100%);
      color:#e5e7eb;
      display:flex;
      flex-direction:column;
    }

		table{
			background: black;
		}
	</style>
	
</head>

<?php include("db_connect.php");

$query="SELECT * FROM enquiry_form";

$data=mysqli_query($mysqli, $query);

$total=mysqli_num_rows($data);
#echo $total;


if($total!=0)
{
	echo "<h2 align= 'center'>Displaying All Records</h2>";
	echo "<center><table border = 1px cellspacing=7px width='100%' >
	<tr>
	<th width='25%'> Serial Number</th>
	<th width='25%'> Student_name</th>
	<th width= '25%'> Mobile </th>
	<th width= '25%'> Email</th>
	<th width= '25%'> Course</th> 
</tr>";

	$serial = 1;  // ← START SERIAL COUNTER
	while ($result=mysqli_fetch_assoc($data))
	{
		echo"<tr><td><strong>".$serial++."</strong></td>  <!-- ← SERIAL PRINT -->
		<td>".$result['name']."</td>
		<td>".$result['mob']."</td>
		<td>".$result['email']."</td>
		<td>".$result['course']."</td>
		</tr>";
	}
	echo "</center></table>";
}
else
{
	echo" No record found.";
}
?>
<script type="text/javascript">
	function checkdelete()
	{
		return confirm('Do you want to delete this record?');

	}
</script>

</html>
