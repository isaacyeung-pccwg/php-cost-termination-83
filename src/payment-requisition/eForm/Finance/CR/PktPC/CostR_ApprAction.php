<?php 
  
 // $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
 // include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
  include_once("CR_Common.php");
  
  
  // get action date
  $date=date("Y-m-d H:i:s");
  
  //---test email duplicate
  //$i=0;
  //------end test
  
  $SQL="SELECT tblChqReq.*, 
    tblChqReqSer.ACName,
    tblVendor.CoName AS VendorName
    FROM tblChqReq 
    LEFT JOIN tblChqReqSer  ON tblChqReqSer.ACCode=tblChqReq.PurchaseType
    LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor 
    WHERE tblChqReq.ID='$ID'";
    
    //$SQL="SELECT Ccy, ChqAmt, Requester FROM tblChqReq WHERE ID='$ID'";
    //echo "<BR>".$SQL;
    $res=mysqli_query($insightDBLink,$SQL);
    $row=mysqli_fetch_object($res);
    $Ccy=$row->Ccy;
    $ChqAmt=$row->ChqAmt;
    $requester=$row->Requester;
    
    //===================================
  //modified by karen 2004-09-23
  $Approver=$row->NoOfApprover;
  $Approver1=$row->Approver1;
  $Approver2=$row->Approver2;
  $Approver3=$row->Approver3;
  $ReqDate=$row->ReqDate;
  
  //modified by karen 2005-01-26
  $Status1=$row->Status1;
  $Status2=$row->Status2;
  $Status3=$row->Status3;
  
  $PurchaseID=$row->PurchaseType;
  $PurchaseType=$row->ACName;
  $ChqAmt=$row->ChqAmt;
  $Description=$row->Description;
  $Vendor=$row->VendorName;
  $Payee=$row->Payee;
  $DueDate=$row->DueDate;
  $CircuitInfo=$row->CircuitInfo;
  $FinApprover=$row->FinApprover;
  $CEOApprover=$row->CEOApprover;
  $Processor=$row->ProcessedBy;
  
  //modified by karen 2004-10-13
  $Processor_2=$row->ProcessedBy_2;
  
  $formtype=$row->Type;
  $crref=$row->CRRefNo;
  
  //modified by karen 2004-12-28
  $Fin_Verifier=$row->FinVerifiedBy;
  
  //===================================
    	
     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       		WHERE LoginName='$requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);
     $ccy_row=mysqli_fetch_object($ccy_result);
     if($Ccy=='') $tmp_Ccy=$ccy_row->Ccy;
     else $tmp_Ccy=$Ccy;
     
     //1 - get USD rate
     $SQL="SELECT Rate from tblExchange where CurrencyFrom='$tmp_Ccy' and CurrencyTo='USD'";
     $res=mysqli_query($insightDBLink,$SQL);
     $row=mysqli_fetch_object($res);
     $usd_rate=$row->Rate;
     //echo "<BR>usd rate=".$usd_rate;
	
     //2 - calculate the tol in USD
     $USD_Tol=$ChqAmt*$usd_rate;
     //echo "<BR>usd tol=".$USD_Tol;

  
  //==============================================
  //Check if he is an approver of that application
  //==============================================
  if(($username!=$Approver1)&&($username!=$Approver2)&&($username!=$Approver3)&&($username!=$FinApprover)){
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
  if($username==$Approver1){
    $ChkStatus = $matchrow->Status1;
    $appr_num=1;
  }
  else if($username==$Approver2){
    $ChkStatus = $matchrow->Status2;
    $appr_num=2;
  }
  else if($username==$Approver3){
    $ChkStatus = $matchrow->Status3;
    $appr_num=3;
  }
  
  
  
  if($row->FormStatus!='W' && $ChkStatus=='W'){
    if($row->FormStatus=='A'){
      $str='approved.';
    }
    else if($row->FormStatus=='P'){
      $str='processed.';
    }
    else if($row->FormStatus=='D'){
      $str='denied.';
    }
    else if($row->FormStatus=='C'){
      $str='cancelled.';
    }
    else if($row->FormStatus=='H'){
      $str='held.';
    }
    echo "<font>Please notice that the application is already be ".$str." You don't have to approve again!! Thank you!</font>";
    exit();
  }
  
  
  
  
  if($appr_action=="1") {
  	$Action="approve"; 
  	$status='A';
  	$status_name='approved';
  }
  else if($appr_action=="2"){
  	 $Action="deny"; 
  	 $status='D';
  	$status_name='denied';
  }
  else if ($appr_action=="3") {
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
  	
  	
  	//===============================
  	//modified by karen 2004-10-19
  	if($FinAppr=='1') $str="FinApprStatus='$status', FinApprDate='$now'";
  	else{
  	  	
  	  	$str = "Status$appr_num='$status', Date$appr_num='$now'";
  	}
  	//===============================
  	
  	
  	
  	if($status=='D') $str .= ", FormStatus='D'";
  	else if ($status=='H') $str .= ", FormStatus='H', HoldReason='$HoldReason'";
  	
  	
  	$SQL="UPDATE tblChqReq SET $str
  		WHERE ID='$ID'";
  		
  	//echo "<BR>sql=".$SQL;	
 	if(!mysqli_query($insightDBLink,$SQL)){
 		 echo "Update tblChqReq error!";
 		 $err=1;
 	}
 	
 	$str="";
  	
  	if($status=='A'){
  		if($FinAppr=='1'){
			if(!trim($CEOApprover))
		  {
    			 $SQL="UPDATE tblChqReq SET FinApprStatus='A', FinApprDate='$date', FormStatus='A'
    			 	WHERE ID=".$ID;
    
        		//echo "<BR>".$SQL;
        		$result=mysqli_query($insightDBLink,$SQL);
      			EmailToProc();
		  }
		  else {
		  $SQL="UPDATE tblChqReq SET FinApprStatus='A', FinApprDate='$date', FormStatus='WC',CEOAppStatus='WC'
    	 	WHERE ID=".$ID;
		  $result=mysqli_query($insightDBLink,$SQL);
      	   EmailToCEOApprover();
		  }
      		}else{
  			//==============================================
  			//modified by karen 2005-01-28
  			
  			if($Approver1==$username){
       			
          			if($Approver2 && $Status2=='0') {
          				$str.="Status2='W', FormStatus='W' ";
      					//=================================
        				//modified by karen 2005-01-21
        				EmailToAppr();
        				//=================================
      				}
      				else if($Approver3 && $Status3=='0'){
      					 $str.="Status3='W', FormStatus='W' ";
      					//=================================
        				//modified by karen 2005-01-21
        				EmailToAppr();
        				//=================================
      				}
      				else $str.="FormStatus='W' ";
        		}
    	  		else if($Approver2==$username){
       			
       				if($Approver3 && $Status3=='0') {
      	  				$str.="Status3='W', FormStatus='W' ";
      					//=================================
        				//modified by karen 2005-01-21
        				EmailToAppr();
        				//=================================
      				}
      				else $str.="FormStatus='W' ";
      	  		}
    	  		else if($Approver3==$username){
       				$str.="FormStatus='W' ";
      	  		}
  		
  			$SQL="UPDATE tblChqReq SET ";
      	 	 	$SQL.= $str." WHERE ID=".$ID;
      	 
      	 		//echo "<BR>".$SQL;
      	 
      	 		$result=mysqli_query($insightDBLink,$SQL);
  			
  			//check if all approver approve the request
      			$SQL="SELECT OffSet, NoOfApprover, Status1, Status2, Status3
        			FROM tblChqReq
        			WHERE ID= '$ID' ";
      			$result=mysqli_query($insightDBLink,$SQL);
      			$chkrow=mysqli_fetch_object($result);
    
      			$num=$chkrow->NoOfApprover;
      			$allappr=0;
      			$offset=$chkrow->OffSet;
      		
      		
      			//=================================
       			//modified by karen 2004-11-30
      			$SQL="SELECT FinApprover FROM tblChqReq where ID='$ID'";
      			$fa_res=mysqli_query($insightDBLink,$SQL);
      			$fa_row=mysqli_fetch_object($fa_res);
      			//=================================
      	
      			if($num==1){
        			if($chkrow->Status1=='A'){
        			
        				$SQL="UPDATE tblChqReq
            					SET FormStatus='VF'
            					WHERE ID= '$ID' ";
          				$result=mysqli_query($insightDBLink,$SQL);
          				$allappr=1;
          				if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          				EmailToVeri();
        			}  
      			}
      			else if ($num==2){
        			if($chkrow->Status1=='A' && $chkrow->Status2=='A'){
          	
        		  		$SQL="UPDATE tblChqReq
            					SET FormStatus='VF'
            					WHERE ID= '$ID' ";
          				$result=mysqli_query($insightDBLink,$SQL);
          				$allappr=1;
          				if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
          			
          				//modified by karen 2004-12-17
        			  	EmailToVeri(); 
        			}  
      			}
      			else if ($num==3){
        			if($chkrow->Status1=='A' && $chkrow->Status2=='A' && $chkrow->Status3=='A'){
          		
        		  		//modified by karen 2004-10-09 - FormStatus='WF'	
        		  		$SQL="UPDATE tblChqReq
        		    			SET FormStatus='VF'
        		    			WHERE ID= '$ID' ";
        		  		$result=mysqli_query($insightDBLink,$SQL);
        		  		$allappr=1;
        	  			if($offset=='Y') Create_Receipt_during_ApproveCR($ID);
        	  	
        				//modified by karen 2004-12-17
        			  	EmailToVeri();
        			}
      			}
  			
  			
  		}//end if-else
  	
  	}//end if status='A'
    
     
     if(!$err){
     	$msg = "Record is $status_name!!<br>";
  		$msg .= "Reference Number : CR".sprintf("%06d",$ID)."";
  	}//end if
  }
  
  
  
  function EmailToProc(){
global $insightDBLink;
  
   
   global $requester;
   //global $Fin_Verifier;
   global $ID;
   global $crref;
   global $ReqDate;
   global $PurchaseType;
   global $PurchaseID;
   global $Processor;
   //modified by karen 2004-10-13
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
   
   //modified by karen 2004-10-13
   //get payment processor email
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
	
  
  if($approw->Type=='Cost'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowApprove.php?ID=";
  }
  else if($approw->Type=='Cost_R'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?Act=view&ID=";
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

//modified by karen 2004-09-23 
//===========================================   
  
  
//modified by karen 2004-09-23
function EmailToFinAppr(){
global $insightDBLink;
 	
 	
  global $server_path;
global $insight_root;
  global $PHP_AUTH_USER;
  global $HoldReason;
  
  global $tmp_ccy;
  global $ChqAmt;
  
  	
  global $requester;
  global $ID;
    	
  global $Approver;
  global $Approver1;
  global $Approver2;
  global $Approver3;
  global $FinApprover;
    	
    	
    	
    	
    	global $crref;
    	global $ReqDate;
    	
    	global $server_path;
global $insight_root;
    	
        global $formtype;
        
        
        global $PurchaseType;
        global $PurchaseID;
        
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
  	if($matchrow->UrgentReason){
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
  	 $message .= "Amount : $tmp_ccy $ChqAmt\r\n";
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
  	 $message .= $ID."&Action=new&FinAppr=1&Frm=Outlook\r\n\n";
  
  	 //=============================
  	 //modified by karen 2004-11-16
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
  	 $message .= $ID."&Action=new&FinAppr=1\r\n\n";
  	 //=======================
  
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}
  
function EmailToAppr(){
global $insightDBLink;
 	
 	
  global $server_path;
global $insight_root;
  global $username;
  global $Ccy; 
  global $ChqAmt; 
  global $requester; 
  global $ID; 
  global $Approver;
  global $Approver1;
  global $Approver2;
  global $Approver3;
  global $crref; 
  global $ReqDate; 
  global $formtype;
  global $PurchaseType; 
  global $PurchaseID; 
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
 	
 	 // subject
 	//===============================
    	//modified by karen 2004-10-21
    	if($matchrow->UrgentReason) $subject = "*** URGENT CASE *** ";
    	//===============================
 	 $subject .= "Payment Requisition Application : ".$crref." is waiting for your approval";

	  // sender mail 
	  $headers = $reqrow->Email;
  
  	
	  // message
	//========================================
   	//modified by karen 2004-10-21
  	if($matchrow->UrgentReason){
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
  
  	 
  	 //=============================
  	 //modified by karen 2004-11-16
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
  	 //=======================
  	 
  	 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}  
  
  function EmailNotify($ID,$status){
global $insightDBLink;
  
  global $server_path;
global $insight_root;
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
     //modified by karen 2004-10-18
     if(!$Veri_Comments) $select_str="Veri_Comments";
     if(!$Veri_Comments2){
     	if($select_str) $select_str.=", ";
     	$select_str.="Veri_Comments2";
     }
     if(!$Veri_Comments3){
     	if($select_str) $select_str.=", ";
     	$select_str.="Veri_Comments3";
     }
     if(!$FinVeri_Comments){
     	if($select_str) $select_str.=", ";
     	$select_str.="FinVeri_Comments";
     }
     if($select_str){
     	$SQL="Select $select_str FROM tblChqReq WHERE ID='$ID'";
     	$comment_res=mysqli_query($insightDBLink,$SQL);
     	$comment_row=mysqli_fetch_object($comment_res);
     	if(!$Veri_Comments) $Veri_Comments=$comment_row->Veri_Comments;
     	if(!$Veri_Comments2) $Veri_Comments2=$comment_row->Veri_Comments2;
     	if(!$Veri_Comments3) $Veri_Comments3=$comment_row->Veri_Comments3;
     	if(!$FinVeri_Comments) $FinVeri_Comments=$comment_row->FinVeri_Comments;
     }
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





