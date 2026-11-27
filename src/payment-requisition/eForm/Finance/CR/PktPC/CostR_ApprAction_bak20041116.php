<?php 
  
 // $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
 // include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
  
  // get action date
  $date=date("Y-m-d H:i:s");
  
  //---test email duplicate
  //$i=0;
  //------end test
  
  // get the all info 
  $SQL="SELECT *
  FROM tblChqReq
  WHERE ID= '$ID' ";
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  $requester=$matchrow->Requester;
  $crref=$matchrow->CRRefNo;
  $formtype=$matchrow->Type;
  
  
  //==============================================
  //Check if he is an approver of that application
  //==============================================
  if(($username!=$matchrow->Approver1)&&($username!=$matchrow->Approver2)&&($username!=$matchrow->Approver3)){
    echo "<font>Sorry your username is incorrect or you are not the approver of this application!!</font>";
    exit();
  }
  
  //==============================================
  //Check password
  //==============================================
  $login_success=ChkLogin($username, $password);
  if(!$login_success){
    echo "<font>Sorry your password is incorrect!!</font>";
    exit();
  }
  
  //==============================================
  //Check if approver already take action
  //==============================================
  if($username==$matchrow->Approver1){
    $ChkStatus = $matchrow->Status1;
    $appr_num=1;
  }
  else if($username==$matchrow->Approver2){
    $ChkStatus = $matchrow->Status2;
    $appr_num=2;
  }
  else if($username==$matchrow->Approver3){
    $ChkStatus = $matchrow->Status3;
    $appr_num=3;
  }
  
  
  if($matchrow->FormStatus!='W' && $ChkStatus=='W'){
    if($matchrow->FormStatus=='A'){
      $str='approved.';
    }
    else if($matchrow->FormStatus=='P'){
      $str='processed.';
    }
    else if($matchrow->FormStatus=='D'){
      $str='denied.';
    }
    else if($matchrow->FormStatus=='C'){
      $str='cancelled.';
    }
    else if($matchrow->FormStatus=='H'){
      $str='held.';
    }
    echo "<font>Please notice that the application is already be ".$str." You don't have to approve again!! Thank you!</font>";
    exit();
  }
  
  if($ChkStatus!='W'){
    if($ChkStatus=='A'){
      $str='approved.';
    }
    else if($ChkStatus=='P'){
      $str='processed.';
    }
    else if($ChkStatus=='D'){
      $str='denied.';
    }
    else if($ChkStatus=='C'){
      $str='cancelled.';
    }
    else if($ChkStatus=='H'){
      $str='held.';
    }
    
    echo "<font>Please notice that the application is already be ".$str.
      "You don't have to approve again!! Thank you!</font>";
    exit();
  }
  
  
  if($approve=="on") {
  	$Action="approve"; 
  	$status='A';
  	$status_name='approved';
  }
  else if($deny=="on"){
  	 $Action="deny"; 
  	 $status='D';
  	$status_name='denied';
  }
  else if ($hold=="on") {
  	$Action="hold";
  	$status='H';
  	$status_name='on hold';
  }
  else{
  	echo "<font>Sorry! You haven't select your option.</font>";
    	exit();
  }
  
  //=========================
  // Process data
  //=========================
  //echo "ID=".$ID."<br>";
  
  
  if(EmailNotify($ID, $status)){
  	
  	//Update record
  	$now=date("Y-m-d H:i:s", time());
  	
  	$str = "Status$appr_num='$status', Date$appr_num='$now'";
  	
  	if($status=='D') $str .= ", FormStatus='D'";
  	else if ($status=='H') $str .= ", FormStatus='H', HoldReason='$HoldReason'";
  	
  	$SQL="UPDATE tblChqReq SET $str
  		WHERE ID='$ID'";
 	if(!mysqli_query($insightDBLink,$SQL)){
 		 echo "Update tblChqReq error!";
 		 $err=1;
 	}
  	
  	if($status=='A'){
  		//check if all approver approve the request
      	$SQL="SELECT NoOfApprover, Status1, Status2, Status3
        		FROM tblChqReq
        		WHERE ID= '$ID' ";
      	$result=mysqli_query($insightDBLink,$SQL);
      	$chkrow=mysqli_fetch_object($result);
    
      	$num=$chkrow->NoOfApprover;
      	$allappr=0;
      	if($num==1){
        		if($chkrow->Status1=='A'){
          		$SQL="UPDATE tblChqReq
            			SET FormStatus='A'
            			WHERE ID= '$ID' ";
          		$result=mysqli_query($insightDBLink,$SQL);
          		$allappr=1;
        		}  
      	}
      	else if ($num==2){
        		if($chkrow->Status1=='A' && $chkrow->Status2=='A'){
          		$SQL="UPDATE tblChqReq
            			SET FormStatus='A'
            			WHERE ID= '$ID' ";
          		$result=mysqli_query($insightDBLink,$SQL);
          		$allappr=1;
        		}  
      	}
      	else if ($num==3){
        		if($chkrow->Status1=='A' && $chkrow->Status2=='A' && $chkrow->Status3=='A'){
          		$SQL="UPDATE tblChqReq
            			SET FormStatus='A'
            			WHERE ID= '$ID' ";
          		$result=mysqli_query($insightDBLink,$SQL);
          		$allappr=1;
        		}
      	}
      	
      	
  	}//end if status='A'
    
     
     if(!$err){
     	$msg = "Record is $status_name!!<br>";
  		$msg .= "Reference Number : CR".sprintf("%06d",$ID)."";
  	}//end if
  }
  
  
  function EmailNotify($ID,$status){
  
  global $server_path;
  global $status_name;
  global $requester;
  global $username;
  global $HoldReason;
  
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
  
  // Get Requester & Approver Email
  $request_name = $StaffName[$requester];
  $request_email = $StaffEmail[$requester];
  $recipient[] = $request_email;
  
  //echo "<Br>rec=".$recipient[0];
  
  $approver_name = $StaffName[$username];
  $approver_email = $StaffEmail[$username];
  $headers = $approver_email;
  $from_title = $approver_name;
  
  
  
  //subject
  $subject = "Your Payment Requisition Application : CR".sprintf("%06d",$ID)." is $status_name";
  
  // message
  $message .= "This is to notify you that your email application is $status_name by $approver_name\r\n\n";
  $message .= "Reference number : CR".sprintf("%06d",$ID)."\r\n\n";
  if($status=='H'){
    		$message .= "Hold Reason : $HoldReason\r\n";
  }
    
  $message .= $server_path."/eForm/Finance/CR/CostR_Details.php?ID=$ID&Act=view&Frm=Outlook\r\n\n";
  
  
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



<TITLE>Payment Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<CENTER>
	   <p>	
	   <font><?php  echo $msg; ?></font>
        <p>
       
</CENTER>
</BODY>
</HTML>





