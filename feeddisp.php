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

$query="SELECT * FROM feedback";

$data=mysqli_query($mysqli, $query);

$total=mysqli_num_rows($data);
#echo $total;

if($total!=0)
{
	echo "<h2 align= 'center'>Displaying All Records</h2>";
	echo "<center><table border = 1px cellspacing=7px width='100%' >
	<tr>
	<th width='25%'> Serial Number</th>
	<th width='25%'> student_name</th>
	<th width= '25%'> course </th>
	<th width= '25%'> rating</th>
	<th width= '25%'> worked_well</th> 
	<th width='25%'> improve</th>
</tr>";

while ($result=mysqli_fetch_assoc($data))
  {
	echo"<tr><td>".$result['sno']."</td>
	<td>".$result['name']."</td>
	<td>".$result['course']."</td>
	<td>".$result['rating']."</td>
	<td>".$result['worked_well']."</td>
	<td>".$result['improve']."</td>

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