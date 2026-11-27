<?php 
  
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
  
  //=====================================
  //Check access 
  //=====================================
  //check access
  $SQL="SELECT Count(*) AS Num FROM tblStaffGps
		WHERE LoginName='$PHP_AUTH_USER' AND GroupID='PCR'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  if($row->Num) $processor=1;
  
  
  if(!$processor){
	echo "<img src='/images/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    	exit();
  }
  
  
  //=========================
  // Process data
  //=========================
  //echo "ID=".$ID."<br>";
  // get action date
  $date=date("Y-m-d H:i:s");
  
  
  
  if($Act=='pproc') {
  		$SQL="UPDATE tblChqReq
      		SET FormStatus='R', ProcessedBy='$PHP_AUTH_USER', ProcessDate='$date'
      		WHERE ID='$ID'";
    		if(mysqli_query($insightDBLink,$SQL)){
    			$msg = "<img src='/images/okay-icon.gif'>Record is pre-processed!!<br>";
  			$msg .= "Reference Number : <font color='red'>CR".sprintf("%06d",$ID)."</font>";
  		}
  }
  else if($Act=='undopp'){
  
    $SQL="UPDATE tblChqReq
      SET FormStatus='A', ProcessedBy='' WHERE ID='".$ID."'";
    if(mysqli_query($insightDBLink,$SQL)){
    	     $msg = "<img src='/images/okay-icon.gif'>Record is undo pre-processed!!<br>";
  		$msg .= "Reference Number : <font color='red'>CR".sprintf("%06d",$ID)."</font>";
    }
  
  }
  else if($Act=='deny'){
  	if(EmailNotify($ID, 'denied')){
     		$SQL="UPDATE tblChqReq
        		SET ProcessStatus='D', ProcessedBy='$PHP_AUTH_USER', 
        		ProcessDate='$date', FormStatus='D' WHERE ID='$ID'";
  
      		if(mysqli_query($insightDBLink,$SQL)){
      			$msg = "<img src='/images/okay-icon.gif'>Record is denied!!<br>";
  			$msg .= "Reference Number : <font color='red'>CR".sprintf("%06d",$ID)."</font>";
  		
  			//////////////////////////////////
      			//start edit by karen - 19-08-03
      			$SQL="SELECT OffSet FROM tblChqReq where ID='$ID'";
      			$os_res=mysqli_query($insightDBLink,$SQL);
      			$os_row=mysqli_fetch_object($os_res);
      			$offset=$os_row->OffSet;
      			if($offset=='Y') Delete_Receipt_during_DenyCR($ID);
      			//end edit by karen - 19-08-03
      			//////////////////////////////////
  		
  		}
    	}
  }
  else if($Act=='cancel'){
    	if(EmailNotify($ID, 'cancelled')){
     	 $SQL="UPDATE tblChqReq
        		SET ProcessStatus='C', ProcessedBy='$PHP_AUTH_USER', 
        		ProcessDate='$date', FormStatus='C' WHERE ID='$ID'";
  
      	 if(mysqli_query($insightDBLink,$SQL)){
      	 	$msg = "<img src='/images/okay-icon.gif'>Record is cancelled!!<br>";
  			$msg .= "Reference Number : <font color='red'>CR".sprintf("%06d",$ID)."</font>";
      	 }
     }
  }
  
  
  
  function EmailNotify($ID,$status_name){
global $insightDBLink;
  
  global $server_path;
global $insight_root;
  //global $status_name;
  //global $requester;
  global $PHP_AUTH_USER;
  
  //=====================================
  //Create array for staff name
  //=====================================
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName, Email
  		FROM tblStaffInfo
  		ORDER By LoginName";
  $res=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($res)){
  		$login=$row->LoginName;
  		if($row->StaffNickname=='')
    			$staff=$row->StaffNameLast." ".$row->StaffNameFirst;
  		else
    			$staff=$row->StaffNickname." ".$row->StaffNameLast;
  		
  		$StaffName[$login]=$staff;
  		$StaffEmail[$login]=$row->Email;
  }//end while
  
  //=====================================
  //Get requester name and status
  //=====================================
  $SQL="SELECT Requester FROM tblChqReq WHERE ID='$ID'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  $requester=$row->Requester;
  
  
  // Get Requester & Approver Email
  $request_name = $StaffName[$requester];
  $request_email = $StaffEmail[$requester];
  $recipient[] = $request_email;
  
  $approver_name = $StaffName[$PHP_AUTH_USER];
  $approver_email = $StaffEmail[$PHP_AUTH_USER];
  $headers = $approver_email;
  $from_title = $approver_name;
  
  
  
  //subject
  $subject = "Your Cheque Requisition Application : CR".sprintf("%06d",$ID)." is $status_name";
  
  // message
  $message .= "This is to notify you that your email application is $status_name\r\n\n";
  $message .= "Reference number : CR".sprintf("%06d",$ID)."\r\n\n";
  
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
  
  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?ID=$ID&Act=view&Frm=Outlook\r\n\n";
  
  
  // here I send the email
  if(smtp_mail($recipient, $subject, $message, $headers, $from_title)){
     	$send=1;
      	return true;
  }else{
     	$send=0;
      	return false;
  }//end if-else  
  
} //end function EmailNotify
  
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
<!--

function exitbtn(){
<?php  if($Frm!='Outlook'){ ?>		
  opener.history.go(0);
<?php  } ?>
  window.close();
}


//-->
</script>

<TITLE>Cheque Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<CENTER>
	   <p>	
	   <font><?php  echo $msg; ?></font>
        <p>
        <?php  if($err){ ?>
                 <a href="javascript:window.history.go(-1);">Back</a> |
                 <a href='javascript:exit2();'>Exit</a>
	  <?php   }else { //button(exitbtn); ?>
      <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
		<?php  } ?>

</CENTER>
</BODY>
</HTML>





