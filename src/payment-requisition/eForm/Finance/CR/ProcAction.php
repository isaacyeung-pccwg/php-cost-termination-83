<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
global $insightDBLink;

$ID = _request_function('ID');
$RefNo = _request_function('RefNo');
$Action = _request_function('Action');

?>
<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<?php   
  
  // get action date
  $date=date("Y-m-d H:i:s");
  
  if(trim($Action)=='appr'){
  
  $SQL="SELECT ID, FormStatus
    FROM tblChqReq
    WHERE FormStatus='R' AND ProcessedBy='$PHP_AUTH_USER'
    ORDER by ID ASC";
  
    $pp_result=mysqli_query($insightDBLink,$SQL); 
    
    while($row=mysqli_fetch_object($pp_result)){
    	$ID=$row->ID;
    	$SQL="SELECT CRRefNo, Type
         FROM tblChqReq
         WHERE ID='$ID'";
        $result=mysqli_query($insightDBLink,$SQL); 
        $row=mysqli_fetch_object($result);
        $RefNo=$row->CRRefNo;
        $formtype=$row->Type;
    	
    	if(EmailToReq('processed')){
    	  $SQL="UPDATE tblChqReq
          SET ProcessStatus='P'";
        $SQL.= ", ProcessedBy='".$PHP_AUTH_USER."', ProcessDate='";
        $SQL.= $date."', FormStatus='P' WHERE ID='".$ID."'";
        
        $result=mysqli_query($insightDBLink,$SQL);
        
        //Update tblPtnrPaymentLog as well if Type=Cost_R
        if($formtype=='Cost_R'){
        	$SQL="SELECT Amount, PayAll, PtnrPayLogID
        		FROM tblChqReq_RCost_Details
        		WHERE ChqReqID='$ID'";
        	$log_res=mysqli_query($insightDBLink,$SQL);
        	while($log_row=mysqli_fetch_object($log_res)){
        		//Get current Payment in tblPtnrPayment_Log
        		$SQL="SELECT Payment FROM tblPtnrPayment_Log
        			WHERE ID='$log_row->PtnrPayLogID'";
        		$pmt_res=mysqli_query($insightDBLink,$SQL);
        		$pmt_row=mysqli_fetch_object($pmt_res);
        		$pmt=$pmt_row->Payment;
        			
        		$pmt+=$log_row->Amount;
        		
        		//update tblPtnrPaymentLog
        		$SQL="UPDATE tblPtnrPayment_Log SET
        			Payment='$pmt',
        			PayAll='$log_row->PayAll'
        			WHERE ID='$log_row->PtnrPayLogID'
        			";
        		if(!mysqli_query($insightDBLink,$SQL)) echo "<br>Update tblPtnrPayment_Log error";
        	}
        }//end if	
        
      }
    }	
  }
  else if(trim($Action)=='pproc'){
    
  //===================================
  //modified by karen 2004-10-03
  /*
    $SQL="UPDATE tblChqReq
      SET FormStatus='R', ProcessedBy='$PHP_AUTH_USER' WHERE ID='".$ID."'";
  */
    $SQL="UPDATE tblChqReq
      SET FormStatus='R', ProcessStatus='R' WHERE ID='".$ID."'";
  //===================================
  
    $result=mysqli_query($insightDBLink,$SQL);
  
  }
  else if(trim($Action)=='undopp'){
  
  //===================================
  //modified by karen 2004-10-03
  /*
    $SQL="UPDATE tblChqReq
      SET FormStatus='A', ProcessedBy='' WHERE ID='".$ID."'";
 */ 
    $SQL="UPDATE tblChqReq
      SET FormStatus='A', ProcessStatus='0' WHERE ID='".$ID."'";
     
  //===================================
  
    $result=mysqli_query($insightDBLink,$SQL);
  
  }
  else if(trim($Action)=='deny'){
    $SQL="SELECT CRRefNo, Type
       FROM tblChqReq
       WHERE ID='$ID'";
    $result=mysqli_query($insightDBLink,$SQL); 
    $row=mysqli_fetch_object($result);
    $RefNo=$row->CRRefNo;
    $formtype=$row->Type;
  
    if(EmailToReq('denied')){
      $SQL="UPDATE tblChqReq
        SET ProcessStatus='D', ProcessedBy='".$PHP_AUTH_USER."', ProcessDate='";
      $SQL.= $date."', FormStatus='D' WHERE ID='".$ID."'";
  
      $result=mysqli_query($insightDBLink,$SQL);
      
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
  else if(trim($Action)=='cancel'){
    $SQL="SELECT CRRefNo, Type
      FROM tblChqReq
      WHERE ID='$ID'";
    
    $result=mysqli_query($insightDBLink,$SQL); 
    $row=mysqli_fetch_object($result);
    $RefNo=$row->CRRefNo;
    $formtype=$row->Type;
    
    if(EmailToReq('cancelled')){
      $SQL="UPDATE tblChqReq
        SET ProcessStatus='C', ProcessedBy='".$PHP_AUTH_USER."', ProcessDate='";
      $SQL.= $date."', FormStatus='C' WHERE ID='".$ID."'";
  
      $result=mysqli_query($insightDBLink,$SQL);
    }
  }
  
  function EmailToReq($Type){
global $insightDBLink;
    
    global $ID;
    global $formtype;
    global $PHP_AUTH_USER;
    global $server_path;
global $insight_root;
    
    
    //send email to requester 
    // get requester email
    $SQL="SELECT CRRefNo, Requester, tblStaffInfo.Email
      FROM tblChqReq
      LEFT JOIN tblStaffInfo ON Requester=tblStaffInfo.LoginName
      WHERE ID='$ID'";
    $result=mysqli_query($insightDBLink,$SQL);
    $reqrow=mysqli_fetch_object($result);
  
    // get hr email
    $SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname      
      FROM tblStaffInfo
      WHERE LoginName='$PHP_AUTH_USER'";
    $result=mysqli_query($insightDBLink,$SQL);
    $hrrow=mysqli_fetch_object($result);
    if($hrrow->StaffNickname=='')
      $FromTitle=$hrrow->StaffNameLast." ".$hrrow->StaffNameFirst;
    else
      $FromTitle=$hrrow->StaffNickname." ".$hrrow->StaffNameLast;
   
  
    // recipients
    $recipient[] = $reqrow->Email;
  
    // subject
    $subject = "Your Cheque Requisition : ".$reqrow->CRRefNo." is ".$Type;

    // sender mail 
    $headers = $hrrow->Email;
  
  	
    // message
    $message .= "This is to notify you that your cheque requisition is ".$Type.".\r\n";
    $message .= "Reference number : ";
    $message .= $reqrow->CRRefNo."\r\n";
    
    if($formtype=='Cost_R'){
    		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?ID=$ID&Act=view";
    }else{
		if($formtype=='Cost'){
    			$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?ID=";
    		}
    		else{	
        		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowRec.php?ID=";
    		}    
    		$message .= $ID;
    		if($Type=='processed'){
      		$message .= "&Action=proc";
    		}
    		else if($Type=='denied'){
      		$message .= "&Action=den";
    		}
    		else if($Type=='cancelled'){
      		$message .= "&Action=can";
    		}
    }
    
        //============================================================
	//modified by karen 2005-03-03
	$message .= "\r\n************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
    
  /*
    $headers .= "From: <$sender>\n";
    $headers .= "X-Sender: <$sender>\n";
    $headers .= "Return-Path: <$sender>\n"; // Return path for errors
*/
    // here I send the email
    /*
    echo "<br>rec=".$recipient[0];
    echo "<br>sub=".$subject;
    echo "<br>msg=".$message;
    echo "<br>header=".$headers;
    echo "<br>FromTitle=".$FromTitle;
    */
    if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
      $send=1;
      return true;
    }else{
      $send=0;
      return false;
    }
  }
  
  
  
?>





<script>
function exitbtn(){ 
  if(opener){
    opener.history.go(0);
  }
  window.close();
}
</script>

<title>Cheque Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >

<?php 
  
  
  if(trim($Action)=='appr'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Cheque Requisition has been processed.</font>";
    echo "<p>";
  }
  else if(trim($Action)=='pproc'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Cheque Requisition with reference number <font color='red'>$RefNo</font> has been pre-processed.</font>";
    echo "<p>";
  }
  else if(trim($Action)=='undopp'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Cheque Requisition with reference number <font color='red'>$RefNo</font> has been converted to approved status.</font>";
    echo "<p>";
  }
  else if(trim($Action)=='deny'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Cheque Requisition with reference number <font color='red'>$RefNo</font> has been denied.</font>";
    echo "<p>";
  }  
  else if(trim($Action)=='cancel'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Cheque Requisition with reference number <font color='red'>$RefNo</font> has been cancelled.</font>";
    echo "<p>";
  }
  //button(exitbtn); ?>
  <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php 	
  echo "</center>";
?>



</BODY>
</HTML>
