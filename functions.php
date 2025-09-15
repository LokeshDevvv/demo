<?php

if(isset($_POST["get_second_cate"]))
{
    echo "<option value=''>Select</option>";
    $get_second_cate=$_POST["get_second_cate"];
if($get_second_cate=="Residential")
{
     echo "<option value='Electrical'>Electrical</option>
	<option value='Plumbing'>Plumbing</option>
	<option value='AC Service'>AC Service</option>";
}
elseif($get_second_cate=="Commercial")
{
     echo "<option value='Electrical'>Electrical</option>
	<option value='Plumbing'>Plumbing</option>
	<option value='Mechanical'>Mechanical</option>
	<option value='Fire Fighting'>Fire Fighting</option>
	<option value='Facility Management'>Facility Management</option>
	<option value='Buildung Maintenance Service'>Buildung Maintenance Service</option>";
}
else
{
    echo "<option value='select'>no</option>";
}
}
    ?>