<?php 
  //$GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  //include_once($insight_phpInc_path . "/auth.inc.php");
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
  }
  else if($username==$matchrow->Approver2){
    $ChkStatus = $matchrow->Status2;
  }
  else if($username==$matchrow->Approver3){
    $ChkStatus = $matchrow->Status3;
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
  
  
  if($approve=="on") $Action="approve"; 
  else if($deny=="on") $Action="deny"; 
  else if ($hold=="on") $Action="hold";
  else{
  	echo "<font>Sorry! You haven't select your option.</font>";
    	exit();
  }
  
  
  //==============================================
  // Action taken
  //==============================================
  
  if(trim($Action)=='approve'){
    
    //---test email duplicate
    //$i++;
    //------end test
    
    if(EmailFrmAppr('approved')){
      if($matchrow->Approver1==$username){
       $str="Status1='A', Date1='".$date."'";
      }
      else if($matchrow->Approver2==$username){
       $str.="Status2='A' , Date2='".$date."'";
      }
      else if($matchrow->Approver3==$username){
       $str.="Status3='A' , Date3='".$date."'";
      }
    
      $SQL="UPDATE tblChqReq SET ";
      $SQL.= $str." WHERE ID=".$ID;
    
      $result=mysqli_query($insightDBLink,$SQL);
    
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
    }
    $error=0;
  }else if(trim($Action)=='deny'){
  
    if(EmailFrmAppr('denied')){
      if($matchrow->Approver1==$username){
       $str="Status1='D', Date1='".$date."', FormStatus='D'";
      }
      else if($matchrow->Approver2==$username){
       $str.="Status2='D' , Date2='".$date."', FormStatus='D'";
      }
      else if($matchrow->Approver3==$username){
       $str.="Status3='D' , Date3='".$date."', FormStatus='D'";
      }
     
      $SQL="UPDATE tblChqReq SET ";
      $SQL.= $str." WHERE ID=".$ID;
    
      $result=mysqli_query($insightDBLink,$SQL);
    
      $error=0;
    }  
  }else if(trim($Action)=='hold'){
  
    if(EmailFrmAppr('on hold')){
      if($matchrow->Approver1==$username){
       $str="Status1='H', Date1='".$date."', FormStatus='H', HoldReason='$HoldReason'";
      }
      else if($matchrow->Approver2==$username){
       $str.="Status2='H' , Date2='".$date."', FormStatus='H', HoldReason='$HoldReason'";
      }
      else if($matchrow->Approver3==$username){
       $str.="Status3='H' , Date3='".$date."', FormStatus='H', HoldReason='$HoldReason'";
      }
     
      $SQL="UPDATE tblChqReq SET ";
      $SQL.= $str." WHERE ID=".$ID;
    
      $result=mysqli_query($insightDBLink,$SQL);
    
      $error=0;
    }    
  }else{
    echo "error";
    $error=1;
    
  }  
  
  function EmailFrmAppr($type){
  
  global $requester;
  global $username;
  global $ID;
  global $crref;
  global $formtype;
  global $server_path;
  global $HoldReason;
  
  //---test email duplicate
  //global $i;
  //global $date;
  //$test_rpt[]='karenm@corporate-access.com';
  //$test_sub=$crref."-- test i vlue : ".$i."--".$date;
  //$test_msg="test";
  //$test_hd='karenm@corporate-access.com';
  //$test_Title='karenm@corporate-access.com';
  //smtp_mail($test_rpt, $test_sub, $test_msg, $test_hd, $test_Title);
  //------end test
  
    //send email to requester
  
    //get requester email
    $SQL="SELECT Email 
      FROM tblStaffInfo
      WHERE LoginName='$requester'";
    $result=mysqli_query($insightDBLink,$SQL);  
    $reqrow=mysqli_fetch_object($result);
    
    
    //get approver name & email
    $SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname      
      FROM tblStaffInfo
      WHERE LoginName='$username'";
    $result=mysqli_query($insightDBLink,$SQL);  
    $approw=mysqli_fetch_object($result);
    if($approw->StaffNickname=='')
      $FromTitle=$approw->StaffNameLast." ".$approw->StaffNameFirst;
    else
      $FromTitle=$approw->StaffNickname." ".$approw->StaffNameLast;
   
  
    // recipients
    $recipient[]=$reqrow->Email;
    
    
    // get logistic offcer email if the payment requisition has
    // no good rec reason
    $SQL="SELECT NoRecReason FROM tblChqReq WHERE ID='$ID'";
    $rec_res=mysqli_query($insightDBLink,$SQL);
    $rec_row=mysqli_fetch_object($rec_res);
    if($rec_row->NoRecReason){
    		$SQL="SELECT tblStaffInfo.Email FROM tblStaffGps
    				LEFT JOIN tblStaffInfo ON tblStaffInfo.LoginName=tblStaffGps.LoginName
   	   			WHERE tblStaffGps.GroupID='LG'";
  		//echo $SQL."<br>";
  		$lg_res=mysqli_query($insightDBLink,$SQL);
  
  		while($lg_row=mysqli_fetch_object($lg_res)){
  			$Cc[] = $lg_row->Email;
  		}
    }
    
    // subject
    $subject = "Your Payment Requisition : ".$crref." is ".$type;

    // sender mail 
    $headers=$approw->Email;
    
    
  	
    // message
    $message .= "This is to notify you that your payment requisition application is ".$type." by ";
    $message .= $FromTitle."\r\n";
    $message .= "Reference number : ";
    $message .= $crref."\r\n";
    if($type=='on hold'){
    		$message .= "Hold Reason : $HoldReason\r\n";
    }
    
    if($formtype=='Cost'){
      $message .= "$server_path/eForm/Finance/CR/Cost_ShowRec.php?ID=";
    }
    else{
      $message .= "$server_path/eForm/Finance/CR/ShowRec.php?ID=";
    }
    $message .= $ID;
    if($type=='approved'){
      $message .="&Action=appr";
    }
    else if ($type=='denied'){
      $message .="&Action=den";
    }
    else if ($type=='on hold'){
      $message .="&Action=hold";
    }
  
    /*$headers .= "From: <$sender>\n";
    $headers .= "X-Sender: <$sender>\n";
    $headers .= "Return-Path: <$sender>\n"; // Return path for errors
    */

    // here I send the email
    if(smtp_mailcc($recipient,$recipient, $subject, $message, $headers, $FromTitle, $Cc)){
      $send=1;
      return true;
    }else{
      $send=0;
      return false;
    }  
  }
 
?>



<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<title>Payment Requisition Application</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >
<center>
<?php 
  if(trim($Action)=='approve'){
    echo "<font>The payment Requisition Application with reference number ".$matchrow->CRRefNo." has been approved.</font>";
  }else if(trim($Action)=='deny'){
    echo "<font>The Payment Requisition Application with reference number ".$matchrow->CRRefNo." has been denied.</font>";  
  }else if(trim($Action)=='hold'){
    echo "<font>The Payment Requisition Application with reference number ".$matchrow->CRRefNo." has been held.</font>";  
  }
 
?>
</center>

</BODY>
</HTML>