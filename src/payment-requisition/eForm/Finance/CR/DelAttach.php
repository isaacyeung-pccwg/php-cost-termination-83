<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$Attachment = _request_function('Attachment');
$DelType = _request_function('DelType');

 $file_dir="/Attachment/";
 
 //echo "<BR>DelType=".$DelType;
 
 //modified by karen 2004-11-2
 //check if have attachment link
 $SQL="SELECT ID, Requester, CRRefNo, Attachment_lnk, FunVeri_Attachment_lnk, FinVeri_Attachment_lnk,
 	tblStaffInfo.StaffNameFirst, tblStaffInfo.StaffNameLast, tblStaffInfo.StaffNickname 
 	FROM tblChqReq
 	LEFT JOIN tblStaffInfo on tblStaffInfo.LoginName=tblChqReq.Requester
 	WHERE (FormStatus!='C' or FormStatus!='D') and 
 	(Attachment_lnk='$Attachment' or FunVeri_Attachment_lnk='$Attachment' or FinVeri_Attachment_lnk='$Attachment')";
 
 $res=mysqli_query($insightDBLink,$SQL);
 if(mysqli_num_rows($res)){
 	$msg="The attachment cannot be deleted because it is linked to the following CR(s) as slave document.<br><br>";
 	$i=0;
 	while($row=mysqli_fetch_object($res)){
 		if($i) $msg .=", ";
 		$requester_name=$row->StaffNameLast.", ".$row->StaffNameFirst;
    		if($row->StaffNickname) { $requester_name .= ", ".$row->StaffNickname; }
 		
 		$msg .= $row->CRRefNo." ($requester_name)";
 		$i++;
 	}//end while
 }else{
 	// delete attachment first
 	if($Attachment && is_file($file_dir.$Attachment)) unlink($file_dir.$Attachment);
 	
 	if($DelType=='Veri') $del_str="FunVeri_Attachment";
 	else if ($DelType=='FinVeri') $del_str="FinVeri_Attachment";
 	else $del_str="Attachment";
 	
 	$SQL = "UPDATE tblChqReq
 		SET $del_str = NULL
		WHERE ID='$ID'";
	if(!mysqli_query($insightDBLink,$SQL)){
		$msg ="ERROR! Attachment cannot be deleted!";
	}else{
		$msg = "Attachment deleted sucessfully!";
	}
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
