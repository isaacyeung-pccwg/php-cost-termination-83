<?php 
  //$GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  //include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");

  // get action date
  $date=date("Y-m-d H:i:s");
  
  //---test email duplicate
  //$i=0;
  //------end test
  
  // get the all info 
  //modified by karen 2004-11-16
  /*
  $SQL="SELECT *
  FROM tblChqReq
  WHERE ID= '$ID' ";
  */
  
   $SQL="SELECT tblChqReq.*, 
    tblChqReqSer.ACName,
    tblVendor.CoName AS VendorName
    FROM tblChqReq 
    LEFT JOIN tblChqReqSer  ON tblChqReqSer.ACCode=tblChqReq.PurchaseType
    LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor 
    WHERE tblChqReq.ID='$ID'";
  
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  $requester=$matchrow->Requester;
  $crref=$matchrow->CRRefNo;
  $formtype=$matchrow->Type;
  $offset=$matchrow->OffSet;
   $Approver=$matchrow->NoOfApprover;
  $Approver1=$matchrow->Approver1;
  $Approver2=$matchrow->Approver2;
  $Approver3=$matchrow->Approver3;
  $ReqDate=$matchrow->ReqDate;
  
   $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       	WHERE LoginName='$matchrow->Requester'";
    $ccy_result=mysqli_query($insightDBLink,$SQL);
    $ccy_row=mysqli_fetch_object($ccy_result);
    if($matchrow->Ccy=='') $Ccy=$ccy_row->Ccy;
    else $Ccy=$matchrow->Ccy;
  
  $PurchaseID=$matchrow->PurchaseType;
  $PurchaseType=$matchrow->ACName;
  $ChqAmt=$matchrow->ChqAmt;
  $Description=$matchrow->Description;
  $Vendor=$matchrow->VendorName;
  $Payee=$matchrow->Payee;
  $DueDate=$matchrow->DueDate;
  $CircuitInfo=$matchrow->CircuitInfo;
  $FinApprover=$matchrow->FinApprover;
  $CEOApprover=$matchrow->CEOApprover;
  $Processor=$matchrow->ProcessedBy;
  $Processor_2=$matchrow->ProcessedBy_2;
  //modified by karen 2004-12-28
  $Fin_Verifier=$matchrow->FinVerifiedBy;
  
  //==============================================
  //Check if he is an approver of that application
  //==============================================
  if($username!=$matchrow->CEOApprover){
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
  if($username==$matchrow->CEOApprover){
    $ChkStatus = $matchrow->Status1;
  }
  
  
if($matchrow->FormStatus=='AC')
{
echo "<font>Please notice that the application is already Approved by CEO. You don't have to approve again!! Thank you!</font>";
    exit();
}
  
  if($appr_action=="1") $Action="approve"; 
  else if($appr_action=="2") $Action="deny"; 
  else if ($appr_action=="3") $Action="hold";
  else{
  	echo "<font>Sorry! You haven't select your option.</font>";
    	exit();
  }
  
  
  //==============================================
  // Action taken
  //==============================================
  
  if(trim($Action)=='approve'){
    
    if(EmailFrmAppr('approved')){
    	
    	 $SQL="UPDATE tblChqReq SET CEOAppStatus='A', CEOApprDate='$date', FormStatus='A'
    	 	WHERE ID=".$ID;
		  $result=mysqli_query($insightDBLink,$SQL);
      	   EmailToProc();
		         	 
      	}
      	
  }else if(trim($Action)=='deny'){
  
        if(EmailFrmAppr('denied')){
    	
    	 $SQL="UPDATE tblChqReq SET CEOAppStatus ='D',CEOAppr_Comments='$Reason',CEOApprDate ='$date', FormStatus='D'
    	 	WHERE ID=".$ID;
		  $result=mysqli_query($insightDBLink,$SQL);
      	  	         	 
      	}
	}else if(trim($Action)=='hold'){
  
    if(EmailFrmAppr('on hold')){
    	$SQL="UPDATE tblChqReq SET CEOAppStatus ='H',CEOAppr_Comments='$Reason',CEOApprDate ='$date', FormStatus='H'
    	 	WHERE ID=".$ID;
		  $result=mysqli_query($insightDBLink,$SQL);
      
    }    
  }else{
    echo "error";
    $error=1;
    
  }  
  
function EmailToProc(){
global $insightDBLink;
  
   
   global $requester;
   global $Fin_Verifier;
   global $ID;
   global $crref;
   global $ReqDate;
   global $PurchaseType;
   global $PurchaseID;
   global $Processor;
   global $Processor_2;
   global $username;
   
 	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
 
   global $Verifier;
   global $server_path;
global $insight_root;
   
   
   
    
   // get requester location currency
   $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
   	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID 
   	WHERE LoginName='$requester'";
   $ccy_result=mysqli_query($insightDBLink,$SQL);
   $ccy_row=mysqli_fetch_object($ccy_result);
  
  //get requester email
  $SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname 
  	  FROM tblStaffInfo
  	  WHERE LoginName='$requester'";
  $result=mysqli_query($insightDBLink,$SQL);  
  $reqrow=mysqli_fetch_object($result);
  if($reqrow->StaffNickname=='')
  	  $FromTitle=$reqrow->StaffNameLast." ".$reqrow->StaffNameFirst;
  else
  	  $FromTitle=$reqrow->StaffNickname." ".$reqrow->StaffNameLast;
  
   //get processor email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   
   //get payment processor email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Processor_2'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   //==============================================
    
   $SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
   //echo "<BR>".$SQL;
   $sql_res=mysqli_query($insightDBLink,$SQL);
   $approw=mysqli_fetch_object($sql_res);
   
   $Type=$approw->Type;
   
   // subject
   //===============================
   //modified by karen 2004-10-21
   if($approw->UrgentReason) $subject = "*** URGENT CASE *** ";
   //===============================
   
   
   $subject .= "Payment Requisition : ".$crref." is waiting for your process";

   // sender mail 
   $headers = $reqrow->Email;
  
   // message
   //========================================
   //modified by karen 2004-10-21
    if($approw->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
    }
   //========================================
   
   $message .= "This is the email application from ";
  
  $message .= $headers." who is waiting for your process\r\n\n";
  
  $message .= "Reference number : ";
  $message .= $crref."\r\n";
  $message .= "Request Date : ".$ReqDate."\r\n";
  $message .= "Requester : ".$FromTitle."\r\n\n";
   $message .= "Type : $Type";
 	  if($Type=='Cost' || $Type=='Cost_R' || $Type=='General') $message .=" ($PurchaseType)";
 	  else if($Type=='Capex'){
   		$SQL="SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
   		$c_res=mysqli_query($insightDBLink,$SQL);
   		$c_row=mysqli_fetch_object($c_res);
   		$message .=" ($c_row->Name)";
   	 }
  	 $message .= "\r\n";
  	 $message .= "Amount : $Ccy $ChqAmt\r\n";
  	 $message .= "Payment Description : ".$Description."\r\n";
  
  	 if($approw->CircuitInfo=='Y'){
  	 $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$ID'";	
  	    /* 
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$ID'";	
            */
  	    $cir_result=mysqli_query($insightDBLink,$SQL);
      
  	    $number=mysqli_num_rows($cir_result);
  	    if($number) {
  	    		$message .="\nDestails: \r\n";
  	    		$message .="============\r\n";
  	    }
      
  	    while($row=mysqli_fetch_object($cir_result)){
                  if($row->Customer=='CA_USE'){
                      // get description
                      $SQL="SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                      $des_res=mysqli_query($insightDBLink,$SQL);
                      $des_row=mysqli_fetch_object($des_res);
                      $CircuitName=$des_row->Description;
                  }
                  else{
                      //Chk if it is BTNA Product
                      $SQL="SELECT tblSale.ProductID, tblSale.siteserial, tblSale.serviceid, 
                      		tblSale.serviceserial 
                      		FROM tblSale
            	  		WHERE CircuitID='$row->CircuitID'";
            	  	
            	  /*	
                      $SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, tblSWO.serviceid, 
                      		tblSWO.serviceserial 
                      		FROM tblSWO
            	  		WHERE CircuitID='$row->CircuitID'";
            	  */	
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  
            		  //modified by karen 2004-10-05
            		  if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  		  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 
 //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     //=========================================
     //modified by karen 2005-01-21
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $Veri_Comments2=$comment_row->Veri_Comments2;
     $Veri_Comments3=$comment_row->Veri_Comments3;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier 1: ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     //=========================================
     //modified by karen 2005-01-21
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     //=========================================
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
     //=========================================
 
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
 
  if($approw->Type=='Cost'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowApprove.php?ID=";
  }
   else {
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowApprove.php?ID=";
   }  
   $message .= $ID."&Action=new&Frm=Outlook\r\n\n";
 
 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
  
}

  function EmailFrmAppr($type){
global $insightDBLink;
  
  global $requester;
  global $ID;
  global $crref;
  global $formtype;
  global $server_path;
global $insight_root;
  global $Reason;

  
  //modified by karen 2004-10-18
  global $Appr1_Comments;
  global $Appr2_Comments;
  global $Appr3_Comments;
  global $FinAppr_Comments;
  global $username;
  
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
    
    //=================================
    //modified by karen 2004-10-19
    if($type=='denied' || $type=='on hold'){
    	//need to send alert to verifier, fin. verifier and all approvers
    	//modified by karen 2005-05-03 sent to verifier 2 and verifier 3 also
    	$SQL="SELECT 
    		Approver1, Status1,
    		Approver2, Status2,
    		Approver3, Status3,
    		v1.Email as Veri_Email, 
    		v2.Email as FinVeri_Email,
    		v3.Email as Veri_Email2,
    		v4.Email as Veri_Email3,
    		a1.Email as Appr1_Email,
    		a2.Email as Appr2_Email,
    		a3.Email as Appr3_Email
    		FROM tblChqReq
    		LEFT JOIN tblStaffInfo v1 on v1.LoginName=tblChqReq.VerifiedBy
    		LEFT JOIN tblStaffInfo v2 on v2.LoginName=tblChqReq.FinVerifiedBy
    		LEFT JOIN tblStaffInfo v3 on v3.LoginName=tblChqReq.VerifiedBy2
    		LEFT JOIN tblStaffInfo v4 on v4.LoginName=tblChqReq.VerifiedBy3
    		LEFT JOIN tblStaffInfo a1 on a1.LoginName=tblChqReq.Approver1
    		LEFT JOIN tblStaffInfo a2 on a1.LoginName=tblChqReq.Approver2
    		LEFT JOIN tblStaffInfo a3 on a1.LoginName=tblChqReq.Approver3
    		WHERE tblChqReq.ID='$ID'
    		";
    	$prev_res=mysqli_query($insightDBLink,$SQL);
    	$prev_row=mysqli_fetch_object($prev_res);
    	if($prev_row->Veri_Email) $Cc[]=$prev_row->Veri_Email;
    	if($prev_row->Veri_Email2) $Cc[]=$prev_row->Veri_Email2;
    	if($prev_row->Veri_Email3) $Cc[]=$prev_row->Veri_Email3;
    	
    	if($prev_row->FinVeri_Email) $Cc[]=$prev_row->FinVeri_Email;
    	if($prev_row->Appr1_Email && $prev_row->Status1=='A' && $prev_row->Approver1!='$username') $Cc[]=$prev_row->Appr1_Email;
    	if($prev_row->Appr2_Email && $prev_row->Status2=='A' && $prev_row->Approver2!='$username') $Cc[]=$prev_row->Appr2_Email;
    	if($prev_row->Appr3_Email && $prev_row->Status3=='A' && $prev_row->Approver3!='$username') $Cc[]=$prev_row->Appr3_Email;
    	
    }//end if
    //=================================
    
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
    		$message .= "Hold Reason : $Reason\r\n";
    }
    
     //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     
     //modified by karen 2005-01-21 - add Veri_Comments2, Veri_Comments3
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $Veri_Comments2=$comment_row->Veri_Comments2;
     $Veri_Comments3=$comment_row->Veri_Comments3;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier 1: ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     if($FinVeri_Comments) {
    	$message .= "\nComments from financial verifier : ";
    	$message .= $FinVeri_Comments."\r\n\n";
      }
      if($Appr1_Comments) {
    	$message .= "\nComments from approver 1 : ";
    	$message .= $Appr1_Comments."\r\n\n";
      }
      if($Appr2_Comments) {
    	$message .= "\nComments from approver 2 : ";
    	$message .= $Appr2_Comments."\r\n\n";
      }
      if($Appr3_Comments) {
    	$message .= "\nComments from approver 3 : ";
    	$message .= $Appr3_Comments."\r\n\n";
      }
      if($FinAppr_Comments) {
    	$message .= "\nComments from financial approver : ";
    	$message .= $FinAppr_Comments."\r\n\n";
      }
	  if($Reason) {
    	$message .= "\nComments from CEO : ";
    	$message .= $Reason."\r\n\n";
      }
     //=========================================
    
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
    
    //modified by karen 2004-12-16 : add show=1
    if($formtype=='Cost'){
      $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?show=1&ID=";
    }
    else{
      $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowRec.php?show=1&ID=";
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