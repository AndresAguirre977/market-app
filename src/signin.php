
<?php 
//step 1. get database connection 
require('../config/database.php');
//step 2. Get form.data

$e_mail = $_POST['email'];
$p_wd = $_POST['passwd'];

//step 3 query to validate data 
$sql_check_user = "
select 
u.email,
u.password
from 
users u 
where 
u.email ='$e_mail' and
u.password = '$p_wd'
limit 1

";
//step 4 exucute query 
$res_check =pg_query($conn, $check_user);

if(pg_num_rows($res_check) > 0 ){
  echo "user exists. go to main page !!!";
}else{
    echo "verify data";
}
