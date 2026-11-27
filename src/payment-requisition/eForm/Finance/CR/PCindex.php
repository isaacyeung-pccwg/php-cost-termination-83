<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$select = _request_function('select');
$match = _request_function('match');
$accountant = _request_function('accountant');
$approver = _request_function('approver');
$Ceo_approver = _request_function('Ceo_approver');
$fin_approver = _request_function('fin_approver');
$fin_verifier = _request_function('fin_verifier');
$verifier = _request_function('verifier');
$Act = _request_function('Act');
$prev_newtol = _request_function('prev_newtol');
$prev_pptol = _request_function('prev_pptol');
$job = _request_function('job');
$checking = _request_function('checking');
$newtol = _request_function('newtol');
$pptol = _request_function('pptol');

?>
<html>
<head>
<title>Payment Requisition Application</title>
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">



<?php 


if(!$select) $select='W';

$newtol=0;
$pptol=0;
$proctol=0;
$dentol=0;
$cantol=0;
$awaittol=0;

// get action date
$date=date("Y-m-d H:i:s");

  // get hr username
  $SQL="SELECT LoginName
  FROM tblStaffGps
  WHERE GroupID='PCR'";
  $result=mysqli_query($insightDBLink,$SQL);
  
  while($pcrow=mysqli_fetch_object($result)){
    if($PHP_AUTH_USER==$pcrow->LoginName)
      $match=1;
  }
  
  if($match!=1){
    echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    exit();
  }
  
  // check if requester is approver or hr
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE GroupID='CR' AND LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL);
  if(mysqli_fetch_row($result)){
    $approver=1;
  }
  // check if requester is approver or hr
  $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE (GroupID='FIN' or GroupID='ACR') AND LoginName='$PHP_AUTH_USER'";
  $result=mysqli_query($insightDBLink,$SQL);
  if(mysqli_fetch_row($result)){
    $accountant=1;
  }
  
  
  //==============================
    //modified by karen 2004-09-20
    $SQL="SELECT LoginName, GroupID
    FROM tblStaffGps
    WHERE (GroupID='CRVF' OR GroupID='CRF' OR GroupID='CRV' or GroupID='PRCA') AND LoginName='$PHP_AUTH_USER'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    while($aprow=mysqli_fetch_object($result)){
    	if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRVF'){
      		$fin_verifier=1;
    	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRF'){
      		$fin_approver=1;
			//RAVI RAI Added for CEO Approver
		}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='PRCA'){
      		$Ceo_approver=1;
			//RAVI RAI Added for CEO Approver
      	}else if($PHP_AUTH_USER==$aprow->LoginName && $aprow->GroupID=='CRV'){
      		$verifier=1;
      	}
    }//end while
    //==============================
  
if(trim($Act)=='other')
  {  if($job==2)
  	{	for($i=0;$i<$prev_newtol;$i++)
 		{	$tmp_box="Newcheckbox".$i;
 			$tmp_id="Newid".$i;
${$tmp_id} = $_POST[$tmp_id] ?? "";
 			$id = ${$tmp_id};
${$tmp_box} = $_POST[$tmp_box] ?? "";
			if(${$tmp_box}=='on')
			{	$SQL="UPDATE tblChqReq
    				SET FormStatus='R',
    				ProcessDate='$date'
    				WHERE ID='$id'";
    				$result=mysqli_query($insightDBLink,$SQL);
    			}
    		}
    	}else{  for($i=0;$i<$prev_newtol;$i++)
 		{	$tmp_box="Newcheckbox".$i;
 			$tmp_id="Newid".$i;
${$tmp_id} = $_POST[$tmp_id] ?? "";
 			$id = ${$tmp_id};
 			$type = "Newtype".$i;
${$type} = $_POST[$type] ?? "";
 			$type = ${$type};
${$tmp_box} = $_POST[$tmp_box] ?? "";
			if(${$tmp_box}=='on')
			{
				
				//modified by karen 2009-02-20 #1499
    	  			//only update CR to processed where voucher and cheque info. exist
    	  			$SQL="UPDATE tblChqReq
    	  				SET ProcessStatus='P',
    	  				ProcessedBy='$PHP_AUTH_USER',
    	  				ProcessDate='$date',
    	  				FormStatus='P'
    	  				WHERE ID='$id' and
    	  				VoucherProc!='0000-00-00' and 
    	  				VoucherReference!='' and
    	  				VoucherProcBy!='' and
					ChqDelivery!='0000-00-00' and
					PmtReference!='' and
					ChqDeliverBy!=''";
    	  			/*
    	  			$SQL="UPDATE tblChqReq
          			SET ProcessStatus='P'";
        			$SQL.= ", ProcessedBy='".$PHP_AUTH_USER."', ProcessDate='";
        			$SQL.= $date."', FormStatus='P' WHERE ID='".$id."'";
        			*/
        		//echo "<BR><BR>1-".$SQL;
        				
        			$result=mysqli_query($insightDBLink,$SQL);
        			if(mysqli_affected_rows($insightDBLink)){
        				echo "<br>result=".$result;
        				if(EmailToReq('processed',$id)){
    	  					//Update tblPtnrPayment_Log as well if Type=Cost_R
        					if($type=='Cost_R'){
        						$SQL="SELECT Amount, PayAll, PtnrPayLogID
        							FROM tblChqReq_RCost_Details
        							WHERE ChqReqID='$id'";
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
        						}//end while
        					}//end if		
      					}//end if
        			}//end if
        		}//end if
    		}//end for
    	     
  	}//end if-else
  }

  if(trim($Act)=='other')
  {   	for($i=0;$i<$prev_pptol;$i++)
 	{	$tmp_box="PPcheckbox".$i;
 		$tmp_id="PPid".$i;
${$tmp_id} = $_POST[$tmp_id] ?? "";
 		$id = ${$tmp_id};
 		$type = "PPtype".$i;
${$type} = $_POST[$type] ?? "";
 		$type = ${$type};
${$tmp_box} = $_POST[$tmp_box] ?? "";
		if(${$tmp_box}=='on')
		{	
			
			//modified by karen 2009-02-20 #1499
    	  		$SQL="UPDATE tblChqReq
    	  			SET ProcessStatus='P',
    	  			ProcessedBy='$PHP_AUTH_USER',
    	  			ProcessDate='$date',
    	  			FormStatus='P'
    	  			WHERE ID='$id' and
    	  			VoucherProc!='0000-00-00' and 
    	  			VoucherReference!='' and
    	  			VoucherProcBy!='' and
				ChqDelivery!='0000-00-00' and
				PmtReference!='' and
				ChqDeliverBy!=''";
    	  		/*
    	  		$SQL="UPDATE tblChqReq
          		SET ProcessStatus='P'";
        		$SQL.= ", ProcessDate='";
        		$SQL.= $date."', FormStatus='P' WHERE ID='".$id."'";
        		*/
       // echo "<BR><BR>2-".$SQL;
        		$result=mysqli_query($insightDBLink,$SQL);
			if(mysqli_affected_rows($insightDBLink)){
        				if(EmailToReq('processed',$id)){
    	  				//Update tblPtnrPaymentLog as well if Type=Cost_R
        				if($type=='Cost_R'){
        					$SQL="SELECT Amount, PayAll, PtnrPayLogID
        						FROM tblChqReq_RCost_Details
        						WHERE ChqReqID='$id'";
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
        					}//end while
        				}//end if		
      				}//end if
			}//end if
			
    		}//end if
    	}
  }   
  
   function EmailToReq($Type,$id){
global $insightDBLink;
    
    //global $ID;
    //global $formtype;
    global $PHP_AUTH_USER;
    global $server_path;
global $insight_root;
    
    
    //send email to requester 
    // get requester email
    $SQL="SELECT CRRefNo, tblChqReq.Type, Requester, tblStaffInfo.Email
      FROM tblChqReq
      LEFT JOIN tblStaffInfo ON Requester=tblStaffInfo.LoginName
      WHERE ID='$id'";
    
    $result=mysqli_query($insightDBLink,$SQL);
    $reqrow=mysqli_fetch_object($result);
    $formtype=$reqrow->Type;
  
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
    $subject = "Your Payment Requisition : ".$reqrow->CRRefNo." is ".$Type;

    // sender mail 
    $headers = $hrrow->Email;
  
  	
    // message
    $message .= "This is to notify you that your payment requisition is ".$Type.".\r\n";
    $message .= "Reference number : ";
    $message .= $reqrow->CRRefNo."\r\n";
    
    if($formtype=='Cost_R'){
    		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?ID=$id&Act=view";	
    }else{
    		if($formtype=='Cost'){
    			$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?ID=";
    		}
    		else{	
        		$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowRec.php?ID=";
    		}    
    		$message .= $id;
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
	$message .= "************************************************************\r\n";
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
    echo "<br>rec=".$Recipient[0];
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
			  <style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>

<script>

var NewArray = new Array();
var PPArray = new Array();
var ProcArray = new Array();
var DenArray = new Array();
var CanArray = new Array();
var AwaitArray = new Array();

var SuperArray = "<td class = 'style1' align='center'> VIP</td>";

var SuperArray1 = "<td > </td>";

<?php 

   
// get info for NewArray
// get refno, creator, req date, no of day, balance and status from db
if($select=='W'){
	
//=======================================
//modified by karen 2004-10-05 - add UrgentReason, Co_Entities, Processed By
//modified by karen 2007-12-12 - add InvoiceDate, Invoice no. Description, Epicor vendor code

//modified by karen 2004-10-13 - add ProcessedBy_2
//modified by karen 2006-04-21 - add InvoiceAmt
  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, 
    tblChqReq.Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    tblStaffInfo.Type,
    tblChqReq.ReqDate, tblChqReq.Ccy, tblChqReq.ChqAmt, tblChqReq.InvoiceAmt,
    tblVendor.CoName AS Vendor, tblChqReq.Type,
    tblChqReq.FormStatus,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, substring(tblChqReq.Description, 1, 40) as Desc_40, 
    tblVendor.EpicorCode as Epicor_VendorCode
    FROM tblChqReq
    LEFT JOIN tblVendor on tblChqReq.Vendor=tblVendor.ID
    LEFT JOIN tblStaffInfo on tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.FormStatus='A' and
    (tblChqReq.ProcessedBy='$PHP_AUTH_USER' OR tblChqReq.ProcessedBy_2='$PHP_AUTH_USER')
    ORDER by tblChqReq.CRRefNo DESC";
  $result=mysqli_query($insightDBLink,$SQL);
  
  $newtol=0;
  
  // create new list
  while($row=mysqli_fetch_object($result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     $reqdate = explode(" ", $reqdate);
     $reqdate = array_unique($reqdate);
     $reqdate = explode("-", $reqdate[0]);
     $reqdate = array_unique($reqdate);
     $reqdate = mktime(0,0,0,$reqdate[1],$reqdate[2],$reqdate[0]);
     $reqdate = date("Y-m-d",$reqdate);
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }

     $chqamt = $row->ChqAmt;
     $chqamt2 = number_format($chqamt,2);
     $vendor = $row->Vendor;    
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
     //modified by karen 2007-12-12 #488
     if($row->InvoiceDate!='0000-00-00') $invdate = $row->InvoiceDate;
     else $invdate = '';
     $invno= $row->InvoiceNo;
     $desc_40 = str_replace("\r\n","<br>",$row->Desc_40);
     $desc_40 = str_replace("\r","",$desc_40);            
     $desc_40 = str_replace("\n","",$desc_40); 
     $desc_40 = str_replace('"','\"',$desc_40);
   
     $Epicor_VendorCode=$row->Epicor_VendorCode;
     
     
   //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
   //modified by karen 2006-04-21 - add $invamt
    echo "NewArray[$newtol] = new Array(\"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt2\",  \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\",\"$invdate\",\"$invno\",\"$desc_40\",\"$Epicor_VendorCode\")\n";
    $NewID[]=$id;
    $NewType[]=$row->Type;
    $View_newfile[]=$viewfile;
    //modified by karen 2004-10-14
    $NewUrgent[]=$urgent;
    $newtol++; 
  } //end while
  $prev_newtol=$newtol;
}
  
if($select=='R'){
  //modified by karen 2004-10-13 - add ProcessedBy_2
  // get preprocess array
  //modified by karen 2004-08-15
  //modified by karen 2004-10-10 - ChqDeliverBy
  //modified by karen 2004-10-10 - Vocher Proc
  //modified by karen 2006-04-21 - add Invoice amt
  //modified by karen 2006-08-10 - add VoucherReference
  //modified by karen 2007-12-12 - add InvoiceDate, Invoice no. Description, Epicor vendor code

  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, 
    tblChqReq.Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    tblChqReq.ReqDate, tblChqReq.Ccy, tblChqReq.ChqAmt, tblChqReq.InvoiceAmt, 
    tblChqReq.Rate, tblVendor.CoName AS Vendor, 
    tblVendor.ACCode, tblVendor.AccrualCode, 
    tblChqReq.Type,
    tblChqReq.CapexID, tblChqReq.POID, tblChqReq.RecRef, 
    tblChqReq.Description, tblChqReq.PurchaseType, tblChqReq.FormStatus,
    tblChqReq.ChqDeliverBy, tblChqReq.ChqDelivery, tblChqReq.PmtReference,
    tblChqReq.VoucherProcBy, tblChqReq.VoucherProc, tblChqReq.VoucherReference,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, substring(tblChqReq.Description, 1, 40) as Desc_40, 
    tblVendor.EpicorCode as Epicor_VendorCode 
    FROM tblChqReq
    left join tblVendor on tblChqReq.Vendor=tblVendor.ID
    left join tblStaffInfo on tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.FormStatus='R' AND 
    (tblChqReq.ProcessedBy='$PHP_AUTH_USER' OR tblChqReq.ProcessedBy_2='$PHP_AUTH_USER')
    ORDER by tblChqReq.CRRefNo DESC";
    
  $pp_result=mysqli_query($insightDBLink,$SQL);
  
  $pptol=0;
  
  // create pre process list
  
	
  while($row=mysqli_fetch_object($pp_result)){
  	
  	
  	
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $SQL="SELECT StaffCode, StaffACCode, Department, 
       OfficeLocation, tblCountry.FinCtyCode, tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     $reqdate = explode(" ", $reqdate);
     $reqdate = array_unique($reqdate);
     $reqdate = explode("-", $reqdate[0]);
     $reqdate = array_unique($reqdate);
     $reqdate = mktime(0,0,0,$reqdate[1],$reqdate[2],$reqdate[0]);
     $reqdate = date("Y-m-d",$reqdate);
     
     if($row->Ccy) {
       $currency = $row->Ccy;
       $local_amt = $row->ChqAmt*$row->Rate;
       $local_amt=round(($local_amt)*100)/100;
     }	
     else{
       $currency = $ccy_row->Ccy;
       $local_amt=$row->ChqAmt;
       
     }
     $net_local_amt=$local_amt-2*$local_amt;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }
     
     $chqamt = $row->ChqAmt;
     $chqamt2 = number_format($chqamt,2);
     $vendor = $row->Vendor;    
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
 
     //modified by karen 2007-12-12 #488
     if($row->InvoiceDate!='0000-00-00') $invdate = $row->InvoiceDate;
     else $invdate = '';
     $invno= $row->InvoiceNo;
     $desc_40 = str_replace("\r\n","<br>",$row->Desc_40);
     $desc_40 = str_replace("\r","",$desc_40);            
     $desc_40 = str_replace("\n","",$desc_40);    
     $desc_40 = str_replace('"','\"',$desc_40);

     $Epicor_VendorCode=$row->Epicor_VendorCode;
      
     //================================
    //modified by karen 2004-10-10
    $ChqDelivery=$row->ChqDelivery;
    $PmtReference=$row->PmtReference;
    $ChqDeliverBy=$row->ChqDeliverBy;
    $VoucherProcBy=$row->VoucherProcBy;
    $VoucherProc=$row->VoucherProc;
    
    //modified by karen 2006-08-10
    $VoucherReference=$row->VoucherReference;
    
    
    $PP_Pmt_Array[$pptol][0] = $ChqDelivery;
    $PP_Pmt_Array[$pptol][1] = $PmtReference;
    $PP_Pmt_Array[$pptol][2] = $ChqDeliverBy;
    $PP_Pmt_Array[$pptol][3] = $VoucherProcBy;
    $PP_Pmt_Array[$pptol][4] = $VoucherProc;
    
    //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
    //modified by karen 2006-04-21 - add $invamt
    //modified by karen 2006-08-10 - add VoucherProc, VoucherReference, ChqDelivery, PmtReference
    if($VoucherProc=='0000-00-00') $VoucherProc='';
    if($ChqDelivery=='0000-00-00') $ChqDelivery='';
    $VoucherReference=str_replace("'","\'",$VoucherReference);
    $VoucherReference=str_replace('"','\"',$VoucherReference);
    $VoucherReference=str_replace("\r\n","\\n",$VoucherReference);
    $PmtReference=str_replace("'","\'",$PmtReference);
    $PmtReference=str_replace('"','\"',$PmtReference);
    $PmtReference=str_replace("\r\n","\\n",$PmtReference);
    echo "PPArray[$pptol] = new Array(\"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt2\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$VoucherProc\", \"$VoucherReference\", \"$ChqDelivery\", \"$PmtReference\", \"$urgent\",\"$invdate\",\"$invno\",\"$desc_40\",\"$Epicor_VendorCode\")\n";
     
    
    
    //================================
    
      
      $PPID[]=$id;
      $PPType[]=$row->Type;
      $View_ppfile[]=$viewfile;
      //modified by karen 2004-10-14
      $PPUrgent[]=$urgent;
      $pptol++; 
      
      //=========================================
      //handling the case of Cost_R separately
      //=========================================
      if($row->Type=='Cost_R'){
      
      	
      	//=============================
      	//Get all payment details first
      	//=============================
      	$SQL="SELECT
      			tblChqReq_RCost_Details.InvoiceNo,
      			tblChqReq_RCost_Details.PartnerID,
      			tblChqReq_RCost_Details.CircuitID,
      			tblChqReq_RCost_Details.Ccy,
      			tblChqReq_RCost_Details.Amount,
      			tblChqReq_RCost_Details.PayFrm,
      			tblPartner.Region,
      			CONCAT(tblSale.CustomerID,'-',tblSale.CircuitID,'-',tblSale.CircuitPrefix) AS Format_CircuitID,
      			tblProduct.ACCode AS ProductCode
      		FROM tblChqReq_RCost_Details
      		LEFT JOIN tblPartner ON tblPartner.ID=tblChqReq_RCost_Details.PartnerID
      		LEFT JOIN tblSale ON tblSale.CircuitID=tblChqReq_RCost_Details.CircuitID
      		LEFT JOIN tblProduct ON tblSale.ProductID=tblProduct.ID
      		WHERE tblChqReq_RCost_Details.ChqReqID='$id'
      		";
      	$pmt_res=mysqli_query($insightDBLink,$SQL);
      	//Add +ve data
      	while($pmt_row=mysqli_fetch_object($pmt_res)){
      		$InvoiceNo=$pmt_row->InvoiceNo;
      		$CirID=$pmt_row->CircuitID;
      		$Format_CirID=$pmt_row->Format_CircuitID;
      		$ChqCcy=$pmt_row->Ccy;
      		$ChqAmt=$pmt_row->Amount;
      		$PayFrm=$pmt_row->PayFrm;
      		$PayFrm = explode ("-", $PayFrm);
      		$PayYr = $PayFrm[0];
      		$PayMon = $PayFrm[1];
      		$Description = $CirID."-".$PayMon."/".$PayYr;
      		$Product = $pmt_row->ProductCode;
      		$Ptr_Country = $pmt_row->Region;
      		//$Ptr_ACCode = $pmt_row->ACCode;
      		//$Ptr_AccrualCode = $pmt_row->AccrualCode;
      	
          }//end while
          
          $net_ChqAmt=$row->ChqAmt-2*$row->ChqAmt;
          
      }
      else if($row->Type=='Cost'){
       $Purchase="=T(\"".$row->PurchaseType."\")";
       $data=0;
       if($row->POID){
       	 $data=1;
         $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
              FROM tblPO WHERE ID='$row->POID'";
         $result=mysqli_query($insightDBLink,$SQL);
         $porow=mysqli_fetch_object($result); 
         $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
             $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8;
         if($row->Ccy) {
            $local_poamt = $potol*$row->Rate;
            $local_poamt=round(($local_poamt)*100)/100;
         }	
         else{
            $local_poamt = $potol;
         }  
    
      	}
      	$SQL="SELECT tblChqReqCost.Customer, tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount
      	  FROM tblChqReqCost
      	  LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
      	  WHERE ChqReqID='$id'";
  
      	$cir_result=mysqli_query($insightDBLink,$SQL);
      	while($cir_row=mysqli_fetch_object($cir_result)){
      	  $data=1;	
      	  if($row->Ccy) {
            $local_ciramt = $cir_row->Amount*$row->Rate;
            $local_ciramt=round(($local_ciramt)*100)/100;
          }	
          else{
            $local_ciramt = $cir_row->Amount;
          }
          $circuit_id = $cir_row->Customer."-".$cir_row->CircuitID."-".$cir_row->CircuitPrefix;
    
        }
      }
      else if($row->Type=='Capex' || $row->Type=='General'){
        if($row->Type=='Capex'){
          $SQL="SELECT FinAccCode FROM tblCapexSer 
    	   WHERE BudgetNo='$row->PurchaseType'";
          $result=mysqli_query($insightDBLink,$SQL);
          $prow=mysqli_fetch_object($result);
          $Purchase=$prow->FinAccCode;
        }else if($row->Type=='General'){
          $Purchase=$row->PurchaseType;	
        }
        $Purchase="=T(\"".$Purchase."\")";
    
        if($row->CapexID){
          $SQL="SELECT CPRefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
              FROM tblCapex WHERE ID='$row->CapexID'";
          $result=mysqli_query($insightDBLink,$SQL);
          $cprow=mysqli_fetch_object($result); 
          $cptol=$cprow->Tol1+$cprow->Tol2+$cprow->Tol3+$cprow->Tol4+
               $cprow->Tol5+$cprow->Tol6+$cprow->Tol7+$cprow->Tol8;
        }
        if($row->POID){
          
          $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8
              FROM tblPO WHERE ID='$row->POID'";
      
          $result=mysqli_query($insightDBLink,$SQL);
          $porow=mysqli_fetch_object($result); 
          $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
             $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8;
        }
    
      }  
  }  //end while
//  fclose($fp);
//  fclose($lps_fp); 
  $prev_pptol=$pptol;
}


if($select=='P'){
  
//=======================================
//modified by karen 2004-10-05
//modified by karen 2004-10-13 - add ProcessedBy_2
// get info for ProcArray
// modified by karen 2006-04-21 - add Invoice amt
  //modified by karen 2007-12-12 - add InvoiceDate, Invoice no. Description, Epicor vendor code


  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, tblChqReq.Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    tblChqReq.ReqDate, tblChqReq.Ccy, tblChqReq.ChqAmt, tblChqReq.InvoiceAmt, 
    tblVendor.CoName AS Vendor, tblChqReq.Type, tblChqReq.FormStatus, 
    tblChqReq.ProcessStatus,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, substring(tblChqReq.Description, 1, 40) as Desc_40, 
    tblVendor.EpicorCode as Epicor_VendorCode    
    FROM tblChqReq
    left join tblVendor on tblChqReq.Vendor=tblVendor.ID 
    left join tblStaffInfo on tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.ProcessStatus='P' AND
     (tblChqReq.ProcessedBy='$PHP_AUTH_USER' OR tblChqReq.ProcessedBy_2='$PHP_AUTH_USER')
    ORDER by tblChqReq.CRRefNo DESC";
    
  $other_result=mysqli_query($insightDBLink,$SQL); 
  
  $proctol=0;
  
  // create process list
  while($row=mysqli_fetch_object($other_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     $reqdate = explode(" ", $reqdate);
     $reqdate = array_unique($reqdate);
     $reqdate = explode("-", $reqdate[0]);
     $reqdate = array_unique($reqdate);
     $reqdate = mktime(0,0,0,$reqdate[1],$reqdate[2],$reqdate[0]);
     $reqdate = date("Y-m-d",$reqdate);
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }
     
     $chqamt = $row->ChqAmt;
     $chqamt2 = number_format($chqamt,2);
     $vendor = $row->Vendor;
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2006-04-21 
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
      //modified by karen 2007-12-12 #488
     if($row->InvoiceDate!='0000-00-00') $invdate = $row->InvoiceDate;
     else $invdate = '';
     $invno= $row->InvoiceNo;
     $desc_40 = str_replace("\r\n","<br>",$row->Desc_40);
     $desc_40 = str_replace("\r","",$desc_40);            
     $desc_40 = str_replace("\n","",$desc_40);  
     $desc_40 = str_replace('"','\"',$desc_40);
  
     $Epicor_VendorCode=$row->Epicor_VendorCode;
     
     $pstatus = $row->ProcessStatus;    
     
     if($pstatus=='P'){ //Processed
       //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
       //modified by karen 2006-04-21 add $invamt
       echo "ProcArray[$proctol] = new Array(\"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt2\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\",\"$invdate\",\"$invno\",\"$desc_40\",\"$Epicor_VendorCode\")\n";
       $ProcID[]=$id;
       $ProcType[]=$row->Type;
       $View_procfile[]=$viewfile;
       //modified by karen 2004-10-14
       $ProcUrgent[]=$urgent;
       $proctol++; 
     }
     
   } //end while
}

if($select=='D'){
 
//====================================
//modified by karen 2004-10-05  
// get info for DenArray 
//modified by karen 2006-04-21 add Invoice amt
  //modified by karen 2007-12-12 - add InvoiceDate, Invoice no. Description, Epicor vendor code

  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, tblChqReq.Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    tblChqReq.ReqDate, tblChqReq.Ccy, tblChqReq.ChqAmt, tblChqReq.InvoiceAmt, 
    tblVendor.CoName AS Vendor, tblChqReq.Type, tblChqReq.FormStatus, 
    tblChqReq.ProcessStatus,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, substring(tblChqReq.Description, 1, 40) as Desc_40, 
    tblVendor.EpicorCode as Epicor_VendorCode       
    FROM tblChqReq
    left join tblVendor on tblChqReq.Vendor=tblVendor.ID
    left join tblStaffInfo on  tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.ProcessStatus='D' AND
     tblChqReq.ProcessedBy='$PHP_AUTH_USER'
    ORDER by tblChqReq.CRRefNo DESC";
    
  $other_result=mysqli_query($insightDBLink,$SQL); 
  
  $dentol=0;
  
   // create process list, deny list and cancel list
  while($row=mysqli_fetch_object($other_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     $reqdate = explode(" ", $reqdate);
     $reqdate = array_unique($reqdate);
     $reqdate = explode("-", $reqdate[0]);
     $reqdate = array_unique($reqdate);
     $reqdate = mktime(0,0,0,$reqdate[1],$reqdate[2],$reqdate[0]);
     $reqdate = date("Y-m-d",$reqdate);
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }
     
     $chqamt = $row->ChqAmt;
     $chqamt2 = number_format($chqamt,2);
     $vendor = $row->Vendor;
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
      //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
       //modified by karen 2007-12-12 #488
     if($row->InvoiceDate!='0000-00-00') $invdate = $row->InvoiceDate;
     else $invdate = '';
     $invno= $row->InvoiceNo;
     $desc_40 = str_replace("\r\n","<br>",$row->Desc_40);
     $desc_40 = str_replace("\r","",$desc_40);            
     $desc_40 = str_replace("\n","",$desc_40);    
     $desc_40 = str_replace('"','\"',$desc_40);

     
       $Epicor_VendorCode=$row->Epicor_VendorCode;
     
     $pstatus = $row->ProcessStatus;    
     
     if($pstatus=='D'){ //Denied
       //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
       //modified by karen 2006-04-21 - add $invamt
       echo "DenArray[$dentol] = new Array(\"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt2\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\",\"$invdate\",\"$invno\",\"$desc_40\",\"$Epicor_VendorCode\")\n";
       $DenID[]=$id;
       $DenType[]=$row->Type;
       $View_denfile[]=$viewfile;
       //modified by karen 2004-10-14
       $DenUrgent[]=$urgent;
       $dentol++; 
     }
     
   } //end while
}

if($select=='C'){
  
//====================================
//modified by karen 2004-10-05   
// get info for CanArray
//modified by karen 2006-04-21 add Invoice amt
//modified by karen 2007-12-12 - add InvoiceDate, Invoice no. Description, Epicor vendor code

  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, tblChqReq.Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    tblChqReq.ReqDate, tblChqReq.Ccy, tblChqReq.ChqAmt, tblChqReq.InvoiceAmt, 
    tblVendor.CoName AS Vendor, tblChqReq.Type, tblChqReq.FormStatus, 
    tblChqReq.ProcessStatus,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, substring(tblChqReq.Description, 1, 40) as Desc_40, 
    tblVendor.EpicorCode as Epicor_VendorCode       
    FROM tblChqReq
    left join tblVendor on tblChqReq.Vendor=tblVendor.ID
    left join tblStaffInfo on tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.ProcessStatus='C' AND
     tblChqReq.ProcessedBy='$PHP_AUTH_USER'
    ORDER by tblChqReq.CRRefNo DESC";
    
  $other_result=mysqli_query($insightDBLink,$SQL); 
  
  $cantol=0;
  
   // create process list, deny list and cancel list
  while($row=mysqli_fetch_object($other_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     $reqdate = explode(" ", $reqdate);
     $reqdate = array_unique($reqdate);
     $reqdate = explode("-", $reqdate[0]);
     $reqdate = array_unique($reqdate);
     $reqdate = mktime(0,0,0,$reqdate[1],$reqdate[2],$reqdate[0]);
     $reqdate = date("Y-m-d",$reqdate);
     
     if($row->Ccy) $currency = $row->Ccy;
     else $currency = $ccy_row->Ccy;
     
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }
     
     $chqamt = $row->ChqAmt;
     $chqamt2 = number_format($chqamt,2);
     $vendor = $row->Vendor;
     
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);

     //modified by karen 2006-04-21     
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
     //modified by karen 2007-12-12 #488
     if($row->InvoiceDate!='0000-00-00') $invdate = $row->InvoiceDate;
     else $invdate = '';
     $invno= $row->InvoiceNo;
     $desc_40 = str_replace("\r\n","<br>",$row->Desc_40);
      $desc_40 = str_replace("\r","",$desc_40);            
     $desc_40 = str_replace("\n","",$desc_40);    
     $desc_40 = str_replace('"','\"',$desc_40);

     $Epicor_VendorCode=$row->Epicor_VendorCode;
     
     $pstatus = $row->ProcessStatus;    
     
     if($pstatus=='C'){ //Cancelled
       //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
       //modified by karen 2006-04-21 - add $invamt
       echo "CanArray[$cantol] = new Array(\"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt2\", \"$invamt\", \"$vendor\", \"$CoEntity\", \"$urgent\",\"$invdate\",\"$invno\",\"$desc_40\",\"$Epicor_VendorCode\")\n";
       $CanID[]=$id;
       $CanType[]=$row->Type;
       $View_canfile[]=$viewfile;
       //modified by karen 2004-10-14
       $CanUrgent[]=$urgent;
       $cantol++; 
     }
     
     
   } //end while
}
  
  
if($select=='A'){  
//====================================
//modified by karen 2004-10-05   
  // get awaiting approval for AwaitArray
  //modified by karen 2006-04-21 - add Invoice amt
  //modified by karen 2007-09-07 7 region
  //modified by karen 2007-12-12 - add InvoiceDate, Invoice no. Description, Epicor vendor code

  $SQL="SELECT tblChqReq.ID, tblChqReq.CRRefNo, tblChqReq.Requester, 
    UrgentReason, tblCo_Entities.CoName,
    tblStaffInfo.StaffNameFirst AS Name_F, 
    tblStaffInfo.StaffNameLast AS Name_L, 
    tblStaffInfo.StaffNickname AS Name_N, 
    tblStaffInfo.Type,
    tblChqReq.ReqDate, tblChqReq.Ccy, tblChqReq.Rate,
    tblChqReq.ChqAmt, tblChqReq.InvoiceAmt, tblVendor.CoName AS Vendor, tblChqReq.Type,
    tblChqReq.Approver1, tblChqReq.Status1, tblChqReq.Approver2, 
    tblChqReq.Status2, tblChqReq.Approver3, tblChqReq.Status3, 
    tblChqReq.FormStatus,
    tblChqReq.InvoiceDate, tblChqReq.InvoiceNo, substring(tblChqReq.Description, 1, 40) as Desc_40, 
    tblVendor.EpicorCode as Epicor_VendorCode 
    FROM tblChqReq
    left join tblVendor on tblChqReq.Vendor=tblVendor.ID
    left join tblStaffInfo on tblChqReq.Requester=tblStaffInfo.LoginName
    LEFT JOIN tblCo_Entities On tblCo_Entities.CoCode=tblChqReq.CoEntity
    WHERE tblChqReq.ProcessedBy='$PHP_AUTH_USER' AND tblChqReq.FormStatus='W'
    ORDER by tblChqReq.CRRefNo DESC";
  $await_result=mysqli_query($insightDBLink,$SQL);
  
  $awaittol=0;
  
   $Total=0;
    // create awaiting approval
  while($row=mysqli_fetch_object($await_result)){
     $StaffNameEnglish=$row->Name_L.", ".$row->Name_F;
     if($row->Name_N) { $StaffNameEnglish .= ", ".$row->Name_N; }

     $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo 
       LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       WHERE LoginName='$row->Requester'";
     $ccy_result=mysqli_query($insightDBLink,$SQL);   
     $ccy_row=mysqli_fetch_object($ccy_result);
     
     $id = $row->ID;
     $ref = $row->CRRefNo;
     $name = $StaffNameEnglish;
     $reqdate = $row->ReqDate;
     
     if($row->Ccy) {
     	$currency = $row->Ccy;
     	$local_amt=$row->ChqAmt*$row->Rate;
     	$local_amt=round(($local_amt)*100)/100;
     }	
     else {
     	$currency = $ccy_row->Ccy;
     	$local_amt=$row->ChqAmt;
     }	
     $Total += $local_amt;
     $local_amt = number_format($local_amt,2);
     if($row->Type=='Cost') {
     	$viewfile="Cost_ShowApprove.php";
     }
     else{
        $viewfile="ShowApprove.php";
     }
     
     $chqamt = $row->ChqAmt;
     $chqamt2 = number_format($chqamt,2);
     $vendor = $row->Vendor;
     //modified by karen 2004-08-26
     $vendor = str_replace('"', '\"', $vendor);
     
     //modified by karen 2006-04-21
     $invamt = $row->InvoiceAmt;
     $invamt = number_format($invamt,2);
     
     //==================
     //modified by karen 2004-10-05
     $CoEntity=$row->CoName;
     if($row->UrgentReason) $urgent="Yes";
     else $urgent="";
     //==================
     
     //modified by karen 2007-12-12 #488
     if($row->InvoiceDate!='0000-00-00') $invdate = $row->InvoiceDate;
     else $invdate = '';
     $invno= $row->InvoiceNo;
     $desc_40 = str_replace("\r\n","<br>",$row->Desc_40);
      $desc_40 = str_replace("\r","",$desc_40);            
     $desc_40 = str_replace("\n","",$desc_40);  
     $desc_40 = str_replace('"','\"',$desc_40);
  
     $Epicor_VendorCode=$row->Epicor_VendorCode;
     
     
     //modified by karen 2004-10-05 - add UrgentReason, Co_Entities
     //modified by karen 2006-04-21 add $invamt
     echo "AwaitArray[$awaittol] = new Array(\"$ref\",\"$name\",\"$reqdate\", \"$currency\", \"$chqamt2\", \"$invamt\", \"$local_amt\", \"$vendor\", \"$CoEntity\", \"$urgent\",\"$invdate\",\"$invno\",\"$desc_40\",\"$Epicor_VendorCode\")\n";
     $AwaitID[]=$id;
     //modified by karen 2004-10-14
     $AwaitUrgent[]=$urgent;
     $awaittol++; 
     
     
   } //end while
}

?>

function process()
{
	if(document.FrmCRApp.checking.value==''){
		alert("Please choose which to process first");
	}else{
		firm = window.confirm("Are you sure to pocess these applications?");
		if (firm==true)
		{       document.FrmCRApp.job.value = 1;
			this.FrmCRApp.submit();
		}
	}
}

function preproc()
{
	if(document.FrmCRApp.checking.value==''){
		alert("Please choose which to pre-process first");
	}else{
		firm = window.confirm("Are you sure to pre-pocess these applications?");
		if (firm==true)
		{       document.FrmCRApp.job.value = 2;
			this.FrmCRApp.submit();
		}
	}
}
		
function acdata(){
	openWindow('CR_AccData.php',500,400);
}

function acdata_lps(){
	openWindow('FinData/<?php  echo $PHP_AUTH_USER; ?>findata_lps.csv',500,400);
}

function procall(){ 
  firm = window.confirm("Are you sure to process all the applications?");
  if (firm==true){
  	openWindow('ProcAction.php?Action=appr',800,400);
    
  }
}

function openWindow(file, width, height){       
  temp = "menubar=yes,toolbar=no,location=no,directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

function init(){
   this.document.all['CRAppHead'].style.display = "none";
   this.document.all['CRAppNew'].style.display = "none";
   
   
   
 <?php  if ($select=='W'){ ?>
   this.FrmCRApp.select.value='W';
   <?php  if($newtol){ ?>
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "block";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
     
   <?php  } else { ?>
     alert("Sorry, no record in awaiting process!");
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  } ?>
 <?php } else if ($select=='R'){ ?>
   this.FrmCRApp.select.value='R';
   <?php  if($pptol){ ?>
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "block";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  }else{?>
      alert("Sorry, no pre-processed record!");
      this.document.all['CRAppHead'].style.display = "none";
      this.document.all['CRAppNew'].style.display = "none";
      this.document.all['CRAppPP'].style.display = "none";
      this.document.all['CRAppProc'].style.display = "none";
      this.document.all['CRAppDen'].style.display = "none";
      this.document.all['CRAppCan'].style.display = "none";
      this.document.all['CRAppAwait'].style.display = "none";
   <?php  } ?>
 <?php  }else if ($select=='P'){ ?>
   this.FrmCRApp.select.value='P';
   <?php  if($proctol){ ?>
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "block";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  }else { ?>
     alert("Sorry, no approved record!");
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  } ?>
 <?php } else if ($select=='D'){ ?>
   this.FrmCRApp.select.value='D';
   <?php  if($dentol){ ?>
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "block";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  }else {?>
     alert("Sorry, no denied record!");
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  } ?>
 <?php  } else if ($select=='C'){ ?>
   this.FrmCRApp.select.value='C';
   <?php  if($cantol){ ?>
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "block";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  }else{ ?>
     alert("Sorry, no cancelled record!");
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  } ?>
 <?php  } else if ($select=='A'){ ?>
   this.FrmCRApp.select.value='A';
   <?php  if($awaittol){ ?>
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "block";
   <?php  }else { ?>
     alert("Sorry, no awaiting approval record!");
     this.document.all['CRAppHead'].style.display = "none";
     this.document.all['CRAppNew'].style.display = "none";
     this.document.all['CRAppPP'].style.display = "none";
     this.document.all['CRAppProc'].style.display = "none";
     this.document.all['CRAppDen'].style.display = "none";
     this.document.all['CRAppCan'].style.display = "none";
     this.document.all['CRAppAwait'].style.display = "none";
   <?php  } ?>
 <?php  } ?>
   
   
}



function ChangeStatus(){
	this.FrmCRApp.submit();
}

function enFlag(){
	this.FrmCRApp.checking.value='1';
	
}
</script>


</head>
<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onLoad="init()">
<form name="FrmCRApp" action="PCindex.php?Act=other" method="post">
<input type='hidden' name='prev_newtol' value='<?php  echo $prev_newtol; ?>'>
<input type='hidden' name='prev_pptol' value='<?php  echo $prev_pptol; ?>'>
<input type='hidden' name='job'>
<input type='hidden' name='checking'>

  <p>&nbsp;</p>
  <p align="center">
  <a href='CR_index.php'><img src="../../user-off.gif" width="106" height="20" border="0"></a><?php 
    $num=0;
     //==============================
     //modified by karen 2004-09-20
     if($verifier){
         echo "<a href='VR_index.php'><img src='../../verifier-off.gif' width='106' height='20' border=0></a>";
         $num++;
     }
     
     if($fin_verifier){
         echo "<a href='Fin_VR_index.php'><img src='../../verifier_fin-off.gif' width='106' height='20' border=0></a>";
         $num++;
     }
     //end - modified by karen 2004-09-20
     //==============================
    
    if($approver){
       echo "<a href='ApprIndex.php'><img src='../../approver-off.gif' width='107' height='20' border=0></a>";
       $num++;
     }
     
    //==============================
    //modified by karen 2004-09-20
    if($fin_approver){
         echo "<a href='Fin_ApprIndex.php'><img src='../../approver_fin-off.gif' width='107' height='20' border=0></a>";
         $num++;
    }
    //==============================
      //Ravi Rai Added 13 Aug 2006
         if($Ceo_approver){
         echo "<a href='Ceo_ApprIndex.php'><img src='../../approver_ceo-off.GIF' width='107' height='20' border=0></a>";
         $num++;
        }
		 //Ravi Rai Added 13 Aug 2006
     echo "<img src='../../hr-on.gif' width='107' height='20' border=0>";
     $num++;
     
     if($accountant) {
     	//modified by karen 2008-10-03
        echo "<a href='All_User_CR.php'><img src='../../all_user_off.gif' border=0></a>";
	//echo "<a href='Rept_index.php'><img src='../../acc-off.gif' width='107' height='20' border=0></a>";
        $num++;
      }
     $length=475-107*$num;  
     echo "<img src='../../right.gif' width='".$length."' height='20'></p>";
  ?>
  <table width="900" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td valign="absmiddle" width="150"> 
        <select name="select" onChange="ChangeStatus()">
          <option value="%" selected> - Select Status -</option>
          <option value="W">Process Request</option>
          <option value="R">Pre-Processed</option>
          <option value="P">Processed</option>
          <option value="D">Denied</option>
          <option value="C">Cancelled</option>
          <option value="A">Awaiting Approval</option>
        </select>
      </td>

      <td valign="absmiddle">&nbsp; 
       
      </td>
    </tr>
  </table>
  <table width="1000" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr>
      <td> 
        <p><br>
          
          <div id="CRAppHead" style="display:none;">
          <?php  if($newtol){
              echo "<b>The following Payment Requisition(s) are waiting for your process.</b></p>";
            }else{
              echo "<b>No Payment Requisition(s) are waiting for your process.</b></p>";
            } 
          ?>
          </div>
          
          <div id="CRAppNew" style="display:none;"><font size="1">
          <?php   
            if($newtol){
              echo "<p></p>Form Status : awaiting process<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='80'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              
              //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              
              //modified by karen 2007-12-12
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice No</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Description</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Vendor Code</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='30'>Options</td>";
              echo "</tr>";
          	
              echo "<input type='hidden' name='newtol' value='$newtol'>";	
              for($i=0;$i<$newtol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	         //modified by karen 2008-12-12
    	        for($j=0;$j<13;$j++){
    	          echo "<td height='20'>";
    	          if($NewUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'>";
    	          if($j==0)
    	          {    echo "<input type='checkbox' name='Newcheckbox$i' onClick='enFlag();'>";
    	          	echo "<input type='hidden' name='Newid$i' value='$NewID[$i]'>";
    	          	echo "<input type='hidden' name='Newtype$i' value='$NewType[$i]'>";
    	          	
    	          }
    	          	
					//echo "<font size='1'><script>document.write(NewArray[$i][$j]);";
					
					
  //task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$NewID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "<font size='1'><script>document.write(NewArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "<font size='1'><script>document.write(NewArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "<font size='1'><script>document.write(NewArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "<font size='1'><script>document.write(NewArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    


    	          
				  
				  	echo "</script><font></div>";
    	          	if($NewUrgent[$i]=='Yes') echo "</font>";
    	          	echo "</td>";
    	        }
    	        
    	        if($NewType[$i]=='Cost_R') echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$NewID[$i]&Act=view',800,550)\">View</a></td>";
    	        else echo "<td height='20'><a href=\"javascript:openWindow('$View_newfile[$i]?ID=$NewID[$i]&Action=new',800,550)\">View</a></td>";
    	        
    	        
    	        echo "</TR>";
              }
              echo "</table>";
              echo "<div align='right'>";
              //button(process);
              //button(preproc); ?>
<!--              		  <input type='button' value='Account Data' onClick='javascript:acdata();' class='W100'>-->
	
  			  <input type='button' value='Pre-Process' onClick='javascript:preproc();' class='W100'>

			  <?php 
              echo "</div>";
              
            } // end of new checking
          ?>
          </div></font>  
          
          <div id="CRAppPP" style="display:none;"><font size= "1">
          <?php   
            if($pptol){
              echo "<p></p>Form Status : pre-processed";
              
              //modified by karen 2006-09-22 #364
              echo "<font size=2>&nbsp&nbsp&nbsp&nbsp&nbsp<a href=\"javascript:openWindow('BatchPayment.php?Act=view',800,550)\"><b>[ Upload Payment & Voucher Ref. in batch ]</b></a></font>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='80'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              
               //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              
              //==============================
              //modified by karen 2006-08-10
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Voucher Process Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Voucher Ref.</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Cheque Delivery Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Payment Ref</div>";
              echo "</td>";
              //==============================
              
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              
              //modified by karen 2007-12-12
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice No</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Description</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Vendor Code</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='150'>Options</td>";
              echo "</tr>";

              echo "<input type='hidden' name='pptol' value='$pptol'>";          
              for($i=0;$i<$pptol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	         //modified by karen 2008-12-12 - enlarge $j size to 13
    	        for($j=0;$j<17;$j++){
    	          echo "<td height='20'>";
    	          if($PPUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'>";
    	          if($j==0)
    	          {
    	          	
    	          	//===============================
    	          	//modified by karen 2004-10-10
    	          	if($PP_Pmt_Array[$i][0]!='0000-00-00' && $PP_Pmt_Array[$i][1] && $PP_Pmt_Array[$i][2] && $PP_Pmt_Array[$i][3] && $PP_Pmt_Array[$i][4]!='0000-00-00'){
    	          			echo "<input type='checkbox' name='PPcheckbox$i' onClick='enFlag();'>";
    	          			echo "<input type='hidden' name='PPid$i' value='$PPID[$i]'>";
    	          			echo "<input type='hidden' name='PPtype$i' value='$PPType[$i]'>";	
    	          	}
    	        	//===============================
    	          	
    	          	
    	          	
    	          	
    	          }    	          
   	         
			 // echo "<font size='1'><script>document.write(PPArray[$i][$j]);";
			 
			   //task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$PPID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "<font size='1'><script>document.write(PPArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "<font size='1'><script>document.write(PPArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "<font size='1'><script>document.write(PPArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "<font size='1'><script>document.write(PPArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    


    	         
				 
				 
				  echo "</script></font></div>";
    	          if($PPUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($PPType[$i]=='Cost_R') echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$PPID[$i]&Act=view',800,550)\">View</a>";
    	        else echo "<td height='20'><a href=\"javascript:openWindow('$View_ppfile[$i]?ID=$PPID[$i]&Action=pproc',800,550)\">View</a>";
    	        
    	        //===================================
    	        //modified by karen 2004-10-13
    	        echo" | <a href=\"javascript:openWindow('EditProcess.php?ID=$PPID[$i]&Action=edit',800,550)\">Edit Payment Ref.</a>";
    	        //===================================
    	        
    	        echo "</TR>";
              }
              echo "</table>";
              echo "<div align='right'>";
              //button(process); ?>
  			  <input type='button' value='Process' onClick='javascript:process();' class='W100'>
				<?php 
              //button(procall); 
              //button(acdata); 
              //button(acdata_lps); ?>
  			<!--  <input type='button' value='Account Data-LPS' onClick='javascript:acdata_lps();' class='W100'> //-->
			<?php 
              echo "</div>";
            } // end of pre processed checking
          ?> 
          </div></font>
          <div id="CRAppProc" style="display:none;">
          <?php   
            if($proctol){
              echo "<p></p>Form Status : processed<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='80'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              
               //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              
               //modified by karen 2007-12-12
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice No</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Description</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Vendor Code</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";

              for($i=0;$i<$proctol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	       //modified by karen 2008-12-12 #448
    	       for($j=0;$j<13;$j++){
    	          echo "<td height='20'>";
    	          if($ProcUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'>";
    	        
				
				//  echo "<font size='1'><script>document.write(ProcArray[$i][$j]);";
				
				//task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$ProcID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "<font size='1'><script>document.write(ProcArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "<font size='1'><script>document.write(ProcArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "<font size='1'><script>document.write(ProcArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "<font size='1'><script>document.write(ProcArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    


    	        
				
				  echo "</script></font></div>";
    	          if($ProcUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($ProcType[$i]=='Cost_R') echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$ProcID[$i]&Act=view',800,550)\">View</a>";
    	        else echo "<td height='20'><a href=\"javascript:openWindow('$View_procfile[$i]?ID=$ProcID[$i]&Action=proc',800,550)\">View</a>";
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of processed checking
          ?> 
          </div>
          
          <div id="CRAppDen" style="display:none;">
          <?php   
            if($dentol){
              echo "<p></p>Form Status : denied<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='80'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
               //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              
               //modified by karen 2007-12-12
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice No</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Description</div>";
              echo "</td>";
               echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Vendor Code</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$dentol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                } 
                //modified by karen 2008-12-12
    	        for($j=0;$j<13;$j++){
    	          echo "<td height='20'>";
    	          if($DenUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'>";
    	        
				//  echo "<font size='1'><script>document.write(DenArray[$i][$j]);";
				
				 //task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$DenID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "<font size='1'><script>document.write(DenArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "<font size='1'><script>document.write(DenArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "<font size='1'><script>document.write(DenArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "<font size='1'><script>document.write(DenArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    


    	       
			   
			      echo "</script></font></div>";
    	          if($DenUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($DenType[$i]=='Cost_R') echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$DenID[$i]&Act=view',800,550)\">View</a>";
    	        else echo "<td height='20'><a href=\"javascript:openWindow('$View_denfile[$i]?ID=$DenID[$i]&Action=den',800,550)\">View</a>";
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of denied checking
          ?> 
          </div>
          <div id="CRAppCan" style="display:none;">
          <?php   
            if($cantol){
              echo "<p></p>Form Status : cancelled<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='80'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
               //modified by karen 2007-12-12
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice No</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Description</div>";
              echo "</td>";
               echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Vendor Code</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>Options</td>";
              echo "</tr>";
          
              for($i=0;$i<$cantol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
    	        //modified by karen 2004-10-05
    	        for($j=0;$j<13;$j++){
    	          echo "<td height='20'>";
    	          if($CanUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'>";
    	        
				//  echo "<font size='1'><script>document.write(CanArray[$i][$j]);";
				
				 //task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$CanID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 6) {
					 
				 echo "<font size='1'><script>document.write(CanArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "<font size='1'><script>document.write(CanArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 6) {
				 echo "<font size='1'><script>document.write(CanArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "<font size='1'><script>document.write(CanArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    


    	         
				 
				  echo "</script></font></div>";
    	          if($CanUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        
    	        if($CanType[$i]=='Cost_R') echo "<td height='20'><a href=\"javascript:openWindow('CostR_Details.php?ID=$CanID[$i]&Act=view',800,550)\">View</a>";
    	        else echo "<td height='20'><a href=\"javascript:openWindow('$View_canfile[$i]?ID=$CanID[$i]&Action=can',800,550)\">View</a>";
    	        
    	        echo "</TR>";
              }
              echo "</table>";
            } // end of cancell checking
          ?> 
          </div>
          <div id="CRAppAwait" style="display:none;">
          <?php   
            if($awaittol){
              echo "<p></p>Form Status : awaiting approval<br>";
              echo "<table width='100%' border='0' cellspacing='2' cellpadding='0'>";
              echo "<tr>"; 
              echo "<td class='THeader' width='100'>"; 
              echo "<div align='center'>RefNo</div>";
              echo "</td>";
              echo "<td class='THeader' width='120'>"; 
              echo "<div align='center'>Requester</div>";
              echo "</td>";
              echo "<td class='THeader' width='80'>";
              echo "<div align='center'>Request Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Currency </div>";
              echo "</td>";
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Payment Amount</div>";
              echo "</td>";
              
              //modified by karen 2006-04-21
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Invoice Amount</div>";
              echo "</td>";
              
              echo "<td class='THeader' width='30'>";
              echo "<div align='center'>Local Amount</div>";
              echo "</td>";
              echo "<td class='THeader' width='200'>";
              echo "<div align='center'>Vendor</div>";
              echo "</td>";
			  
			  echo "<td class='THeader' width='150'>";
              echo "<div align='center'>VIP</div>";
              echo "</td>";
              //==============================
              //modified by karen 2004-10-05
              echo "<td class='THeader' width='150'>";
              echo "<div align='center'>Company</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Urgent Case</div>";
              echo "</td>";
              //==============================
              
                //==============================
               //modified by karen 2007-12-12
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice Date</div>";
              echo "</td>";
              echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Invoice No</div>";
              echo "</td>";
              echo "<td class='THeader' width='100'>";
              echo "<div align='center'>Description</div>";
              echo "</td>";
               echo "<td class='THeader' width='50'>";
              echo "<div align='center'>Vendor Code</div>";
              echo "</td>";
              
              echo "</tr>";
          
              for($i=0;$i<$awaittol;$i++){
                if(($i%2)==0){
                 echo "<TR class='TOdd'>";
    	        }
                else{
                  echo "<TR class='TEven'>";
                }
                //modified by karen 2004-10-05
    	        for($j=0;$j<14;$j++){
    	          echo "<td height='20'>";
    	          if($AwaitUrgent[$i]=='Yes') echo "<font color='red'>";
    	          echo "<div align='center'>";
    	         
				 // echo "<font size='1'><script>document.write(AwaitArray[$i][$j]);";
				 
				 //task 12689
  
  $sql_vip = "Select count(*) as vip_count from tblVendorAttr where VendorID = (Select Vendor from tblChqReq where ID   =  '$AwaitID[$i]') and AttributeType = 'VIPVendor' and AttributeValue = 'Y' ";
 
   $result=mysqli_query($insightDBLink,$sql_vip);
   
   $row=mysqli_fetch_object($result);
   $vip_count=$row->vip_count;
				 
				 
				 if ($vip_count > 0) {
								 
				 if ($j == 7) {
					 
				 echo "<font size='1'><script>document.write(AwaitArray[$i][$j]);";
				
				 echo "document.write(SuperArray);";
				
								 
				 } else {
				 
				 echo "<font size='1'><script>document.write(AwaitArray[$i][$j]);";
				   
				
				 }
				 
				 } else {
				 
				
				 if ($j == 7) {
				 echo "<font size='1'><script>document.write(AwaitArray[$i][$j]);";
				   echo "document.write(SuperArray1);";
				   } else {
				    echo "<font size='1'><script>document.write(AwaitArray[$i][$j]);";
				   }
				 
				 }
				 
    	       //task 12056    


    	        
				
				  echo "</script></font></div>";
    	          if($AwaitUrgent[$i]=='Yes') echo "</font>";
    	          echo "</td>";
    	        }
    	        echo "</TR>";
              }
              echo "<tr><td colspan='7' align='right'><b>Total local amount : ".number_format($Total,2)."</b></td></tr>";
              echo "</table>";
            } // end of awaiting checking
          ?> 

          </div>
      </td>
    </tr>
  </table>
</form>
</body>
</html>

