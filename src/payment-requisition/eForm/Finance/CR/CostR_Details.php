<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$Act = _request_function('Act');
$Frm = _request_function('Frm');
$Veri = _request_function('Veri');
$show = _request_function('show');
$offset_number = _request_function('offset_number');
$OffSet = _request_function('OffSet');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";

  //modified by karen 2004-09-14
  $file_dir="/Attachment";
  //ravi rai added 17 Aug 2006
//Default CEO approver
$SQL_CEO="SELECT a.StaffNameFirst, a.StaffNameLast, a.StaffNickname, a.LoginName
FROM tblStaffInfo a, tblStaffGps b 
WHERE a.loginName=b.loginName and b.GroupID= 'PRCA' ";
$result_CEO=mysqli_query($insightDBLink,$SQL_CEO);
  
$row_CEO=mysqli_fetch_object($result_CEO);  
$CEONameEnglish=$row_CEO->StaffNameLast.", ".$row_CEO->StaffNameFirst;
if($row_CEO->StaffNickname) { $CEONameEnglish .= ", ".$row_CEO->StaffNickname; }

$CEO_Login=$row_CEO->LoginName;
  
//echo $CEONameEnglish;
//echo $CEO_Login;

//Ravi Rai added 17 aug 2006
  if(!$Act){
 	 if(!$offset_number) $offset_number=1;
 	 if(!$OffSet) $OffSet="N";
  }
  
   //Check user's group
  	$SQL="SELECT Type FROM tblStaffInfo WHERE LoginName='$PHP_AUTH_USER'";
  	$res=mysqli_query($insightDBLink,$SQL);
  	$row=mysqli_fetch_object($res);
  	$UserType=$row->Type;
  	
  if($show<>1) //added on nov 5 for task 45
  {
//modified by karen 2004-09-15
/*
  if($UserType!='CA'){
  	echo "<img src='".$insight_root."/error-icon.gif' align='absmiddle'><font color='red' face='arial'>Sorry! This application is used for group CA only!!</font>";
    exit();
  }
*/
  }//end of $show<>1 //end of added on nov5 task 45
  
  //=====================================
  //Check identity of user - processor
  //=====================================
  //check if he/she has processor Right
	$SQL="SELECT Count(*) AS Num FROM tblStaffGps
		WHERE LoginName='$PHP_AUTH_USER' AND GroupID='PCR'";
	$res=mysqli_query($insightDBLink,$SQL);
	$row=mysqli_fetch_object($res);
	if($row->Num) $processor=1;
  
  
  //=====================================
  //Create array for staff name
  //=====================================
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName,
  			Department, tblDepartment.DeptName, OfficeLocation, tblCountry.Currency,
  			Title, tblTitle.TitleName
  		FROM tblStaffInfo
  		LEFT JOIN tblDepartment on Department=tblDepartment.ID
  		LEFT JOIN tblTitle on Title=tblTitle.ID
  		LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  		ORDER By LoginName";
  $res=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($res)){
  		$login=$row->LoginName;
  		$staff=$row->StaffNameLast.", ".$row->StaffNameFirst;
  		if($row->StaffNickname) { $staff .= ", ".$row->StaffNickname; }
  		$StaffName[$login]=$staff;
  		$TitleID[$login]=$row->Title;
  		$Title[$login]=$row->TitleName;
  		$DepartmentID[$login]=$row->Department;
  		$Dept[$login]=$row->DeptName;
  		$LocalCcy[$login]=$row->Currency;
  }//end while
  
  //=====================================
  //Create array for status
  //=====================================
  $SQL="SELECT * FROM tblAppStatus";
  $result=mysqli_query($insightDBLink,$SQL);
  while($statusrow=mysqli_fetch_object($result)){
    $tmpStatusID=$statusrow->ID;
    $StatusName[$tmpStatusID]=$statusrow->StatusName;
  }
  
  //=====================================
  //Check access for edit and delete
  //=====================================
  
    $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
  
  
  if($Act=='edit' || $Act=='del'){
	//check access
	$SQL="SELECT Requester FROM tblChqReq WHERE ID='$ID'";
	if(!($res=mysqli_query($insightDBLink,$SQL))) echo "Get Requester error!!";
	else{
		$row=mysqli_fetch_object($res);
		if($row->Requester!=$PHP_AUTH_USER ){
			echo "<img src='/images/error-icon.gif' align='absmiddle'><font color='red' face='arial'>You do not have the right to access!!</font>";
    			exit();
    		} //end if
    	}//end if-else
  }// end if
  
  //echo "Act=".$Act."<br>";
  //echo "ID=".$ID."<br>";
  
  //=====================================
  //Edit or View mode
  //=====================================
  if($Act && $Act!='save' && $Act!='add'){ //view mode or edit mode
  //modified by karen 2004-08-15
  //modified by karen 2004-09-12 = add Comments
  //modified by karen 2004-09-14 = add Attachment
  //modified by karen 2004-10-09 = add FunVeri_Attachment, FinVeri_Attachment 
  //modified by karen 2004-10-05 - add FinVerifiedBy ~ to ~ Co Entities, Urgent Reason
  //modified by karen 2004-10-13 - add ProcessedBy_2
  //modified by karen 2004-10-15 - add InvoiceAmt, PmtAfterOffset
  //modified by karen 2004-10-18 - add all kind of comments
  //modified by karen 2004-11-03 - add Attachment link
  //modified by karen 2004-11-11 - add Payment reference
   //modified by karen 2004-11-25 - add FunVeri_NoDocReason, FinVeri_NoDocReason
   //modified by karen 2005-01-25 - add verifier
   //modified by karen 2007-07-20 - add InvoiceNo_Log
  	$SQL="SELECT
  		tblChqReq.InvoiceNo_Log,
  		tblChqReq.Attachment,
  		tblChqReq.FunVeri_Attachment,
  		tblChqReq.FinVeri_Attachment,
  		tblChqReq.Veri_Comments, 
  		tblChqReq.Veri_Comments2, 
  		tblChqReq.Veri_Comments3, 
  		FinVeri_Comments, Appr1_Comments, Appr2_Comments, Appr3_Comments, FinAppr_Comments,
  		tblChqReq.ReqDate,			
  		tblChqReq.CRRefNo,			
  		tblChqReq.CreatedBy,
  		tblChqReq.Requester,
  		tblChqReq.Position,
  		tblChqReq.Department,
  		tblChqReq.Type,
  		tblChqReq.PurchaseType,
  		tblChqReq.DueDate,
  		tblChqReq.CircuitInfo,
  		tblChqReq.Ccy,
  		tblChqReq.Rate,
  		tblChqReq.PayType,
  		tblChqReq.ChqAmt,
  		tblChqReq.Description,
  		tblChqReq.Vendor,
  		tblChqReq.Payee,
  		tblChqReq.OffSet,
  		tblChqReq.InvoiceNo,
  		tblChqReq.PayMethod,
  		tblChqReq.PayDesc,
  		tblChqReq.NoOfVerifier,
  		tblChqReq.VerifiedBy,
  		tblChqReq.VerifiedDate,
  		tblChqReq.VerifiedStatus,
  		tblChqReq.VerifiedBy2,
  		tblChqReq.VerifiedDate2,
  		tblChqReq.VerifiedStatus2,
  		tblChqReq.VerifiedBy3,
  		tblChqReq.VerifiedDate3,
  		tblChqReq.VerifiedStatus3,
  		tblChqReq.NoOfApprover,
  		tblChqReq.Approver1,
  		tblChqReq.Date1,
  		tblChqReq.Status1,
  		tblChqReq.Approver2,	
  		tblChqReq.Date2,
  		tblChqReq.Status2,
  		tblChqReq.Approver3,	
  		tblChqReq.Date3,
  		tblChqReq.Status3,
  		tblChqReq.ProcessedBy,	
  		tblChqReq.ProcessedBy_2,	
  		tblChqReq.ProcessDate,
  		tblChqReq.ProcessStatus,
  		tblChqReq.FormStatus,
		tblChqReq.CEOApprover,
		tblChqReq.CEOApprDate,
		tblChqReq.CEOAppStatus,
  		tblChqReq.HoldReason,
  		tblVendor.CoName AS VendorName,
  		tblChqReq.FinVerifiedBy, tblChqReq.FinVerifiedStatus, tblChqReq.FinVerifiedDate,
  		tblChqReq.FinApprover, tblChqReq.FinApprStatus, tblChqReq.FinApprDate,
  		tblCo_Entities.CoName, UrgentReason, tblChqReq.CoEntity,
  		tblChqReq.InvoiceAmt, tblChqReq.PmtAfterOffset,
  		tblChqReq.Attachment_lnk,
  		tblChqReq.FunVeri_Attachment_lnk,
  		tblChqReq.FinVeri_Attachment_lnk,
  		tblChqReq.VoucherProcBy, 
  		tblChqReq.VoucherProc, 
  		tblChqReq.VoucherReference, 
  		tblChqReq.VoucherProcLog,
  		tblChqReq.ChqDeliverBy, 
  		tblChqReq.ChqDelivery, 
  		tblChqReq.PmtReference, 
  		tblChqReq.ChqDeliveryLog,
  		tblChqReq.FunVeri_NoDocReason, tblChqReq.FinVeri_NoDocReason
  		FROM tblChqReq
  		LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor
  		LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
  		WHERE tblChqReq.ID='$ID'		
  			";
  
  
  /*
  	$SQL="SELECT
  		tblChqReq.ReqDate,			
  		tblChqReq.CRRefNo,			
  		tblChqReq.CreatedBy,
  		tblChqReq.Requester,
  		tblChqReq.Position,
  		tblChqReq.Department,
  		tblChqReq.Type,
  		tblChqReq.PurchaseType,
  		tblChqReq.DueDate,
  		tblChqReq.CircuitInfo,
  		tblChqReq.Ccy,
  		tblChqReq.Rate,
  		tblChqReq.PayType,
  		tblChqReq.ChqAmt,
  		tblChqReq.Description,
  		tblChqReq.Vendor,
  		tblChqReq.Payee,
  		tblChqReq.OffSet,
  		tblChqReq.InvoiceNo,
  		tblChqReq.PayMethod,
  		tblChqReq.PayDesc,
  		tblChqReq.NoOfApprover,
  		tblChqReq.Approver1,
  		tblChqReq.Date1,
  		tblChqReq.Status1,
  		tblChqReq.Approver2,	
  		tblChqReq.Date2,
  		tblChqReq.Status2,
  		tblChqReq.Approver3,	
  		tblChqReq.Date3,
  		tblChqReq.Status3,
  		tblChqReq.ProcessedBy,	
  		tblChqReq.ProcessDate,
  		tblChqReq.ProcessStatus,
  		tblChqReq.FormStatus,
  		tblChqReq.HoldReason,
  		tblVendor.CoName AS VendorName
  		FROM tblChqReq
  		LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor
  		WHERE tblChqReq.ID='$ID'		
  			";
  */
  	//echo $SQL;
  	$res=mysqli_query($insightDBLink,$SQL);
  	$row=mysqli_fetch_object($res);
  	
  	$CreatorID=$row->CreatedBy;
  	$ReqDate=$row->ReqDate;
  	$Requester=$row->Requester;
  	$PositionID=$row->Position;
  	$DeptID=$row->Department;
  	
  	$Hid_DueDate=$row->DueDate;
  	$Ccy=$row->Ccy;
  	$Rate=$row->Rate;
  	$PayType=$row->PayType;
  	$ChqAmt=$row->ChqAmt;
  	$Description=$row->Description;
  	$Vendor=$row->VendorName;
  	$Payee=$row->Payee;
  	$OffSet=$row->OffSet;
  	$InvoiceNo=$row->InvoiceNo;
  	$PayMethod=$row->PayMethod;
  	$PayDesc=$row->PayDesc;
  	
  	//modified by karen 2007-07-20 #436
  	$InvoiceNo_Log=$row->InvoiceNo_Log; 
  		
  	//===============================
  	//modified by karen 2004-08-15
  	$ChqDelivery=$row->ChqDelivery;
  	$PmtReference=$row->PmtReference;
  	
  	$SQL="Select Type from tblStaffInfo where LoginName='$Requester'";
  	$res=mysqli_query($insightDBLink,$SQL);
  	$bdm_row=mysqli_fetch_object($res);
  	$Req_BDMType=$bdm_row->Type;
  	//===============================
  	
  //modified by karen 2005-01-25
  $NoOfVerifier=$row->NoOfVerifier;
  
  //modified by karen 2004-07-13
  	$Verifier=$row->VerifiedBy;
  	$VerifiedDate=$row->VerifiedDate;
  	$VerifiedStatus=$row->VerifiedStatus;
  //end - modified by karen 2004-07-13
  
  //=====================================
  //modified by karen 2005-01-25
  	$Verifier2=$row->VerifiedBy2;
  	$VerifiedDate2=$row->VerifiedDate2;
  	$VerifiedStatus2=$row->VerifiedStatus2;
  	
  	$Verifier3=$row->VerifiedBy3;
  	$VerifiedDate3=$row->VerifiedDate3;
  	$VerifiedStatus3=$row->VerifiedStatus3;
  //end - modified by karen 2005-01-25
  
  
  	//modified by karen 2004-10-18
  	$Veri_Comments=$row->Veri_Comments;
  	
  	 //modified by karen 2005-01-25
  	$Veri_Comments2=$row->Veri_Comments2;
  	$Veri_Comments3=$row->Veri_Comments3;
  	
  	
  	 
  	$FinVeri_Comments=$row->FinVeri_Comments;
  	$Appr1_Comments=$row->Appr1_Comments;
  	$Appr2_Comments=$row->Appr2_Comments;
  	$Appr3_Comments=$row->Appr3_Comments;
  	$FinAppr_Comments=$row->FinAppr_Comments;
  
 	//================================
  	//modified by karen 2004-09-20
  	$Attachment=$row->Attachment;
  	$FunVeri_Attachment=$row->FunVeri_Attachment;
  	$FinVeri_Attachment=$row->FinVeri_Attachment;
  	//================================
  	
  	//===================================
  	//modified by karen 2004-11-03
  	$Attachment_lnk=$row->Attachment_lnk;
  	$FunVeri_Attachment_lnk=$row->FunVeri_Attachment_lnk;
  	$FinVeri_Attachment_lnk=$row->FinVeri_Attachment_lnk;
  	//===================================
  	
  	//================================
  	//modified by karen 2004-10-08
  	$CoEntity=$row->CoEntity;
  	$CoEntityName=$row->CoName;
  	$UrgentReason=$row->UrgentReason;
  	$Fin_Verifier=$row->FinVerifiedBy;
  	$FinVerifiedDate=$row->FinVerifiedDate;
  	$FinVerifiedStatus=$row->FinVerifiedStatus;
  	$Fin_Approver=$row->FinApprover;
  	$FinApprStatus=$row->FinApprStatus;
  	$FinApprDate=$row->FinApprDate;
	//RAVI RAI Addded 10 Aug 2006
	$CEO_Approver=trim($row->CEOApprover);
	$CEO_ApprStatus=$row->CEOAppStatus;
	$CEO_ApprDate=$row->CEOApprDate;
  	//================================
   	//================================
  	//modified by karen 2004-10-15
  	$InvoiceAmt=$row->InvoiceAmt;
  	$PmtAfterOffset=$row->PmtAfterOffset;
  	//================================
  	
  	//================================
  	//modified by karen 2004-11-11
  	if($row->VoucherProcBy){
  		$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname 
  			FROM tblStaffInfo WHERE LoginName='$row->VoucherProcBy'";
  		$vou_res=mysqli_query($insightDBLink,$SQL);
  		$vou_row=mysqli_fetch_object($vou_res);
  		$VoucherProcBy=$vou_row->StaffNameLast.", ".$vou_row->StaffNameFirst;
    		if($vou_row->StaffNickname) { $VoucherProcBy .= ", ".$vou_row->StaffNickname; }
    		
  	}
  	$VoucherProc=$row->VoucherProc;
  	$VoucherReference=str_replace("\r\n","<br>",$row->VoucherReference); 
  	$VoucherProcLog=str_replace("\r\n","<br>",$row->VoucherProcLog);
  	if($row->ChqDeliverBy){
  		$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname 
  			FROM tblStaffInfo WHERE LoginName='$row->ChqDeliverBy'";
  		$chq_res=mysqli_query($insightDBLink,$SQL);
  		$chq_row=mysqli_fetch_object($chq_res);
  		$ChqDeliverBy=$chq_row->StaffNameLast.", ".$chq_row->StaffNameFirst;
    		if($chq_row->StaffNickname) { $ChqDeliverBy .= ", ".$chq_row->StaffNickname; }
    		
  	}
  	$ChqDelivery=$row->ChqDelivery;
  	$PmtReference=str_replace("\r\n","<br>",$row->PmtReference);
  	$ChqDeliveryLog=str_replace("\r\n","<br>",$row->ChqDeliveryLog);
  	//================================
  	
  	//====================================
  	//modified by karen 2004-11-25
  	$FunVeri_NoDocReason=$row->FunVeri_NoDocReason;
  	$FinVeri_NoDocReason=$row->FinVeri_NoDocReason;
  	//====================================
  	
  	
  	$Approver=$row->NoOfApprover;
  	$Approver1=$row->Approver1;
  	$Date1=$row->Date1;
  	$Status1=$row->Status1;
  	$Approver2=$row->Approver2;
  	$Date2=$row->Date2;
  	$Status2=$row->Status2;
  	$Approver3=$row->Approver3;
  	$Date3=$row->Date3;
  	$Status3=$row->Status3;
  	$ProcessedBy=$row->ProcessedBy;
  	//modified by karen 2004-10-13
  	$ProcessedBy_2=$row->ProcessedBy_2;
  	$ProcessStatus=$row->ProcessStatus;
  	$ProcessDate=$row->ProcessDate;
  	$StatusID=$row->FormStatus;
  	$HoldReason=$row->HoldReason;
  	if($Rate>0){
  		$Local_Amt=$ChqAmt*$Rate;
  		$Local_Amt=number_format($Local_Amt,2,".",NULL);
  	}
  	else $Local_Amt=$ChqAmt;
  	
  	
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
  			tblChqReq_RCost_Details.PtnrPayLogID,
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
  		$View_PtnrPayLogID[]=$cir_row->PtnrPayLogID;
  		
  	}//end while
  	$tol=sizeof($View_CustID);
  	$PartnerID=$View_PtnrID[0];
  	
  	
  	////////////////////////////////
  	//start edit by karen - 14-8-03
  	if($OffSet=='Y'){
  		
  		$SQL="SELECT Type FROM tblStaffInfo WHERE LoginName='$Requester'";
  		$type_res=mysqli_query($insightDBLink,$SQL);
  		$type_row=mysqli_fetch_object($type_res);
  		$UserType=$type_row->Type;
  	
  		if($UserType=='CA') $table_str="tblInvoicePayment";
        	else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        	else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
        
  		$SQL="SELECT $table_str.ID, ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  			FROM tblChqReqOffset
  			LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  			LEFT JOIN tblDebtor on tblDebtor.ID=$table_str.DebtorID
  			WHERE ChqReqID='$ID'";
  		
  		$db_result=mysqli_query($insightDBLink,$SQL);
        	$number=mysqli_num_rows($db_result);
        	
        	while($db_row=mysqli_fetch_object($db_result)){
  			$View_OffSetAmt[]=$db_row->OffSetAmt;
  			$View_DebtorID[]=$db_row->ID;  //it is not debtorID..but InvoicePaymentID
  			$View_DebtorName[]=$db_row->CoName;
  		
  		}//end while
        	
        	if(!$offset_number) $offset_number=$number;
  	}
  	//end edit by karen - 14-8-03
  	////////////////////////////////
  	
  	
  	//============================================================
  	//modified by karen 2004-09-06
  	$SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
  	     LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  	     WHERE LoginName='$Requester'";
  	$ccy_result=mysqli_query($insightDBLink,$SQL);
  	$ccy_row=mysqli_fetch_object($ccy_result);
  
  	 if($matchrow->Ccy=='') $tmp_Ccy=$ccy_row->Ccy;
  	 else $tmp_Ccy=$matchrow->Ccy;
     
 	  //1 - get USD rate
 	  $SQL="SELECT Rate from tblExchange where CurrencyFrom='$tmp_Ccy' and CurrencyTo='USD'";
 	  $res=mysqli_query($insightDBLink,$SQL);
 	  $row=mysqli_fetch_object($res);
 	  $usd_rate=$row->Rate;
 	  //echo "<BR>usd rate=".$usd_rate;
	
 	  //2 - calculate the tol in USD
 	  $USD_Tol=$ChqAmt*$usd_rate;
 	  //echo "<BR>usd tol=".$USD_Tol;
 	 
 	 //============================================================
  
  	
  	
  	
  }//end if view mode or edit mode
  
  //=====================================
  //Add mode
  //=====================================
  if($Act=='add'){
  	
  	//Get ID from tblVendor
  	$SQL="SELECT ID FROM tblVendor where CoName='$Vendor' and Type='$UserType'"; 
  	$res=mysqli_query($insightDBLink,$SQL);
  	$num=mysqli_num_rows($res);
  	if($num){
  	  $row=mysqli_fetch_object($res);
   	  $vendorID=$row->ID;
   	  
     }else{  // not in list, insert into tblVendor
	 $currdatetime=date("Y-m-d H:i:s");
       $SQL="INSERT INTO tblVendor SET CoName='$Vendor', Type='$UserType' , LastUpdatedBy='$PHP_AUTH_USER',
		LastModifiedOn='$currdatetime'";
   	  mysqli_query($insightDBLink,$SQL);  
   	  
   	  $SQL = "SELECT Max(ID) AS ID FROM tblVendor";
          $result=mysqli_query($insightDBLink,$SQL);
          $IDrow=mysqli_fetch_object($result);
          $vendorID=$IDrow->ID;
   	}   	
  	
  	//Get purchase type of Local Partner Share
  	$tmp="Local Partner Share";
  	$SQL="SELECT ACCode FROM tblChqReqSer WHERE ACName='$tmp'";
  	$res=mysqli_query($insightDBLink,$SQL);
  	$row=mysqli_fetch_object($res);
  	
  	$tmpCcy=$Ccy;
  	
  	
  	//===================================
   	//modified by karen 2004-09-14 
   	//copy file
	$filecheck=0;
	if($userfile_name){
		
		
		$userfile_name=trim($userfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);
		
		// check if filename already exist.
		$test_file=$file_dir."/".$userfile_name;
		if(is_file($test_file)) {
			$err = 1;
			echo  "<div align='center'><font color='red'>Only attachment can not be saved.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['userfile']['tmp_name'],"$file_dir/$userfile_name"))
    				echo "Copy file error";	
    		}
	}
	//add database	
	if(!$err) $Attach = "Attachment='$userfile_name', ";
	else $Attach="Attachment='', ";
	
	
	if($userfile_name) $Attachment= $userfile_name;
	else $Attachment="";
	//===================================
	
	//===================================================
  	//modified by karen 2004-11-02 - add Attachment_lnk
  	if($Attachment_lnk) $tmp_AttachLnk=$Attachment_lnk;
  	else if($doc_lnk) $tmp_AttachLnk=$doc_lnk;
  	else $tmp_AttachLnk="";
  	$link_str ="Attachment_lnk='$tmp_AttachLnk', ";
  	//===================================================
  	
  	//modified by karen 2004-09-14 - add Attachment
  	//modified by karen 2004-10-05
	//add CoEntity, UrgentReason, processedby_2
	//modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
	//modified by karen 2005-01-25 - add verifier
		if($Verifier) $NoOfVerifier=1;
		if($Verifier2) $NoOfVerifier=2;
		if($Verifier3) $NoOfVerifier=3;
  
		if($Approver1) $Approver=1;
		if($Approver2) $Approver=2;
		if($Approver3) $Approver=3;
  //============================

  	$SQL="INSERT INTO tblChqReq SET $Attach $link_str
  			ReqDate='$ReqDate',
  			CreatedBy='$PHP_AUTH_USER', 
  			Requester='$Requester', 
  			Position='$PositionID', 
  			Department='$DeptID',
  			Type='Cost_R',
  			PurchaseType='$row->ACCode',
  			DueDate='$Hid_DueDate', 
  			CircuitInfo='Y',
  			Ccy='$tmpCcy',
  			Rate='$Rate',
  			PayType='$PayType',
  			ChqAmt='$ChqAmt',
  			Description='$Description',
  			Vendor='$vendorID',
  			Payee='$Payee',
  			OffSet='$OffSet',
  			InvoiceNo='$InvoiceNo',
  			PayMethod='$PayMethod',
  			PayDesc='$PayDesc',
  			NoOfVerifier='$NoOfVerifier', 
      			VerifiedBy='$Verifier', 
      			VerifiedBy2='$Verifier2', 
      			VerifiedBy3='$Verifier3',
  			NoOfApprover='$Approver',
  			Approver1='$Approver1',
  			Approver2='$Approver2',
  			Approver3='$Approver3', 
  			FormStatus='S',
  			CoEntity='$CoEntity', UrgentReason='$UrgentReason',
  			FinVerifiedBy='$Fin_Verifier', 
  			FinApprover='$Fin_Approver',
			CEOApprover='$CEO_Approver',
  			ProcessedBy='$Processor',
  			ProcessedBy_2='$Processor_2',
  			InvoiceAmt='$InvoiceAmt',
  			PmtAfterOffset='$PmtAfterOffset'
  		";
  	//end - modified by karen 2004-07-13
  	
  	/*
  	$SQL="INSERT INTO tblChqReq SET
  			ReqDate='$ReqDate',
  			CreatedBy='$PHP_AUTH_USER', 
  			Requester='$Requester', 
  			Position='$PositionID', 
  			Department='$DeptID',
  			Type='Cost_R',
  			PurchaseType='$row->ACCode',
  			DueDate='$Hid_DueDate', 
  			CircuitInfo='Y',
  			Ccy='$tmpCcy',
  			Rate='$Rate',
  			PayType='$PayType',
  			ChqAmt='$ChqAmt',
  			Description='$Description',
  			Vendor='$vendorID',
  			Payee='$Payee',
  			OffSet='$OffSet',
  			InvoiceNo='$InvoiceNo',
  			PayMethod='$PayMethod',
  			PayDesc='$PayDesc',
  			NoOfApprover='$Approver',
  			Approver1='$Approver1',
  			Approver2='$Approver2',
  			Approver3='$Approver3', 
  			FormStatus='S'
  		";
  	*/
  	//echo "<Br>".$SQL;
  	if(!mysqli_query($insightDBLink,$SQL)) echo "Insert record error!";
  	else {
  		//get ID and ref number
  		$SQL="Select Max(ID) AS ID FROM tblChqReq";
  		$res=mysqli_query($insightDBLink,$SQL);
  		$row=mysqli_fetch_object($res);
  		$ID=$row->ID;
  		for ($i=strlen($ID);$i<6;$i++) $RefNo .= "0";
  		$RefNo = "CR".$RefNo.$ID;
		
  		//update CRRefNo
  		$SQL="UPDATE tblChqReq SET CRRefNo='$RefNo' WHERE ID='$ID'";
  		mysqli_query($insightDBLink,$SQL);
  		
  		//Insert circuit payment details
  		$Okay=1;
  		for($i=1;$i<=$tol;$i++){
  			$CustomerID="CustomerID_".$i;
${$CustomerID} = $_POST[$CustomerID] ?? "";
  			$CustomerID=${$CustomerID};
  			
  			$CircuitID="CircuitID_".$i;
${$CircuitID} = $_POST[$CircuitID] ?? "";
  			$CircuitID=${$CircuitID};
  			
			$PayACCode="PayACCode_".$i;
${$PayACCode} = $_POST[$PayACCode] ?? "";
			$PayACCode=${$PayACCode};
			
			$CoverFrm="CoverFrm_".$i;
${$CoverFrm} = $_POST[$CoverFrm] ?? "";
			$CoverFrm=${$CoverFrm};
			
			$CoverTo="CoverTo_".$i;
${$CoverTo} = $_POST[$CoverTo] ?? "";
			$CoverTo=${$CoverTo};
			
			$Justification="Justification_".$i;
${$Justification} = $_POST[$Justification] ?? "";
			$Justification=${$Justification};
			
			$OutStand="OutStand_".$i;
${$OutStand} = $_POST[$OutStand] ?? "";
			$OutStand=${$OutStand};
			
			$Payment="Payment_".$i;
${$Payment} = $_POST[$Payment] ?? "";
			$Payment=${$Payment};
			
			if($Payment>=$OutStand) $PayAll=1;
			else $PayAll=0;
			
			$PtnrPayLogID="PtnrPayLogID_".$i;
${$PtnrPayLogID} = $_POST[$PtnrPayLogID] ?? "";
			$PtnrPayLogID=${$PtnrPayLogID};
			
			$SQL="INSERT INTO tblChqReq_RCost_Details SET
				ChqReqID='$ID',
				CustomerID='$CustomerID',
				PartnerID='$PartnerID',
				CircuitID='$CircuitID',
				PayType='$PayACCode',
				Ccy='$tmpCcy',
				OutStanding='$OutStand',
				Amount='$Payment',
				Justification='$Justification',
				PayFrm='$CoverFrm',
				PayTo='$CoverTo',
				PayAll='$PayAll',
				PtnrPayLogID='$PtnrPayLogID'
				";
			//echo "<br>".$SQL;
			
			
			while ($Okay) {
      	    		if(mysqli_query($insightDBLink,$SQL)) break;
      	  	}//end while
      	  	
  		}//end for
  		
  		 ////////////////////////////////////////
     		 //start edit by karen 11-8-2003
     		 $Okay=1;
      
     		 for($j=1;$j<=$offset_number;$j++){
      			  $OffSetAmt="OffsetAmt".$j;
      			 // echo "<BR>OffSetAmt=".$OffSetAmt;
${$OffSetAmt} = $_POST[$OffSetAmt] ?? "";
      			  $OffSetAmt=${$OffSetAmt};
      			  $OffSetTo="OffsetTo".$j;
${$OffSetTo} = $_POST[$OffSetTo] ?? "";
      			  $OffSetTo=${$OffSetTo};  //InvoicePaymentID
      			  
      			  //start - edit by karen 2003-10-31
      	  		  //Get Type of Creator
      	  		  $SQL="Select Type FROM tblStaffInfo where LoginName='$PHP_AUTH_USER'";
      	  		  $bdm_res=mysqli_query($insightDBLink,$SQL);
      	  		  $bdm_row=mysqli_fetch_object($bdm_res);
      	  		  $UserType=$bdm_row->Type;
      	  
      	  		  if($UserType=='CA') $table_str="tblInvoicePayment";
          		  else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
          		  else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
          
          		  $SQL="SELECT DebtorID FROM $table_str where ID='$OffSetTo'";
          		  $res=mysqli_query($insightDBLink,$SQL);
          		  $row=mysqli_fetch_object($res);
          		  $DebtorID=$row->DebtorID;      		
          		  //end - edit by karen 2003-10-31

			  $SQL="INSERT INTO tblChqReqOffset
			  	SET ChqReqID='$ID',
			  	OffSetAmt='$OffSetAmt',
			  	InvoicePaymentID='$OffSetTo',
			  	DebtorID='$DebtorID'";
			  //echo $SQL;
		  
			  while ($Okay) {
      			    	if(mysqli_query($insightDBLink,$SQL)) break;
      			  }
      		}//end for
      		//end edit byh karen 11-8-2003 
      		////////////////////////////////////////
  		
  		$msg = "<img src='/images/okay-icon.gif'>Record is saved sucessfully!!<br>";
  		$msg .= "Reference Number : <font color='red'>".$RefNo."</font>";
  	}
  	
  	
  } // end if add mode
  
  //=====================================
  //Save mode
  //=====================================
  if($Act=='save'){
  	$ReqDate=date("Y-m-d H:i:s");
  	$tmpCcy=$Ccy;
  	
  	//Get ID from tblVendor
  	$SQL="SELECT ID FROM tblVendor where CoName='$Vendor' and Type='$UserType'"; 
  	$res=mysqli_query($insightDBLink,$SQL);
  	$num=mysqli_num_rows($res);
  	if($num){
  	  $row=mysqli_fetch_object($res);
   	  $vendorID=$row->ID;
   	  
     }else{  // not in list, insert into tblVendor
       $currdatetime=date("Y-m-d H:i:s");
       $SQL="INSERT INTO tblVendor SET CoName='$Vendor', Type='$UserType'  LastUpdatedBy='$PHP_AUTH_USER',
		LastModifiedOn='$currdatetime' ";
   	  mysqli_query($insightDBLink,$SQL);  
   	  
   	  $SQL = "SELECT Max(ID) AS ID FROM tblVendor";
          $result=mysqli_query($insightDBLink,$SQL);
          $IDrow=mysqli_fetch_object($result);
          $vendorID=$IDrow->ID;
   	}  
  	
  	
  	//===================================
  	//modified by karen 2004-09-14 
   	//copy file
	$filecheck=0;
	if($userfile_name){
		$userfile_name=trim($userfile_name);    
		//create directory if not exist
		if(!is_dir($file_dir)) mkdir($file_dir, 0777);
		
		// check if filename already exist.
		$test_file=$file_dir."/".$userfile_name;
		if(is_file($test_file)) {
			$err = 1;
			echo  "<div align='center'><font color='red'>Only attachment can not be saved.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
		}
		else{
    			if(!copy($_FILES['userfile']['tmp_name'],"$file_dir/$userfile_name"))
    				echo "Copy file error";	
    		}
	}
	//add database	
	if($userfile_name && !$err) $Attach = "Attachment='$userfile_name', ";
	else $Attach="";
	
	if($userfile_name) $tmp_Attach=$userfile_name;
	else if($supt_doc) $tmp_Attach=$supt_doc;
	else $tmp_Attach="";
   	//===================================
   	
   	//===================================================
  	//modified by karen 2004-11-02 - add Attachment_lnk
  	if($Attachment_lnk) $tmp_AttachLnk=$Attachment_lnk;
  	else if($doc_lnk) $tmp_AttachLnk=$doc_lnk;
  	else $tmp_AttachLnk="";
  	$link_str ="Attachment_lnk='$tmp_AttachLnk', ";
  	//===================================================
  	
  	//modified by karen 2004-09-13 - add Attachment
  	//add offset, CoEntity, UrgentReason ~ to ~ ProcessedBy, ProcessedBy_2
  	//modified by karen 2004-10-15 - add InvoiceAmt, PmtAfterOffset
  	//modified by karen 2005-01-25 - add verifier

	if($Verifier) $NoOfVerifier=1;
		if($Verifier2) $NoOfVerifier=2;
		if($Verifier3) $NoOfVerifier=3;
  
		if($Approver1) $Approver=1;
		if($Approver2) $Approver=2;
		if($Approver3) $Approver=3;

  	$SQL="UPDATE tblChqReq SET $Attach $link_str
  			ReqDate='$ReqDate',
  			Requester='$Requester', 
  			Position='$PositionID', 
  			Department='$DeptID',
  			Type='Cost_R',
  			DueDate='$Hid_DueDate', 
  			CircuitInfo='Y',
  			Ccy='$tmpCcy',
  			Rate='$Rate',
  			PayType='$PayType',
  			ChqAmt='$ChqAmt',
  			Description='$Description',
  			Vendor='$vendorID',
  			Payee='$Payee',
  			OffSet='$OffSet',
  			InvoiceNo='$InvoiceNo',
  			PayMethod='$PayMethod',
  			PayDesc='$PayDesc',
  			NoOfVerifier='$NoOfVerifier', 
      			VerifiedBy='$Verifier', 
      			VerifiedBy2='$Verifier2', 
      			VerifiedBy3='$Verifier3',
      			NoOfApprover='$Approver',
  			Approver1='$Approver1',
  			Approver2='$Approver2',
  			Approver3='$Approver3', 
  			FormStatus='S',
  			CoEntity='$CoEntity', UrgentReason='$UrgentReason',
  			FinVerifiedBy='$Fin_Verifier', 
  			FinApprover='$Fin_Approver', 
			CEOApprover='$CEO_Approver',
  			ProcessedBy='$Processor',
  			ProcessedBy_2='$Processor_2',
  			InvoiceAmt='$InvoiceAmt',
  			PmtAfterOffset='$PmtAfterOffset'
  		WHERE ID='$ID'
  		";
  	/*
  	$SQL="UPDATE tblChqReq SET
  			ReqDate='$ReqDate',
  			Requester='$Requester', 
  			Position='$PositionID', 
  			Department='$DeptID',
  			Type='Cost_R',
  			DueDate='$Hid_DueDate', 
  			CircuitInfo='Y',
  			Ccy='$tmpCcy',
  			Rate='$Rate',
  			PayType='$PayType',
  			ChqAmt='$ChqAmt',
  			Description='$Description',
  			Vendor='$vendorID',
  			Payee='$Payee',
  			OffSet='$OffSet',
  			InvoiceNo='$InvoiceNo',
  			PayMethod='$PayMethod',
  			PayDesc='$PayDesc',
  			NoOfApprover='$Approver',
  			Approver1='$Approver1',
  			Approver2='$Approver2',
  			Approver3='$Approver3', 
  			FormStatus='S'
  		WHERE ID='$ID'
  		";
  	*/
  	
  	if(!mysqli_query($insightDBLink,$SQL)) echo "Update record error!";
  	else {
  		
  		///////////////////////////////////
		//start edit by karen 12-8-03
		//delete tblChqReqOffset
		$SQL="DELETE FROM tblChqReqOffset WHERE ChqReqID='$ID'";
		if($result=mysqli_query($insightDBLink,$SQL)){
   			$Okay=1;
			for($i=1;$i<=$offset_number; $i++){
   				$OffSetAmt="OffsetAmt".$i;
   				//echo "<BR>OffSetAmt=".$OffSetAmt;
${$OffSetAmt} = $_POST[$OffSetAmt] ?? "";
  				$OffSetAmt=${$OffSetAmt};
     				$OffSetTo="OffsetTo".$i;
${$OffSetTo} = $_POST[$OffSetTo] ?? "";
     				$OffSetTo=${$OffSetTo}; //Invoice payment ID
     				
     				//start - edit by karen 2003-10-31
      	  		     	//Get Type of Creator
      	  		  	$SQL="Select Type FROM tblStaffInfo where LoginName='$PHP_AUTH_USER'";
      	  		  	$bdm_res=mysqli_query($insightDBLink,$SQL);
      	  		  	$bdm_row=mysqli_fetch_object($bdm_res);
      	  		  	$UserType=$bdm_row->Type;
      	  
      	  		  	if($UserType=='CA') $table_str="tblInvoicePayment";
          		  	else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
          		  	else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
          
          		  	$SQL="SELECT DebtorID FROM $table_str where ID='$OffSetTo'";
          		  	$res=mysqli_query($insightDBLink,$SQL);
          		  	$row=mysqli_fetch_object($res);
          		  	$DebtorID=$row->DebtorID;      		
          		  	//end - edit by karen 2003-10-31
     				
				$SQL="INSERT INTO tblChqReqOffset
				 	SET ChqReqID='$ID',
			  		OffSetAmt='$OffSetAmt',
			  		InvoicePaymentID='$OffSetTo',
				  	DebtorID='$DebtorID'";
	     			//echo $SQL;
				while ($Okay) {
	       				if(mysqli_query($insightDBLink,$SQL)) break;
	     			}	
	   		} // end for
		} // end if
		else "Delete tblChqReqOffset error!";
		//end edit by karen 12-8-03  
		///////////////////////////////////
  		
  		
  		//Delete old record first
  		$SQL="DELETE FROM tblChqReq_RCost_Details 
  			WHERE ChqReqID='$ID'";
  		if(!mysqli_query($insightDBLink,$SQL)) echo "Delete record error!";
  		else{
  			//Insert circuit payment details
  			$Okay=1;
  			for($i=1;$i<=$tol;$i++){
  				$CustomerID="CustomerID_".$i;
${$CustomerID} = $_POST[$CustomerID] ?? "";
  				$CustomerID=${$CustomerID};
  			
  				$CircuitID="CircuitID_".$i;
${$CircuitID} = $_POST[$CircuitID] ?? "";
  				$CircuitID=${$CircuitID};
  			
				$PayACCode="PayACCode_".$i;
${$PayACCode} = $_POST[$PayACCode] ?? "";
				$PayACCode=${$PayACCode};
			
				$CoverFrm="CoverFrm_".$i;
${$CoverFrm} = $_POST[$CoverFrm] ?? "";
				$CoverFrm=${$CoverFrm};
			
				$CoverTo="CoverTo_".$i;
${$CoverTo} = $_POST[$CoverTo] ?? "";
				$CoverTo=${$CoverTo};
				
				$Justification="Justification_".$i;
${$Justification} = $_POST[$Justification] ?? "";
				$Justification=${$Justification};
			
				$OutStand="OutStand_".$i;
${$OutStand} = $_POST[$OutStand] ?? "";
				$OutStand=${$OutStand};
			
				$Payment="Payment_".$i;
${$Payment} = $_POST[$Payment] ?? "";
				$Payment=${$Payment};
			
				if($Payment>=$OutStand) $PayAll=1;
				else $PayAll=0;
				
				$PtnrPayLogID="PtnrPayLogID_".$i;
${$PtnrPayLogID} = $_POST[$PtnrPayLogID] ?? "";
				$PtnrPayLogID=${$PtnrPayLogID};
			
				$SQL="INSERT INTO tblChqReq_RCost_Details SET
					ChqReqID='$ID',
					CustomerID='$CustomerID',
					PartnerID='$PartnerID',
					CircuitID='$CircuitID',
					PayType='$PayACCode',
					Ccy='$tmpCcy',
					OutStanding='$OutStand',
					Amount='$Payment',
					Justification='$Justification',
					PayFrm='$CoverFrm',
					PayTo='$CoverTo',
					PayAll='$PayAll',
					PtnrPayLogID='$PtnrPayLogID'
				";
				//echo "<br>".$SQL;
			
				while ($Okay) {
      	    			if(mysqli_query($insightDBLink,$SQL)) break;
      	  		}//end while
      	  	}//end for	
  			$msg = "<img src='/images/okay-icon.gif'>Record is updated sucessfully!!<br>";
  			$msg .= "Reference Number : <font color='red'>CR".sprintf("%06d",$ID)."</font>";
  		}//end if-else
     }
  } // end if save mode

?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<script type="text/javascript" src="cr_common.js"></script>

<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>
<script>
<!--

<?php  


   //make array of currency exchange
   $SQL="SELECT CurrencyFrom, CurrencyTo, Period, Rate
    FROM tblExchange
    ORDER by CurrencyTo ASC";
   $result=mysqli_query($insightDBLink,$SQL);
   
   while($row=mysqli_fetch_object($result)){
   		//$tmpRate = round(1 / ($row->Rate),3);
   	
     if(strlen((string) $Str1)==0){
		$Str1 = "CcyFrm = new Array( \"$row->CurrencyFrom\" ";
     }else{
		$Str1=$Str1.", \"$row->CurrencyFrom\" ";
     }
     if(strlen((string) $Str2)==0){
        	$Str2 = "CcyTo = new Array( \"$row->CurrencyTo\" ";
     }else{
		$Str2=$Str2.", \"$row->CurrencyTo\" ";
     }	
     if(strlen((string) $Str3)==0){
        	$Str3 = "Period = new Array( \"$row->Period\" ";
     }else{
		$Str3=$Str3.", \"$$row->Period\" ";
     } 
     if(strlen((string) $Str4)==0){
        	$Str4 = "Rate = new Array( \"$row->Rate\" ";
     }else{
		$Str4=$Str4.", \"$row->Rate\" ";
     }
       
   } //end while
   $Str1 = $Str1 . ");\n";
   echo $Str1;
   $Str2 = $Str2 . ");\n";
   echo $Str2;
   $Str3 = $Str3 . ");\n";
   echo $Str3;
   $Str4 = $Str4 . ");\n";
   echo $Str4;
   
     
   //=======================================
  //modified by karen 2004-12-17 
    //make array of special approver list for selecting Dan 
   $SQL="SELECT *, tblStaffInfo.StaffNameFirst, tblStaffInfo.StaffNameLast, tblStaffInfo.StaffNickname 
    FROM tblCR_SpecialAppr, tblStaffInfo
    WHERE tblCR_SpecialAppr.Approver=tblStaffInfo.LoginName";
   $apr_result=mysqli_query($insightDBLink,$SQL);
   
   while($apr_row=mysqli_fetch_object($apr_result)){
     if(strlen((string) $Str5)==0){
		$Str5= "Special_Appr = new Array( \"$apr_row->Approver\" ";
     }else{
		$Str5=$Str5.", \"$apr_row->Approver\" ";
     }
     
     $tmpName=$apr_row->StaffNameLast.", ".$apr_row->StaffNameFirst;
     if($apr_row->StaffNickname) { $tmpName .= ", ".$apr_row->StaffNickname; }
               
     if(strlen((string) $Str6)==0){
        	$Str6 = "Special_ApprName = new Array( \"$tmpName\" ";
     }else{
		$Str6=$Str6.", \"$tmpName\" ";
     }	
   } //end while
   $Str5 = $Str5 . ");\n";
   echo $Str5;
   $Str6 = $Str6 . ");\n";
   echo $Str6;
   //=======================================
   
   //=======================================
   //modified by karen 2005-01-07
   $Str7 = "Auth_Appr_Name = new Array (\"Lovatt, Dan\", \"Liew, Denis\");\n";
   $Str8 = "Auth_Appr_ID = new Array (\"danl\", \"denisl\");\n";
   echo $Str7;
   echo $Str8;
  //=======================================
   
   
  
  
  
?>

function Offset_Generate(){
 str = "CostR_Details.php";
 InputForm.action = str;
 
 if (isNaN(document.InputForm.offset_number.value)){
   alert("Your input for number of record for offset is invalid! Please enter again.");
   document.InputForm.offset_number.value = "";
 }
 else if(document.InputForm.offset_number.value.length){
   if(document.InputForm.Ccy.disabled) document.InputForm.Disable_Ccy.value=1;
   else document.InputForm.Disable_Ccy.value=0;
   this.InputForm.Ccy.disabled=false;
   this.InputForm.Rate.disabled=false;
 
   document.InputForm.submit();
 }
}


<?php  //modified by karen 2004-10-14 ?>
//ravi 10 jan 06

function chkAmtChng()
{
	
var count;
if((this.InputForm.Approver1.value=='') && (this.InputForm.Approver2.value=='') && (this.InputForm.Approver3.value=='') && (this.InputForm.Fin_Approver.value==''))
	count=1;
else 
	count=0;

if(count==0)
	{
    this.InputForm.Approver1.value='';
	this.InputForm.Approver1Name.value='';
	this.InputForm.Approver2.value='';
	this.InputForm.Approver2Name.value='';
	this.InputForm.Approver3.value='';
	this.InputForm.Approver3Name.value='';
	this.InputForm.Fin_Approver.value='';
	this.InputForm.Fin_ApproverName.value='';
	this.InputForm.CEO_Approver.value='';
	this.InputForm.CEO_ApproverName.value='';
	this.document.all['CEO_app'].style.display="none";
	alert("Approver(s) names have been reset as Payment Amount is changed");
	return false;
 }
 else 
	 return true;
}//end of function

//ravi 10 jan 06

function chkAmt(input){

 if (isNaN(input.value)){
   alert("Your input is invalid! Please enter again.");
   input.value = "";
   return false;
 }else{
   return true;
 }
}

function CalOffset(input){
 var offset_tol;
 offset_tol=0;
  		
 if(chkAmt(input)){
 	if(this.InputForm.ChqAmt.value==''){
 		alert("Please input payment amount first");
 		input.value="";
 	}else{
 		<?php  for($j=1;$j<=$offset_number;$j++){?> 
  			amt=parseFloat(this.InputForm.OffsetAmt<?php echo $j?>.value);
  			if(amt) offset_tol=offset_tol+amt;
  		<?php  } ?>
  		
  		this.InputForm.PmtAfterOffset.value=parseFloat(this.InputForm.ChqAmt.value) - offset_tol;
  	}
 }
 
}

function CopyPayAmt(){
	this.InputForm.ChqAmt.value=this.InputForm.InvoiceAmt.value;
	chkAmtChng();
	CalcUSD();	//RAVI RAI ADDED 10 AUG 2006
}
<?php  //modified by karen 2004-10-14 ?>

function approve(){
	firm = window.confirm("Are you sure to approve this application?");
  	if (firm==true){
    		this.InputForm.action="CostR_ApprAction.php";
		this.InputForm.Act.value='appr';
		this.InputForm.submit();
  	}
}

function deny(){
	firm = window.confirm("Are you sure to deny this application?");
  	if (firm==true){
  		<?php if($processor){?>
  		    	this.InputForm.action="CostR_ProcAction.php";
  		<?php  }else{ ?>
  		    	this.InputForm.action="CostR_ApprAction.php";
  		<?php  } ?>
    		this.InputForm.Act.value='deny';
		this.InputForm.submit();
	}
}


function cancel(){
	firm = window.confirm("Are you sure to cancel this application?");
  	if (firm==true){
  		this.InputForm.action="CostR_ProcAction.php";
  		this.InputForm.Act.value='cancel';
		this.InputForm.submit();
	}
}

function preproc(){
	firm = window.confirm("Are you sure to preproc this application?");
  	if (firm==true){
  		this.InputForm.action="CostR_ProcAction.php";
  		this.InputForm.Act.value='pproc';
		this.InputForm.submit();
	}
}

function undopp(){
	firm = window.confirm("Are you sure to undo preprocess?");
  	if (firm==true){
  		this.InputForm.action="CostR_ProcAction.php";
  		this.InputForm.Act.value='undopp';
		this.InputForm.submit();
	}
}


function printbtn(){
	window.print();
}

function exitbtn(){
  window.close();
}



function reset(){
  this.InputForm.reset();
  this.document.all["approver2"].style.display = "none";
  this.document.all["approver3"].style.display = "none";
}

function edit(){
	this.InputForm.Act.value='edit';
	this.InputForm.submit();
}

function GoToSubmit(){
	this.InputForm.action="CostR_Submit.php";
	this.InputForm.submit();
}

//RAVI RAI ADDED 10 AUG 2006
function CalcUSD()

{

 var usd_rate;
  
  //alert ("Inside CalcUSD");
  chqamt=this.InputForm.ChqAmt.value;
  localccy=this.InputForm.L_Ccy.value;
  ccy=this.InputForm.Ccy.value;
  
  if(ccy=='' && localccy!='') tmp_ccy=localccy;
  else if(ccy!='') tmp_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
  usd_amt=chqamt*usd_rate;
  this.InputForm.USD_Amt.value=usd_amt;
 
if ('<?php  echo trim((string) $CEO_Approver)?>'!='')
	{
		this.document.all['CEO_app'].style.display="block";
		this.InputForm.CEO_Approver.value=this.InputForm.Hid_CEOLogin.value;;
		this.InputForm.CEO_ApproverName.value=this.InputForm.Hid_CEOName.value;
		
	} else
	{
		this.document.all['CEO_app'].style.display="none";
		this.InputForm.CEO_Approver.value=' ';
		this.InputForm.CEO_ApproverName.value=' ';
		
	}
//RAVI RAI ADDED 10 AUG 2006
}


function init()
{
	
<?php 
//Ravi rai 09-11-06
 $VerBudg1=0;
 $VerBudg2=0;
 $VerBudg3=0;
 $AprBudg1=0;
 $AprBudg2=0;
 $AprBudg3=0;
 
//modified by karen 2007-03-05 add CoCode
$sqlv="select CoEntity, VerifiedBy, VerifiedBy2, VerifiedBy3, Approver1, Approver2, Approver3 from tblChqReq where ID=$ID";
$qryv=mysqli_query($insightDBLink,$sqlv);
$arrv=mysqli_fetch_array($qryv);

$CoCode=$arrv['CoEntity'];

if($arrv['VerifiedBy']=='xxxbrehart'  and $CoCode=='012')
	
	$VerBudg1=100000;
else if($arrv['VerifiedBy']=='xxxbrehart' and $CoCode<>'012')
	$VerBudg1=20000;
else if($arrv['VerifiedBy']<>'xxxbrehart' and $arrv['VerifiedBy']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CRV' and LoginName='$arrv[VerifiedBy]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$VerBudg1=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']


if($arrv['VerifiedBy2']=='xxxbrehart'  and $CoCode=='012')
	$VerBudg2=100000;
else if($arrv['VerifiedBy2']=='xxxbrehart' and $CoCode<>'012')
	$VerBudg2=20000;
else if($arrv['VerifiedBy2']<>'xxxbrehart' and $arrv['VerifiedBy2']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CRV' and LoginName='$arrv[VerifiedBy2]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$VerBudg2=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy2']

 
if($arrv['VerifiedBy3']=='xxxbrehart'  and $CoCode=='012')
	$VerBudg3=100000;
else if($arrv['VerifiedBy3']=='xxxbrehart' and $CoCode<>'012')
	$VerBudg3=20000;
else if($arrv['VerifiedBy3']<>'xxxbrehart' and $arrv['VerifiedBy3']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CRV' and LoginName='$arrv[VerifiedBy3]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$VerBudg3=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy3']
 
//Ravi rai Approver limit 9-11-06 //
if($arrv['Approver1']=='xxxbrehart'  and $CoCode=='012')
	$AprBudg1=100000;
else if($arrv['Approver1']=='xxxbrehart' and $CoCode<>'012')
	$AprBudg1=20000;
else if($arrv['Approver1']<>'xxxbrehart' and $arrv['Approver1']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CR' and LoginName='$arrv[Approver1]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$AprBudg1=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']
//Ravi rai Approver limit 9-11-06 //

//Ravi rai Approver 2 limit 9-11-06 //
if($arrv['Approver2']=='xxxbrehart'  and $CoCode=='012')
	$AprBudg2=100000;
else if($arrv['Approver2']=='xxxbrehart' and $CoCode<>'012')
	$AprBudg2=20000;
else if($arrv['Approver2']<>'xxxbrehart' and $arrv['Approver2']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CR' and LoginName='$arrv[Approver2]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$AprBudg2=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']
//Ravi rai Approver limit 9-11-06 //

//Ravi rai Approver 3 limit 9-11-06 //
if($arrv['Approver3']=='xxxbrehart'  and $CoCode=='012')
	$AprBudg3=100000;
else if($arrv['Approver3']=='xxxbrehart' and $CoCode<>'012')
	$AprBudg3=20000;
else if($arrv['Approver3']<>'xxxbrehart' and $arrv['Approver3']<>'')
	{
	$sqlv2="select BudgetTo from tblStaffGps where GroupID='CR' and LoginName='$arrv[Approver3]'";
$qryv2=mysqli_query($insightDBLink,$sqlv2);
$arrv2=mysqli_fetch_array($qryv2);
if($arrv2['BudgetTo'])
		$AprBudg3=$arrv2['BudgetTo'];
}//end of $arr['VerifiedBy']


//Ravi rai Approver limit 9-11-06 //
  
?>

	CalcUSD();
}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=1,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}

function chkOthers(){
	if(this.InputForm.PayMethod.value==3){
		document.all['Others'].style.display = "block";
	}else{
		this.InputForm.PayDesc.value='';
		document.all['Others'].style.display = "none";
	}
}

<?php  //modified by karen 2004-09-14 ?>
function del_attach(ID, Attachment) {
	if(window.confirm('Are you sure to delete the attachment?')) {
		FrmDelAttach.ID.value=ID;
		FrmDelAttach.Attachment.value=Attachment;
		FrmDelAttach.submit();
	}
}
<?php  //modified by karen 2004-09-14 ?>

<?php  //modified by karen 2004-11-2 ?>
function del_lnk(ID, Attach_LnkType){
	if(window.confirm('Are you sure to delete the slave attachment?')) {
		FrmDelAttach_Lnk.ID.value=ID;
		FrmDelAttach_Lnk.Attach_LnkType.value=Attach_LnkType;
		FrmDelAttach_Lnk.submit();
	}
}
<?php  //modified by karen 2004-11-2 ?>
//-->
</script>

<TITLE>Payment Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" onLoad="init();">

<script>
<!--

function initRate(){
  
  	document.InputForm.Rate.value='';
}

function showapprover()
{
 //get the no of approvers
 var no;
 for (i=0;i<3;i++)
 {
  if (document.InputForm.Approver[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver2Name.value = "";
    document.InputForm.Approver2.value = "";
    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
 } else if (no==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
 } else if (no==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
 }
}


<?php  //modified by karen 2005-01-17 ?>
function showverifier()
{
 //get the no of approvers
 var no;
 for (i=0;i<3;i++)
 {
  if (document.InputForm.NoOfVerifier[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "none";
    document.all["verifier3"].style.display = "none";

    document.InputForm.VerifierName2.value = "";
    document.InputForm.Verifier2.value = "";
    document.InputForm.VerifierName3.value = "";
    document.InputForm.Verifier3.value = "";
    
 } else if (no==2) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "block";  
    document.all["verifier3"].style.display = "none";

    document.InputForm.VerifierName3.value = "";
    document.InputForm.Verifier3.value = "";
    
 } else if (no==3) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "block";  
    document.all["verifier3"].style.display = "block";
 }
}
<?php  //modified by karen 2005-01-17 ?>


function showoffset()
{
 
 var no;
 for (i=0;i<2;i++)
 {
  if (document.FrmCRApp.OffSet[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) { // Yes
    document.all["off_amt"].style.display = "block";
 } else if (no==2) { // No
    <?php  for($i=1;$i<=$offset_number;$i++){?>   
    document.FrmCRApp.OffsetAmt<?php echo $i?>.value = "";
    document.FrmCRApp.OffsetTo<?php echo $i?>.value = "";
 
 <?php  } ?>
 document.all["off_amt"].style.display = "none";
 }
}

function showAttach(){
  var no;
  for (i=0;i<2;i++){
    if (document.FrmCRApp.Type[i].checked == true) {
      no=i+1;
    }
  }
  
  if (no==1) { //capex
   <!-- document.all["CapexNum"].style.display = "block"; //-->
   <!--  document.all["PoNum"].style.display = "none"; //-->
    document.all["RecNum"].style.display = "block";
    //document.all["CircuitNum"].style.display = "none";
    
    document.FrmCRApp.PORef.value = "";
<!--    document.FrmCRApp.Hid_PORef.value = ""; //-->
<!--    document.FrmCRApp.POCcy.value = ""; //-->
<!--    document.FrmCRApp.POAmt.value = ""; //-->
    document.FrmCRApp.Rec.value = "";
    document.FrmCRApp.HvRec.value = "1";
    document.FrmCRApp.NoRecReason.value = "";
    

    //document.FrmCRApp.Customer.value = "";
    //document.FrmCRApp.CustomerName.value = "";
    //document.FrmCRApp.Circuit.value = "";
    //document.FrmCRApp.CircuitID.value = "";
    
    document.all["CapexType"].style.display = "block";
    document.all["GeneralType"].style.display = "none";
    document.FrmCRApp.Generaltype.value='';
  }
  else if (no==2){ //general office
  <!-- document.all["CapexNum"].style.display = "none"; //-->
  <!-- document.all["PoNum"].style.display = "block";  //-->
    document.all["RecNum"].style.display = "block";
//    document.all["CircuitNum"].style.display = "none";

    document.FrmCRApp.CPRef.value = "";
<!--    document.FrmCRApp.Hid_CPRef.value = ""; //-->
<!--    document.FrmCRApp.CPCcy.value = ""; //-->
<!--    document.FrmCRApp.CPAmt.value = ""; //-->
<!--    document.FrmCRApp.PORef2.value = ""; //-->
<!--    document.FrmCRApp.Hid_PORef2.value = ""; //-->
<!--    document.FrmCRApp.POCcy2.value = ""; //-->
<!--    document.FrmCRApp.POAmt2.value = ""; //-->
    
    
    document.FrmCRApp.Rec.value = "";
    document.FrmCRApp.HvRec.value = "";
    document.FrmCRApp.NoRecReason.value = "";
    
   // document.FrmCRApp.Customer.value = "";
   // document.FrmCRApp.CustomerName.value = "";
   // document.FrmCRApp.Circuit.value = "";
   // document.FrmCRApp.CircuitID.value = "";
   
    document.all["CapexType"].style.display = "none";
    document.all["GeneralType"].style.display = "block";
    document.FrmCRApp.Capextype.value='';
  }
 
  
}

function showoffset()
{
 
 var no;
 for (i=0;i<2;i++)
 {
  if (document.InputForm.OffSet[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) { // Yes
    document.all["off_amt"].style.display = "block";
 } else if (no==2) { // No
    <?php  for($i=1;$i<=$offset_number;$i++){?>   
    document.InputForm.OffsetAmt<?php echo $i?>.value = "";
    document.InputForm.OffsetTo<?php echo $i?>.value = "";
    <?php  } ?>
 document.all["off_amt"].style.display = "none";
 }
}

function SelectPtnr(){
	openWindow('GetPtnrCost.php?',300,200);
}

function calLocal(){
    
    if(this.InputForm.Ccy.value==''){
     this.InputForm.Local_Amt.value=this.InputForm.ChqAmt.value;	 
     
    }
    else{
     if(this.InputForm.Rate.value.length==0){
     	 alert("Please input the currency rate!!");
     }	
     else{
       amt = this.InputForm.Rate.value*this.InputForm.ChqAmt.value;
       amt = parseFloat(amt);
       amt = Math.round(amt*100)/100;
       this.InputForm.Local_Amt.value=amt;
     
       
    }
  }
  
}


    
//-->
</script>

<CENTER>
<?php  //modified by karen 2004-09-14 ?>
<form name="FrmDelAttach" action="DelAttach.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attachment">
</form>
<?php  //modified by karen 2004-09-14 ?>

<?php  //modified by karen 2004-11-2 ?>
<form name="FrmDelAttach_Lnk" action="DelAttach_Lnk.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attach_LnkType">
</form>
<?php  //modified by karen 2004-11-2 ?>

<?php  //modified by karen 2004-09-14 ?>
<form Enctype="multipart/form-data" name="InputForm" action="CostR_Details.php" method="post">
<?php  //modified by karen 2004-09-14 ?>

<input type='hidden' name='Act' value='<?php  echo $Act; ?>'>
<input type='hidden' name='ID' value='<?php  echo $ID; ?>'>
<input type='hidden' name='Frm' value='<?php  echo $Frm; ?>'>
<?php  if($Act!='add' && $Act!='save'){?>
   <?php  	if($USD_Tol>100000){ ?>
  		<tr><td><font color='red'><b>IMPORTANT : Since the total amount greater than US$100,000, you should get the further approval from PCCW group finance upon the EVO approval!!<br></font>
  		</b></td></tr>
<?php   	} ?>
  
    <table width="960" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696">Payment Requisition</td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Created By :</td>
              <td width="350" height="25"> 
                <?php  
                   if($CreatorID) echo $StaffName[$CreatorID];
                   else echo $StaffName[$PHP_AUTH_USER];
                ?>
                <input type='hidden' name='CreatorID' value='<?php  
                	if($CreatorID) echo $CreatorID;
                        else echo $PHP_AUTH_USER; ?>'>
              </td>
              <td width="100" height="25">Request Date :</td>
                <?php  if(!$Act) $ReqDate=date("Y-m-d H:i:s"); ?>
              <td height="25"> 
                <?php  echo "$ReqDate"; ?>
                <input type="hidden" name="ReqDate" value="<?php  echo "$ReqDate"; ?>">
              </td>
            </tr>
            <tr> 
              <td width="100" height="25">Requester : </td>
              <td width="350" height="25"> 
                <?php  
                	if(!$Requester) $Requester=$PHP_AUTH_USER;
                	if($Act=='view')echo $StaffName[$Requester]; 
              	  	else{
              	  		
              ?>
                <input type='hidden' name='Requester' value='<?php  echo $Requester; ?>'>
                <input type='text' class='W200' name='RequesterName' size='10' maxlength='30' value= '<?php  echo $StaffName[$Requester]; ?>' disabled>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetStaffDetail.php?FormName=InputForm&FieldName=RequesterName&ID=Requester&Ccy=1',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> 
                <?php  } ?>
              </td>
              <td width="100" height="25"><?php  if($ID) echo "Reference Number : ";?></td>
              <td height="25"><?php  if($ID) echo "CR".sprintf("%06d",$ID); ?></td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : </td>
              <td height="25"> 
                <?php  
                if($Act=='view'){
                	 //get position name
                	 $SQL="SELECT TitleName FROM tblTitle WHERE ID='$PositionID'";
                	 $res=mysqli_query($insightDBLink,$SQL);
                	 $row=mysqli_fetch_object($res);
                	 $Position=$row->TitleName;
                	 echo $Position; 
                }else{
              	  	if($PositionID){ //edit mode
                		//get position name
                		$SQL="SELECT TitleName FROM tblTitle WHERE ID='$PositionID'";
                		$res=mysqli_query($insightDBLink,$SQL);
                		$row=mysqli_fetch_object($res);
                		$Position=$row->TitleName;
                   }else{
                   		$PositionID=$TitleID[$Requester];
                   		$Position=$Title[$Requester];
                   }
              ?>
                <input type="hidden" name="PositionID" value="<?php  echo $PositionID; ?>">
                <input type="text" class="W200" name="Position" size="10" maxlength="30" disabled value="<?php  echo $Position; ?>">
                <?php  } ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : </td>
              <td height="25"> 
                <?php 
                	if($Act=='view'){
                		 //get department name
                	 	$SQL="SELECT DeptName FROM tblDepartment WHERE ID='$DeptID'";
                	 	$res=mysqli_query($insightDBLink,$SQL);
                	 	$row=mysqli_fetch_object($res);
                	 	$Department=$row->DeptName;
                	 	echo $Department; 
                	}else{
              	  		if($DeptID){ //edit mode
                			//get department name
                	 		$SQL="SELECT DeptName FROM tblDepartment WHERE ID='$DeptID'";
                	 		$res=mysqli_query($insightDBLink,$SQL);
                	 		$row=mysqli_fetch_object($res);
                	 		$Department=$row->DeptName;
                   		}else{
                   			$DeptID=$DepartmentID[$Requester];
                   			$Department=$Dept[$Requester];
                   		}
                ?>
                <input type="hidden" name="DeptID" value="<?php  echo $DeptID; ?>">
                <input type="text" class="W200" name="Department" size="10" maxlength="30" disabled value="<?php  echo $Department; ?>">
                <?php  } ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            
            <?php  //modified by karen 2004-10-05 ?>   
            <tr> 
              <td width="100" height="25">Company : 
              </td>
              <td width="350" height="25"> 
              <?php 
              if($Act=='view'){
              		echo $CoEntityName;
              }else{
              ?>
              <select name="CoEntity" class="W300B">
                    <option value=''>--Please Select--</option>
                    <?php 
                    
                    //modified by karen 2006-03-14 - get active record only
                    $SQL="SELECT * FROM tblCo_Entities WHERE Active='1'
                      ORDER by CoName ASC";
                    $result=mysqli_query($insightDBLink,$SQL);
                    while($row=mysqli_fetch_object($result)){
                      if($row->CoCode==$CoEntity) $select="selected";
                      else $select="";
                      
                      echo "<option value='$row->CoCode' $select>$row->CoName</option>";
                    }
                  ?>
                  </select>
              <?php  } ?>  	
                  
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
        <?php  //modified by karen 2004-10-05 ?>  
          </table>
          <hr size="1" noshade>
        </td>
      </tr>
      
        <?php //modified by karen 2004-10-05 ?>
      <tr class="TContent">
      <td>
      	<table width="100%" border="0" cellspacing="0" cellpadding="2">
      	<tr>
      		<td width="300"><b>Please input reason if you wish to move to urgent case :</b></td>
      		<td>
      		<?php 
              	if($Act=='view'){
              		echo str_replace("\r\n", "<br>",$UrgentReason);
              	}else{
              	?>
      		<textarea rows="4" cols="30" class="W400B" name="UrgentReason"><?php echo $UrgentReason?></textarea>
      		<?php  } ?>
      		</td>
      	</tr>
      	</table>
      </td>
      </tr>
      <?php //modified by karen 2004-10-05 ?>
      
      <tr class="TContent"> 
	      
        <td valign="top" nowrap> 
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr> 
              <td width="110"><span class="Title">Type</span></td>
              <td>Cost Payment Requisition - Recurrent Payment for circuit(s) 
              </td>
            </tr>
          </table>
          
         
        </td>
      </tr>
	  <tr class="TContent"> 
        <td valign="top">
          <p>&nbsp;</p>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100"><span class="Title">Attachment</span></td>
              <td height="30" bordercolor="999999"> 
                <input type="hidden" name="PartnerID" value="<?php  echo $PartnerID; ?>">
                <?php  if(!$Act){ ?>
                	<input type="button" name="SelectPtnr" class="buttonflex" value="Select Partner"
                	onClick="openWindow('GetPtnrCost.php?',790,240)">
                <?php  }else{ ?>
                	&nbsp;
                <?php  } ?>
              </td>
            </tr>
          </table>
          
          <?php // -----------------------------------------------------?>
		<?php // generate list of payment details.?>
		<?php // -----------------------------------------------------?>
		<?php 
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
      	?>
      		<input type="hidden" name="ID_str" value="<?php  echo $ID_str; ?>">
          	<input type="hidden" name="Pay_str" value="<?php  echo $Pay_str; ?>">
          	<input type="hidden" name="OS_str" value="<?php  echo $OS_str; ?>">
      	<?php 	
			if($ID_str){ //new mode
				$tmp_ID=explode("/",(string) $ID_str);
				$tol=sizeof($tmp_ID);
				$tmp_OS=explode("/",(string) $OS_str);
				$tmp_Pay=explode("/",(string) $Pay_str);
			}
			
			
			if($tol){
		?>
		<input type="hidden" name="tol" value="<?php  echo $tol; ?>">
		<table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            <tr bordercolor="999999" bgcolor="999999"> 
              <td width="150"><b><u><font size="2" color="#FFFFFF">Customer</font></u></b></td>
              <td width="100"><b><u><font size="2" color="#FFFFFF">Circuit ID</font></u></b></td>
              <td width="100"><b><u><font size="2" color="#FFFFFF">Description</font></u></b></td>
              <td width="100"><b><u><font size="2" color="#FFFFFF">Cover Period</font></u></b></td>
              <td width="90"><b><u><font size="2" color="#FFFFFF">Outstanding</font></u></b></td>
              <td width="90"><b><u><font size="2" color="#FFFFFF">Payment</font></u></b></td>
            </tr>
            <?php 
               if(!$Act || $ID_str) $ChqAmt=0;
            	for($i=0;$i<$tol;$i++){
				//echo "<br>ID=".$tmp_ID[$i];
				//echo "OS=".$tmp_OS[$i];
				//echo "Pay=".$tmp_Pay[$i];
					
				if(!$Act || $ID_str){
					//==================================================================
					//Get all payment details again
          			$SQL="SELECT
          					tblPtnrPayment_Log.ChargeID,
          					tblPtnrPayment_Log.CircuitID,
          					tblPtnrPayment_Log.Ccy,
          					tblPtnrPayment_Log.CoverFrm,
          					tblPtnrPayment_Log.CoverTo,
          					tblSale.CustomerID,
      						tblSale.SaleStatusID,
      						CONCAT(tblSale.CustomerID,'-',tblSale.CircuitID,'-',tblSale.CircuitPrefix) AS Format_CircuitID
      					FROM tblPtnrPayment_Log
      					left join tblSale on tblSale.CircuitID=tblPtnrPayment_Log.CircuitID
      					WHERE tblPtnrPayment_Log.ID='$tmp_ID[$i]'
      				";
      				$pay_res=mysqli_query($insightDBLink,$SQL);
					$pay_row=mysqli_fetch_object($pay_res);
					$ChqAmt += $tmp_Pay[$i];
					$tmpPtnrPayLogID=$tmp_ID[$i];
					$tmpCustID=$pay_row->CustomerID;
					$tmpCirID=$pay_row->CircuitID;
					$tmpFormatCirID=$pay_row->Format_CircuitID;
					$tmpChargeID=$pay_row->ChargeID;
					$tmpCoverFrm=$pay_row->CoverFrm;
					$tmpCoverTo=$pay_row->CoverTo;
					$tmpCcy=$pay_row->Ccy;
					$tmpOutStand=$tmp_OS[$i];
					$tmpPayment=$tmp_Pay[$i];
				}//end new
				else if($Act && $Act!='save' && $Act!='add'){
					$tmpPtnrPayLogID=$View_PtnrPayLogID[$i];
					$tmpCustID=$View_CustID[$i];
  					$tmpCirID=$View_CirID[$i];
  					$tmpFormatCirID=$View_FormatCirID[$i];
  					$tmpChargeID=$View_ChargeID[$i];
  					$tmpCoverFrm=$View_PayFrm[$i];
  					$tmpCoverTo=$View_PayTo[$i];
  					$tmpJustification=$View_Justification[$i];
					$tmpCcy=$View_Ccy[$i];
					$tmpOutStand=$View_OutStand[$i];
  					$tmpPayment=$View_Amount[$i];
  					
				}//end edit / view
		  ?>
            <tr valign="top"> 
              <td>
              		<input type="hidden" name="PtnrPayLogID_<?php  echo $i+1; ?>" value="<?php  echo $tmpPtnrPayLogID; ?>">
              		<font size="1"><?php  echo $CustName[$tmpCustID]; ?></font>
              		<input type="hidden" name="CustomerID_<?php  echo $i+1; ?>" value="<?php  echo $tmpCustID; ?>">
              </td>
              <td>
              		<font size="1"><?php  echo $tmpFormatCirID; ?></font>
              		<input type="hidden" name="CircuitID_<?php  echo $i+1; ?>" value="<?php  echo $tmpCirID; ?>">
              </td>
              <td>
              		<font size="1"><?php  echo $PayDescACName[$tmpChargeID]; ?></font>
              		<input type="hidden" name="PayACCode_<?php  echo $i+1; ?>" value="<?php  echo $PayDescACCode[$tmpChargeID]; ?>">
              </td>
              <td>
              		<font size="1"><?php  echo $tmpCoverFrm." to ".$tmpCoverTo; ?></font>
              		<input type="hidden" name="CoverFrm_<?php  echo $i+1; ?>" value="<?php  echo $tmpCoverFrm; ?>">
              		<input type="hidden" name="CoverTo_<?php  echo $i+1; ?>" value="<?php  echo $tmpCoverTo; ?>">
              </td>
              <td>
              		<font size="1"><?php  echo $tmpCcy." ".$tmpOutStand; ?></font>
              		<input type="hidden" name="OutStand_<?php  echo $i+1; ?>" value="<?php  echo $tmpOutStand; ?>">
              </td>
              <td> 
                <font size="1"><?php  echo $tmpCcy; ?>
                <?php  if($Act=='view'){ 
                		echo $tmpPayment;
                		if($tmpJustification){
                			$j=str_replace("\r\n", "<br>", $tmpJustification);
                			 echo "<br><font color='red'><u><b>Justification</b></u>";
                			 echo "<br>".$j."</font>";
                		}//end if
                   }else{
                ?>
                	<input type="text" name="Payment_<?php  echo $i+1; ?>" class="W50" value="<?php  echo $tmpPayment; ?>" onBlur="CalTol(Payment_<?php  echo $i+1; ?>);ShowJustify(Payment_<?php  echo $i+1; ?>, OutStand_<?php  echo $i+1;?>, Justification_<?php  echo $i+1; ?>, '<?php  echo $i+1;?>');">
                	<br>
                	<?php  if($tmpPayment>$tmpOutStand){ ?>
                		<DIV ID='Justify_<?php  echo $i+1; ?>' style="display:block;">
                	<?php  }else{ ?>
                		<DIV ID='Justify_<?php  echo $i+1; ?>' style="display:none;">
                	<?php  } ?>
                	<table>
                	<tr><td><b><font color="red">Justification</font></b></td></tr>
                	<tr><td><textarea name="Justification_<?php  echo $i+1; ?>"><?php  echo $tmpJustification; ?></textarea></td></tr>
                	</table>
                	</div>
 			 <?php  }//end if-else ?>
 			 </font>              
              </td>
            </tr>
<?php  }//end for ?>
          </table>
<?php  }//end if ?>
          <p><span class="Title">Currencies Setup</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="#999999">
            <tr> 
              <td class="Title" width="300" bgcolor="999999"><font color="#FFFFFF">Country 
                </font></td>
              <td class="Title" bgcolor="#999999" width="200"><font color="#FFFFFF">Ccy</font></td>
              <td class="Title" bgcolor="#999999"><font color="#FFFFFF">FX Rates</font></td>
            </tr>
            <tr> 
              <td width="300">Local</td>
              <td width="200">
              	 <?php  if($Act=='view'){ 
              	 		echo $LocalCcy[$Requester];?>
						<input type='hidden' name='L_Ccy' value=<?php  echo $LocalCcy[$Requester]; ?>><?php 
              	    }else{ ?>
              	    		<input type='hidden' name='L_Ccy' value=<?php  echo $LocalCcy[$Requester]; ?>>
                		<input type='text' name='Local_Ccy' class='W50' disabled value=<?php  echo $LocalCcy[$Requester]; ?>>
              	 <?php  }//end if-else ?>
              </td>
              <td>1.000</td>
            </tr>
            <tr>
              <td width="300">Please choose if pay in foreign currency &gt;&gt; 
              <input type='hidden' name='Disable_Ccy' value='<?php echo $Disable_Ccy?>'>
              </td>
              <td width="200"> 
                <?php  	if($Act=='view'){
                		if($Ccy) echo $Ccy; else echo "&nbsp";?>
						<input type='hidden' name='Ccy' value=<?php  echo $Ccy; ?>><?php 
               	}else{
                		$SQL="SELECT Distinct(Currency)
    		  				FROM tblCountry WHERE Currency != '' 
    		  				ORDER BY Currency ASC";
  			 		$result=mysqli_query($insightDBLink,$SQL);
  			 		$i=0;
  			?>
  			 	<select name='Ccy' onChange='initRate()' class='W100B' <?php  if($ChqAmt) echo "disabled"; ?>>
  			 	<option value=''>--Pls Select--</option>
  			<?php 
  				while($ccy_row=mysqli_fetch_object($result)){
  		  			if($ccy_row->Currency==$Ccy) $select="selected";
  		  			else $select="";
  		  	?>
		  			<option value="<?php  echo $ccy_row->Currency;?>" <?php  echo $select; ?>><?php  echo $ccy_row->Currency; ?></option>
				<?php  }//end while ?> 
               	</select>
<?php  }//end if-else ?>
              </td>
              <td>
              	<?php  if($Act=='view'){ 
              			if($Rate>0)echo $Rate; else echo "&nbsp";
              	   }else{ ?>
              			<input type='text' name='Rate' class='W50' onBlur=calLocal() value='<?php  if($Rate>0)echo $Rate; ?>' 	<?php // if(!$Ccy) echo "disabled"; ?>>
<?php  } ?>
              </td>
            </tr>
          </table>
          <p>&nbsp;</p>
          
          
          <?php // -----------------------------------------------------?>
		<?php // this is a javascript for checking/clearing all boxes.?>
		<?php // -----------------------------------------------------?>
		<script>			
			
          function CalTol(payment){
          	if (payment.value=='' || isNaN(payment.value)){
   				alert("Your input for payment amount is invalid! Please enter again.");
   				payment.value = "0";
   				payment.focus();
 			}
          	amt=0;
          	<?php  for($i=1;$i<=$tol;$i++){ ?>
          		amt+=parseFloat(this.InputForm.Payment_<?php  echo $i; ?>.value);
			<?php  } ?>
			amt = Math.round(amt*100)/100;
			document.InputForm.ChqAmt.value = amt;
			document.InputForm.Local_Amt.value = "";
			
		} 
		
		function save(){
			
			<?php  //modified by karen 2004-09-06 ?>
  			var extra_appr;
  			var usd_rate;
  
  			chqamt=this.InputForm.ChqAmt.value;
  			localccy=this.InputForm.L_Ccy.value;
  			ccy=this.InputForm.Ccy.value;
 
  			
  
  			if(ccy=='' && localccy!='') tmp_ccy=localccy;
  			else if(ccy!='') tmp_ccy=ccy;
  
  			for(i=0;i<CcyFrm.length;i++){
  				if(CcyFrm[i]==tmp_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  			}
   
  			
  			usd_amt=chqamt*usd_rate;
  	
  			
  			if(usd_amt>100000) extra_appr=1;
  			
  			<?php  //modified by karen 2005-01-17?>
  			vr1name=this.InputForm.VerifierName.value;
  			vr2name=this.InputForm.VerifierName2.value;
  			vr3name=this.InputForm.VerifierName3.value;
  
 			<?php  //modified by karen 2004-09-06 ?> 
			appr1name=this.InputForm.Approver1Name.value;
  			appr2name=this.InputForm.Approver2Name.value;
  			appr3name=this.InputForm.Approver3Name.value;
  			
  			 <?php  
  			//====================================
  			//modified by karen 2004-12-17 
  			?>
  			var danl_found;
  			var spec_appr_found;
  			var appr_str;
  			danl_found=0;
  			spec_appr_found=0;
  			appr_str="";
  			verifier_id=this.InputForm.Verifier.value;
  	
  			<?php  //modified by karen 2005-01-17?>
  			verifier2_id=this.InputForm.Verifier2.value;
  			verifier3_id=this.InputForm.Verifier3.value;
  
  			approver1_id=this.InputForm.Approver1.value;
  			approver2_id=this.InputForm.Approver2.value;
  			approver3_id=this.InputForm.Approver3.value;
  			if(this.InputForm.CEO_Approver.value==this.InputForm.Hid_CEOLogin.value){
  				danl_found=1;
  				for(k=0;k<Special_Appr.length;k++){
  					if(Special_Appr[k]==verifier_id) spec_appr_found=1;
  					else if(Special_Appr[k]==verifier2_id) spec_appr_found=1;
  					else if(Special_Appr[k]==verifier3_id) spec_appr_found=1;
  					else if (Special_Appr[k]==approver1_id) spec_appr_found=1;
  					else if (Special_Appr[k]==approver2_id) spec_appr_found=1;
  					else if (Special_Appr[k]==approver3_id) spec_appr_found=1;
  					if(k) appr_str += " / ";
  					appr_str += Special_ApprName[k];
  				}
 
  			}
  
  			<?php  
  			//modified by karen 2004-12-17 
  			//====================================
  			?>
  			
  			<?php 
  			//====================================
  			//modified by karen 2005-01-07
  			?>
  
  			var auth_20000_appr;
  			var auth_50000_appr;
  			var auth_20000_appr_found;
  			var auth_50000_appr_found;
  			auth_20000_appr_found=0;
  			auth_50000_appr_found=0;
  			appr_20000_str="";
  			appr_50000_str="";
  			if(usd_amt>50000) auth_50000_appr=1;
  			else if(usd_amt>20000) auth_20000_appr=1;
  
  
  			if(auth_50000_appr=='1'){
  				for(k=0;k<1;k++){
  					if (Auth_Appr_ID[k]==approver1_id) auth_50000_appr_found=1;
  					else if (Auth_Appr_ID[k]==approver2_id) auth_50000_appr_found=1;
  					else if (Auth_Appr_ID[k]==approver3_id) auth_50000_appr_found=1;
  					if(k) appr_50000_str += " / ";
  					appr_50000_str += Auth_Appr_Name[k];
  				}
  			}
  			else if(auth_20000_appr=='1'){
  				for(k=0;k<Auth_Appr_ID.length;k++){
  					if (Auth_Appr_ID[k]==approver1_id) auth_20000_appr_found=1;
  					else if (Auth_Appr_ID[k]==approver2_id) auth_20000_appr_found=1;
  					else if (Auth_Appr_ID[k]==approver3_id) auth_20000_appr_found=1;
  					if(k) appr_20000_str += " / ";
  					appr_20000_str += Auth_Appr_Name[k];
  				}
  			}
  
  			<?php 
  			//====================================
  			?>
  
  			var offset_tol;
  			offset_tol=0;
  			<?php  for($j=1;$j<=$offset_number;$j++){?> 
  				amt=parseFloat(this.InputForm.OffsetAmt<?php echo $j?>.value);
  				offset_tol=offset_tol+amt;
  			<?php  } ?>
  			var no;
	  
			for (i=0;i<3;i++){
    				if (document.InputForm.Approver[i].checked == true) {
      					no=i+1;
    				}
  			}
  			
  			 <?php  //modified by karen 2005-01-17 ?>
 			 var vr_no;
 			 for (i=0;i<3;i++){
 			   if (document.InputForm.NoOfVerifier[i].checked == true) {
 			     vr_no=i+1;
 			   }
 			 }
  
 




  
  			if(InputForm.DueDate.value.length==0){
      				alert("Payment due date missing.");
  			}
  			<?php  //modified by karen 2004-10-05 ?>
  			else if(this.InputForm.CoEntity.value==''){ 
  				alert("Company name missing!");
  			}
 			<?php  //modified by karen 2004-10-14?>
 			 else if(this.InputForm.InvoiceAmt.value.length==0){
 			   alert("Invoice Amount missing!");
 			 }
 			 <?php  //modified by karen 2004-10-14?>
 			<?php  //modified by karen 2004-10-05 ?>
  			else if(this.InputForm.Local_Amt.value.length==0){
    				alert("Local Amount missing!");
  			}
  			else if(this.InputForm.Ccy.value==this.InputForm.Local_Ccy.value){
	    			alert("Foreign currency can not be the same as local currency!");
  			}	
  			else if(this.InputForm.InvoiceNo.value==""){
  				alert("Please input invoice number!");
  			}
 			<?php  for($j=1;$j<=$offset_number;$j++){?> 
 			else if(this.InputForm.OffSet[0].checked == true && this.InputForm.OffsetAmt<?php echo $j?>.value==''){
 			 	alert("Please input offset amount!");
 			}
 			else if(this.InputForm.OffSet[0].checked == true && this.InputForm.OffsetTo<?php echo $j?>.value==''){
 			 	alert("Please input offset to!");
 			}
 			<?php  } ?> 
 			else if(offset_tol>parseFloat(this.InputForm.ChqAmt.value)){
 				alert("Total offset amount cannot greater than the cheque amount!");
 			}
  			else if(this.InputForm.PayMethod.value==3 && this.InputForm.PayDesc.value.length==0){
  				alert("Please input others payment method!");
  			}
  			
  			 <?php  //modified by karen 2004-11-02 ?>
  			<?php  if(!$Act || (!$Attachment && !$Attachment_lnk)){ ?>
  			else if(this.InputForm.userfile.value.length=="" && this.InputForm.Attachment_lnk.value.length==""){
  				alert("Please upload the supporting doc. or select existing attachment from database!");
  			}
  			<?php  } ?>
  			<?php  //modified by karen 2004-09-14 ?>
  			
  			<?php  //modified by karen 2004-09-20 ?>
  			else if (this.InputForm.VerifierName.value.length == 0) {
  				  alert("Please select an verifier!");
  			}
  			else if (this.InputForm.Fin_VerifierName.value.length == 0) {
  				  alert("Please select an fin. verifier!");
  			}
  			else if (this.InputForm.Fin_ApproverName.value.length == 0) {
  				  alert("Please select an fin. approver!");
  			}
  			else if (this.InputForm.ProcessorName.value.length == 0) {
  				  alert("Please select processor!");
  			}
  			else if (this.InputForm.ProcessorName_2.value.length == 0) {
  				  alert("Please select payment processor!");
  			}
  			<?php  //modified by karen 2004-09-20 ?>
  
  
  			<?php  for($i=1;$i<=$tol;$i++){ ?>
  				else if(document.all['Justify_<?php  echo $i; ?>'].style.display=="block" &&
					this.InputForm.Justification_<?php  echo $i; ?>.value==""){
						alert("Justificatin of item <?php  echo $i; ?> missing");
				}
  			<?php  } ?>
  			
  			<?php  //modified by karen 2004-12-17 ?>
			//  else if(danl_found=='1' && spec_appr_found=='0'){
			  //	alert("Since request need CEO Approval, you must have either "+appr_str+" as functional verifier or functional approver");
			  //}
			  <?php  //modified by karen 2004-12-17 ?>
			
			else if (this.InputForm.Approver1Name.value.length == 0) {
  	  			alert("Please select an approver for Approver 1!");
  			}
  			
  			<?php  //modified by karen 2005-01-07 ?>
			//else if(auth_20000_appr=='1' && auth_20000_appr_found=='0'){
  			//	alert("Since the total amount is greater than US$20,000, you must have either "+appr_20000_str+" as functional approver");
  			//}
  		//	else if(auth_50000_appr=='1' && auth_50000_appr_found=='0'){
  		//		alert("Since the total amount is greater than US$50,000, you must have either "+appr_50000_str+" as functional approver");
  		//	}
  			<?php  //modified by karen 2005-01-07 ?>
  			
  			<?php  //modified by karen 2005-01-17 ?> 
  			else if (this.InputForm.VerifierName.value.length == 0) {
  			  alert("Please select an verifier for Verifier 1!");
  			}
  			else if(vr_no!='1' && (vr1name==vr2name || vr1name==vr3name || vr2name==vr3name)){
  			    alert("Verifier duplicate!");
  			}
  			<?php  //modified by karen 2005-01-17 ?> 
  			
  			else if(no!='1'){
    				if(appr1name==appr2name || appr1name==appr3name || appr2name==appr3name){
      				alert("Approver duplicate!");
    				}	
    				else{
      				<?php  if ($Act=='edit'){ ?>
        					this.InputForm.Act.value='save';
    	 				<?php  } else {?>
	     				this.InputForm.Act.value='add';
    					<?php  } ?>
    	 				this.InputForm.ChqAmt.disabled=false;
    	 				this.InputForm.Ccy.disabled=false;
      					this.InputForm.Rate.disabled=false;
      				
      					if(offset_tol){
      						<?php  //modified by karen 2004-10-14 ?>
      						if(this.InputForm.PmtAfterOffset.value==''){
      							alert("Payment after offset missing!");
      						}	
      						<?php  //modified by karen 2004-10-14 ?>
      						else if(window.confirm('Have you double check the offset amount?')){
							chkApprlimit();
  							this.InputForm.submit();
    					  	}
   					}else{
      						<?php  //modified by karen 2004-09-06 ?> 
        					if(extra_appr){
							if(window.confirm('IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon EVO approval!!')){
  								chkApprlimit();
								this.InputForm.submit();
      							}
						}else{
						<?php  //modified by karen 2004-09-06 ?> 
      							chkApprlimit();
								this.InputForm.submit();
      						}
      						<?php  //modified by karen 2004-09-06 ?> 
      					}
    				}  
  			}
  			else {
  	 			<?php  if ($Act=='edit'){ ?>
        				this.InputForm.Act.value='save';
    	 			<?php  } else {?>
        				this.InputForm.Act.value='add';
    	 			<?php  } ?>
    	 			this.InputForm.ChqAmt.disabled=false;
    	 			this.InputForm.Ccy.disabled=false;
      				this.InputForm.Rate.disabled=false;
    	 			if(offset_tol){
      					<?php  //modified by karen 2004-10-14 ?>
      					if(this.InputForm.PmtAfterOffset.value==''){
      						alert("Payment after offset missing!");
      					}	
      					<?php  //modified by karen 2004-10-14 ?>
      					else if(window.confirm('Have you double check the offset amount?')){
  						chkApprlimit();
						this.InputForm.submit();
      					}
      				}else{
    	 				<?php  //modified by karen 2004-09-06 ?> 
        				if(extra_appr){
						if(window.confirm('IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon EVO approval!!')){
  							chkApprlimit();
							this.InputForm.submit();
      						}
					}else{
					<?php  //modified by karen 2004-09-06 ?> 
      						chkApprlimit();
							this.InputForm.submit();
      					}
      					<?php  //modified by karen 2004-09-06 ?> 
    	 			}
  			}
		}
function chkApprlimit()
	{
			//ravi rai added 07-11-2006 Dan Lovatt Logic

var danl_found;
danl_found=0;
var MaxLimit;
//ravi Added for counting Approver
 var no;
 for (i=0;i<3;i++)
 {
  if (document.InputForm.Approver[i].checked == true) {
     no=i+1;
  }
 }
	
//ravi Added for counting Approver
verifier_id=this.InputForm.Verifier.value;
verifier2_id=this.InputForm.Verifier2.value;
verifier3_id=this.InputForm.Verifier3.value;
approver1_id=this.InputForm.Approver1.value;
approver2_id=this.InputForm.Approver2.value;
approver3_id=this.InputForm.Approver3.value;

if(verifier_id=='marc' || verifier2_id=='marc' || verifier3_id=='marc' || approver1_id=='marc') danl_found=1;
 
CRAmount=usd_amt;
//Budget1=parseFloat(document.InputForm.VerBudg1.value);
//Budget2=parseFloat(document.InputForm.VerBudg2.value);
//Budget3=parseFloat(document.InputForm.VerBudg3.value);
Budget1=parseFloat(document.InputForm.BudgetTo1.value);
Budget2=parseFloat(document.InputForm.BudgetTo2.value);
Budget3=parseFloat(document.InputForm.BudgetTo3.value);
Maxlimit=0;

 for (i=1;i<4;i++){
    	myvar="Budget"+i;
        
		if (eval(myvar) < Maxlimit)
    	{
			Maxlimit=Maxlimit;
    	}else
		{
		Maxlimit=eval(myvar);
		}
    }  
	
if ((CRAmount > Maxlimit ) && (danl_found==0)){
	this.document.all['CEO_app'].style.display="block";
		this.InputForm.CEO_Approver.value=this.InputForm.Hid_CEOLogin.value;;
		this.InputForm.CEO_ApproverName.value=this.InputForm.Hid_CEOName.value;;
		alert ("Approver limit lower than Claim amount. Need CEO approval");
	} 


if ((CRAmount < Maxlimit ) && (danl_found==0)){
	this.document.all['CEO_app'].style.display="none";
		this.InputForm.CEO_Approver.value=' ';
		this.InputForm.CEO_ApproverName.value=' ';
	} 
if (approver2_id=='marc'){
		if (no==3)
		{
			this.InputForm.Approver2.value=this.InputForm.Approver3.value;
			this.InputForm.Approver2Name.value=this.InputForm.Approver3Name.value;
			//this.FrmECApp.Approver[2].checked = true;
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";

			document.InputForm.Approver3Name.value = "";
			document.InputForm.Approver3.value = "";
			
			this.document.all['CEO_app'].style.display="block";
			this.InputForm.CEO_Approver.value=this.InputForm.Hid_CEOLogin.value;;
			this.InputForm.CEO_ApproverName.value=this.InputForm.Hid_CEOName.value;;
		}
		if (no==2)
		{
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "none";  
			document.all["approver3"].style.display = "none";

			document.InputForm.Approver2Name.value = "";
			document.InputForm.Approver2.value = "";

			this.document.all['CEO_app'].style.display="block";
			this.InputForm.CEO_Approver.value=this.InputForm.Hid_CEOLogin.value;;
			this.InputForm.CEO_ApproverName.value=this.InputForm.Hid_CEOName.value;;
		}
		
	} 
	if (approver3_id=='marc'){
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";
			this.InputForm.Approver3.value=''
			this.InputForm.Approver3Name.value=''
			this.document.all['CEO_app'].style.display="block";
		this.InputForm.CEO_Approver.value=this.InputForm.Hid_CEOLogin.value;;
		this.InputForm.CEO_ApproverName.value=this.InputForm.Hid_CEOName.value;;
		
	}
	if (danl_found==1)
	
	{
		this.document.all['CEO_app'].style.display="none";
		this.InputForm.CEO_Approver.value=' ';
		this.InputForm.CEO_ApproverName.value=' ';
		
		
	}
	//ravi rai added 07-11-2006 Dan Lovatt Logic

		
		}
		function ShowJustify(payment, outstand, justification, num){
			Justify = 'Justify_'+num;
			payment = parseFloat(payment.value);
			outstand = parseFloat(outstand.value);
			if(payment>outstand){
				document.all[Justify].style.display = "block";
			}else{
				justification.value="";
				document.all[Justify].style.display = "none";
			}
			
		}
          </script>		  
		<?php // --------------------------------------------?>						
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="200"><span class="Title">Payment</span></td>
              
                <?php  if($Act=='view'){
                		if($PayType=='F') $str="Full";
                		else $str="Partial";
                ?>
                	<td height="30" width="150" bordercolor="999999"><?php  echo $str; ?></td>
              		<td height="30" bordercolor="999999">&nbsp</td>
                <?php 
                   }else{
                   		if($PayType){
                 			if($PayType=='F') $f_chk="checked";
                 			else $f_chk="";
                 			if($PayType=='P') $p_chk="checked";
                 			else $p_chk="";
                 		}else{
                 			$f_chk="checked";
                 			$p_chk="";
                 		}//end if-else
                ?>
                	<td height="30" width="150" bordercolor="999999">   
                		<input type="radio" name="PayType" value="F" <?php  echo $f_chk; ?> >
                	Full</td>
              		<td height="30" bordercolor="999999"> 
                		<input type="radio" name="PayType" value="P" <?php  echo $p_chk; ?>>
                	Partial</td>
<?php 
                   }//end if-else
               ?>
            </tr>
          </table>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
             <?php  //modified by karen 2004-10-14 ?>
            <tr> 
              <td width="200">Invoice Amount *:</td>
              <td colspan= "3"> 
              <?php  
              //modified by karen 2004-10-14
              if($Act=='view'){
              		if($Ccy) echo $Ccy;
                	else echo $LocalCcy[$Requester];
                	echo " ".$InvoiceAmt;?>
					<input type='hidden' name='USD_Amt' class='W100' disabled><!--Added by Ravi 7 Aug 2006-->
                	<?php 	
              }else{
              ?>
              		  <input type='text' name='InvoiceAmt' class='W100' onBlur="if(chkAmt(InputForm.InvoiceAmt)) CopyPayAmt();;" value="<?php echo $InvoiceAmt?>">
					<input type='hidden' name='USD_Amt' class='W100' disabled><!--Added by Ravi 7 Aug 2006-->
              <?php  } ?>
              </td>
              
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Payment 
                Amount</font></td>
              <td bgcolor="999999" width="250"> 
                <?php  if($Act=='view'){
                		echo "<font color='#ffffff'><b>";
                		if($Ccy) echo $Ccy;
                		else echo $LocalCcy[$Requester];
                		//echo " ".$ChqAmt;?>
						<input type='text' name='ChqAmt' class='W100' value="<?php  echo $ChqAmt; ?>" disabled ><?php 
                		echo "</b></font>";
                   }else{
                ?>
                	<input type='text' name='ChqAmt' class='W100' value="<?php  echo $ChqAmt; ?>" onChange="chkAmtChng()" disabled >
                <?php  }//end if-else ?>
              </td>
              <td class="Title" bgcolor="#999999" width="150"> 
                <?php  if($Act=='view'){
                		echo "<font color='#ffffff'><b>Local Amount</b></font>";
                   }else{
                ?>
                	<input type="button" name="Button" class="W150" value="Calculate Local Amount"
                	onClick=calLocal()>
                <?php  }//end if-else ?>
              </td>
              <td width="100" bgcolor="999999"> 
                <?php  if($Act=='view'){
                		echo "<font color='#ffffff'><b>";
                		echo $LocalCcy[$Requester];
                		echo " ".$Local_Amt;
                		echo"</b></font>";
                   }else{
                ?>
                	<input type='text' name='Local_Amt' class='W100' disabled value="<?php  echo $Local_Amt; ?>">
                <?php  }//end if-else ?> 	
              </td>
            </tr>
            <tr> 
              <td width="200">Remark :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>> 
                <?php  if($Act=='view'){
                		echo str_replace("\n","<br>",$Description);
                   }else{
                ?>
                	<textarea name="Description" rows="4" cols="30" class="W250"><?php  echo $Description; ?></textarea>
                <?php  }//end if-else ?> 	
              </td>
            </tr>
            <tr> 
              <td width="200">Vendor / Partner * :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>> 
                <?php  if($Act=='view'){
                		
						 if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo $Vendor; ?><?php  if ( $vip_count > 0) { ?></span><?php   }  

						//echo $Vendor;
                
				
				   }else{
                ?>
        
     	
					<input type='text' name='Vendor' <?php  if ( $vip_count > 0) { echo "class=style1";   }   ?> value='<?php  echo $Vendor; ?>'>
               
			   
			    <?php  }//end if-else ?> 	
              </td>
            </tr>
            <tr> 
              <td width="200">Payee :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>> 
                <?php  if($Act=='view'){
                		if($Payee) echo $Payee;
                		else echo "&nbsp";
                   }else{
                ?>
                		<input type='text' name='Payee' class='W250' value='<?php  echo $Payee; ?>'>
                		( If difference to Vendor name ) 
                <?php  }//end if-else ?>
               </td>
            </tr>
            <tr> 
              <td width="200">Invoice number * :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>>
              	 <?php  if($Act=='view'){
                		echo $InvoiceNo;
                		if($InvoiceNo_Log) echo " (".$InvoiceNo_Log.")";
                   }else{
                ?>
                	<input type="text" name="InvoiceNo" value="<?php  echo $InvoiceNo; ?>" >
                <?php  }//end if-else ?>
              </td>
            </tr>
            <tr>
              <td width="200">Offset with Invoice * :</td>
              <td colspan="3">
                <?php 
               
                if($Act=='view'){
                	if($OffSet=='Y') {
                		echo "Yes";
                		
                		for($j=1;$j<=$offset_number;$j++){
                			$tmp_OffsetAmt=$View_OffSetAmt[$j-1];
                			$tmp_OffsetTo=$View_DebtorName[$j-1];
                			if($tmp_OffsetAmt){
                		 		echo "<br>Offset amount : ";
                				echo $Ccy; 
                   				echo number_format($tmp_OffsetAmt,2);
                				echo " / Offet To : ".$tmp_OffsetTo;
                		 	}//end if
                		}//end for
                		 //modified by karen 2004-10-14
                		echo "<BR>Payment after offset: ";
                		if($Ccy) echo $Ccy;
                		else echo $LocalCcy[$Requester];
                		echo " ".number_format($PmtAfterOffset,2);
              			//modified by karen 2004-10-14
                	}else echo "No";
                }else{ ?>
                	<input type="radio" name="OffSet" value="Y" onClick="showoffset()" <?php  if($OffSet=='Y') echo "checked"; ?>>
                	Yes 
               		<input type="radio" name="OffSet" value="N" onClick="showoffset()" <?php  if($OffSet=='N') echo "checked"; ?>>
                	No
                	 <?php  if($OffSet=='Y'){ ?> 
               			<DIV ID="off_amt" STYLE="DISPLAY:BLOCK;">
	      		<?php  }else{ ?>
               			<DIV ID="off_amt" STYLE="DISPLAY:NONE;">
	       		<?php  } ?>
              			<table border="0" cellspacing="0" cellpadding="0">
              			<tr>
              				<td height="19">Number of customers/partners:</td>
                			<td height="19">
                				<input type='text' name='offset_number' class='W50' value='<?php echo $offset_number?>'>
                				<input type="button" name="Button" class="W100" value="Generate"
                				onClick="Offset_Generate();">
              				</td>
                		</tr>
              			<?php 	for ($j=1;$j<=$offset_number;$j++) { 
              					
              					
              					if(!$Act){
              						$OffsetAmt = "OffsetAmt".$j;
${$OffsetAmt} = $_POST[$OffsetAmt] ?? "";
              	  					$tmp_OffsetAmt = ${$OffsetAmt};
              	  			
              	  					$OffsetTo = "OffsetTo".$j;
${$OffsetTo} = $_POST[$OffsetTo] ?? "";
              	  					$tmp_OffsetTo = ${$OffsetTo};
              					}
              					else if($Act && $Act!='save' && $Act!='add'){
              						$tmp_OffsetAmt=$View_OffSetAmt[$j-1];
              						
                					$tmp_OffsetTo=$View_DebtorID[$j-1];
                			
              					}
              					
              			?>
             
              			<tr>
                			<td height="19">Offset amount (in payment currency):</td>
                			<td height="19">
                				<?php  //modified by karen 2004-10-14?>
                				<input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="CalOffset(OffsetAmt<?php echo $j?>);" value="<?php echo $tmp_OffsetAmt?>">
                				<?php  //modified by karen 2004-10-14?>
                				<select name="OffsetTo<?php echo $j?>" class="W450B">
                					<option value=''>-- Offset To --</option>
                				<?php 
                					if($UserType=='CA') $table_str="tblInvoicePayment";
                					else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
                					else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
                					 
	                				$SQL="SELECT $table_str.ID, DebtorID, CONCAT(CoName,' (',Ccy,')') As CoName FROM $table_str
        	        					left join tblDebtor on tblDebtor.ID=$table_str.DebtorID
                						Order By CoName";
                					/*				
                					$SQL="SELECT ID, CoName FROM tblDebtor
                						WHERE type='$UserType'
                						ORDER By CoName";
                					*/
                					$db_res=mysqli_query($insightDBLink,$SQL);
                					while($db_row=mysqli_fetch_object($db_res)){
                				?>
                						<option value='<?php echo $db_row->ID?>' <?php  if($db_row->ID==$tmp_OffsetTo) echo "selected";?>><?php echo $db_row->CoName?></option>
                				<?php 	
                					}//end while
                				?>
                				</select>
                			</td>
              			</tr>
<?php  } ?>
              			<?php  //modified by karen 2004-10-14?>
              			<tr>
              			<td height="19">Payment after offset: </td>
              			<td><input type='text' class='W75' name='PmtAfterOffset' size='10' readonly value="<?php echo $PmtAfterOffset?>"></td>
              			</tr>
              			<?php  //modified by karen 2004-10-14?>
              			</table>
               		</DIV>
<?php 
                }//end if-else
                ?>
              </td>
            </tr>
            
            
            
            <tr>
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
                <?php  if($Act=='view'){ 
                		if($PayMethod==1) echo "By Cheque";
                		else if ($PayMethod==2) echo "By Remittance";
                		else if ($PayMethod==3) echo "Others -- ".$PayDesc;
                   }else{ ?>
                	   <select name="PayMethod" onChange="chkOthers();" class="W100">
                		<option value="1" <?php  if($PayMethod==1) echo "selected"; ?>>By Cheque</option>
                		<option value="2" <?php  if($PayMethod==2) echo "selected"; ?>>By Remittance</option>
                		<option value="3" <?php  if($PayMethod==3) echo "selected"; ?>>Others</option>
                   	   </select>
                	   <br>
                	   <?php  if($PayMethod==3){ ?>
                		<DIV ID='Others' style="display:block;">
                	   <?php  }else{ ?>
                		<DIV ID='Others' style="display:none;">
                	   <?php  } ?>
                 			<table>
                 			<tr><td>Others Description : <input type="text" name="PayDesc" class="W200B" value="<?php  echo $PayDesc; ?>"></td></tr>
                 			</table>
                 		</DIV>
                   <?php  } ?>
              </td>
            </tr>
            <tr> 
              <td width="200">Payment due date * :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>>
              	<?php  if($Act=='view'){
                		echo $Hid_DueDate;
                   }else{
                ?>
                	<input type="text" name="DueDate" disabled value='<?php  echo $Hid_DueDate; ?>'>
                	<input type="hidden" name="Hid_DueDate" value='<?php  echo $Hid_DueDate; ?>'>
                	<a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=InputForm&field=DueDate&hidfield=Hid_DueDate',300,240)"> 
                	<img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?>
             </td>
            </tr>
            
            <?php  //modified by karen 2004-09-14 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. * :</TD>
       		 <td colspan="3">
       		  <?php  
       		     if($Act=='view'){
       		     	if($Attachment) echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment)."')>$Attachment</a>"; 
       		     
       		        //modified by karen 2004-11-03
       		        if($Attachment_lnk) { 
       		 		if($Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment_lnk)."')>$Attachment_lnk</a> (slave)"; 
       		    	} 
       		    	//modified by karen 2004-11-03
       		     
       		     }else{
       		     	if($Attachment){
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment)."')>$Attachment</a>"; 
		  ?>		
				&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_attach(<?php  echo $ID; ?>, '<?php  echo $Attachment; ?>')">[ Delete ]</a>
       		 		<input type="hidden" name="Attachment" value="<?php echo $Attachment?>">
       		  <?php  	
       			}else{
       		  ?>
       				<input type="file" name="userfile">
       		  <?php 
       			} //end if attachment
       		
       		
       			//modified by karen 2004-11-3
       		 	if($Attachment_lnk){ 
       			 	if($Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment_lnk)."')>$Attachment_lnk</a> (slave)"; 
       		 ?> 
       		 		&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_lnk(<?php  echo $ID; ?>, 'Attachment_lnk')">[ Delete ]</a>
       		 		<input type="hidden" name="doc_lnk" value="<?php echo $Attachment_lnk?>">
       		 	<?php  }else{ ?>
       		 		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 		browse from existing doc. >>
       		 		<input type="text" name="Attachment_lnk" readonly> 
       		 		<a href="javascript:openWindow('GetAttachmentLink.php?FormName=InputForm&FieldName=Attachment_lnk&Type=user',550,200)">
       		 		<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 		</a>
       		 	<?php  } 
       			//modified by karen 2004-11-3
       			
       			
       		     }//end if-else Act==view
       		  ?>      	
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
           
              <?php  //modified by karen 2004-09-20 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Verifier :</TD>
       		 <td colspan="3">
       		 <?php  if($FunVeri_Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FunVeri_Attachment)."')>$FunVeri_Attachment</a>"; 
       		 
       		    } 
       		 ?>
       		 
       		 <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($FunVeri_Attachment_lnk) { 
       		 	if($FunVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FunVeri_Attachment_lnk)."')>$FunVeri_Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 
       		  <?php  //modified by karen 2004-11-25 ?>
		  <?php  
		  if($FunVeri_NoDocReason) { 
   	    		echo "<BR><b>Remark: </b>".str_replace('\r\n','<BR>',$FunVeri_NoDocReason);
   	    	  }//end if
   	    	  ?>
		  <?php  //modified by karen 2004-11-25 ?>
       		 </TD>
      	   </TR>
      	   <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Fin. Verifier :</TD>
       		 <td colspan="3">
       		 <?php  if($FinVeri_Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FinVeri_Attachment)."')>$FinVeri_Attachment</a>"; 
       		    } 
       		 ?>
       		 
       		 <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($FinVeri_Attachment_lnk) { 
       		 	if($FinVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FinVeri_Attachment_lnk)."')>$FinVeri_Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 
       		  <?php  //modified by karen 2004-11-25 ?>
		  <?php  
		  if($FinVeri_NoDocReason) { 
   	    		echo "<BR><b>Remark: </b>".str_replace('\r\n','<BR>',$FinVeri_NoDocReason);
   	    	  }//end if
   	    	  ?>
		  <?php  //modified by karen 2004-11-25 ?> 
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-20 ?> 
           
          </table>
          
          
          <?php 
          //==================================
          //modified by karen 2004-10-18
          ?>
           <p><p>
           <table width="100%" border="0" cellspacing="0" cellpadding="5">
            
             <?php  
            //====================================
            //modified by karen 2004-11-11 
            if($VoucherProcBy){
            ?>
            <tr> 
              <td><font size=2><b>(1) Payment Voucher processed by:  : </b></font></td>
              <td><?php  echo $VoucherProcBy; ?></td>
            </tr>
            <?php  } ?>
            <tr> 
              <td width=300><font size=2><b>Payment Voucher Process Date : </b></font></td>
              <td>
              <?php  if($VoucherProc!='0000-00-00') echo $VoucherProc;?>
	      </td>
            </tr>
            
            <tr> 
              <td><font size=2><b>Voucher Ref. : </b></font></td>
              <td><?php echo $VoucherReference;?></td>
            </tr>
            
            <?php  if($VoucherProcLog){ ?>
            <tr> 
              <td><font size=2><b>Payment Voucher Log. : </b></font></td>
              <td><?php  echo $VoucherProcLog; ?></td>
            </tr>
            <?php  } ?>
            <tr><td colspan="2"><hr></td></tr>
            
            
            <?php  //modified by karen 2004-11-11 
            if($ChqDeliverBy){
            ?>
            <tr> 
              <td><font size=2><b>(2) Cheque Delivery By : </b></font></td>
              <td><?php  echo $ChqDeliverBy;?></td>
            </tr>
            <?php  }
             //=========================================== 
             ?>
            
            
            
            <tr> 
              <td width=200><font size=2><b>Cheque Delivery Date : </b></font></td>
              <td>
              <?php  if($ChqDelivery!='0000-00-00') echo $ChqDelivery;?>
	      </td>
            </tr>
            <tr> 
              <td><font size=2><b>Payment Ref. : </b></font></td>
              <td><?php echo $PmtReference;?></td>
            </tr>
            <?php  
            //==================================
            //modified by karen 2004-11-11 
            if($ChqDeliveryLog){
            ?>
            <tr> 
              <td><font size=2><b>Cheque Delivery Log. : </b></font></td>
              <td><?php  echo $ChqDeliveryLog;?></td>
            </tr>
            <?php  
            
            //==================================
            } ?>
          </table>
          <?php   
          //==================================
          ?>
          
          <?php  if($StatusID=='H'){ ?>
          	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          	<tr><td height="10">&nbsp</td></tr>
          	<tr><td width="200" valign="top"><span class="Title">Hold Reason :</span></td>
          	<td><font color="blue"><b><?php  echo str_replace("\r\n", "<br>", $HoldReason); ?></b></font></td>
          	</tr>
          	</table>
          <?php  } ?>  
          
          
           <?php 
         //=================================
         //modified by karen 2004-12-20 
         ?>   
          <?php  	
          	 if(($Act=='view' || (!$FinVeri && !$Veri)) || $FinVeri=='1'){ 
          	 	
          		$SQL="SELECT tblCRXVeriChecklist.*, tblCRVeri_CheckList.* 
          			FROM tblCRXVeriChecklist, tblCRVeri_CheckList 
          			WHERE tblCRXVeriChecklist.ChecklistID = tblCRVeri_CheckList.ID AND
          			tblCRXVeriChecklist.ChqReqID='$ID' 
          			ORDER By ChecklistID";
          		
          		$cl_res=mysqli_query($insightDBLink,$SQL);
          		if(mysqli_num_rows($cl_res)){
          ?>
         			<br><br><font color="red"><b>Checklists for verifier</font>
         			 <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
         			 <tr><td>No.</td><td>Description</td><td>Option</td></tr> 
          <?php 
          	 		while($cl_row=mysqli_fetch_object($cl_res)){
          ?>
          			 <tr>
          			 <td><?php echo $cl_row->ID?></td>
          			 <td><?php echo $cl_row->Description?></td>
          			 <td><?php  if($cl_row->Options=='1') echo "Yes"; else echo "N/A"; ?></td>
          			 </tr> 
          <?php 
          	 		}//end while
          ?>
          			</table>
<?php 
          	 	}//end if
          		
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($verifierid==$PHP_AUTH_USER){ 
          		?>	
          			<br><br><font color="red"><b>Checklists for verifier</font>
         			 <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
         			 <tr><td>No.</td><td>Description</td><td>Yes</td><td>N/A</td></tr> 
         		<?php 	 
          			$SQL="SELECT * FROM tblCRVeri_CheckList 
          				WHERE Active=1
          				ORDER By ID";
          			$list_res=mysqli_query($insightDBLink,$SQL);
				while($list_row=mysqli_fetch_object($list_res)){
			?>
				<tr>
				<td><?php echo $list_row->ID?></td>
				<td><?php echo $list_row->Description?></td>
				<td><input type="radio" name="Options_<?php echo $list_row->ID?>" value="1"></td>
				<td><input type="radio" name="Options_<?php echo $list_row->ID?>" value="0"></td>
				</tr>
			<?php 		
				}//end while
          		?>
          			</table>	
          		
          		
<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	?>
          <?php  
          //=================================
          ?>
          
          
          
          <?php //modified by karen 2004-10-18 ?>   
          <?php  if($Verifier){ ?>
          <p><p><font color="red"><b>Comments for verifier 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2004-10-18
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1'){ 
          	 	if($Veri_Comments)
          			echo str_replace("\r\n", "<br>", $Veri_Comments);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($Verifier==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments' rows='2' cols='100'><?php echo $Veri_Comments?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
<?php  } ?>
          
          <?php  
          //==================================
          //modified by karen 2005-01-26 
          ?>
          <?php  if($Verifier2){ ?>
          <p><p><font color="red"><b>Comments for verifier 2 </font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2004-10-18
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1'){ 
          	 	if($Veri_Comments2)
          			echo str_replace("\r\n", "<br>", $Veri_Comments2);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($Verifier2==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments2' rows='2' cols='100'><?php echo $Veri_Comments2?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
<?php  } ?>
          
          <?php  if($Verifier3){ ?>
          <p><p><font color="red"><b>Comments for verifier 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2004-10-18
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1'){ 
          	 	if($Veri_Comments3)
          			echo str_replace("\r\n", "<br>", $Veri_Comments3);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($Verifier3==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments3' rows='2' cols='100'><?php echo $Veri_Comments3?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
<?php  } ?>
          <?php  //==================================?>
          
          <?php  if($Fin_Verifier){ ?>
          <p><font color="red"><b>Comments for fin. verifier</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2004-10-18
          	if( ($Act=='view' || (!$FinVeri && !$Veri)) && !$New){
          		if($FinVeri_Comments)
          			echo str_replace("\r\n", "<br>", $FinVeri_Comments);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($Fin_Verifier==$PHP_AUTH_USER){ ?>
          			<textarea name='FinVeri_Comments' rows='2' cols='100'><?php echo $FinVeri_Comments?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
<?php  } ?>
          
          <?php  if($Approver1){ ?>
          <p><font color="red"><b>Comments for approver 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($Appr1_Comments){
          		echo str_replace("\r\n", "<br>", $Appr1_Comments);
          	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
          
          <?php  if($Approver2){ ?>
          <p><font color="red"><b>Comments for approver 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($Appr2_Comments){
          		echo str_replace("\r\n", "<br>", $Appr2_Comments);
          	}else if($Approver2==$PHP_AUTH_USER){
          		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
          
          <?php  if($Approver3){ ?>
          <p><font color="red"><b>Comments for approver 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($Appr3_Comments){
          		echo str_replace("\r\n", "<br>", $Appr3_Comments);
          	}else if($Approver3==$PHP_AUTH_USER){
         		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
       
       <?php  if($Fin_Approver){ ?>
          <p><font color="red"><b>Comments for financial approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($FinAppr_Comments){
          		echo str_replace("\r\n", "<br>", $FinAppr_Comments);
          	}else if($Fin_Approver==$PHP_AUTH_USER && $Action=='new'){
          ?>	
          		<textarea name='FinAppr_Comments' rows='2' cols='100'><?php echo $FinAppr_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
         <?php //modified by karen 2004-10-18 ?>
        
          
          <?php  //modified by karen 2004-12-16 ?>
           <br><br><br><br>
           <table width="100%" border="0" cellspacing="0" cellpadding="0">
             <tr>
             <td colspan="2">
             <b>Spending Authorization<br>
             ==================================================================</b>
             </td>
             </tr>
           </table>
           <?php  //modified by karen 2004-12-16 ?>
         
         
         <?php  //modified by karen 2005-01-17 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
           
             <tr> 
              <td width="200" height="25">No. of Verifier :</td>
              <td height="25"> 
              
              <?php  if($Act=='view'){
                	   echo $NoOfVerifier;
                  }else{
                   	if($NoOfVerifier=='' or $NoOfVerifier=='1'){
                 		$one_vr_chk="checked";
                 		$two_vr_chk="";
                 		$three_vr_chk="";
                 	}
                 	else{
                    		if($NoOfVerifier=='2'){
                    			$one_vr_chk="";
                 			$two_vr_chk="checked";
                 			$three_vr_chk="";
                    		}
                    		else if($NoOfVerifier=='3'){
                    			$one_vr_chk="";
                 			$two_vr_chk="";
                 			$three_vr_chk="checked";
                    		}
                 	}
               ?>
                	<input type="radio" name="NoOfVerifier" value="1" onClick="showverifier()" <?php  echo $one_vr_chk; ?>>
                	1 
                	<input type="radio" name="NoOfVerifier" value="2" onClick="showverifier()" <?php  echo $two_vr_chk; ?>>
                	2 
                	<input type="radio" name="NoOfVerifier" value="3" onClick="showverifier()" <?php  echo $three_vr_chk; ?>>
                	3 
                	<a href="javascript:openWindow('../eForm_Approver_List.xls',500,500)"> 
                	[ List of verifiers, approvers and processors ]</a>
               <?php  }//end if-else ?> 
              </td>
            </tr>
          </table>
        <?php  //modified by karen 2005-01-17 ?>
         
         
         
         
         <?php  //modified by Karen 2005-01-25 ?>
         <DIV ID="verifier1" STYLE="DISPLAY:BLOCK;">
	 <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Verifier 1*:
				<input type="hidden" name="VerBudg1" value='<?php echo $VerBudg1;?>'>
                  <input type="hidden" name="Verifier" value="<?php echo $Verifier?>">
                </td>
                <td height="19"> 
                 <?php  if($Act=='view'){  
                	echo $StaffName[$Verifier];
                	if($VerifiedStatus) echo "<font color='red'> ( ".$StatusName[$VerifiedStatus]." )</font>";
                	
                   }else{ 
               		if($Verifier) $Verifiername=$StaffName[$Verifier];
                     	else $Verifiername='';
                ?>
                  	<?php  echo "<input type='text' class='W200' name='VerifierName' size='10' maxlength='30' disabled value='$Verifiername'>"; ?>
                  	 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=InputForm&FieldName=VerifierName&ID=Verifier&VerBudgetFld=VerBudg1&Type=CRV&CoCode='+this.InputForm.CoEntity.value,300,200)"> 
                  	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> 
                <?php  } ?>
                </td>
                <td height="19">&nbsp;</td>
              </tr>
                <?php  
                  //modified by karen 2004-10-08
                  if($VerifiedDate && $VerifiedDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $VerifiedDate?><td>
              		</tr>
              	<?php  } ?>
         </table>
         </DIV>
         <?php  //end modified by karen 2005-01-25 ?>
         
         
         
         <?php  //modified by Karen 2005-01-25 ?>
          <?php 
          if($NoOfVerifier==''|| $NoOfVerifier<='1' )
          	echo "<DIV ID='verifier2' STYLE='DISPLAY:NONE;'>";
          else if($NoOfVerifier>1)
                echo "<DIV ID='verifier2' STYLE='DISPLAY:BLOCK;'>";
          ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Verifier 2*:
				<input type="hidden" name="VerBudg2" value='<?php echo $VerBudg2;?>'>
                  <input type="hidden" name="Verifier2" value="<?php echo $Verifier2?>">
                </td>
                <td height="19"> 
                 <?php  if($Act=='view'){  
                	echo $StaffName[$Verifier2];
                	if($VerifiedStatus2) echo "<font color='red'> ( ".$StatusName[$VerifiedStatus2]." )</font>";
                	
                   }else{ 
               		if($Verifier2) $Verifiername2=$StaffName[$Verifier2];
                     	else $Verifiername2='';
                ?>
                  	<?php  echo "<input type='text' class='W200' name='VerifierName2' size='10' maxlength='30' disabled value='$Verifiername2'>"; ?>
                  	<a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=InputForm&FieldName=VerifierName2&ID=Verifier2&VerBudgetFld=VerBudg2&Type=CRV&CoCode='+this.InputForm.CoEntity.value,300,200)"> 
                  	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> 
                <?php  } ?>
                </td>
                <td height="19">&nbsp;</td>
              </tr>
                <?php  
                  //modified by karen 2004-10-08
                  if($VerifiedDate2 && $VerifiedDate2!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $VerifiedDate2?><td>
              		</tr>
              	<?php  } ?>
         </table>
         </DIV>
         
         
         <?php 
          if($NoOfVerifier=='' || $NoOfVerifier<=2)
          	echo "<DIV ID='verifier3' STYLE='DISPLAY:NONE;'>";
          else if($NoOfVerifier>2)
                echo "<DIV ID='verifier3' STYLE='DISPLAY:BLOCK;'>";
          ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Verifier 3*:
				<input type="hidden" name="VerBudg3" value='<?php echo $VerBudg3;?>'>
                  <input type="hidden" name="Verifier3" value="<?php echo $Verifier3?>">
                </td>
                <td height="19"> 
                 <?php  if($Act=='view'){  
                	echo $StaffName[$Verifier3];
                	if($VerifiedStatus3) echo "<font color='red'> ( ".$StatusName[$VerifiedStatus3]." )</font>";
                	
                   }else{ 
               		if($Verifier3) $Verifiername3=$StaffName[$Verifier3];
                     	else $Verifiername3='';
                ?>
                  	<?php  echo "<input type='text' class='W200' name='VerifierName3' size='10' maxlength='30' disabled value='$Verifiername3'>"; ?>
                  	<a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=InputForm&FieldName=VerifierName3&ID=Verifier3&VerBudgetFld=VerBudg3&Type=CRV&CoCode='+this.InputForm.CoEntity.value,300,200)"> 
                  	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> 
                <?php  } ?>
                </td>
                <td height="19">&nbsp;</td>
              </tr>
                <?php  
                  //modified by karen 2004-10-08
                  if($VerifiedDate3 && $VerifiedDate3!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $VerifiedDate3?><td>
              		</tr>
              	<?php  } ?>
         </table>
         </DIV>
         <?php  //end modified by karen 2005-01-25 ?>
         
        
         <?php //================================
              //modified by karen 2004-09-07
         ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
             <td colspan="3">
             	<br>**********************************************************************************************<br>
             	<font size="1">IMPORTANT : Approver can only be <font color='red'>2nd level verifier</font> if the total amount requested > <font color='red'>US$100,000</font>.<br>
             	you should get further approval from PCCW group finance upon EVO approval</font><br>
               	**********************************************************************************************
             </td>
            </tr>
         </table>
         <?php   
              //================================
         ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="200" height="25">No. of Approver :</td>
              <td height="25"> 
              	<?php  if($Act=='view'){
                		echo $Approver;
                  }else{
                   	   if($Approver=='' or $Approver=='1'){
               	  	$one_chk="checked";
                 		$two_chk="";
                 		$three_chk="";
                 	   }
                 	   else{
                    		if($Approver=='2'){
                    			$one_chk="";
                 				$two_chk="checked";
                 				$three_chk="";
                    		}
                    		else if($Approver=='3'){
                    			$one_chk="";
                 				$two_chk="";
                 				$three_chk="checked";
                    		}
                 	   }//end if-else
               ?>
                	<input type="radio" name="Approver" value="1" onClick="showapprover()" <?php  echo $one_chk; ?>>1 
                	<input type="radio" name="Approver" value="2" onClick="showapprover()" <?php  echo $two_chk; ?>>2 
                	<input type="radio" name="Approver" value="3" onClick="showapprover()" <?php  echo $three_chk; ?>>3 
<?php  }//end if-else ?> 
              </td>
            </tr>
          </table>
          
           
          
          <DIV ID="approver1" STYLE="DISPLAY:BLOCK;">
	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="200" height="20">Approver 1 :
				<input type="hidden" name="BudgetTo1" value='<?php echo $AprBudg1;?>'>
                  <input type="hidden" name="Approver1" value='<?php  echo $Approver1; ?>'>
                </td>
                <td height="19">
                  <?php  if($Act=='view'){
                		echo $StaffName[$Approver1];
                		if($Status1) echo "<font color='red'> ($StatusName[$Status1])</font>";
                  	 }else{
               		if($Approver1) $Appr1name=$StaffName[$Approver1];
                     	else $Appr1name='';
                  ?>
                  	<input type='text' class='W200' name='Approver1Name' size='10' maxlength='30' disabled value='<?php  echo $Appr1name; ?>'>
                  	
                  	 <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver1Name&ID=Approver1&BudgetFldName=BudgetTo1&Type=CR&Tol='+InputForm.ChqAmt.value+'&Requester='+InputForm.Requester.value+'&CR_Ccy='+InputForm.Ccy.value+'&CoCode='+this.InputForm.CoEntity.value,300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                  <?php  }//end if-else ?> 
                 </td>
                <td height="19">&nbsp;</td>
            </tr>
            <?php  if($Act && $Act!='edit' && $Date1!='0000-00-00 00:00:00'){ ?>
            <tr> 
              <td height="20">Action Date : </td>
              <td>
                <?php  echo $Date1; ?>
              </td>
              <td>&nbsp;</td>
            </tr>
            <?php  } ?>
          </table>
          </DIV>
          <?php 
          if($Approver==''|| $Approver<='1' )
          	echo "<DIV ID='approver2' STYLE='DISPLAY:NONE;'>";
          else if($Approver>1)
                echo "<DIV ID='approver2' STYLE='DISPLAY:BLOCK;'>";
          ?>
          
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="200" height="20">Approver 2 :
				<input type="hidden" name="BudgetTo2" value='<?php echo $AprBudg2;?>'>
                  <input type="hidden" name="Approver2" value='<?php  echo $Approver2; ?>'>
                </td>
              <td>
              	 <?php  if($Act=='view'){
                		echo $StaffName[$Approver2];
                		if($Status2) echo "<font color='red'> ($StatusName[$Status2])</font>";
                  	 }else{
               		if($Approver2) $Appr2name=$StaffName[$Approver2];
                     	else $Appr2name='';
                ?>
                	<input type='text' class='W200' name='Approver2Name' size='10' maxlength='30' disabled value='<?php  echo $Appr2name; ?>'>
                	
                	 <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver2Name&ID=Approver2&BudgetFldName=BudgetTo2&Type=CR&Tol='+InputForm.ChqAmt.value+'&Requester='+InputForm.Requester.value+'&CR_Ccy='+InputForm.Ccy.value+'&CoCode='+this.InputForm.CoEntity.value,300,200)"> 
                	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?> 
                </td>
              <td>&nbsp;</td>
            </tr>
            <?php  if($Act && $Act!='edit' && $Date2!='0000-00-00 00:00:00'){ ?>
            <tr> 
              <td height="20">Action Date : </td>
              <td>
                <?php  echo $Date2; ?>
              </td>
              <td>&nbsp;</td>
            </tr>
            <?php  } ?>
          </table>
          </DIV>
          
          <?php 
          if($Approver=='' || $Approver<=2)
          	echo "<DIV ID='approver3' STYLE='DISPLAY:NONE;'>";
          else if($Approver>2)
                echo "<DIV ID='approver3' STYLE='DISPLAY:BLOCK;'>";
          ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="200">Approver 3 :
				<input type="hidden" name="BudgetTo3" value='<?php echo $AprBudg3;?>'>
                  <input type="hidden" name="Approver3" value='<?php  echo $Approver3; ?>'>
                </td>
              <td>
              	 <?php  if($Act=='view'){
                		echo $StaffName[$Approver3];
                		if($Status3) echo "<font color='red'> ($StatusName[$Status3])</font>";
                  	 }else{
               		if($Approver3) $Appr3name=$StaffName[$Approver3];
                     	else $Appr3name='';
                ?> 
                	<input type='text' class='W200' name='Approver3Name' size='10' maxlength='30' disabled value='<?php  echo $Appr3name; ?>'>
                	
                	 <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver3Name&ID=Approver3&BudgetFldName=BudgetTo3&Type=CR&Tol='+InputForm.ChqAmt.value+'&Requester='+InputForm.Requester.value+'&CR_Ccy='+InputForm.Ccy.value+'&CoCode='+this.InputForm.CoEntity.value,300,200)"> 
                	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?> 	
                </td>
              <td>&nbsp;</td>
            </tr>
            <?php  if($Act && $Act!='edit' && $Date3!='0000-00-00 00:00:00'){ ?>
            <tr> 
              <td height="20">Action Date : </td>
              <td>
                <?php  echo $Date3; ?>
              </td>
              <td>&nbsp;</td>
            </tr>
            <?php  } ?>
          </table>
          </DIV>
          
        <?php  //modified by karen 2004-12-16 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr><td colspan="2" height="50"></td></tr>
            <tr>
            <td>
            <b>Payment Authorization<br>
            ==================================================================</b>
            </td>
            </tr>
         </table>
            <?php  //modified by karen 2004-12-16 ?>
        
            <?php  //modified by Karen 2004-09-20 ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                
                <td width="200" height="19">Fin. Verifier *: 
                  <input type="hidden" name="Fin_Verifier" value='<?php echo $Fin_Verifier?>'>
                </td>
                <td height="19"> 
                <?php 
                    if($Act=='view'){  
                	echo $StaffName[$Fin_Verifier];
                	echo "<font color='red'> ( ".$StatusName[$FinVerifiedStatus]." )</font>";
                   }else{ 
                  	//modified by karen 2004-10-04
                   	if($Fin_Verifier) $FinVeriname=$StaffName[$Fin_Verifier];
                    else    $FinVeriname='';
               ?>
                  	<?php  echo "<input type='text' class='W200' name='Fin_VerifierName' size='10' maxlength='30' disabled value='$FinVeriname'>"; ?>
                  	<a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=InputForm&FieldName=Fin_VerifierName&ID=Fin_Verifier&Type=CRVF',300,200)"> 
                  	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?>
                
                </td>
                <td height="19">&nbsp;</td>
              </tr>

               <?php  
                  //modified by karen 2004-10-08
                  if($FinVerifiedDate && $FinVerifiedDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $FinVerifiedDate?><td>
              		</tr>
              	<?php  } ?>
         </table>
         <?php  //end modified by karen 2004-09-20 ?>
        
             <?php  // modified by karen 2004-09-20 ?>
          <table>
          <tr>
                <td width="210" height="19">Fin. Approver *: 
                  <input type="hidden" name="Fin_Approver" value='<?php  echo $Fin_Approver; ?>'>
                </td>
                <td height="19">
                  <?php  if($Act=='view'){
                		
                		//============================
                		//modified by karen 2004-11-30
                		if($Fin_Approver=='NA') echo "(No need to select fin. approver)";
                		else{
                		//============================
                		
                			echo $StaffName[$Fin_Approver];
                			if($FinApprStatus) echo "<font color='red'> ($StatusName[$FinApprStatus])</font>";
                		
                		//modified by karen 2004-11-30
                		}
                    }else{
               		//============================
                	//modified by karen 2004-11-30
                	if($Fin_Approver=='NA') $Fin_Apprname= "No need to select fin. approver";
                	//============================
               		else if($Fin_Approver) $Fin_Apprname=$StaffName[$Fin_Approver];
                     	else $Fin_Apprname='';
                ?> 
                  <input type='text' class='W200' name='Fin_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $Fin_Apprname; ?>'>
                  <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Fin_ApproverName&ID=Fin_Approver&Type=CRF&Tol='+InputForm.ChqAmt.value+'&Requester='+InputForm.Requester.value+'&CR_Ccy='+InputForm.Ccy.value,300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?>  
                </td>
                <td height="19">&nbsp;</td>
            </tr>
             <?php  if($FinApprDate && $FinApprDate!='0000-00-00 00:00:00'){ ?>
            <tr>
              <td width="200" height="15">
			 Action Date :</td>
              <td><div align="left">
              		<?php  echo $FinApprDate;?>
              	  </div>
              </td>
            </tr>  
            <?php  } ?>
            
             <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="200"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
             </tr>
          </table>  
            <?php  // modified by karen 2004-09-20 ?>
       
            <?php  //Added by Ravi Rai 10 August 2006 ?>
        
          <DIV ID="CEO_app" STYLE="DISPLAY:NONE;">
              	 <TABLE  width="100%">
          <tr>                 
                <td width="205" height="19">CEO Approver :
                <input type="hidden" name="CEO_Approver" value="">
				<input type='hidden' class='W200' name='Hid_CEOName' size='10' maxlength='30' disabled value='<?php  echo $CEONameEnglish; ?>'>
				<input type='hidden' class='W200' name='Hid_CEOLogin' size='10' maxlength='30' disabled value='<?php  echo $CEO_Login; ?>'>
                </td>
                <td height="19">&nbsp;
					 <?php  if($Act=='view'){
                		
                		if($CEO_Approver=='') echo "---";
                		else{
                			echo $StaffName[$CEO_Approver];
                			if($CEO_ApprStatus) echo "<font color='red'> ($StatusName[$CEO_ApprStatus])</font>";
                		?><input type='hidden' class='W200' name='CEO_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $StaffName[$CEO_Approver]?>'>
						
                		<?php 
                		}
                    }else{
               		?> 
                 <input type='text' class='W200' name='CEO_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $StaffName[$CEO_Approver]?>'>
				 <?php if($CEO_ApprStatus) echo "<font color='red'> (".$StatusName[$CEO_ApprStatus].")</font>";
				  } ?>

                </td>
                <td height="19">&nbsp;</td>
           </tr>
       </TABLE>
		  </DIV>

            <?php  //Added by Ravi Rai 10 August 2006 ?>
                

          
             <?php  // modified by karen 2004-09-20 ?>
          <table>
          <tr>
                <td width="210" height="19">Processor *: 
                  <input type="hidden" name="Processor" value='<?php  echo $ProcessedBy; ?>'>
                </td>
                <td height="19">
                  <?php 
                     if($Act=='view'){  
                	echo $StaffName[$ProcessedBy];
                	echo "<font color='red'> ( ".$StatusName[$ProcessStatus]." )</font>";
                	
                    }else{ 
                     	if($ProcessedBy) $Processorname=$StaffName[$ProcessedBy];
                     	else $Processorname='';
                  ?> 
                  <input type='text' class='W200' name='ProcessorName' size='10' maxlength='30' disabled value='<?php  echo $Processorname; ?>'>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=InputForm&FieldName=ProcessorName&ID=Processor&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?>  
                </td>
                <td height="19">&nbsp;</td>
            </tr>
            <?php  if($ProcessDate && $ProcessDate!='0000-00-00 00:00:00'){ ?>
            <tr>
              <td width="200" height="15">
			 Process Date :</td>
              <td><div align="left">
              		<?php  echo $ProcessDate;?>
              	  </div>
              </td>
            </tr>  
            <?php  } ?>
            
            <tr>
                <td width="210" height="19">Payment Processor *: 
                  <input type="hidden" name="Processor_2" value='<?php  echo $ProcessedBy_2; ?>'>
                </td>
                <td height="19">
                  <?php 
                     if($Act=='view'){  
                	echo $StaffName[$ProcessedBy_2];
                	
                	
                    }else{ 
                     	if($ProcessedBy_2) $Processorname_2=$StaffName[$ProcessedBy_2];
                     	else $Processorname_2='';
                  ?> 
                  <input type='text' class='W200' name='ProcessorName_2' size='10' maxlength='30' disabled value='<?php  echo $Processorname_2; ?>'>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=InputForm&FieldName=ProcessorName_2&ID=Processor_2&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  }//end if-else ?>  
                </td>
                <td height="19">&nbsp;</td>
            </tr>
            
          </table>  
            <?php  // modified by karen 2004-09-20 ?>
          
          
          <BR>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="200" height="15">
			 Form Status :</td>
              <td><div align="left">
              		<?php  if(!$Act) echo "New";
              		   else {
              		   	echo "<font color='red'> $StatusName[$StatusID]</font>";
              		   }
              		   	
              		?>
              	  </div>
              </td>
            </tr>           
              
          </table>
          <div align="right">
          	<?php  
          	   if($Act=='view' && $StatusID=='S'){
            	  		if($Requester==$PHP_AUTH_USER){ 
            	  			//button(printbtn); 
            	  	 		//button(edit);
            	  	 		//button(submit); ?>
						    <input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
						   <input type='button' value='Edit' onClick='javascript:edit();' class='W100'>
						   <input type='button' value='Submit' onClick='javascript:GoToSubmit();' class='W100'>

<?php 
            	  		}
            	   }else if($Act=='view' && $StatusID=='W'){
            	  		if(($Approver1==$PHP_AUTH_USER && $Status1=='W') || 
            	  		   ($Approver2==$PHP_AUTH_USER && $Status2=='W') || 
            	  		   ($Approver3==$PHP_AUTH_USER && $Status3=='W')){
            	  		   	//button(printbtn); 
            	  	 		//button(approve);
            	  	 		//button(deny); ?>
							<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
						   <input type='button' value='Approve' onClick='javascript:approve();' class='W100'>
						   <input type='button' value='Deny' onClick='javascript:deny();' class='W100'>
<?php 

            	  		}
            	   }else if($Act=='view' && $StatusID=='A'){
            	  		if($processor){
            	  		   	//button(printbtn); 
            	  	 		//button(preproc);
            	  	 		//button(deny);
            	  	 		//button(cancel); ?>
							<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
						   <input type='button' value='Pre Process' onClick='javascript:preproc();' class='W100'>
							<input type='button' value='Deny' onClick='javascript:deny();' class='W100'>
							<input type='button' value='Cancel' onClick='javascript:cancel();' class='W100'>
<?php 

            	  		}else{
						//button(printbtn); 
						?>
            	  			
							<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
<?php 
            	  		}
            	   }else if($Act=='view' && $StatusID=='R'){
            	  		if($processor){
            	  		   	//button(printbtn); 
            	  	 		//button(undopp);
            	  	 		//button(deny);
            	  	 		//button(cancel); ?>
							<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
							<input type='button' value='Undo Pre Process' onClick='javascript:undopp();' class='W100'>
							<input type='button' value='Deny' onClick='javascript:deny();' class='W100'>
							<input type='button' value='Cancel' onClick='javascript:cancel();' class='W100'>
<?php 
            	  		}else{
            	  			//button(printbtn); ?>
							<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
<?php 
            	  		}
            	   }else if(!$Act || $Act=='edit'){
            			//button(save);
            			//button(reset); ?>
						<input type='button' value='Save' onClick='javascript:save();' class='W100'>
						<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
<?php 
            	   }
            	   //button(exitbtn); ?>
				   	<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
            
          </div>
          </td>
      </tr>
    </table>
<?php  }else{ ?>
	   <?php  echo $msg; ?>
        <p>
        <?php  if($err){ ?>
                 <a href="javascript:window.history.go(-1);">Back</a> |
           	<?php  //modified by karen 2004-10-08 ?>
                 <a href='javascript:window.close();'>Exit</a>
<?php   }else {
	  		//button(submit);
	  		//button(exitbtn); ?>
			<input type='button' value='Submit' onClick='javascript:GoToSubmit();' class='W100'>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php 
	  	 }
	  ?>
<?php  } ?>

</form>
</CENTER>
</BODY>
</HTML>



