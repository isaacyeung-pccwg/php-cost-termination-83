<?php 
  //$GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  //include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
  include_once("CR_Common.php");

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
  if(($username!=$matchrow->Approver1)&&($username!=$matchrow->Approver2)&&($username!=$matchrow->Approver3)&&($username!=$matchrow->FinApprover) ){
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
  
if($matchrow->FormStatus=='AF')
{
echo "<font>Please notice that the application is already Financially Approved. You don't have to approve again!! Thank you!</font>";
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
    
    //---test email duplicate
    //$i++;
    //------end test
    
    if(EmailFrmAppr('approved')){
    	
      if($FinAppr=='1'){
		  if(!trim($CEOApprover))
		  {
    	 $SQL="UPDATE tblChqReq SET FinApprStatus='A', FinApprDate='$date', FormStatus='A'
    	 	WHERE ID=".$ID;
		  $result=mysqli_query($insightDBLink,$SQL);
      	   EmailToProc();
		  }
		  else
		  {
    	 $SQL="UPDATE tblChqReq SET FinApprStatus='A', FinApprDate='$date', FormStatus='WC',CEOAppStatus='WC'
    	 	WHERE ID=".$ID;
		  $result=mysqli_query($insightDBLink,$SQL);
      	   EmailToCEOApprover();
		  }
      }else{
      	if($matchrow->Approver1==$username){
      		
      		//==========================================
      		//modified by karen 2005-01-21
      		$str="Status1='A', Date1='".$date."', ";
      		
          	if($matchrow->Approver2 && $matchrow->Status2=='0') {
          		$str.="Status2='W', FormStatus='W' ";
      			//=================================
        		//modified by karen 2005-01-21
        		
        		if(EmailToAppr()) echo "<BR>Email Appr success!";
        		//=================================
      		}
      		else if($matchrow->Approver3 && $matchrow->Status3=='0'){
      			 $str.="Status3='W', FormStatus='W' ";
      			//=================================
        		//modified by karen 2005-01-21
        		if(EmailToAppr()) echo "<BR>Email Appr success!";
        		//=================================
      		}
      		else $str.="FormStatus='W' ";
      		//==========================================
      		
      	}
      	else if($matchrow->Approver2==$username){
      		 
      		 //=================================
        	 //modified by karen 2005-01-21
      		 $str.="Status2='A' , Date2='".$date."', ";
      		 
      	  	 if($matchrow->Approver3 && $matchrow->Status3=='0') {
      	  		$str.="Status3='W', FormStatus='W' ";
      			//=================================
        		//modified by karen 2005-01-21
        		if(EmailToAppr()) echo "<BR>Email Appr success!";
        		//=================================
      		 }
      		 else $str.="FormStatus='W' ";
      		//=================================
        	 
      	}
      	else if($matchrow->Approver3==$username){
       		 //=================================
        	 //modified by karen 2005-01-21
      		 $str.="Status3='A' , Date3='".$date."', ";
       		
       		 $str.="FormStatus='W' ";
      		 //=================================
        	 
      	}
    
      	$SQL="UPDATE tblChqReq SET ";
      	$SQL.= $str." WHERE ID=".$ID;
    
      	//echo "<BR>".$SQL;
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
        		  
        		  //modified by karen 2004-12-28		  
        		  $SQL="UPDATE tblChqReq SET FormStatus='VF' WHERE ID= '$ID' ";
        		  /*
        		  $SQL="UPDATE tblChqReq
        		    SET FormStatus='WF'
        		    WHERE ID= '$ID' ";
        		  */
        		  
        		  $result=mysqli_query($insightDBLink,$SQL);
        		  $allappr=1;
        		  
        		  if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          		  //modified by karen 2004-12-17
        		  EmailToVeri();
        	}  
      	}
      	else if ($num==2){
      		if($chkrow->Status1=='A' && $chkrow->Status2=='A'){
          		
          		//modified by karen 2004-12-28		  
        		$SQL="UPDATE tblChqReq SET FormStatus='VF' WHERE ID= '$ID' ";
        		/*  
          		$SQL="UPDATE tblChqReq
          		  SET FormStatus='WF'
          		  WHERE ID= '$ID' ";
          		*/
          		$result=mysqli_query($insightDBLink,$SQL);
          		$allappr=1;
          		
          		if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          		//modified by karen 2004-12-17
        		EmailToVeri();
        	}  
      	}
      	else if ($num==3){
      	  	if($chkrow->Status1=='A' && $chkrow->Status2=='A' && $chkrow->Status3=='A'){
          		//modified by karen 2004-12-28		  
        		$SQL="UPDATE tblChqReq SET FormStatus='VF' WHERE ID= '$ID' ";
        		/*
          		$SQL="UPDATE tblChqReq
            			SET FormStatus='WF'
            			WHERE ID= '$ID' ";
          		*/
          		$result=mysqli_query($insightDBLink,$SQL);
          		$allappr=1;
          		if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          		//modified by karen 2004-12-17
        		EmailToVeri();
        	}
      	}
      	
      	//if($allappr) EmailToFinAppr();
      }//end if-else	
    $error=0;  
    }
  }else if(trim($Action)=='deny'){
  
    if(EmailFrmAppr('denied')){
       	if($FinAppr=='1'){
        	 //modified by karen 2004-10-18 - FinAppr_Comments
        	 $SQL="UPDATE tblChqReq SET FinApprStatus='D', FinApprDate='$date', FormStatus='D'
    	 		WHERE ID=".$ID;
    
    		 //echo "<BR>".$SQL;
    		 $result=mysqli_query($insightDBLink,$SQL);
	}else{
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
 	
 	}//end if-else
      $error=0;
    }  
  }else if(trim($Action)=='hold'){
  
    if(EmailFrmAppr('on hold')){
    	
      if($FinAppr=='1'){
    	 	 //modified by karen 2004-10-11 remove $comments
    		
    	 	$SQL="UPDATE tblChqReq SET FinApprStatus='H', HoldReason='$HoldReason', FinApprDate='$date', FormStatus='H'
    	 		WHERE ID=".$ID;
    
        	//echo "<BR>".$SQL;
        	$result=mysqli_query($insightDBLink,$SQL);
       }else{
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
       }//end if-else	
      
      $error=0;
    }    
  }else{
    echo "error";
    $error=1;
    
  }  
  
  function EmailFrmAppr($type){
global $insightDBLink;
  
  global $requester;
  global $username;
  global $ID;
  global $crref;
  global $formtype;
  global $server_path;
global $insight_root;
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
    
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
    
    if($formtype=='Cost'){
      $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?ID=";
    }
    else{
      $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowRec.php?ID=";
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
 
 
 
  //modified by karen 2004-09-23
function EmailToFinAppr(){
global $insightDBLink;
 	
 	global $requester;
    	global $Approver;
    	global $Approver1;
    	global $Approver2;
    	global $Approver3;
    	global $PHP_AUTH_USER;
    	global $ID;
    	global $crref;
    	global $ReqDate;
    	
    	global $server_path;
global $insight_root;
    	global $HoldReason;
        global $formtype;
        
        global $Ccy;
        global $PurchaseType;
        global $PurchaseID;
        global $ChqAmt;
        global $Description;
        global $Vendor;
        global $Payee;
        global $DueDate;
        global $CircuitInfo;
        global $FinApprover;
        
        
    	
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
   
  
  	//create FIN. approver email 
  	$SQL="SELECT Email FROM tblStaffInfo
  	  WHERE LoginName='$FinApprover'";
  	//echo "<BR>SQL=".$SQL;
  	$result=mysqli_query($insightDBLink,$SQL);
   	$row=mysqli_fetch_object($result);
  	$recipient[]=$row->Email;
  	
  	
  
  
  	$SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
  	//echo "<BR>".$SQL;
  	$sql_res=mysqli_query($insightDBLink,$SQL);
 	$matchrow=mysqli_fetch_object($sql_res);
 	
 	 // subject
 	 //===============================
    	//modified by karen 2004-10-21
    	if($matchrow->UrgentReason) $subject = "*** URGENT CASE *** ";
    	//===============================
    	
 	 $subject .= "Payment Requisition Application : ".$crref." is waiting for your approval (Financial)";

	  // sender mail 
	  $headers = $reqrow->Email;
  
  	
	  // message
	//========================================
	//modified by karen 2004-10-21
  	if($matchrow-->UrgentReason){
  		$message .= "********************\r\n";
  		$message .= "Urgent Case !!!!!!!\r\n";
  		$message .= "********************\r\n";
  	}
	//========================================
	  $message .= "This is the email application from ";
	  $message .= $headers." who is waiting for your (Financial) approval\r\n\n";
	  $message .= "Reference number : ";
	  $message .= $crref."\r\n";
	  $message .= "Request Date : ".$ReqDate."\r\n";
	  $message .= "Requester : ".$FromTitle."\r\n\n";
	  
  	  $message .= "Type : $formtype";
 	  if($formtype=='Cost' || $formtype=='Cost_R' || $formtype=='General') $message .=" ($PurchaseType)";
 	  else if($formtype=='Capex'){
   		$SQL="SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
   		$c_res=mysqli_query($insightDBLink,$SQL);
   		$c_row=mysqli_fetch_object($c_res);
   		$message .=" ($c_row->Name)";
   	 }
  	 $message .= "\r\n";
  	 $message .= "Amount : $Ccy $ChqAmt\r\n";
  	 $message .= "Payment Description : ".$Description."\r\n";
  
  	 if($CircuitInfo=='Y'){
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
     
     
     $SQL="Select Veri_Comments, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     $comment_res=mysqli_query($insightDBLink,$SQL);
     $comment_row=mysqli_fetch_object($comment_res);
     $Veri_Comments=$comment_row->Veri_Comments;
     $FinVeri_Comments=$comment_row->FinVeri_Comments;
     if(!$Appr1_Comments) $Appr1_Comments=$comment_row->Appr1_Comments;
     if(!$Appr2_Comments) $Appr2_Comments=$comment_row->Appr2_Comments;
     if(!$Appr3_Comments) $Appr3_Comments=$comment_row->Appr3_Comments;
     if(!$FinAppr_Comments) $FinAppr_Comments=$comment_row->FinAppr_Comments;
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier : ";
    	$message .= $Veri_Comments."\r\n\n";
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
     //=========================================


         //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
 
  	if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
 	 }
 	 //modified by karen 20004-07-13
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";
 	 	
 	 }
 	 //end - modified by karen 20004-07-13
  	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&FinAppr=1&Frm=Outlook\r\n\n";
  
  
  	 //==============================================
  	 //modified by karen 2004-11-15
  	 $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  	if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?&ID=";
 	 }
 	 //modified by karen 20004-07-13
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?Act=view&ID=";
 	 }
 	 //end - modified by karen 20004-07-13
  	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&FinAppr=1\r\n\n";
  	 //==============================================
  	 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}
//end modified by karen 2004-09-23  
  
//=========================================== 
// modified by karen 2004-09-23
// send to processor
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
   global $PHP_AUTH_USER;
   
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


//=========================================== 
// modified by karen 2004-09-23
// send to fin. verifier
function EmailToVeri(){
global $insightDBLink;
  
   
   global $requester;
   global $Fin_Verifier;
   global $ID;
   global $crref;
   global $ReqDate;
   global $PurchaseType;
   global $PurchaseID;
    	
   
   
   global $Approver;
   global $Approver1;
   global $Approver2;
   global $Approver3;
   global $PHP_AUTH_USER;
   
   
 
 	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
 
   global $Verifier;
   global $server_path;
global $insight_root;
   
 //modified by karen 2004-10-18
    global $Veri_Comments;
    global $FinVeri_Comments;
    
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
  
   //get financial verifier email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$Fin_Verifier'";
      
   $veri_result=mysqli_query($insightDBLink,$SQL);
   $veri_row=mysqli_fetch_object($veri_result);
   $veri_email=$veri_row->Email;
   $recipient[] = $veri_email;
   //==============================================
    
   $SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
   //echo "<BR>".$SQL;
   $sql_res=mysqli_query($insightDBLink,$SQL);
   $approw=mysqli_fetch_object($sql_res);
   
   $Type=$approw->Type;
   
   // subject
   //===============================
   //modified by karen 2004-10-21
   $SQL="SELECT UrgentReason FROM tblChqReq WHERE ID='$ID'";
   $urg_res=mysqli_query($insightDBLink,$SQL);
   $urg_row=mysqli_fetch_object($urg_res);
   if($urg_row->UrgentReason) $subject = "*** URGENT CASE *** ";
   //===============================
   
   $subject .= "Payment Requisition : ".$crref." is waiting for your verification (Financial)";

   // sender mail 
   $headers = $reqrow->Email;
  
   // message
   //========================================
   //modified by karen 2004-10-21
   if($urg_row->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
  //========================================
   
   $message .= "This is the email application from ";
  
  $message .= $headers." who is waiting for your (Financial) verification\r\n\n";
  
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
            		  
            		  if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  	  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
            		  
            		  /*
            		  if(isBtNAProd($btna_row->ProductID)) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  	  else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  	  */	  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
     
     
     //=========================================
     //modified by karen 2005-01-21
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     $SQL="Select Veri_Comments, Veri_Comments2, Veri_Comments3, FinVeri_Comments $select_str
     		FROM tblChqReq WHERE ID='$ID'";
     //echo "<BR>".$SQL;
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
     //=========================================
     
        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
 
  if($approw->Type=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?FinVeri=1&ID=";
  }
  //modified by karen 20004-07-13
  else if($approw->Type=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?FinVeri=1&Act=view&New=1&ID=";
  }
  //end - modified by karen 20004-07-13
  else {
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?FinVeri=1&ID=";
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

//modified by karen 2004-09-23 
//=========================================== 



 //modified by karen 2005-01-21
function  EmailToAppr(){
 	
 	global $requester;
    	global $Approver;
    	global $Approver1;
    	global $Approver2;
    	global $Approver3;
    	global $username;
    	global $ID;
    	global $crref;
    	global $ReqDate;
    	
    	global $server_path;
global $insight_root;
    	global $HoldReason;
        global $formtype;
        
        global $Ccy;
        global $PurchaseType;
        global $PurchaseID;
        global $ChqAmt;
        global $Description;
        global $Vendor;
        global $Payee;
        global $DueDate;
        global $CircuitInfo;
        
   
   
   
  
    	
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
   
  
  
  	//create approver email array
  	$SQL="SELECT tblStaffGps.LoginName, tblStaffInfo.Email
  		FROM tblStaffGps
  		LEFT JOIN tblStaffInfo on tblStaffGps.LoginName=tblStaffInfo.LoginName
  		WHERE GroupID='CR'
  		ORDER BY StaffNameLast ASC";
  	$result=mysqli_query($insightDBLink,$SQL);
   
  	while($row=mysqli_fetch_object($result)){
  	  $LoginName[] = $row->LoginName;
  	  $Email[]=$row->Email;
  	  $total++;
    
  	} //end while
  
  	
  	
  	for($i=0;$i<$total;$i++){
    
  	  if($Approver==1){
  	    if($LoginName[$i]==$Approver1){
  	      $appr1=$LoginName[$i];
  	      $appr1email=$Email[$i];      
  	    }
  	  }
  	  else if($Approver==2){
  	    if($LoginName[$i]==$Approver1){
  	      $appr1=$LoginName[$i];
  	      $appr1email=$Email[$i];
  	    }
  	    if($LoginName[$i]==$Approver2){
  	      $appr2=$LoginName[$i];
  	      $appr2email=$Email[$i];
  	    }
  	  }
  	  else if($Approver==3){
  	    if($LoginName[$i]==$Approver1){
  	      $appr1=$LoginName[$i];
  	      $appr1email=$Email[$i];
  	    }
  	    if($LoginName[$i]==$Approver2){
  	      $appr2=$LoginName[$i];
  	      $appr2email=$Email[$i];
  	    }
  	    if($LoginName[$i]==$Approver3){
  	      $appr3=$LoginName[$i];
  	      $appr3email=$Email[$i];
  	    }
  	  }
  	}
  
  
  	//==============================================
  	//modified by karen 2005-01-21
  	if($Approver1==$username){
  		if($Approver2) $recipient[] = $appr2email;
  		else if($Approver3) $recipient[] = $appr3email;
  	}else if($Approver2==$username){
  		if($Approver3) $recipient[] = $appr3email;
  	}
  
  	//==============================================
  
  	
  	$SQL="SELECT * FROM tblChqReq WHERE ID='$ID'";
  	//echo "<BR>".$SQL;
  	$sql_res=mysqli_query($insightDBLink,$SQL);
 	$matchrow=mysqli_fetch_object($sql_res);
 	
 	
 	//===============================
    	//modified by karen 2004-10-21
    	$SQL="SELECT UrgentReason FROM tblChqReq WHERE ID='$ID'";
    	$urg_res=mysqli_query($insightDBLink,$SQL);
    	$urg_row=mysqli_fetch_object($urg_res);
    	if($urg_row->UrgentReason) $subject = "*** URGENT CASE *** ";
    	//===============================
 	
 	 // subject
 	 $subject .= "Payment Requisition Application : ".$crref." is waiting for your approval";

	  // sender mail 
	  $headers = $reqrow->Email;
  
  	
	  // message
	//========================================
	//modified by karen 2004-10-21
  	if($urg_row->UrgentReason){
  		$message .= "********************\r\n";
  		$message .= "Urgent Case !!!!!!!\r\n";
  		$message .= "********************\r\n";
  	}
	//========================================
	
	  $message .= "This is the email application from ";
	  $message .= $headers." who is waiting for your approval\r\n\n";
	  $message .= "Reference number : ";
	  $message .= $crref."\r\n";
	  $message .= "Request Date : ".$ReqDate."\r\n";
	  $message .= "Requester : ".$FromTitle."\r\n\n";
	  
  	  $message .= "Type : $formtype";
 	  if($formtype=='Cost' || $formtype=='Cost_R' || $formtype=='General') $message .=" ($PurchaseType)";
 	  else if($formtype=='Capex'){
   		$SQL="SELECT Name FROM tblCapexSer WHERE BudgetNo='$PurchaseID'";
   		$c_res=mysqli_query($insightDBLink,$SQL);
   		$c_row=mysqli_fetch_object($c_res);
   		$message .=" ($c_row->Name)";
   	 }
  	 $message .= "\r\n";
  	 $message .= "Amount : $Ccy $ChqAmt\r\n";
  	 $message .= "Payment Description : ".$Description."\r\n";
  
  	 if($CircuitInfo=='Y'){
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
            		  if(isBtNAProd($btna_row->ProductID)) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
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
     //modified by karen 2005-01-21
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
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
     //=========================================
     
       //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================

 
  	 if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?&ID=";
 	 }
 	 
 	 //modified by karen 20004-07-13
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Act=view&ID=";
 	 	
 	 }
 	 //end - modified by karen 20004-07-13
  	 
  	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new&Frm=Outlook\r\n\n";
  	 
  	 
  	 
  	 //===================================================
  	 //modified by karen 2004-11-15
  	 $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  	 if($formtype=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?&ID=";
 	 }
 	 else if($formtype=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?Act=view&ID=";
 	 	
 	 }
 	 else {
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?&ID=";
   	 }  
  	 $message .= $ID."&Action=new\r\n\n";
  	 //===================================================
  
  
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}
//end modified by karen 2005-01-20


function EmailToCEOApprover(){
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
   global $PHP_AUTH_USER;
   global $CEOApprover;
   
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
  
   //get CEO email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$CEOApprover'";
      
   $proc_result=mysqli_query($insightDBLink,$SQL);
   $proc_row=mysqli_fetch_object($proc_result);
   $proc_email=$proc_row->Email;
   $recipient[] = $proc_email;
   
   //get payment processor email
   //get requester name & email
   //$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email FROM tblStaffInfo WHERE LoginName='$Processor_2'";
      
   //$proc_result=mysqli_query($insightDBLink,$SQL);
   //$proc_row=mysqli_fetch_object($proc_result);
   //$proc_email=$proc_row->Email;
   //$recipient[] = $proc_email;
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
   
   
   $subject .= "Payment Requisition : ".$crref." is waiting for your Approval (CEO)";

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
  
  $message .= $headers." who is waiting for your Approval(CEO)\r\n\n";
  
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
 
    $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CEOApprView.php?ID=";
     
   $message .= $ID."&Action=new&CEOAppr=1&Frm=Outlook\r\n\n";
 
 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
  
  }//end of function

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