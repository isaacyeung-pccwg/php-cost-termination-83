<?php  
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$ID = _request_function('ID');
$Verifier = _request_function('Verifier');
$Type = _request_function('Type');
$Act = _request_function('Act');
$Fin_Verifier = _request_function('Fin_Verifier');
$Appr1_Comments = _request_function('Appr1_Comments');
$Appr2_Comments = _request_function('Appr2_Comments');
$Appr3_Comments = _request_function('Appr3_Comments');
$subject = _request_function('subject');
$message = _request_function('message');
$FinAppr_Comments = _request_function('FinAppr_Comments');

  // get action date
  $date=date("Y-m-d H:i:s");
  
  
  if($Act=='Save'){
  	//Change
  	$SQL="UPDATE tblChqReq set FinVerifiedBy='$Fin_Verifier' WHERE ID='$ID'";
  	if(!mysqli_query($insightDBLink,$SQL)) $msg= "<font><img src='".$insight_root."/error-icon.gif'>Error! Cannot change financial verifier!!</font>";
  	else{
  		
  		$msg= "<font><img src='".$insight_root."/okay-icon.gif'>Financial verifier has been changed sucessfully!!</font>";
  		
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
  		$Fin_Verifier=$matchrow->FinVerifiedBy; 
  		$Verifier=$matchrow->VerifiedBy; 
  		$CEO_Approver=trim($matchrow->CEOApprover);
  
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
  		$Processor=$matchrow->ProcessedBy;
  		$Processor_2=$matchrow->ProcessedBy_2;
  		
  		
  		if($Type=='NotLPS'){
  			EmailToVeri();
  		}else if($Type=='LPS'){
  			EmailToVeri_LPS();	
  		}
  		
  		
  		
  	  	
  	}
  }else{
  	 // get the all info 
	  $SQL="SELECT *
		  FROM tblChqReq
		  WHERE ID= '$ID' ";
	  $result=mysqli_query($insightDBLink,$SQL);
	  $matchrow=mysqli_fetch_object($result);
	
  }//end if-else
  
  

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
            	  	
            		  $btna_result=mysqli_query($insightDBLink,$SQL);
            		  $btna_row=mysqli_fetch_object($btna_result);
            		  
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



function EmailToVeri_LPS(){
global $insightDBLink;

 global $ID;
 global $VerifiedBy;
 global $Fin_Verifier;
 global $requester;
 global $server_path;
global $insight_root;
  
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
  $headers = $request_email;
  $from_title = $request_name;

//=====================================================
 //modified by karen 2004-09-20 - add VerifiedBy, FinVerifiedBy  
// get details from table
       $SQL = "SELECT a.ReqDate,a.CRRefNo, a.Type, a.NoOfApprover, a.Requester, 
       		a.VerifiedBy, a.FinVerifiedBy,
       		a.Approver1, a.Approver2, a.Approver3,a.CRRefNo,a.PurchaseType,
       		c.ACName,a.DueDate,a.Ccy, a.ChqAmt,a.Description,a.Vendor,
       		d.CoName AS VendorName,a.Payee,
       		concat(b.StaffNameLast,',',b.StaffNameFirst,',',b.StaffNickname) as RequesterName 
       		FROM tblChqReq a 
       		LEFT JOIN tblStaffInfo b ON b.LoginName=a.Requester 
       		LEFT JOIN tblChqReqSer c ON c.ACCode=a.PurchaseType 
       		LEFT JOIN tblVendor d ON d.ID=a.Vendor 
       		WHERE a.ID='$ID'";

  $result=mysqli_query($insightDBLink,$SQL);
  $approw=mysqli_fetch_object($result);

        $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       		WHERE LoginName='$approw->Requester'";
        $ccy_result=mysqli_query($insightDBLink,$SQL);
        $ccy_row=mysqli_fetch_object($ccy_result);


        $Type=$approw->Type;
        $PurchaseType=$approw->ACName;
        $DueDate=$approw->DueDate;
        if($approw->Ccy=='') $Ccy=$ccy_row->Ccy;
        else $Ccy=$approw->Ccy;
        $ChqAmt=$approw->ChqAmt;
        $Description=$approw->Description;
        $Vendor=$approw->VendorName;
        $Payee=$approw->Payee;
        $ReqDate=$approw->ReqDate;
        $ReqDate=date("Y-m-d", $ReqDate);


	$fin_verifier_name = $StaffName[$Fin_Verifier];
  	$fin_verifier_email = $StaffEmail[$Fin_Verifier];
  	$recipient[] = $fin_verifier_email;

  //===========================================
  //modified by karen 2004-10-08
  //subject
  
  //===========================================
  //modified by karen 2004-10-21
   $SQL="SELECT UrgentReason FROM tblChqReq WHERE ID='$ID'";
   //echo "<BR>".$SQL;
   $urg_res=mysqli_query($insightDBLink,$SQL);
   $urg_row=mysqli_fetch_object($urg_res);
 	
   // subject
   //modified by karen 2004-10-21
   if($urg_row->UrgentReason) $subject = "*** URGENT CASE *** ";
  //===========================================
  
  $subject .= "Payment Requisition Application : CR".sprintf("%06d",$ID)." is waiting for your verification (Financial)";
 
 //===========================================
 //modified by karen 2004-10-21
  if($urg_row->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
 //===========================================
   
 $message .= "This is the email application from $request_name who is waiting for your ";
 
 $message .= "(Financial) verification\r\n\n";
 
  
  //===========================================
  
  // message
  $message .= "Reference number : CR".sprintf("%06d",$ID)."\r\n";
  $message .= "Request Date : ".$approw->ReqDate."\r\n";
  $message .= "Requester : ".$approw->RequesterName."\r\n";
  $message .= "Type : $Type";
   if($Type=='Cost' || $Type=='Cost_R') $message .=" ($PurchaseType)";
  $message .= "\r\n";
  $message .= "Amount : $Ccy $ChqAmt\r\n";
  $message .= "Payment Description : ".$Description."\r\n";
  
  
  //Get data of circuit payment details
  	$SQL="SELECT 
  			tblChqReq_RCost_Details.CustomerID,
  			tblChqReq_RCost_Details.PartnerID,
  			tblChqReq_RCost_Details.InvoiceNo,
  			tblChqReq_RCost_Details.CircuitID,
  			tblChqReq_RCost_Details.PayType,
  			tblChqReq_RCost_Details.Ccy,
  			tblChqReq_RCost_Details.OutStanding,
  			tblChqReq_RCost_Details.Amount,
  			tblChqReq_RCost_Details.Justification,
  			tblChqReq_RCost_Details.PayFrm,
  			tblChqReq_RCost_Details.PayTo,
  			tblChqReq_RCost_Details.PayAll,
  			tblChqReqSer.ACName,
  			tblPartnerXCharge.ID AS ChargeID,
  			CONCAT(tblSale.CustomerID,'-',tblSale.CircuitID,'-',tblSale.CircuitPrefix) AS Format_CircuitID
  		FROM tblChqReq_RCost_Details
  		left join tblSale on tblSale.CircuitID=tblChqReq_RCost_Details.CircuitID
  		LEFT JOIN tblChqReqSer ON tblChqReqSer.ACCode=tblChqReq_RCost_Details.PayType
  		LEFT JOIN tblPartnerXCharge ON tblPartnerXCharge.Description=tblChqReqSer.ACName
  		WHERE ChqReqID='$ID'
  		";
  	$res=mysqli_query($insightDBLink,$SQL);
  	while($cir_row=mysqli_fetch_object($res)){
  		$View_CustID[]=$cir_row->CustomerID;
  		$View_PtnrID[]=$cir_row->PartnerID;
  		$View_CirID[]=$cir_row->CircuitID;
  		$View_FormatCirID[]=$cir_row->Format_CircuitID;
  		$View_ChargeID[]=$cir_row->ChargeID;
  		$View_Ccy[]=$cir_row->Ccy;
  		$View_OutStand[]=$cir_row->OutStanding;
  		$View_Amount[]=$cir_row->Amount;
  		$View_Justification[]=$cir_row->Justification;
  		$View_PayFrm[]=$cir_row->PayFrm;
  		$View_PayTo[]=$cir_row->PayTo;
  		$InvoiceNo=$cir_row->InvoiceNo;
  		
  	}//end while
  	$tol=sizeof($View_CustID);
  	$PartnerID=$View_PtnrID[0];
  
  // -----------------------------------------------------
  // generate list of payment details.
  // -----------------------------------------------------

 //==================================================================
 //Create customer array
      $SQL="SELECT ID, CustomerName FROM tblCustomer ORDER by ID";
      $res=mysqli_query($insightDBLink,$SQL);
      while($row=mysqli_fetch_object($res)){
      	$CustID[]=$row->ID;
      	$CustName[$row->ID]=$row->CustomerName;
      }
 //==================================================================
 //Create Payment Desc array
      $SQL="SELECT 
      		tblPartnerXCharge.ID,
      		tblChqReqSer.ACName,
      		tblChqReqSer.ACCode
      	FROM tblChqReqSer
      	LEFT JOIN tblPartnerXCharge ON tblPartnerXCharge.Description=tblChqReqSer.ACName
      	";
      $res=mysqli_query($insightDBLink,$SQL);
      while($row=mysqli_fetch_object($res)){
      	$PayDescID[]=$row->ID;
      	$PayDescACCode[$row->ID]=$row->ACCode;
      	$PayDescACName[$row->ID]=$row->ACName;
      }
   //==================================================================
   //Create Sale status array
    $SQL="SELECT ID, StatusName FROM tblSaleStatus
      		ORDER By ID";
    $res=mysqli_query($insightDBLink,$SQL);
    while($row=mysqli_fetch_object($res)){
      	$StatusName[$row->ID]=$row->StatusName;
    }
      		
    			
    if($tol){
      	  $message .= "\nDetails:\r\n";
      	  $message .= "=========\r\n";
      	  for($i=0;$i<$tol;$i++){
		$tmpCustID=$View_CustID[$i];
  		$tmpCirID=$View_CirID[$i];
  		$tmpFormatCirID=$View_FormatCirID[$i];
  		$tmpChargeID=$View_ChargeID[$i];
  		$tmpCoverFrm=$View_PayFrm[$i];
  		$tmpCoverTo=$View_PayTo[$i];
		$tmpCcy=$View_Ccy[$i];
		$tmpOutStand=$View_OutStand[$i];
  		$tmpPayment=$View_Amount[$i];
  		$tmpJustification=$View_Justification[$i];
  					
		$message .="Customer: ".$CustName[$tmpCustID]."\r\n";
		$message .="CircuitID: ".$tmpFormatCirID."\r\n";
		$message .="Description: ".$PayDescACName[$tmpChargeID]."\r\n";
		$message .="Cover Period: ".$tmpCoverFrm." to ".$tmpCoverTo."\r\n";
		$message .="Outstanding: ".$tmpCcy." ".$tmpOutStand."\r\n";	
		$message .="Payment: ".$tmpCcy." ".$tmpPayment."\r\n";
		if($tmpJustification){
			$message .="Justification: ".$tmpJustification."\r\n";
		}
		$message .="\n";
	  }//end for
          
    }//end if 
  $message .= "Vendor : ".$Vendor."\r\n";
   if($Payee) $message .= "Payee : ".$Payee."\r\n";
  $message .= "Payment Due Date : ".$DueDate."\r\n";

        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================


  //modified by karen 2004-10-08
  //subject
  
  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?ID=$ID&Act=view&FinVeri=1&New=1&Frm=Outlook&New=1\r\n\n";
  // here I send the email
  if(smtp_mail($recipient, $subject, $message, $headers, $from_title)){
      $send=1;
      return true;
  }else{
      $send=0;
      return false;
  }  
} //end function EmailToVeri_LPS

 
?>



<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>


function save(){
	firm = window.confirm("Are you sure to change financial verifier?");
  	if (firm==true){
  		this.FrmCRApp.Act.value="Save";
    		this.FrmCRApp.submit();
  	}
}


function reset(){
	this.FrmCRApp.reset();
}

function exitbtn(){ 
  <?php  if ($Act=='Save') {?>
  if(opener){
    opener.history.go(0);
  }
   <?php  } ?>	
  window.close();
}


function openWindow_2(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}
</script>

<title>Payment Requisition Application</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form name="FrmCRApp" action="ChangeFinVeri.php" method="post">
<input type='hidden' name='ID' value='<?php echo $matchrow->ID?>'>
<input type='hidden' name='Type' value='<?php echo $Type?>'>
<input type='hidden' name='Act'>

<?php  if($Act=='Save'){ ?>
	<center>
	<p><?php echo $msg; ?></p>
	<input type=button value='Exit' onClick='exitbtn();' class='W100'>
	</center>
<?php  }else{ ?>
<table width="500" border="0" cellspacing="0" cellpadding="0">
<tr> 
	<td colspan="2" class="THeader" width="500">Payment Requisition Application</td>
</tr>
<tr>
	<td width="150" height="25">Reference Number :</td>
      	<td height="25"> 
      		<?php  echo $matchrow->CRRefNo; ?> 
      	</td>
</tr>
<tr>
	<td width="150" height="25">Requester :</td>
      	<td height="25"> 
      		<?php  
  		$SQL="SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname
			 FROM tblStaffInfo
 			 WHERE LoginName='$matchrow->Requester'";
  		$result=mysqli_query($insightDBLink,$SQL);
  		$row=mysqli_fetch_object($result);
  
    		$StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    		if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }
      		
      		echo $StaffNameEnglish; 
      		?> 
      	</td>
</tr>
<tr>
	<td width="150" height="25">FormStatus :</td>
      	<td height="25"> 
      		<?php  
  		$SQL="SELECT StatusName
			 FROM tblAppStatus
 			 WHERE ID='$matchrow->FormStatus'";
  		$st_result=mysqli_query($insightDBLink,$SQL);
  		$st_row=mysqli_fetch_object($st_result);
  
    		echo $st_row->StatusName; 
      		?> 
      	</td>
</tr>     
<tr>
	<td width="150" height="25">Fin. verifier :</td>
	<td height="25"> 
                  <input type="hidden" name="Fin_Verifier">
                  <input type='text' class='W200' name='Fin_VerifierName' size='10' maxlength='30' disabled>
                  <a href="javascript:openWindow_2('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=Fin_VerifierName&ID=Fin_Verifier&Type=CRVF',300,200)"> 
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
       </td>
</tr>   
<tr><td colspan="2">
	<input type=button value='Save' onClick='save();' class='W100'>
	<input type=button value='Reset' onClick='reset();' class='W100'>
	<input type=button value='Exit' onClick='exitbtn();' class='W100'>
</td></tr>    
</table>
<?php  } ?>
</form>
</BODY>
</HTML>
