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
$error = _request_function('error');
  
  
  //=====================================
  //Check access & get approvers
  //=====================================
  //check access
  
  //modified by karen 2004-07-13
  //modified by karen 2004-09-20 - add FinVerifiedBy  
  //modified by karen 2005-01-18 - add VerifiedBy2, VerifiedBy3
  $SQL="SELECT CRRefNo, NoOfApprover, Requester, VerifiedBy, VerifiedBy2, VerifiedBy3, FinVerifiedBy, 
  		Approver1, Approver2, Approver3, 
  		Ccy, ChqAmt
    		FROM tblChqReq
    		WHERE ID='$ID'";
  
  //end - modified by karen 2004-07-13
  
  		
  if(!($res=mysqli_query($insightDBLink,$SQL))) echo "Get Requester error!!";
  else{
		$row=mysqli_fetch_object($res);
		if($row->Requester!=$PHP_AUTH_USER ){
			echo "<img src='/images/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    			exit();
    		} else{
    			if($row->NoOfApprover==1){
    				$approver1=$row->Approver1;
  
  			}else if ($row->NoOfApprover==2){
    				$approver1=$row->Approver1;
    				$approver2=$row->Approver2;
  
  			}else if ($row->NoOfApprover==3){
    				$approver1=$row->Approver1;
    				$approver2=$row->Approver2;
    				$approver3=$row->Approver3;
  			} 
  			
  			//modified by karen 2004-07-13
  			$VerifiedBy=$row->VerifiedBy;
  			
  			//================================
  			//modified by karen 2005-01-18
  			$Verifier2=$row->VerifiedBy2;
  			$Verifier3=$row->VerifiedBy3;
  			//================================
  			
  			//================================
  			//modified by karen 2004-09-20
  			$Fin_VerifiedBy=$row->FinVerifiedBy;
  			$Approver=$row->NoOfApprover;
  			$requester=$row->Requester;
  			//================================
  			
  			//===============================
  			// update by karen 2004-06-01
 			if($row->Ccy=='') {
 				//Get local currency
 				 $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
    				   LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       				   WHERE LoginName='$row->Requester'";
        			$ccy_result=mysqli_query($insightDBLink,$SQL);
       				$ccy_row=mysqli_fetch_object($ccy_result);
 				
 				$Ccy=$ccy_row->Ccy;
      			}
      			else $Ccy=$row->Ccy;
        		$ChqAmt=$row->ChqAmt;
 			
 			 //1 - get USD rate
 			 $SQL="SELECT Rate from tblExchange where CurrencyFrom='$Ccy' and CurrencyTo='USD'";
 			 $usd_res=mysqli_query($insightDBLink,$SQL);
 			 $usd_row=mysqli_fetch_object($usd_res);
 			 $usd_rate=$usd_row->Rate;
 			 //echo "<BR>usd rate=".$usd_rate;
	
 			 //2 - calculate the tol in USD
 			 $USD_Tol=$ChqAmt*$usd_rate;
 			 //echo "<BR>usd tol=".$USD_Tol;
		
			  //3 - Check if approver is selected correctly
			  $tmp_apr1=$approver1;
			  $tmp_apr2=$approver2;
			  $tmp_apr3=$approver3;
        
        
  			  $SQL="SELECT 
				tblStaffGps.LoginName
        			FROM tblStaffGps
    				WHERE tblStaffGps.GroupID='CR' and tblStaffGps.BudgetFrm<='$USD_Tol' and tblStaffGps.BudgetTo>='$USD_Tol'";
  			  $apr_res=mysqli_query($insightDBLink,$SQL);
  			  while($apr_row=mysqli_fetch_object($apr_res)){
				if($tmp_apr1){
					if($tmp_apr1==$apr_row->LoginName) $apr1_found=1;
				}
				if($tmp_apr2){
					if($tmp_apr2==$apr_row->LoginName) $apr2_found=1;
				}
				if($tmp_apr3){
					if($tmp_apr3==$apr_row->LoginName) $apr3_found=1;
				}
   			}//end while
			//ravi rai commented
   			/*if($tmp_apr1 && !$apr1_found){
				$error=1;
				$msg="<img src='".$insight_root."/error-icon.gif'>$tmp_apr1 is not the correct approver for your claim with amount USD $USD_Tol";
  			 }
  			 if($tmp_apr2 && !$apr2_found){
				$error=1;
				$msg.="<br>$tmp_apr2 is not the correct approver for your claim with amount USD $USD_Tol";
  			 }
  			 if($tmp_apr3 && !$apr3_found){
				$error=1;
				$msg.="<br>$tmp_apr3 is not the correct approver for your claim with amount USD $USD_Tol";
  			 }
 
			*/ //ravi rai commented
  			//===============================================
  			
    		}//end if-else
   }//end if-else
  
  //=========================
  // Process data
  //=========================
 
 if(!$error){
 	//echo "ID=".$ID."<br>";
       
        //===================================
	//modified by karen 2004-09-20
	
	if(EmailToVeri()) $okay=1; 
 	else $okay=0;
 	
 	
 	if($okay){
  	
 		//==================================
 		//modified by karen 2005-01-26 - remove Status
 		
 		if($Approver==1){
      		 	if($approver1) $SQL_str=", Approver1='$approver1' ";
      		 }
      		 else if($pprover==2){
      			if($approver1 && $approver2){
      				$SQL_str.=", Approver1='$approver1', Approver2='$approver2' ";
      			}
        	 }
      		 else if($Approver==3){
      		 	if($approver1 && $approver2 && $approver3){
      				$SQL_str.=", Approver1='$approver1', Approver2='$approver2', Approver3='$approver3' ";
      			}
        	 }
        	 
        	 
        	 //==================================================
        	 //modified by karen 2004-12-22
        	 $SQL_str .= ", VerifiedBy='$VerifiedBy', VerifiedStatus='V', FormStatus='V' ";
        	
        	 $SQL_str .= ", FinVerifiedBy='$Fin_VerifiedBy', FinVerifiedStatus='VF' ";
        	 
        	 $SQL_str .=", FinApprStatus='WF'";
        	 //==================================================
        	 
        	 if($SQL_str){
        	 
        	 	$date=date("Y-m-d"); 
 	   		$SQL="UPDATE tblChqReq
 	   			SET ReqDate='$date' $SQL_str WHERE ID='$ID'";
        	 	
        	 	//echo "<BR>".$SQL;
        	 	if(!mysqli_query($insightDBLink,$SQL)) {
        	 		$okay=0;
        	 		$msg= "Update tblChqReq error!";
        	 	}else{
        	 		
        	 		//modified by karen 2004-07-02
        	 		if($VerifiedBy){
        	 			$msg="<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition with reference number <font color='red'><b>$row->CRRefNo</b></font> has been sent to verifier and waiting for verification.</font>";
        	 		}
        	 		
        	 		else{
        	 			$msg="<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition with reference number <font color='red'><b>$row->CRRefNo</b></font> has been sent to fin. verifier and waiting for verification (financial).</font>";
        	 		}
        	 	}
        	 }
 	 }else{
 			$msg= "<font><img src='".$insight_root."/error-icon.gif'>Email cannot be send to approver!</font>";
 	 }//end if-else
 	//end - modified by karen 2004-09-20
	//===================================
  	
 }//end of if !$error
 
 
  
  //============================
  //modified by karen 2004-10-08
  function EmailToVeri(){
global $insightDBLink;
  
 //modified by karen 2004-10-08
 global $ID;
 global $VerifiedBy;
 global $Fin_VerifiedBy;
 global $requester;
 //============================
  
 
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


//===================================
//modified by karen 2004-10-08
if($VerifiedBy){
	$verifier_name = $StaffName[$VerifiedBy];
  	$verifier_email = $StaffEmail[$VerifiedBy];
  	$recipient[] = $verifier_email;
  	
}else{
	$fin_verifier_name = $StaffName[$Fin_VerifiedBy];
  	$fin_verifier_email = $StaffEmail[$Fin_VerifiedBy];
  	$recipient[] = $fin_verifier_email;
}

//===================================
  
  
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
  
  $subject .= "Payment Requisition Application : CR".sprintf("%06d",$ID)." is waiting for your verification";
  if(!$VerifiedBy) $subject .= " (Financial)";
 
 //===========================================
 //modified by karen 2004-10-21
  if($urg_row->UrgentReason){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
 //===========================================
   
 $message .= "This is the email application from $request_name who is waiting for your ";
 
 if($VerifiedBy) $message .= "verification\r\n\n";
 else $message .= "(Financial) verification\r\n\n";
 
  
  
  
  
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
  		LEFT JOIN tblSale ON tblSale.CircuitID=tblChqReq_RCost_Details.CircuitID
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
  if($VerifiedBy){
	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Veri=1&ID=$ID&Act=view&Frm=Outlook&New=1\r\n\n";
  }else{
	//$message .= $server_path."/eForm/Finance/CR/CostR_ShowSubmit.php?FinVeri=1&ID=$ID&Act=view&Frm=Outlook&New=1\r\n\n";

	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?ID=$ID&Act=view&Frm=Outlook&New=1\r\n\n";
  		$message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/CostR_ShowSubmit.php?ID=";
  		$message .= $ID."&Action=new";

  }
  
  
  
  // here I send the email
  if(smtp_mail($recipient, $subject, $message, $headers, $from_title)){
      $send=1;
      return true;
  }else{
      $send=0;
      return false;
  }  
} //end function EmailNotify
  
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
<!--

function exitbtn(){
  opener.history.go(0);
  window.close();
}


//-->
</script>

<TITLE>Payment Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<CENTER>

	<p><?php  echo $msg; ?>
        <p>
        <?php  if($err){ ?>
                 <a href="javascript:window.history.go(-1);">Back</a> |
                 <a href='javascript:exit2();'>Exit</a>
	  <?php   }else button(exitbtn); ?>

</CENTER>
</BODY>
</HTML>





