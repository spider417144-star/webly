<?php 
	require_once('session.php');
	
	require_once('config.php');

    $username   =   mysqli_real_escape_string($con, trim($_POST['username']));
    $password   =   mysqli_real_escape_string($con, trim($_POST['password']));//md5(mysqli_real_escape_string($con, trim($_POST['password'])));   
    
    $sqlquery   =   "SELECT (select UserType from tblusertype where pkUserTypeId=tbluser.fkUserTypeID) as rights,  pkUserID,FirstName,LastName FROM tbluser WHERE (UserName LIKE '".$username."' or EmailId like '".$username."') AND password LIKE '".$password."'";
    $rsdata     =   $DB->getdata($sqlquery);

    if (mysqli_num_rows($rsdata)>0)
    {
        while ($rowdata = mysqli_fetch_array($rsdata))
        {
            $_SESSION['adminbazarvillavalid']     =   true;
            $_SESSION['adminbazarvillauserid']    =   $rowdata['pkUserID'];
            $_SESSION['adminbazarvillausername']  =   $rowdata['FirstName']." ".$rowdata['LastName'];
            $_SESSION['adminbazarvillarights']    =   $rowdata['rights'];
                 
            //Set login detail in php
            $sqlquery   =   "SELECT * FROM tbllogindetails WHERE userid = ".$rowdata['pkUserID']." ORDER BY id DESC LIMIT 1 ";
            $rsdetail   =   $DB->getdata($sqlquery);

                 if (mysqli_num_rows($rsdetail)>0)
                 {
                    while ($rowdetail = mysqli_fetch_array($rsdetail))
                    {
                      $_SESSION['adminbazarvillalastlogindate']   =    $rowdetail['logindate'];
                      $_SESSION['adminbazarvillalastlogintime']   =    $rowdetail['logintime'];
                      $_SESSION['adminbazarvillalastloginip']     =    $rowdetail['loginip'];
                    }
                 }
                 
                 $now        =  date("Y-m-d H:i:s");
                 $loginip    =  $DB->getRealIpAddr();
                 $sqlquery   =  "INSERT INTO tbllogindetails(userid,logindate,logintime,loginip) VALUES(".$_SESSION['adminbazarvillauserid'].",'".$now."','".$now."','".$loginip."')";
                 $result     =  $DB->savedata($sqlquery);
                 
                 header("location:home.php");
        }
    }
    else
    {       
        $_SESSION['adminbazarvillavalid'] = false;
        session_unset();
        session_destroy();
        header("Location: signin.php?flag=true");          
    }    
?>          