<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$Attach_LnkType = _request_function('Attach_LnkType');

  $SQL="UPDATE tblChqReq set $Attach_LnkType='' where ID='$ID'";
  
  //echo "<BR>".$SQL;
  
  if(!mysqli_query($insightDBLink,$SQL)){
		$msg ="ERROR! Slave attachment cannot be deleted!";
  }else{
		$msg = "Slave attachment deleted sucessfully!";
  }
  
 
 
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">




<script>
function printbtn(){
	window.print();
}

function exitbtn(){ 
  opener.history.go(0);
  window.close();
}


</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >

<CENTER>

 <?php  
 echo $msg."<br><br>";
// button(exitbtn); 
 ?>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>

</CENTER>

</BODY>
</HTML>
