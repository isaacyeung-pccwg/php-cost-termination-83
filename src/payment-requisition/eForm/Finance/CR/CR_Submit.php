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
  
$RefID = _request_function('RefID');
$error = _request_function('error');
$subject = _request_function('subject');
$message = _request_function('message');

// Get BtNA Product List (22 Jan 2003) By Desmond
$SQL = "SELECT * FROM tblProduct WHERE type='BTNA'";
$btnaprodrs = mysqli_query($insightDBLink,$SQL);
while($btnaprodrow=mysqli_fetch_object($btnaprodrs)){
	$btnaProd[]=($btnaprodrow->ID ?? '');
}

function isBtNAProd($inID){
	return btNAProd($inID);
}

function isBtNProd($inID){
	return btNProd($inID);
}
  
//  $SQL="SELECT CRRefNo, Type, NoOfApprover, Requester, Approver1, Approver2, Approver3
//    FROM tblChqReq
//    WHERE ID='$RefID'";


  $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID='$RefID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
 //echo  $sql_count." ".$vip_count;
 



//================================================
//modified by karen 2004-09-20 - add VerifiedBy, FinVerifiedBy    
//modified by karen 2004-07-09  
//modified by karen 2004-12-16 - add FinApprover
//modified by karen 2005-01-18 - add VerifiedBy2, VerifiedBy3
     $SQL = "SELECT a.ReqDate,a.CRRefNo, a.Type, a.NoOfApprover, a.Requester,
        a.VerifiedBy, a.VerifiedBy2, a.VerifiedBy3, a.FinVerifiedBy,
        a.Approver1, a.Approver2, a.Approver3, a.CircuitInfo,
        a.CRRefNo,a.PurchaseType as PurchaseID,c.ACName,a.DueDate,a.Ccy, a.ChqAmt,
        a.Description,a.Vendor,d.CoName AS VendorName,a.Payee,
        a.FinApprover,
        concat(b.StaffNameLast,',',b.StaffNameFirst,',',b.StaffNickname) as RequesterName 
        FROM tblChqReq a 
        LEFT JOIN tblStaffInfo b ON b.LoginName=a.Requester 
        LEFT JOIN tblChqReqSer c ON c.ACCode=a.PurchaseType 
        LEFT JOIN tblVendor d ON d.ID=a.Vendor 
        WHERE a.ID='$RefID'";
  //end-modified by karen 2004-07-09
  
    /*
       $SQL = "SELECT a.ReqDate,a.CRRefNo, a.Type, a.NoOfApprover, a.Requester,
        a.Approver1, a.Approver2, a.Approver3, a.CircuitInfo,
        a.CRRefNo,a.PurchaseType as PurchaseID,c.ACName,a.DueDate,a.Ccy, a.ChqAmt,
        a.Description,a.Vendor,d.CoName AS VendorName,a.Payee,
        concat(b.StaffNameLast,',',b.StaffNameFirst,',',b.StaffNickname) as RequesterName 
        FROM tblChqReq a 
        LEFT JOIN tblStaffInfo b ON b.LoginName=a.Requester 
        LEFT JOIN tblChqReqSer c ON c.ACCode=a.PurchaseType 
        LEFT JOIN tblVendor d ON d.ID=a.Vendor 
        WHERE a.ID='$RefID'";
*/

  $result=mysqli_query($insightDBLink,$SQL);
  $approw=mysqli_fetch_object($result);
  
  
   //modified by karen - 2004-07-05
  $Approver=($approw->NoOfApprover ?? '');
  $Approver1=($approw->Approver1 ?? '');
  $Approver2=($approw->Approver2 ?? '');
  $Approver3=($approw->Approver3 ?? '');
  $requester=($approw->Requester ?? '');
  $CRRefNo=($approw->CRRefNo ?? '');
  $ReqDate=($approw->ReqDate ?? '');
  $Verifier=($approw->VerifiedBy ?? '');
  //end - modified by karen
  
  //================================
  //modified by karen 2005-01-18
  $Verifier2=($approw->VerifiedBy2 ?? '');
  $Verifier3=($approw->VerifiedBy3 ?? '');
  //================================
  
  //================================
  //modified by karen 2004-09-20
  $Fin_Verifier=($approw->FinVerifiedBy ?? '');
  
  //modified by karen 2004-12-16
  $Fin_Approver=($approw->FinApprover ?? '');
  //================================
  

        $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$approw->Requester'";
        $ccy_result=mysqli_query($insightDBLink,$SQL);
        $ccy_row=mysqli_fetch_object($ccy_result);


        $Type=($approw->Type ?? '');
        $PurchaseID=($approw->PurchaseID ?? '');
        $PurchaseType=($approw->ACName ?? ''); //for cost and general only
        $DueDate=($approw->DueDate ?? '');
        if(($approw->Ccy ?? '')=='') $Ccy=($ccy_row->Ccy ?? '');
        else $Ccy=($approw->Ccy ?? '');
        $ChqAmt=($approw->ChqAmt ?? '');
        $Description=($approw->Description ?? '');
        $Vendor=($approw->VendorName ?? '');
        $Payee=($approw->Payee ?? '');
        $ReqDate=($approw->ReqDate ?? '');
        
      //   echo "<BR>ReqDate=".$ReqDate;
        
        //$ReqDate=date("Y-m-d", $ReqDate);
        
     //   echo "<BR>ReqDate=".$ReqDate;
 

//===============================
  // update by karen 2004-06-01
 
  //1 - get USD rate
  $SQL="SELECT Rate from tblExchange where CurrencyFrom='$Ccy' and CurrencyTo='USD'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  $usd_rate=($row->Rate ?? '');
  //echo "<BR>usd rate=".$usd_rate;
	
  //2 - calculate the tol in USD
  $USD_Tol=$ChqAmt*$usd_rate;
  //echo "<BR>usd tol=".$USD_Tol;
	
  //3 - Check if approver is selected correctly
  $tmp_apr1=($approw->Approver1 ?? '');
  $tmp_apr2=($approw->Approver2 ?? '');
  $tmp_apr3=($approw->Approver3 ?? '');
        
        
   $SQL="SELECT 
		tblStaffGps.LoginName
        	FROM tblStaffGps
    		WHERE tblStaffGps.GroupID='CR' and tblStaffGps.BudgetFrm<='$USD_Tol' and tblStaffGps.BudgetTo>='$USD_Tol'";
  $res=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($res)){
	if($tmp_apr1){
		if($tmp_apr1==($row->LoginName ?? '')) $apr1_found=1;
	}
	if($tmp_apr2){
		if($tmp_apr2==($row->LoginName ?? '')) $apr2_found=1;
	}
	if($tmp_apr3){
		if($tmp_apr3==($row->LoginName ?? '')) $apr3_found=1;
	}
   }//end while
	/*
   if($tmp_apr1 && !$apr1_found){
	$error=1;
	$err_msg="<img src='".$insight_root."/error-icon.gif'>$tmp_apr1 is not the correct approver for your claim with amount USD $USD_Tol";
   }
   if($tmp_apr2 && !$apr2_found){
	$error=1;
	$err_msg.="<br>$tmp_apr2 is not the correct approver for your claim with amount USD $USD_Tol";
   }
   if($tmp_apr3 && !$apr3_found){
	$error=1;
	$err_msg.="<br>$tmp_apr3 is not the correct approver for your claim with amount USD $USD_Tol";
   }
 
 */
  //===============================================



if(!$error){
	 
	 
	//===================================
	//modified by karen 2004-09-20
	/*
	if($Verifier){
  		if(EmailToVeri()) $okay=1; 
 		else $okay=0;
  	} else{
  		if(EmailToAppr()) $okay=1; 
 		else $okay=0;
  	}// end if-else 
  	*/
	
	if(EmailToVeri()) $okay=1; 
 	else $okay=0;
	//===================================
	 
	
  	
  	if($okay){
  	
 		
 		//modified by karen 2005-01-18 - remove all Status in SQL
 		if($Approver==1){
      		 	if($Approver1) $SQL_str=", Approver1='$Approver1' ";
      		 }
      		 else if($Approver==2){
      			if($Approver1 && $Approver2){
      				$SQL_str.=", Approver1='$Approver1',  
      				       Approver2='$Approver2' ";
      			}
        	 }
      		 else if($Approver==3){
      		 	if($Approver1 && $Approver2 && $Approver3){
      				$SQL_str.=", Approver1='$Approver1',  
      				       Approver2='$Approver2', 
      				       Approver3='$Approver3' ";
      			}
        	 }
        	 
        	 
        	 //==================================================
        	 //modified by karen 2004-09-20
        	 $SQL_str .= ", VerifiedBy='$Verifier', VerifiedStatus='V', FormStatus='V' ";
        	
        	 
        	 $SQL_str .= ", FinVerifiedBy='$Fin_Verifier', FinVerifiedStatus='VF' ";
        	 
        	 //modified by karen 2004-12-16
        	 //echo "<BR>Fin_Approver=".$Fin_Approver;
        	 $SQL_str .=", FinApprStatus='WF'";
        	 
        	 
        	 //else $SQL_str .= ", FormStatus='W' ";
        	 //==================================================
        	 
        	 
        	 if($SQL_str){
        	 
        	 
        	 	$date=date("Y-m-d"); 
 	   		$SQL="UPDATE tblChqReq
 	   			SET ReqDate='$date' $SQL_str WHERE ID='$RefID'";
        	 	
        	 	//echo "<BR>".$SQL;
        	 	if(!mysqli_query($insightDBLink,$SQL)) {
        	 		$okay=0;
        	 		$msg= "Update tblChqReq error!";
        	 	}else{
        	 		
        	 		//modified by karen 2004-07-02
        	 		if($Verifier){
        	 			$msg="<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition with reference number <font color='red'><b>$approw->CRRefNo</b></font> has been sent to verifier and waiting for verification.</font>";
        	 		}
        	 		
        	 		else{
        	 			$msg="<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition with reference number <font color='red'><b>$approw->CRRefNo</b></font> has been sent to fin. verifier and waiting for verification (financial).</font>";
        	 		
        	 			//================================================
        	 			//modified by karen 2004-09-20
        	 			/*
        	 			if($USD_Tol>100000){
        	 				$msg="<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition with reference number <font color='red'><b>$approw->CRRefNo</b></font> has been sent to 2nd level verifier(>US$100,000) and waiting for verification.</font>";
        	 			}else{
        	 				$msg="<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition with reference number <font color='red'><b>$approw->CRRefNo</b></font> has been sent to approver and waiting for approval.</font>";
        	 			}
        	 			*/
        	 			//========================================
        	 			
        	 		}
        	 	}
        	 }
 	 }else{
 			$msg= "<font><img src='".$insight_root."/error-icon.gif'>Email cannot be send to approver!</font>";
 	 }//end if-else
  	
  	
  	
  	//==================================
  	//modified by karen 2004-09-20
  	/*
  	if($USD_Tol>100000){
  		$msg.="<font color='red'><br><br>IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon EVO approval!!</font>";
  	}
  	*/
  	//==================================
  	
  	
  	
  	//end - modify by karen 2004-07-05
	
	
	
}//end if(!$error)


//====================================== 
//modified by karen 2004-09-20
function  EmailToAppr(){
global $insightDBLink;
 	
 	global $requester;
    	global $Approver;
    	global $Approver1;
    	global $Approver2;
    	global $Approver3;
    	global $PHP_AUTH_USER;
    	global $RefID;
    	global $CRRefNo;
    	global $ReqDate;
    	
    	global $Type;
    	global $PurchaseType;
    	global $PurchaseID;
    	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
    	
    	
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
  	if(($reqrow->StaffNickname ?? '')=='')
  	  $FromTitle=($reqrow->StaffNameLast ?? '')." ".($reqrow->StaffNameFirst ?? '');
  	else
  	  $FromTitle=($reqrow->StaffNickname ?? '')." ".($reqrow->StaffNameLast ?? '');
   
  
  
  	//create approver email array
  	$SQL="SELECT tblStaffGps.LoginName, tblStaffInfo.Email
  		FROM tblStaffGps
  		LEFT JOIN tblStaffInfo on tblStaffGps.LoginName=tblStaffInfo.LoginName
  		WHERE GroupID='EC'
  		ORDER BY StaffNameLast ASC";
  	$result=mysqli_query($insightDBLink,$SQL);
   
  	while($row=mysqli_fetch_object($result)){
  	  $LoginName[] = ($row->LoginName ?? '');
  	  $Email[]=($row->Email ?? '');
  	  $total++;
    
  	} //end while
  
  	//echo "<Br>$Approver1=".$Approver1;
  	//echo "<Br>$Approver2=".$Approver2;
  	//echo "<Br>$Approver3=".$Approver3;
  	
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
  
  
 	//echo "<Br>appr1email=".$appr1email;
  	//echo "<Br>appr2email=".$appr2email;
  	//echo "<Br>appr3email=".$appr3email;
  	
  	// recipients
  	if($appr1email) $recipient[] = $appr1email;
  	if($appr2email) $recipient[] = $appr2email;
  	if($appr3email) $recipient[] = $appr3email;
  
  	
  	
  	$SQL="SELECT * FROM tblExpClaim WHERE ID='$RefID'";
  	//echo "<BR>".$SQL;
  	$sql_res=mysqli_query($insightDBLink,$SQL);
 	$approw=mysqli_fetch_object($sql_res);
 	
 	
 	 // subject
 	 $subject = "Payment Requisition : ".$CRRefNo." is waiting for your approval";

	  // sender mail 
	  $headers = ($reqrow->Email ?? '');
  
  	
	  // message
	  $message .= "This is the email application from ";
	  $message .= $headers." who is waiting for your approval\r\n\n";
	  $message .= "Reference number : ";
	  $message .= $CRRefNo."\r\n";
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
  
  	 if(($approw->CircuitInfo ?? '')=='Y'){
  	   $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$RefID'";	
  	   /*   
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$RefID'";	
            */ 
  	    $cir_result=mysqli_query($insightDBLink,$SQL);
      
  	    $number=mysqli_num_rows($cir_result);
  	    if($number) {
  	    		$message .="\nDestails: \r\n";
  	    		$message .="============\r\n";
  	    }
      
  	    while($row=mysqli_fetch_object($cir_result)){
                  if(($row->Customer ?? '')=='CA_USE'){
                      // get description
                      $SQL="SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                      $des_res=mysqli_query($insightDBLink,$SQL);
                      $des_row=mysqli_fetch_object($des_res);
                      $CircuitName=($des_row->Description ?? '');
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
            		  if(isBtNAProd(($btna_row->ProductID ?? ''))) $CircuitName=formServiceID(($row->Customer ?? ''),($btna_row->siteserial ?? ''),($btna_row->serviceid ?? ''),($btna_row->serviceserial ?? ''));
		  		  else $CircuitName=($row->Customer ?? '')."-".($row->CircuitID ?? '')."-".($row->CircuitPrefix ?? '');
		  		  
                      
                  }
                  
  	          $message .="Customer: ".($row->CustomerName ?? '')." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format(($row->Amount ?? ''),2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
	 
	   $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID='$RefID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
  
 	 //$message .= "Vendor : ".$Vendor."\r\n";
 	if ( $vip_count > 0 ) {
	 
	  $message .= "Vendor : ".$Vendor." VIP \r\n";
	 } else {
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
	 
	 }
	
	
	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
	  
	//============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
	
	if(($approw->Type ?? '')=='Cost'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?ID=";
  	 }
  	 else {
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?ID=";
  	 }  
  	 $message .= $RefID."&Action=new&Frm=Outlook\r\n\n";
    
  	 $message .= "For BlackBerry / Pocket PC user, please click below :\r\n";
  	 if(($approw->Type ?? '')=='Cost'){
  		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/Cost_ShowSubmit.php?ID=";
  	 }else{
  		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/PktPC/ShowSubmit.php?ID=";
  
  	 }
  	 $message .= $RefID."&Action=new";
	
	
  
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
}
//====================================== 


function EmailToVeri(){
global $insightDBLink;
  
   
   global $requester;
   global $Approver;
   global $Approver1;
   global $Approver2;
   global $Approver3;
   global $PHP_AUTH_USER;
   global $RefID;
   global $CRRefNo;
   global $ReqDate;
 
 	global $Type;
    	global $PurchaseType;
    	global $PurchaseID;
    	global $Ccy;
    	global $ChqAmt;
    	global $Description;
    	global $Vendor;
    	global $Payee;
    	global $DueDate;
 
 
 
  
   global $Verifier;
   global $server_path;
global $insight_root;
   
   //modified by karen 2004-09-20
   global $Fin_Verifier;
   
    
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
  if(($reqrow->StaffNickname ?? '')=='')
  	  $FromTitle=($reqrow->StaffNameLast ?? '')." ".($reqrow->StaffNameFirst ?? '');
  else
  	  $FromTitle=($reqrow->StaffNickname ?? '')." ".($reqrow->StaffNameLast ?? '');
   
    
   //==============================================
   //modified by karen 2004-09-20 
   if($Verifier){  //send to functional verifier
   	$tmp_veri=$Verifier;
   }else{
   	$tmp_veri=$Fin_Verifier;
   }
   
   //get verifier email
   //get requester name & email
   $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$tmp_veri'";
      
   $veri_result=mysqli_query($insightDBLink,$SQL);
   $veri_row=mysqli_fetch_object($veri_result);
   $veri_email=($veri_row->Email ?? '');
   $recipient[] = $veri_email;
   //==============================================
    
   $SQL="SELECT * FROM tblChqReq WHERE ID='$RefID'";
   //echo "<BR>".$SQL;
   $sql_res=mysqli_query($insightDBLink,$SQL);
   $approw=mysqli_fetch_object($sql_res);
 	
   // subject
   //modified by karen 2004-10-21
   if(($approw->UrgentReason ?? '')) $subject = "*** URGENT CASE *** ";
   
   $subject .= "Payment Requisition : ".$CRRefNo." is waiting for your verification";

   //==================================
   //modified by karen 2004-09-20
   if(!$Verifier) $subject .= " (Financial)";
   //==================================
   
   
   // sender mail 
   $headers = ($reqrow->Email ?? '');
  
   // message
  //modified by karen 2004-10-21
  if(($approw->UrgentReason ?? '')){
  	$message .= "********************\r\n";
  	$message .= "Urgent Case !!!!!!!\r\n";
  	$message .= "********************\r\n";
  }
  
  $message .= "This is the email application from ";
  
   //==================================
   //modified by karen 2004-09-20
   if($Verifier) $message .= $headers." who is waiting for your verification\r\n\n";
   else $message .= $headers." who is waiting for your (Financial) verification\r\n\n";
   //==================================
   
  
  $message .= "Reference number : ";
  $message .= $CRRefNo."\r\n";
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
  
  	 if(($approw->CircuitInfo ?? '')=='Y'){
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
  	      WHERE ChqReqID='$RefID'";	
  	    /*  	
  	    $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
  	      tblChqReqCost.CircuitID, tblSWO.CircuitPrefix, Amount 
  	      FROM tblChqReqCost
  	      LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
  	      LEFT JOIN tblSWO ON tblChqReqCost.CircuitID=tblSWO.CircuitID
  	      WHERE ChqReqID='$RefID'";	
             */
  	    $cir_result=mysqli_query($insightDBLink,$SQL);
      
  	    $number=mysqli_num_rows($cir_result);
  	    if($number) {
  	    		$message .="\nDestails: \r\n";
  	    		$message .="============\r\n";
  	    }
      
  	    while($row=mysqli_fetch_object($cir_result)){
                  if(($row->Customer ?? '')=='CA_USE'){
                      // get description
                      $SQL="SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                      $des_res=mysqli_query($insightDBLink,$SQL);
                      $des_row=mysqli_fetch_object($des_res);
                      $CircuitName=($des_row->Description ?? '');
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
            		  if(isBtNAProd(($btna_row->ProductID ?? ''))) $CircuitName=formServiceID(($row->Customer ?? ''),($btna_row->siteserial ?? ''),($btna_row->serviceid ?? ''),($btna_row->serviceserial ?? ''));
		  		  else $CircuitName=($row->Customer ?? '')."-".($row->CircuitID ?? '')."-".($row->CircuitPrefix ?? '');
		  		  
                      
                  }
                  
  	          $message .="Customer: ".($row->CustomerName ?? '')." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format(($row->Amount ?? ''),2)."\r\n\n";
                  
                  
  		}
      
      
 	 }
  
  
    $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID='$RefID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
  
     if ( $vip_count > 0 ) {
	 
	  $message .= "Vendor : ".$Vendor." VIP \r\n";
	 } else {
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
	 
	 }
 	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
 
  if(($approw->Type ?? '')=='Cost'){
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?Veri=1&ID=";
  }
   else {
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?Veri=1&ID=";
   }  
   $message .= $RefID."&Action=new&Frm=Outlook\r\n\n";
 
 
 	 // here I send the email
 	 if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
 	   $send=1;
 	  
 	 }else{
 	   $send=0;
 	 
 	}
 	
 	return $send;
  
  }

//modified by karen 2004-07-05 
 
 
 
  
  
?>



<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
function exitbtn(){ 
  opener.history.go(0);
  window.close();
}
</script>


<TITLE>Payment Requisition Application</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" >

<CENTER>
<p>&nbsp</p>
<p>&nbsp</p>
<?php  if(!$error){ ?>
<font><?php echo $msg?></font>
<p><p>

  <?php  //button(exitbtn); ?>
  <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>

<?php  }else{ ?>
<font><?php echo $err_msg;?></font>
<p><p>
<?php  //button(exitbtn); ?>
<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>

<?php  } ?>
</CENTER>
</BODY>
</HTML>
