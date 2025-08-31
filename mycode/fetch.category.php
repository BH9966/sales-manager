<?php
include ('conns.php');

$query_fetch="SELECT * FROM category";
$all_category=mysqli_query($connect,$query_fetch);
$fetch_all=mysqli_num_rows($all_category);