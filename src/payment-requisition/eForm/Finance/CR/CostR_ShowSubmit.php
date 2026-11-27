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
$Veri = _request_function('Veri');
$FinVeri = _request_function('FinVeri');
$New = _request_function('New');
$FinAppr = _request_function('FinAppr');
$CeoAppr = _request_function('CeoAppr');
   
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
  


//Ravi Rai added 17 aug 2006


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
  //Edit or View mode
  //=====================================
  if($Act && $Act!='save' && $Act!='add'){ //view mode or edit mode
 
  //modified by karen - 2004-07-13 - add VerifiedBy, VerifiedStatus, VerifiedDate
  
  
  //======================================
  //modified by karen 2004-09-12 - add comments
  //modified by karen 2004-09-14 - add Attachment
  //modified by karen 2004-09-20 - add FinVerifiedBy, FinApprover, FinVeri_Attachment, FunVeri_Attachment
 //modified by karen 2004-10-05 - add UrgentReason, Company, ProcessedBy_2
 //modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
 //modified by karen 2004-10-18 - add all kind of comments
 //modified by karen 2004-11-03 - add all attachment link
  //modified by karen 2004-11-25 - add FunVeri_NoDocReason, FinVeri_NoDocReason
  //modified by karen 2005-01-18 - add Verifier2, Verifier3, NoOfVerifier
//modified by karen 2007-03-05 - tblChqReq.CoEntity
//modified by karen 2007-07-23 - add InvoiceNo_Log

//task 12065

      $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
// echo $sql_count." ".$vip_count; 

//task 12065


  	$SQL="SELECT
  		tblChqReq.InvoiceNo_Log,
  		tblChqReq.FunVeri_Attachment, tblChqReq.FinVeri_Attachment, tblChqReq.CoEntity,
  		tblChqReq.FinVerifiedBy, tblChqReq.FinVerifiedStatus, tblChqReq.FinVerifiedDate,
  		tblChqReq.FinApprover, tblChqReq.FinApprStatus, tblChqReq.FinApprDate,
  		tblChqReq.Veri_Comments, FinVeri_Comments, Appr1_Comments, Appr2_Comments, Appr3_Comments, FinAppr_Comments,
  		tblChqReq.Attachment,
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
		tblChqReq.VerifiedStatus,
		tblChqReq.VerifiedDate,
  		tblChqReq.VerifiedBy2, 
  		tblChqReq.VerifiedStatus2, 
  		tblChqReq.VerifiedDate2, 
  		tblChqReq.Veri_Comments2,
  		tblChqReq.VerifiedBy3, 
  		tblChqReq.VerifiedStatus3, 
  		tblChqReq.VerifiedDate3, 
  		tblChqReq.Veri_Comments3,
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
		tblChqReq.CEOApprover,
		tblChqReq.CEOApprDate,
		tblChqReq.CEOAppStatus,
		tblChqReq.CEOAppr_Comments,
  		tblChqReq.ProcessedBy,	
  		tblChqReq.ProcessedBy_2,	
  		tblChqReq.ProcessDate,
  		tblChqReq.ProcessStatus,
  		tblChqReq.FormStatus,
  		tblChqReq.HoldReason,
  		tblVendor.CoName AS VendorName,
  		tblCo_Entities.CoName, UrgentReason,
  		tblChqReq.InvoiceAmt, tblChqReq.PmtAfterOffset,
  		tblChqReq.Attachment_lnk,
  		tblChqReq.FunVeri_Attachment_lnk,
  		tblChqReq.FinVeri_Attachment_lnk,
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
  		tblChqReq.VerifiedBy,
		tblChqReq.VerifiedStatus,
		tblChqReq.VerifiedDate,
  		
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
  //======================================
  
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
  	
  	//modified by karen 2007-07-23 #436
  	$InvoiceNo_Log=$row->InvoiceNo_Log;
  	
  	$PayMethod=$row->PayMethod;
  	$PayDesc=$row->PayDesc;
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
  	
  	//modified by karen 2004-07-13
  	$VerifiedBy=$row->VerifiedBy;
  	$VerifiedDate=$row->VerifiedDate;
  	$VerifiedStatus=$row->VerifiedStatus;
  	
  	//====================================
  	//modified by karen 2005-01-18
  	$VerifiedBy2=$row->VerifiedBy2;
  	$VerifiedDate2=$row->VerifiedDate2;
  	$VerifiedStatus2=$row->VerifiedStatus2;
  	$VerifiedBy3=$row->VerifiedBy3;
  	$VerifiedDate3=$row->VerifiedDate3;
  	$VerifiedStatus3=$row->VerifiedStatus3;
  	//====================================
  	
  	
  	//modified by karen 2004-10-18
  	$Veri_Comments=$row->Veri_Comments;
  	
  	//====================================
  	//modified by karen 2005-01-18
  	$NoOfVerifier=$row->NoOfVerifier;
  	$Veri_Comments2=$row->Veri_Comments2;
  	$Veri_Comments3=$row->Veri_Comments3;
  	//====================================
  	
  	
  	$FinVeri_Comments=$row->FinVeri_Comments;
  	$Appr1_Comments=$row->Appr1_Comments;
  	$Appr2_Comments=$row->Appr2_Comments;
  	$Appr3_Comments=$row->Appr3_Comments;
  	$FinAppr_Comments=$row->FinAppr_Comments;
  	
  	//modified by karen 2004-09-14
  	$Attachment=$row->Attachment;
  	
  	//====================================
  	//modified by karen 2004-10-05
  	$FinVerifiedBy=$row->FinVerifiedBy;
  	$FinVerifiedDate=$row->FinVerifiedDate;
  	$FinVerifiedStatus=$row->FinVerifiedStatus;
  	//RAVI RAI Addded 10 Aug 2006
	$CEO_Approver=$row->CEOApprover;
	
	$CEO_ApprStatus=$row->CEOAppStatus;
	$CEO_ApprDate=$row->CEOApprDate;
    $CEOAppr_Comments=$row->CEOAppr_Comments;
  	//================================
  	$FinApprover=$row->FinApprover;
  	$FinApprDate=$row->FinApprDate;
  	$FinApprStatus=$row->FinApprStatus;
  	
  	$FunVeri_Attachment=$row->FunVeri_Attachment;
  	$FinVeri_Attachment=$row->FinVeri_Attachment;
  	
  	$CoEntityName=$row->CoName;
  	$UrgentReason=$row->UrgentReason;
  	
  	$InvoiceAmt=$row->InvoiceAmt;
  	$PmtAfterOffset=$row->PmtAfterOffset;
  	
  	
  	//====================================
  	//modified by karen 2004-11-3
  	$Attachment_lnk=$row->Attachment_lnk;
  	$FunVeri_Attachment_lnk=$row->FunVeri_Attachment_lnk;
  	$FinVeri_Attachment_lnk=$row->FinVeri_Attachment_lnk;
  	//====================================
  	
  	//====================================
  	//modified by karen 2004-11-25
  	$FunVeri_NoDocReason=$row->FunVeri_NoDocReason;
  	$FinVeri_NoDocReason=$row->FinVeri_NoDocReason;
  	//====================================
  	
  	//modified by karen 2007-03-05 
  	$CoEntity=$row->CoEntity;
  	
  	if($Rate>0){
  		$Local_Amt=$ChqAmt*$Rate;
  		$Local_Amt=number_format($Local_Amt,2,".",NULL);
  	}
  	else $Local_Amt=$ChqAmt;
  	
  	
  	//Get data of circuit payment details
  	$SQL="SELECT 
  			tblChqReq_RCost_Details.CustomerID,
  			tblChqReq_RCost_Details.PartnerID,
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
  		
  	}//end while
  	$tol=sizeof($View_CustID);
  	$PartnerID=$View_PtnrID[0];
  	
  	
  	//=========================================
  	//modified by karen 2007-09-07 7 region
  	$SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$Requester'";
  	$type_res=mysqli_query($insightDBLink,$SQL);
  	$type_row=mysqli_fetch_object($type_res);
  	//modified by karen 2007-09-04 7 region
  	$UserType=Find_StaffMainRegion($type_row->StaffRegionID); //file in /phpInc/function.inc.php

  	//=========================================
  	
  	////////////////////////////////
 	//start edit by karen - 14-8-03
 	if($OffSet=='Y'){
  		//=========================================
  		//modified by karen 2004-09-22
  		/*
  		$SQL="SELECT Type FROM tblStaffInfo WHERE LoginName='$Requester'";
  		$type_res=mysqli_query($insightDBLink,$SQL);
  		$type_row=mysqli_fetch_object($type_res);
  		$UserType=$type_row->Type;
  		*/
  		//=========================================
  		
  		if($UserType=='CA') $table_str="tblInvoicePayment";
        	else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        	else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
        
  		//=========================================
  		//modified by karen 2004-09-22
  		/*
  		$SQL="SELECT $table_str.ID, ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  			FROM tblChqReqOffset
  			LEFT JOIN tblDebtor on tblDebtor.ID=tblChqReqOffset.DebtorID
  			LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  			WHERE ChqReqID='$ID'";
  		*/
  		$SQL="SELECT ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  			FROM tblChqReqOffset
  			LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  			LEFT JOIN tblDebtor on tblDebtor.ID=$table_str.DebtorID
  			WHERE ChqReqID='$ID'";	
  		//=========================================
  			
  			
  		$db_result=mysqli_query($insightDBLink,$SQL);
        	$number=mysqli_num_rows($db_result);
        	while($db_row=mysqli_fetch_object($db_result)){
        		$View_OffSetAmt[]=$db_row->OffSetAmt;
        		$View_DebtorName[]=$db_row->CoName;
        	}//end while
        	
        	if(!$offset_number) $offset_number=$number;
  	}
  	//end edit by karen - 14-8-03
  	////////////////////////////////
  	
  }//end if view mode or edit mode
  
  //===============================
  //modified by karen 2004-12-20
  $SQL="SELECT Count(*) as num FROM tblCRVeri_CheckList where Active=1";
  $list_res=mysqli_query($insightDBLink,$SQL);
  $list_row=mysqli_fetch_object($list_res);
  $list_num=$list_row->num;
  //echo "List num=".$list_num;
 //===============================
  
  
  
 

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


function chkAmt(){
 if (isNaN(document.InputForm.ChqAmt.value)){
   alert("Your input for payment amount is invalid! Please enter again.");
   document.InputForm.ChqAmt.value = "";
 }
}

function approve(){
	firm = window.confirm("Are you sure to approve this application?");
  	if (firm==true){
  
    		this.InputForm.action="CostR_ApprAction.php";
		this.InputForm.Act.value='appr';
		this.InputForm.submit();
  	}
}

function deny(){
	
  <?php  //modified by karen 2005-04-20 
  ?>	
  <?php  
  if($Veri=='1'){ 
  	if($VerifiedBy==$PHP_AUTH_USER){
  ?>
  		if(this.InputForm.Veri_Comments.value==''){
  			alert("Please input deny reason in Comments for verifier 1.");
  		}
  <?php 
	}else if($VerifiedBy2==$PHP_AUTH_USER){
  ?>
  		if(this.InputForm.Veri_Comments2.value==''){
  			alert("Please input deny reason in Comments for verifier 2.");
  		}
  <?php 
	}else if($VerifiedBy3==$PHP_AUTH_USER){
  ?>
  		if(this.InputForm.Veri_Comments3.value==''){
  			alert("Please input deny reason in Comments for verifier 3.");
  		}
  <?php 	
	}//end if-else
  }else if($FinVeri=='1'){
  ?>
  	if(this.InputForm.FinVeri_Comments.value==''){
  		alert("Please input deny reason in Comments for financial verifier.");
  	}
  <?php 	 
  }else if($FinAppr=='1'){
  ?>
	if(this.InputForm.FinAppr_Comments.value==''){
  		alert("Please input deny reason in Comments for financial approver.");
  	}
  <?php 
	  }else if($CeoAppr=='1'){
  ?>
	if(this.InputForm.CEOAppr_Comments.value==''){
  		alert("Please input deny reason in Comments for CEO approver.");
  	}
	<?php 
  }else{ //functional approver
	if($Approver1==$PHP_AUTH_USER){
  ?>
 		if(this.InputForm.Appr1_Comments.value==''){
  			alert("Please input deny reason in Comments for approver1.");
  		}
  <?php 
	}else if($Approver2==$PHP_AUTH_USER){
  ?>
  		if(this.InputForm.Appr2_Comments.value==''){
  			alert("Please input deny reason in Comments for approver2.");
  		}
  <?php 
	}else if($Approver3==$PHP_AUTH_USER){
   ?>
   		if(this.InputForm.Appr3_Comments.value==''){
  			alert("Please input deny reason in Comments for approver3.");
  		}
   <?php 
	}//end if-else
  }//end if-else

  ?>
  else{
  	firm = window.confirm("Are you sure to deny this application?");
  	if (firm==true){
  		
  		 <?php  //modified by karen 2004-10-10 ?>	
   		 <?php  if($FinVeri=='1' || $Veri=='1'){ ?>
    			 this.InputForm.Action.value="deny";
    			 this.InputForm.submit();
    		<?php  }else{ ?>
    			this.InputForm.action="CostR_ApprAction.php";
			this.InputForm.Act.value='deny';
			this.InputForm.submit();
    		<?php  } ?>
    		<?php  //end-modified by karen 2004-10-10 ?>
  		
    	}
  }
	
	
}//ed of function deny




function hold(){
	<?php  //modified by karen 2005-03-09 ?>
	this.InputForm.action="CostR_ShowSubmit_Hold.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Act=view&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>";
	this.InputForm.submit();
	<?php  //this.FrmHold.submit(); ?>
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

function printbtn(){
	window.print();
}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=1,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}


<?php  //modified by karen 2004-10-14 ?>
function del_attach(ID, Attachment) {
	if(window.confirm('Are you sure to delete the attachment?')) {
		FrmDelAttach.ID.value=ID;
		FrmDelAttach.Attachment.value=Attachment;
		<?php  if($Veri=='1'){ ?>
			FrmDelAttach.DelType.value="Veri";
		<?php  }else if($FinVeri=='1'){ ?>
			FrmDelAttach.DelType.value="FinVeri";
		<?php  } ?>
		FrmDelAttach.submit();
	}
}

<?php  //modified by karen 2004-11-2 ?>
function del_lnk(ID, Attach_LnkType){
	if(window.confirm('Are you sure to delete the slave attachment?')) {
		FrmDelAttach_Lnk.ID.value=ID;
		FrmDelAttach_Lnk.Attach_LnkType.value=Attach_LnkType;
		FrmDelAttach_Lnk.submit();
	}
}
<?php  //modified by karen 2004-11-2 ?>

function calLocal(){
    
    if(this.InputForm.Ccy.value==''){
     this.InputForm.Local_Amt.value=this.InputForm.ChqAmt.value;	 
     
    }
    else{
       amt = this.InputForm.Rate.value*this.InputForm.ChqAmt.value;
       amt = parseFloat(amt);
       amt = Math.round(amt*100)/100;
       this.InputForm.Local_Amt.value=amt;
   }
}
<?php  //modified by karen 2004-10-14 ?>
//-->
</script>

<TITLE>Payment Requisition</TITLE>	
</HEAD>

<?php  //modified by karen 2004-09-23 ?>	

										
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" <?php if(($Act!='view' && ($FinVeri || $Veri)) || $New) echo 'onLoad="init();"'; ?>>

<?php  //modified by karen 2004-10-10 ?>
<!-- <form name="FrmVeriDeny" action="VeriAction.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Action=deny&Frm=<?php  echo $Frm; ?>" method="post"></form> //-->

<?php  //end - modified by karen 2004-09-12 ?>


<?php  //modified by karen 2004-10-14 ?>
<form name="FrmDelAttach" action="DelAttach.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attachment">
<input type="hidden" name="DelType">
</form>
<?php  //modified by karen 2004-10-14 ?>

<?php  //modified by karen 2004-11-2 ?>
<form name="FrmDelAttach_Lnk" action="DelAttach_Lnk.php" method="post" target="new">
<input type="hidden" name="ID">
<input type="hidden" name="Attach_LnkType">
</form>
<?php  //modified by karen 2004-11-2 ?>


<?php  //modified by karen 2004-09-23?>
<form name="FrmHold" action="CostR_ShowSubmit_Hold.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Act=view&FinAppr=<?php echo $FinAppr?>&Frm=<?php  echo $Frm; ?>" method="post">
</form>


<script>
<!--

<?php 

 //========================================
//modified by karen 2004-09-23
 $SQL="SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname, Department, 
  tblDepartment.DeptName, Title, tblTitle.TitleName, tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblDepartment on Department=tblDepartment.ID
  LEFT JOIN tblTitle on Title=tblTitle.ID
  LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  ORDER by StaffNameLast ASC";
  $result=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($result)){
    $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

    if(strlen((string) $Str1)==0){
      $Str1 = "EnglishName = new Array( \"$StaffNameEnglish\" ";
    }else{
      $Str1=$Str1.", \"$StaffNameEnglish\" ";
    }
    
    if(strlen((string) $Str2)==0){
      $Str2 = "LoginName = new Array( \"$row->LoginName\" ";
    }else{
      $Str2=$Str2.", \"$row->LoginName\" ";
    }
    	
    if(strlen((string) $Str3)==0){
      $Str3 = "DeptID = new Array( \"$row->Department\" ";
    }else{
      $Str3=$Str3.", \"$row->Department\" ";
    } 
    
    if(strlen((string) $Str4)==0){
      $Str4 = "Dept = new Array( \"$row->DeptName\" ";
    }else{
      $Str4=$Str4.", \"$row->DeptName\" ";
    }
    
    if(strlen((string) $Str5)==0){
      $Str5 = "PositionID = new Array( \"$row->Title\" ";
    }else{
      $Str5=$Str5.", \"$row->Title\" ";
    } 
    
    if(strlen((string) $Str6)==0){
      $Str6 = "Position = new Array( \"$row->TitleName\" ";
    }else{
      $Str6=$Str6.", \"$row->TitleName\" ";
    }
    
    if(strlen((string) $Str7)==0){
      $Str7 = "Currency = new Array( \"$row->Ccy\" ";
    }else{
      $Str7=$Str7.", \"$row->Ccy\" ";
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
   $Str5 = $Str5 . ");\n";
   echo $Str5;
   $Str6 = $Str6 . ");\n";
   echo $Str6;
   $Str7 = $Str7 . ");\n";
   echo $Str7;

   $Str1='';
   $Str2='';
   $Str3='';
   $Str4='';
   $Str5='';
   $Str6='';
//========================================
//make array of currency exchange
   $SQL="SELECT CurrencyFrom, CurrencyTo, Period, Rate
    FROM tblExchange
    ORDER by CurrencyTo ASC";
   $result=mysqli_query($insightDBLink,$SQL);
   
   while($row=mysqli_fetch_object($result)){
   		//$tmpRate = round(1 / ($row->Rate),3);
   	
     if(strlen((string) $Str11)==0){
				$Str11 = "CcyFrm = new Array( \"$row->CurrencyFrom\" ";
     }else{
				$Str11=$Str11.", \"$row->CurrencyFrom\" ";
     }
     if(strlen((string) $Str21)==0){
        $Str21 = "CcyTo = new Array( \"$row->CurrencyTo\" ";
     }else{
				$Str21=$Str21.", \"$row->CurrencyTo\" ";
     }	
     if(strlen((string) $Str31)==0){
        $Str31 = "Period = new Array( \"$row->Period\" ";
     }else{
				$Str31=$Str31.", \"$$row->Period\" ";
     } 
     if(strlen((string) $Str41)==0){
        $Str41 = "Rate = new Array( \"$row->Rate\" ";
     }else{
				$Str41=$Str41.", \"$row->Rate\" ";
     }
       
   } //end while
   $Str11 = $Str11 . ");\n";
   echo $Str11;
   $Str21 = $Str21 . ");\n";
   echo $Str21;
   $Str31 = $Str31 . ");\n";
   echo $Str31;
   $Str41 = $Str41 . ");\n";
   echo $Str41;
   

  //=======================================

//=======================================
  //modified by karen 2004-12-17 
    //make array of special approver list for selecting Dan 
   $SQL="SELECT *, tblStaffInfo.StaffNameFirst, tblStaffInfo.StaffNameLast, tblStaffInfo.StaffNickname 
    FROM tblCR_SpecialAppr, tblStaffInfo
    WHERE tblCR_SpecialAppr.Approver=tblStaffInfo.LoginName";
   $apr_result=mysqli_query($insightDBLink,$SQL);
   
   while($apr_row=mysqli_fetch_object($apr_result)){
     if(strlen($Str5)==0){
		$Str5= "Special_Appr = new Array( \"$apr_row->Approver\" ";
     }else{
		$Str5=$Str5.", \"$apr_row->Approver\" ";
     }
     
     $tmpName=$apr_row->StaffNameLast.", ".$apr_row->StaffNameFirst;
     if($apr_row->StaffNickname) { $tmpName .= ", ".$apr_row->StaffNickname; }
               
     if(strlen($Str6)==0){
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

?>
function verify(){
  
 <?php  
  //====================================
  //modified by karen 2004-12-17 
  ?>
	   CalcUSD();
  chkApprlimit();
  var danl_found;
  var spec_appr_found;
  var appr_str;
  danl_found=0;
  spec_appr_found=0;
  appr_str="";
  
  approver1_id=this.InputForm.Approver1.value;
  approver2_id=this.InputForm.Approver2.value;
  approver3_id=this.InputForm.Approver3.value;
  if(approver1_id=='marc' || approver2_id=='marc' || approver3_id=='marc'){
  	danl_found=1;
  	for(k=0;k<Special_Appr.length;k++){
  		if(Special_Appr[k]=='<?php echo $VerifiedBy?>') spec_appr_found=1;
  		
  		<?php  // modified by karen 2005-02-04 ?>
  		else if(Special_Appr[k]=='<?php echo $VerifiedBy2?>') spec_appr_found=1;
  		else if(Special_Appr[k]=='<?php echo $VerifiedBy3?>') spec_appr_found=1;
  		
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
  
 <?php  //modified by karen 2004-09-22 ?>
  appr1name=this.InputForm.Approver1Name.value;
  appr2name=this.InputForm.Approver2Name.value;
  appr3name=this.InputForm.Approver3Name.value;
  var no;
  for (i=0;i<3;i++){
    if (document.InputForm.Approver[i].checked == true) {
      no=i+1;
    }
  }
  
  
  
  
  <?php  //modified by karen 2004-10-14?>
  if(this.InputForm.Local_Amt.value.length==0){
    alert("Local Amount missing!");
  }
  <?php  //modified by karen 2004-10-14?>
  
  <?php  //modified by karen 2005-01-25 ?>
  <?php  if($VerifiedBy==$PHP_AUTH_USER){ ?>
  else if(this.InputForm.userfile.value.length=="" && this.InputForm.Attachment_lnk.value.length==""
  && this.InputForm.NoDocReason.value.length==""){
  	alert("Please upload the supporting doc. or select existing attachment from database! If no document uploaded. Please input the reason.");
  }
  <?php  } ?>
  <?php  //modified by karen 2004-11-25 ?>
  
  <?php  for($j=1;$j<=$offset_number;$j++){?> 
  else if(this.InputForm.OffSet[0].checked == true && this.InputForm.OffsetAmt<?php echo $j?>.value==''){
  	alert("Please input offset amount!");
  }
  else if(this.InputForm.OffSet[0].checked == true && this.InputForm.OffsetTo<?php echo $j?>.value==''){
  	alert("Please input offset to!");
  }
 <?php  } ?>
 
  <?php  //================================
    //modified by karen 2005-01-25
 ?>
 <?php  
 if($Act=='view' && $Veri=='1' && $New=='1' && $VerifiedBy==$PHP_AUTH_USER){ 
 	for($j=1;$j<=$list_num;$j++){?> 
 		else if(this.InputForm.Options_<?php echo $j?>[0].checked==false && this.InputForm.Options_<?php echo $j?>[1].checked==false){
 			alert("Please choose options in Checklists for verifier - item <?php echo $j?>!");
 		}
 	<?php  }//end for
 }//end if ?> 
 <?php  //================================
 ?>
 
 <?php  //modified by karen 2004-12-17 ?>
 // else if(danl_found=='1' && spec_appr_found=='0'){
  //	alert("If you wish to select Dan Lovatt as Approver, you must have either "+appr_str+" as functional verifier or functional approver");
  //}
  <?php  //modified by karen 2004-12-17 ?>
 
  else if (this.InputForm.Approver1Name.value.length == 0) {
    alert("Please select an approver for Approver 1!");
  }
  else if(no!='1'){
    if(appr1name==appr2name || appr1name==appr3name || appr2name==appr3name){
      alert("Approver duplicate!");
    }else{
    	  firm = window.confirm("Are you sure to verify this application?");
	  if (firm==true){
	     <?php  //modified by karen 2004-09-13 ?>	
	     this.InputForm.Action.value="veri"; 
	     this.InputForm.submit(); 
	     <?php  //modified by karen 2004-09-13 ?>	
	  }
    }
  } 
  else{
	  firm = window.confirm("Are you sure to verify this application?");
	  if (firm==true){
	     <?php  //modified by karen 2004-09-13 ?>	
	     this.InputForm.Action.value="veri"; 
	     this.InputForm.submit(); 
	     <?php  //modified by karen 2004-09-13 ?>	
	  }
  }
  <?php //modified by karen 2004-09-22?> 
  
  
}


function initRate(){
  
  	document.InputForm.Rate.value='';
}

<?php  //modified by karen 2004-10-08 ?>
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
<?php  //modified by karen 2004-10-08 ?>

<?php  //modified by karen 2004-09-20 ?>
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

function Offset_Generate(){
 str = "CostR_ShowSubmit_edit.php";
 InputForm.action = str;
 document.InputForm.Action.value = "new";
 
 if (isNaN(document.InputForm.offset_number.value)){
   alert("Your input for number of record for offset is invalid! Please enter again.");
   document.InputForm.offset_number.value = "";
 }
 else if(document.InputForm.offset_number.value.length){
   document.InputForm.submit();
 }
}





function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}


<?php  //modified by karen 2004-10-14 ?>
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
 		<?php  
 		   if(!$offset_number) $offset_number=1;
 		   for($j=1;$j<=$offset_number;$j++){?> 
  			amt=parseFloat(this.InputForm.OffsetAmt<?php echo $j?>.value);
  			if(amt) offset_tol=offset_tol+amt;
  		<?php  } ?>
  		
  		this.InputForm.PmtAfterOffset.value=parseFloat(this.InputForm.ChqAmt.value) - offset_tol;
  	}
 }
 
}

function CopyPayAmt(){
	this.InputForm.ChqAmt.value=this.InputForm.InvoiceAmt.value;
}
<?php  //modified by karen 2004-10-14 ?>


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




function init(){

  
  var approver1;
  var approver2;
  var approver3;
  var approver1id;
  var approver2id;
  var approver3id;
  
  numapp=<?php  echo $Approver; ?>;
  
  
  for(i=0;i<LoginName.length;i++){
    if(numapp==1){
      if(LoginName[i]=='<?php  echo $Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
    }
    else if(numapp==2){
      if(LoginName[i]=='<?php  echo $Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $Approver2; ?>'){
        approver2=EnglishName[i];
        approver2id=LoginName[i];
      }
    }
    else if(numapp==3){
      
      if(LoginName[i]=='<?php  echo $Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $Approver2; ?>'){
        approver2=EnglishName[i];
        approver2id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $Approver3; ?>'){
        approver3=EnglishName[i];
        approver3id=LoginName[i];
      }
   }
  }
   //RAVI ADDED for CEO APPROVER
 if("<?php  echo trim((string) $CEO_Approver) ; ?>"!='')
  {
		this.document.all['CEO_app'].style.display="block";
		this.InputForm.CEO_Approver.value=this.InputForm.Hid_CEOLogin.value;
		this.InputForm.CEO_ApproverName.value=this.InputForm.Hid_CEOName.value;
		
	} else
	{
		this.document.all['CEO_app'].style.display="none";
		this.InputForm.CEO_Approver.value=' ';
		this.InputForm.CEO_ApproverName.value=' ';
		
	}
   //RAVI ADDED for CEO APPROVER
  if (numapp==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver2Name.value = "";
    document.InputForm.Approver2.value = "";
    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
    this.InputForm.Approver1Name.value=approver1;
    this.InputForm.Approver1.value=approver1id;    
    
  } else if (numapp==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.InputForm.Approver3Name.value = "";
    document.InputForm.Approver3.value = "";
    
    this.InputForm.Approver1Name.value=approver1;
    this.InputForm.Approver1.value=approver1id;    
    this.InputForm.Approver2Name.value=approver2;
    this.InputForm.Approver2.value=approver2id;    
    
  } else if (numapp==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
    
    this.InputForm.Approver1Name.value=approver1;
    this.InputForm.Approver1.value=approver1id;    
    this.InputForm.Approver2Name.value=approver2;
    this.InputForm.Approver2.value=approver2id;    
    this.InputForm.Approver3Name.value=approver3;
    this.InputForm.Approver3.value=approver3id;    
  }  
  
      
}
function CalcUSD()

{
 var usd_rate;
  
  //alert ("Inside CalcUSD");
  var chqamt;
  chqamt=0;
  var tmp1_ccy;
  chqamt=this.InputForm.ChqAmt.value;
  localccy=this.InputForm.L_Ccy.value;
  ccy=this.InputForm.Ccy.value;
  
  if(ccy=='' && localccy!='') tmp1_ccy=localccy;
  else if(ccy!='') tmp1_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp1_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
  
  usd_amt=chqamt*usd_rate;
  
  this.InputForm.USD_Amt.value=usd_amt;
   /*if (parseFloat(this.FrmCRApp.USD_Amt.value) >= 200)
	{
		this.document.all['CEO_app'].style.display="block";
		this.FrmCRApp.CEO_Approver.value=this.FrmCRApp.Hid_CEOLogin.value;
		this.FrmCRApp.CEO_ApproverName.value=this.FrmCRApp.Hid_CEOName.value;
		
	} else
	{
		this.document.all['CEO_app'].style.display="none";
		this.FrmCRApp.CEO_Approver.value=' ';
		this.FrmCRApp.CEO_ApproverName.value=' ';
		
	}*/
//RAVI RAI ADDED 7 AUG 2006
}

function chkApprlimit(){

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
//verifier_id=this.InputForm.Verifier.value;
//verifier2_id=this.InputForm.Verifier2.value;
//verifier3_id=this.InputForm.Verifier3.value;
approver1_id=this.InputForm.Approver1.value;
approver2_id=this.InputForm.Approver2.value;
approver3_id=this.InputForm.Approver3.value;

if(approver1_id=='marc') danl_found=1;
 
CRAmount=usd_amt;

//Budget1=parseFloat(document.FrmCRApp.VerBudg1.value);
//Budget2=parseFloat(document.FrmCRApp.VerBudg2.value);
//Budget3=parseFloat(document.FrmCRApp.VerBudg3.value);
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

<?php  // end Ravi check CEO?>

function chkOthers(){
	if(this.InputForm.PayMethod.value==3){
		document.all['Others'].style.display = "block";
	}else{
		this.InputForm.PayDesc.value='';
		document.all['Others'].style.display = "none";
	}
}
<?php  //modified by karen 2004-09-20 ?>    


<?php  //modified by karen 2007-07-23 #436 ?>
function ChangeFinVeri(){
	this.FrmChngFinVeri.submit();
}

//-->
</script>

<CENTER>

<?php  //modified by karen 2007-07-23 #436 ?>
<form name="FrmChngFinVeri" action="ChangeFinVeri.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Type=LPS&Act=" method="post">
</form>


<?php  //==================================
   //modified by karen 2004-09-22
   if($Veri=='1' || $FinVeri=='1'){
?>
<form Enctype="multipart/form-data" name="InputForm" action="VeriAction.php?ID=<?php  echo $ID ?>&Verifier=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>" method="post">
<?php  }else{ ?>
<form name="InputForm" action="CostR_ApprAction.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Frm=<?php  echo $Frm; ?>" method="post">
<?php  } 
 //======================================
?>

<?php  //modified by karen 2004-09-23 ?>
<input type="hidden" name="CeoAppr" value="<?php echo $CeoAppr?>">
<input type="hidden" name="FinVeri" value="<?php echo $FinVeri?>">
<input type="hidden" name="FinAppr" value="<?php echo $FinAppr?>">
<input type="hidden" name="New" value="<?php echo $New?>">
<?php  //modified by karen 2004-09-23 ?>

<?php  //modified by karen 2004-10-14 ?>
<input type="hidden" name="Ccy" value="<?php echo $Ccy?>">
<input type="hidden" name="Rate" value="<?php echo $Rate?>">
<?php  //modified by karen 2004-10-14 ?>

<input type='hidden' name='Act' value='<?php  echo $Act; ?>'>
<input type='hidden' name='ID' value='<?php  echo $ID; ?>'>
<input type='hidden' name='Frm' value='<?php  echo $Frm; ?>'>
<?php  //modified by karen 2004-09-12 ?>
<input type="hidden" name="Veri" value="<?php echo $Veri?>">
<input type="hidden" name="Action">
<?php  //end - modified by karen 2004-09-12 ?>

<?php  if($Act!='add' && $Act!='save'){?>
    <table width="900" border="0" cellspacing="0" cellpadding="0">
    <?php  //modified by karen 2004-09-18 ?>
      <tr><td><font color='red'><b>
       Functional verifier is to ensure invoice is valid and correct in terms of unit price, 
      quantity/no. of months and total price before passing to Finance for payment.  
      Functional verifiers are therefore responsible for ensuring adequate and proper supporting 
      documents are attached in EVO to support your verification.  
      Attachment of document is mandatory, except for some types of expense e.g. courier.  
      In such case, a remark should be made for reason of no attachment.
      <br></font>
      </b></td></tr>
    <?php  //modified by karen 2004-09-18 ?>
    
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
                	if($Act=='view'){
					echo $StaffName[$Requester]; 
              	  $_SESSION["dtRequestor"]  = $StaffName[$Requester];	
					}else{
              	  		
              ?>
                
				<input type='hidden' name='Requester' value='<?php  echo $Requester; ?>'>
				<!--  change by harsh -->
				<?php 
				
				
				?>
				
                <input type='text' class='W200' name='RequesterName' size='10' maxlength='30' value= '<?php  echo $StaffName[$Requester]; ?>' disabled>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetStaffDetail.php?FormName=InputForm&FieldName=RequesterName&ID=Requester&Ccy=1',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> 
                <?php  } ?>
              </td>
              <td width="100" height="25"><?php  if($ID) echo "Reference Number : ";?></td>
              <td height="25"><?php  if($ID){
			   echo "CR".sprintf("%06d",$ID); 
			       	  $_SESSION["ReffNo"]  = "CR".sprintf("%06d",$ID);
			  }
			  ?></td>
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
               <?php echo $CoEntityName?>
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
      	<table width="100%" border="1" cellspacing="0" cellpadding="2">
      	<tr>
      		<td width="300"><b>Please input reason if you wish to move to urgent case :</b></td>
      		<td><?php  echo str_replace("\r\n","<BR>",$UrgentReason);?></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <tr class="TContent" height="20"><td></td></tr>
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
          
          
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="200"><span class="Title">Payment</span></td>
              
                <?php  if($Act=='view'){
                		if($PayType=='F') $str="Full";
                		else $str="Partial";
                ?>
                	<td height="30" width="150" bordercolor="999999"><?php  echo $str; ?></td>
              		<td height="30" bordercolor="999999">&nbsp;</td>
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
                  if($Ccy){
                    echo $Ccy." ".number_format($InvoiceAmt,2); 
                  }else{
                    echo $LocalCcy[$Requester]." ".number_format($InvoiceAmt,2);
                  }
                ?>
              </td>
              
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF" size="3">Payment 
                Amount</font></td>
              <td bgcolor="999999" width="250"> 
                <?php  if(($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
                		if($Ccy) echo "<font color='#ffffff' size='3'><b>$Ccy $ChqAmt</b></font>";
                		else echo "<font color='#ffffff' size='3'><b>$LocalCcy[$Requester] $ChqAmt</b></font>";
                   }else{
                ?>
                	<input type='text' name='ChqAmt' class='W100' onBlur="chkAmt(InputForm.ChqAmt);" value="<?php  echo $ChqAmt; ?>">
                <?php  }//end if-else ?>
              </td>
              <td class="Title" bgcolor="#999999" width="150"> 
                <?php  if(($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
                		echo "<font color='#ffffff'><b>Local Amount</b></font>";
                   }else{
                ?>
                	<input type="button" name="Button" class="W150" value="Calculate Local Amount"
                	onClick=calLocal()>
                <?php  }//end if-else ?>
              </td>
              <td width="100" bgcolor="999999"> 
                <?php  if(($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
                
                		echo "<font color='#ffffff'><b>$LocalCcy[$Requester] $Local_Amt</b></font>";
                   }else{
                ?>
                	<input type='text' name='Local_Amt' class='W100' disabled value="<?php  echo $Local_Amt; ?>">

                <?php  }//end if-else ?> 	
					<input type='hidden' name='USD_Amt' class='W100' disabled><!--Added by Ravi 7 Aug 2006-->
					<input type='hidden' name='L_Ccy' class='W100' disabled value="<?php  if ( $matchrow->Ccy) echo $matchrow->Ccy; else echo $currency; ?>"><!--Added by Ravi 7 Feb 2007-->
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
              <td width="200"><b>Vendor / Partner * :<b/></td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>><b> 
                <?php  if($Act=='view'){
                		
                  
				 if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo $Vendor; ?><?php  if ( $vip_count > 0) { ?> </span><?php   }    
				  
				   }else{
                ?>
                	<input type='text' name='Vendor' class='W250' value='<?php  echo $Vendor; ?>'>
             
			 
			    <?php  }//end if-else ?></b> 	
              </td>
            </tr>
            <tr> 
              <td width="200"><b>Payee :</b></td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>> <b>
                <?php  if($Act=='view'){
                		if($Payee) echo $Payee;
                		else echo "&nbsp";
                   }else{
                ?>
                		<input type='text' name='Payee' class='W250' value='<?php  echo $Payee; ?>'>
                		( If difference to Vendor name ) 
                <?php  }//end if-else ?></b>
               </td>
            </tr>
            <tr> 
              <td width="200">Invoice number :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>>
              	 <?php  if($Act=='view'){
                		
                		//modified by karen 2007-07-23 #436
                		if($Act=='view' && $FinVeri=='1' && $New=='1'){
                		?>	
                			<input type='hidden' name='Old_InvoiceNo' value='<?php echo $InvoiceNo ?>'>
                			<input type='text' name='InvoiceNo' value='<?php echo $InvoiceNo ?>'>
        			<?php 
        			}else{
                			echo $InvoiceNo;
                			if($InvoiceNo_Log) echo " (".$InvoiceNo_Log.")";
                		}//end if-else
                   }else{
                ?>
                	<input type="text" name="InvoiceNo" value="<?php  echo $InvoiceNo; ?>" >
                <?php  }//end if-else ?>
              </td>
            </tr>
            <?php  //modified by karen 2004-09-23 ?> 
           <?php  if(($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ ?>
          	 <tr height="20">
          	    <td width="200">Offset with Invoice :</td>
          	    <td colspan="3">
          	      <?php 
                	if($OffSet=='Y'){
                		 echo "Yes";
                		 for($j=0;$j<$offset_number;$j++){
                		 	$OffsetAmt=$View_OffSetAmt[$j];
                		 	$OffsetTo=$View_DebtorName[$j];
                		 	//echo "<BR>offsetamt=".$OffsetAmt;
                		 	if($OffsetAmt){
                		 		echo "<br>Offset amount : ";
                				if($Ccy!='') echo $Ccy; 
                   				else echo $LocalCcy[$Requester];
                				echo number_format($OffsetAmt,2);
                				echo " / Offet To : ".$OffsetTo;
                		 	}//end if
                		 }//end for
                		 
                		//modified by karen 2004-10-14
                		echo "<BR>Payment after offset: ";
                		if($Ccy!='') echo $Ccy; 
                   		else echo $LocalCcy[$Requester];
                		echo " ".number_format($PmtAfterOffset,2);
              			//modified by karen 2004-10-14
                	}
                	else if($OffSet=='N')echo "No";
                	?>
              		</td>
            	</tr>
            <?php  }else{ ?>
             <?php  //modified by karen 2004-09-20 ?>  
          	<tr>
          	    <td width="200">Offset with Invoice * :</td>
          	    <td colspan="3">
                
          	      <input type="radio" name="OffSet" value="Y" 
          	      <?php  if ($OffSet=='Y') echo "checked"; ?>
          	      onClick="showoffset()">
          	      Yes 
          	      <input type="radio" name="OffSet" value="N" 
          	      <?php  if ($OffSet=='N') echo "checked"; ?>
          	      onClick="showoffset()">
          	      No
          	      <?php  if ($OffSet=='Y'){ ?>
          	      <DIV ID="off_amt" STYLE="DISPLAY:BLOCK;">
          	      <?php  }else{ ?>
          	      <DIV ID="off_amt" STYLE="DISPLAY:NONE;">
          	      <?php  } ?>
	  	    		<?php 
	  	    		//////////////////////////////////
   				//start edit by karen 2004-09-22
   
   				$SQL="SELECT ChqReqID, OffSetAmt, DebtorID, InvoicePaymentID FROM tblChqReqOffset
   					WHERE ChqReqID='$ID'";
   				$db_result=mysqli_query($insightDBLink,$SQL);
   				$number=mysqli_num_rows($db_result);
   				if(!$offset_number) $offset_number=$number;
   
   				//end edit by karen 2004-09-22
   				//////////////////////////////////
   				?>
	  	    		
	  	    		<table border="0" cellspacing="0" cellpadding="0">
          	    		<tr>
          	    			<td height="19">Number of customers/partners:</td>
          		      		<td height="19">
          		      			<input type='text' name='offset_number' class='W50' value='<?php echo $offset_number?>'>
                				<input type="button" name="Button" class="W100" value="Generate"
                				onClick="Offset_Generate();">
              				</td>
                		</tr>
              		
              			<?php 
              			$j=1;
                		
                		
                		
                		
                		while($db_row=mysqli_fetch_object($db_result)){
                			$OffsetAmt=$db_row->OffSetAmt;
                			$OffsetTo=$db_row->InvoicePaymentID;
                		?>
              			<tr>
                			<td height="19">Offset amount (in payment currency):</td>
                			<td height="19">
                			<?php  //modified by karen 2004-10-14?>
                			$ <input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="CalOffset(OffsetAmt<?php echo $j?>);" value="<?php echo $OffsetAmt?>">
                			<?php  //modified by karen 2004-10-14?>
                			<select name="OffsetTo<?php echo $j?>" class="W300B">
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
                					$dbt_res=mysqli_query($insightDBLink,$SQL);
                					while($dbt_row=mysqli_fetch_object($dbt_res)){
                				?>
                						<option value='<?php echo $dbt_row->ID?>' <?php  if($dbt_row->ID==$OffsetTo) echo "selected";?>><?php echo $dbt_row->CoName?></option>
                				<?php 	
                					}//end while
                				?>
                			</select>
                			</td>
                		</tr>
              			<?php 
              			$j++; 
              			}//end while ?>
              			
              			<?php  //modified by karen 2004-10-14?>
              			<tr>
              			<td height="19">Payment after offset: </td>
              			<td><input type='text' class='W75' name='PmtAfterOffset' size='10' readonly value="<?php echo $PmtAfterOffset?>"></td>
              			</tr>
              			<?php  //modified by karen 2004-10-14?>
              		
              			</table>
               		</DIV>
                	</td>
            	</tr>
            	<?php  //modified by karen 2004-09-20 ?>
            
<?php  } ?>
            <?php  //modified by karen 2004-09-23 ?>
            <tr>
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
                
                <?php  //modified by karen 2004-09-23 ?> 
           	<?php  if(($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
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
        	<TD width="200">Supporting Doc. :</TD>
       		 <td colspan="3">
       		 <?php  if($Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment)."')>$Attachment</a>"; 
       		 
       		    } 
       		 ?>
       		 
       		  <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($Attachment_lnk) { 
       		 	if($Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment_lnk)."')>$Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
           
           <?php  //modified by karen 2004-09-22 ?> 
            <TR class=TContent> 
        	<?php  //modified by karen 2005-01-19 ?>
        	<TD width="200">Supporting Doc. by Verifier :</TD>
       		 <td colspan="3">
       		<?php  if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy!=$PHP_AUTH_USER){ 
   	    		if($FunVeri_Attachment ) { 
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FunVeri_Attachment)."')>$FunVeri_Attachment </a>"; 
       		 	
       		 		if($Veri=='1' && $StatusID=='VF'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_attach(<?php  echo $ID; ?>, '<?php  echo $FunVeri_Attachment; ?>')">[ Delete ]</a>
       		 			<input type="hidden" name="Attachment" value="<?php echo $FunVeri_Attachment?>">
       		 <?php 		}//end if
       			}else{
       				if($Veri=='1'){
       		?>
       					<input type="button" name="UploadAttach" class="buttonflex" value="Upload Doc."
                			onClick="openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=Veri',790,240)">
       		<?php 
       				}//end if
       			}
		 }else{?>
		<input type="file" name="userfile">
		<?php  } ?>      
		
		
		<?php  //modified by karen 2005-01-19 ?>
		<?php  if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy!=$PHP_AUTH_USER){ 
   	    		if($FunVeri_Attachment_lnk ) { 
   	    			
   	    			if($FunVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FunVeri_Attachment_lnk)."')>$FunVeri_Attachment_lnk</a> (slave)"; 
       		 		
   	    		
       		 		if($Veri=='1' && $StatusID=='VF'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_lnk(<?php  echo $ID; ?>, 'FunVeri_Attachment_lnk')">[ Delete ]</a>
       		 			<input type="hidden" name="doc_lnk" value="<?php echo $FunVeri_Attachment_lnk?>">
       		 <?php 		}//end if
       			}else{
       				if($Veri=='1'){
       		?>
       					<input type="button" name="UploadLink" class="buttonflex" value="Select existing Doc."
                			onClick="openWindow('AddLink.php?ID=<?php echo $ID?>&AddType=Veri',790,240)">
       		<?php 
       				}//end if
       			}
		 }else{?>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 	browse from existing doc. >>
       		 	<input type="text" name="Attachment_lnk" readonly> 
       		 	<a href="javascript:openWindow('GetAttachmentLink.php?FormName=InputForm&FieldName=Attachment_lnk&Type=verifier',550,200)">
       		 	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 	</a>
		<?php  } ?>     
		
		
		
		<?php  //modified by karen 2005-01-19 ?>
		<?php  //modified by karen 2004-11-25 ?>
		<?php   if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy!=$PHP_AUTH_USER){
   	    		if($FunVeri_NoDocReason) { 
   	    			echo "<BR><b>Remark: </b>".str_replace('\r\n','<BR>',$FunVeri_NoDocReason);
   	    		}//end if
       		 }else{?>
			<br>OR &nbsp&nbsp&nbsp&nbspinput the reason here >> 
       		 	<textarea name="NoDocReason" rows='2' cols='50'></textarea> 
       		<?php  }//end if-else ?>   
		<?php  //modified by karen 2004-11-25 ?>  	
       		</TD>
      	   </TR>
      	   
      	     <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Fin. Verifier :</TD>
       		 <td colspan="3">
       		<?php  if( ($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
   	    		if($FinVeri_Attachment ) { 
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FinVeri_Attachment)."')>$FinVeri_Attachment </a>"; 
       		 	
       		 		if($FinVeri=='1' && $StatusID=='W'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_attach(<?php  echo $ID; ?>, '<?php  echo $FinVeri_Attachment; ?>')">[ Delete ]</a>
       		 			<input type="hidden" name="Attachment" value="<?php echo $FinVeri_Attachment?>">
       		 <?php 		}//end if
       			}else{
       				if($FinVeri=='1'){
       		?>
       					<input type="button" name="UploadAttach" class="buttonflex" value="Upload Doc."
                			onClick="openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=FinVeri',790,240)">
       		<?php 
       				}//end if
       			}
		 }else{
			if($FinVeri=='1'){
		?>
			<input type="file" name="userfile">
		<?php 
			}//end if 
		  }//end if-else ?>       
		  
		  
		<?php  if( ($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
   	    		if($FinVeri_Attachment_lnk ) { 
       		 		if($FinVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 		
       		 		echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FinVeri_Attachment_lnk)."')>$FinVeri_Attachment_lnk</a> (slave)"; 
       		 		
       		 		if($FinVeri=='1' && $StatusID=='W'){ ?>
       		 			&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_lnk(<?php  echo $ID; ?>, 'FinVeri_Attachment_lnk')">[ Delete ]</a>
       		 			<input type="hidden" name="doc_lnk" value="<?php echo $FinVeri_Attachment_lnk?>">
       		 <?php 		}//end if
       			}else{
       				if($FinVeri=='1'){
       		?>
       					<input type="button" name="UploadLink" class="buttonflex" value="Select existing Doc."
                			onClick="openWindow('AddLink.php?ID=<?php echo $ID?>&AddType=FinVeri',790,240)">
       		<?php 
       				}//end if
       			}
		 }else{
			if($FinVeri=='1'){
		?>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 	browse from existing doc. >>
       		 	<input type="text" name="Attachment_lnk" readonly> 
       		 	<a href="javascript:openWindow('GetAttachmentLink.php?FormName=InputForm&FieldName=Attachment_lnk&Type=finverifier',550,200)">
       		 	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 	</a>
		<?php 
			}//end if 
		  }//end if-else ?> 
		  
		 <?php  //modified by karen 2004-11-25 ?>
		<?php  if( ($Act=='view' || (!$FinVeri && !$Veri)) && !$New){ 
   	    		if($FinVeri_NoDocReason) { 
   	    			echo "<BR><b>Remark: </b>".str_replace('\r\n','<BR>',$FinVeri_NoDocReason);
   	    		}//end if
       		 }else{
       		 	if($FinVeri=='1'){
       		 	?>
			<br>OR &nbsp&nbsp&nbsp&nbspinput the reason here >> 
       		 	<textarea name="NoDocReason" rows='2' cols='50'></textarea> 
       		<?php 	}//end if 
       		  }//end if-else ?>   
		<?php  //modified by karen 2004-11-25 ?>      
		  	
       		</TD>
      	   </TR>
           <?php  //modified by karen 2004-09-22 ?> 
           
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
  					
				}//end edit / view
		  ?>
            <tr valign="top"> 
              <td>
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
                	<input type="text" name="Payment_<?php  echo $i+1; ?>" class="W50" value="<?php  echo $tmpPayment; ?>" onBlur="CalTol();">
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
              	 		echo $LocalCcy[$Requester];
              	    }else{ ?>
              	    		<input type='hidden' name='L_Ccy' value=<?php  echo $LocalCcy[$Requester]; ?>>
                		<input type='text' name='Local_Ccy' class='W50' disabled value=<?php  echo $LocalCcy[$Requester]; ?>>
              	 <?php  }//end if-else ?>
              </td>
              <td>1.000</td>
            </tr>
            <tr>
              <td width="300">Please choose if pay in foreign currency &gt;&gt; 
              </td>
              <td width="200"> 
                <?php  	if($Act=='view'){
                	 	if($Ccy) echo $Ccy; else echo "&nbsp";
                	}else{
                		$SQL="SELECT Distinct(Currency)
    		  				FROM tblCountry WHERE Currency != '' 
    		  				ORDER BY Currency ASC";
  			 		$result=mysqli_query($insightDBLink,$SQL);
  			 		$i=0;
  			?>
  			 	<select name='Ccy' onChange='initRate()' class='W100B'>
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
              			if($Rate>0) echo $Rate; else echo "&nbsp";
              	   }else{ ?>
              			<input type='text' name='Rate' class='W50' onBlur=calLocal() value='<?php  echo $Rate; ?>'>
              	<?php  } ?>
              </td>
            </tr>
          </table>
          
          <?php // -----------------------------------------------------?>
		<?php // this is a javascript for checking/clearing all boxes.?>
		<?php // -----------------------------------------------------?>
		<script>			
			
          function CalTol(){
          	amt=0
          	<?php  for($i=1;$i<=$tol;$i++){ ?>
          		amt+=parseFloat(this.InputForm.Payment_<?php  echo $i; ?>.value);
			<?php  } ?>
			amt = Math.round(amt*100)/100;
			document.InputForm.ChqAmt.value = amt;
			document.InputForm.Local_Amt.value = "";
		} 
          </script>		  
		<?php // --------------------------------------------?>						
          <?php  if($StatusID=='H'){ ?>
          	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          	<tr><td height="10">&nbsp;</td></tr>
          	<tr><td width="200" valign="top"><span class="Title">Hold Reason :</span></td>
          	<td><font color="blue"><b><?php  echo str_replace("\r\n", "<br>", $HoldReason); ?></b></font></td>
          	</tr>
          	</table>
          <?php  } ?>  
        
       
       
       <?php 
         //=================================
          //modified by karen 2005-01-19 
          ?>   
          <?php  	
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy!=$PHP_AUTH_USER){ 
          	 	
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
          		if($VerifiedBy==$PHP_AUTH_USER){ 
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
          <?php  if($VerifiedBy){ ?>
          <p><p><font color="red"><b>Comments for verifier 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2005-01-19
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy!=$PHP_AUTH_USER){ 
          	 	if($Veri_Comments)
          			echo str_replace("\r\n", "<br>", $Veri_Comments);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($VerifiedBy==$PHP_AUTH_USER){ ?>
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
          //====================================
          //modified by karen 2005-01-19
          ?>
          <?php  if($VerifiedBy2){ ?>
          <p><p><font color="red"><b>Comments for verifier 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2005-01-19
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy2!=$PHP_AUTH_USER){ 
          	 	if($Veri_Comments2)
          			echo str_replace("\r\n", "<br>", $Veri_Comments2);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($VerifiedBy2==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments2' rows='2' cols='100'><?php echo $Veri_Comments2?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
<?php  } ?>
          
          <?php  if($VerifiedBy3){ ?>
          <p><p><font color="red"><b>Comments for verifier 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	//====================================
          	//modified by karen 2005-01-19
          	 if( (($Act=='view' || (!$FinVeri && !$Veri)) && !$New) || $FinVeri=='1' || $VerifiedBy3!=$PHP_AUTH_USER){ 
          	 	if($Veri_Comments3)
          			echo str_replace("\r\n", "<br>", $Veri_Comments3);
          	 	else echo "&nbsp";
          	 }else {?>
          		<?php  
          		//modified by karen 2004-10-18
          		if($VerifiedBy3==$PHP_AUTH_USER){ ?>
          			<textarea name='Veri_Comments3' rows='2' cols='100'><?php echo $Veri_Comments3?></textarea>
          		<?php  }else{ ?>
          			&nbsp;
          		<?php  } ?>
          	<?php  } 
          	//====================================
          	?>
          </td></tr></table>
<?php  } ?>
          <?php 
          //====================================
          ?>
          
          <?php  if($FinVerifiedBy){ ?>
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
          		if($FinVerifiedBy==$PHP_AUTH_USER){ ?>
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
          	}else if($Approver1==$PHP_AUTH_USER){
          ?>	
          		<textarea name='Appr1_Comments' rows='2' cols='100'><?php echo $Appr1_Comments?></textarea>
          <?php 	}else{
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
          ?>	
          		<textarea name='Appr2_Comments' rows='2' cols='100'><?php echo $Appr2_Comments?></textarea>
          <?php 	}else{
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
          ?>	
          		<textarea name='Appr3_Comments' rows='2' cols='100'><?php echo $Appr3_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>
          <?php  } ?>
       
       <?php  if($FinApprover){ ?>
          <p><font color="red"><b>Comments for financial approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($FinAppr_Comments){
          		echo str_replace("\r\n", "<br>", $FinAppr_Comments);
          	}else if($FinApprover==$PHP_AUTH_USER){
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
		  	    <?php  if($CEO_Approver){ 
				?>
          <p><font color="red"><b>Comments for CEO approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	
          	if($CEOAppr_Comments){
          		echo str_replace("\r\n", "<br>", $CEOAppr_Comments);
          	//modified by karen 2006-03-31		
          	}else if($CEO_Approver==$PHP_AUTH_USER){
          ?>	
          		<textarea name='CEOAppr_Comments' rows='2' cols='100'><?php echo $CEOAppr_Comments?></textarea>
          <?php 	}else{
        		echo "&nbsp;";
        	}
          ?> 	
	  </td></tr></table>

          <?php  } ?>

         <br><br>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
         <tr>
              <td colspan="2">
              <b>Spending authorization<br>
              ==================================================================</b>
              </td>
         </tr>
         </table>
         <?php  //modified by karen 2004-12-16 ?>
         
        <?php  //modified by karen 2005-01-18 ?> 
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $NoOfVerifier; ?></td>
            </tr>
        </table>
       <?php  //modified by karen 2005-01-18 ?> 
       
         
        <?php  //modified by Karen 2004-07-12 ?>
		<input type="hidden" name="VerBudg1" value='<?php echo $VerBudg1;?>'>
         <?php  if($VerifiedBy){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Verifier 1 : </td>
                <td height="19"><?php echo $StaffName[$VerifiedBy]?>
                  <?php 
                	
		  	echo "<font color='red'> ( ".$StatusName[$VerifiedStatus]." )</font>";
			
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($VerifiedDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $VerifiedDate?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-07-12 ?>
         
         <?php  //modified by Karen 2005-01-26 ?>
		 <input type="hidden" name="VerBudg2" value='<?php echo $VerBudg2;?>'>
         <?php  if($VerifiedBy2){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Verifier 2 : </td>
                <td height="19"><?php echo $StaffName[$VerifiedBy2]?>
                  <?php 
                	
		  	echo "<font color='red'> ( ".$StatusName[$VerifiedStatus2]." )</font>";
			
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($VerifiedDate2!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $VerifiedDate2?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
		 <input type="hidden" name="VerBudg3" value='<?php echo $VerBudg3;?>'>
         <?php  if($VerifiedBy3){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Verifier 3 : </td>
                <td height="19"><?php echo $StaffName[$VerifiedBy3]?>
                  <?php 
                	
		  	echo "<font color='red'> ( ".$StatusName[$VerifiedStatus3]." )</font>";
			
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($VerifiedDate3!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $VerifiedDate3?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2005-01-26 ?>
         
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
         
          
        <?php  //modified by karen 2004-09-23
         
        //modified by karen 2005-01-04
     	if( ($Act=='view' || (!$FinVeri && !$Veri)) && !$New){
     	
     ?>
    	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="200" height="25">No. of Approver :</td>
              <td height="25"> 
               <?php  echo $Approver; ?></td>
            </tr>
          </table>  
          <?php  
            if($Approver>=1){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='200' height='25'>Approver 1 : </td>";
              echo "<td>".$StaffName[$Approver1]." ";
              echo "<font color='red'> ( ".$StatusName[$Status1]." )</font>";
								
             echo "</td></tr>";
	     if($Status1!='W' && $Status1!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$Date1."<td></tr></table>";
	        			
	     }  
            }
              
            if($Approver>=2){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='200' height='25'>Approver 2 : </td>";
              echo "<td>".$StaffName[$Approver2]." ";
              echo "<font color='red'> ( ".$StatusName[$Status2]." )</font>";
	      echo "</td></tr>";
	      if($Status2!='W' && $Status2!='0'){
	      	echo "<tr><td width='200' height='25'>Action Date : </td>";
	      	echo "<td>".$Date2."<td></tr></table>";
	      }  
            }

            if($Approver==3){             
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='200' height='25'>Approver 3 : </td>";
              echo "<td>".$StaffName[$Approver3]." ";
              echo "<font color='red'> ( ".$StatusName[$Status3]." )</font>";
	      echo "</td></tr>";
	      if($Status3!='W' && $Status3!='0'){
	      	echo "<tr><td width='200' height='25'>Action Date : </td>";
	      	echo "<td>".$Date3."<td></tr></table>";
	      }  
            }
          ?>
     <?php 	
	}else{
     ?>
     
       <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="180" height="25">No. of Approver :</td>
              <td height="25"> 
              <?php 
              		if($Approver==1){
              			$chk_1="checked";
              			$chk_2="";
              			$chk_3="";
              		}else if($Approver==2){
              			$chk_2="checked";
              			$chk_1="";
              			$chk_3="";
              		}else if($Approver==3){
              			$chk_3="checked";
              			$chk_1="";
              			$chk_2="";
              		}
              			
              ?> 
                <input type="radio" name="Approver" value="1" 
      onClick="showapprover()" <?php  echo $chk_1; ?> <?php  if($FinVeri=='1') echo "disabled"; ?>>
                1 
                <input type="radio" name="Approver" value="2" 
      onClick="showapprover()" <?php  echo $chk_2; ?> <?php  if($FinVeri=='1') echo "disabled"; ?>>
                2 
                <input type="radio" name="Approver" value="3" 
      onClick="showapprover()" <?php  echo $chk_3; ?> <?php  if($FinVeri=='1') echo "disabled"; ?>>
                3 </td>
            </tr>
          </table>
          <DIV ID="approver1" STYLE="DISPLAY:BLOCK;">
					  <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td height="19">Approver 1 : 
				<!-- Ravi Rai Added for Budget Value -->
			<input type="hidden" name="BudgetTo1" value='<?php echo $AprBudg1;?>'>
			<!-- Ravi Rai Added for Budget Value -->
                  <input type="hidden" name="Approver1" value="<?php echo $Approver1?>">
                </td>
                <td height="19"> 
                  <?php  
                  
                  echo "<input type='text' class='W200' name='Approver1Name' size='10' maxlength='30' disabled value='$StaffName[$Approver1]'>"; 
                  ?>
                  <?php  
                  //modified by karen 2007-03-05 add CoCode
                  if($FinVeri!='1'){ ?>
                  <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver1Name&ID=Approver1&BudgetFldName=BudgetTo1&Type=CR&Tol=<?php echo $ChqAmt?>&Requester=<?php echo $Requester?>&CR_Ccy=<?php echo $tmp_Ccy?>&CoCode=<?php echo $CoEntity?>',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                  <?php  } ?>
                  
                  <?php 
                  //===================
                  //modified by karen 2005-01-04
                  if($FinVeri)  echo "<font color='red'> ( ".$StatusName[$Status1]." )</font>";
                  //===================
                  ?>
                  </td>
                <td height="19">&nbsp;</td>
            </tr>
            
            <?php 
	     //===================
             //modified by karen 2005-01-04
	     if($FinVeri){
	     	if($Status1!='W' && $Status1!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$Date1."<td></tr>";
	     	}
	     }	  
	     //===================
            ?>
          </table>
          </DIV>
          
          <DIV ID="approver2" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td >Approver 2 : 
				<input type="hidden" name="BudgetTo2" value='<?php echo $AprBudg2;?>'>
                  <input type="hidden" name="Approver2" value="<?php echo $Approver2?>">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver2Name' size='10' maxlength='30' disabled value='$StaffName[$Approver2]'>"; ?>
                <?php  
                 //modified by karen 2007-03-05 add CoCode
                if($FinVeri!='1'){ ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver2Name&ID=Approver2&BudgetFldName=BudgetTo2&Type=CR&Tol=<?php echo $ChqAmt?>&Requester=<?php $Requester?>&CR_Ccy==<?php echo $tmp_Ccy?>&CoCode=<?php echo $CoEntity?>',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  } ?>
                
                <?php 
                  //===================
                  //modified by karen 2005-01-04
                  if($FinVeri)  echo "<font color='red'> ( ".$StatusName[$Status2]." )</font>";
                  //===================
                  ?>
                </td>
              <td>&nbsp;</td>
            </tr>
            
            <?php 
	     //===================
             //modified by karen 2005-01-04
	     if($FinVeri){
	     	if($Status2!='W' && $Status2!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$Date2."<td></tr>";
	     	}
	     }	  
	     //===================
            ?>
          </table>
          </DIV>
          
          <DIV ID="approver3" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td >Approver 3 : 
				<input type="hidden" name="BudgetTo3" value='<?php echo $AprBudg3;?>'>
                  <input type="hidden" name="Approver3" value="<?php echo $Approver3?>">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver3Name' size='10' maxlength='30' disabled value='$StaffName[$Approver3]'>"; ?>
                <?php  
                //modified by karen 2007-03-05 add CoCode
                if($FinVeri!='1'){ ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver3Name&ID=Approver3&BudgetFldName=BudgetTo3&Type=CR&Tol=<?php echo $ChqAmt?>&Requester=<?php $Requester?>&CR_Ccy==<?php echo $tmp_Ccy?>&CoCode=<?php echo $CoEntity?>',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                <?php  } ?>
                
                 <?php 
                  //===================
                  //modified by karen 2005-01-04
                  if($FinVeri)  echo "<font color='red'> ( ".$StatusName[$Status3]." )</font>";
                  //===================
                  ?>
                </td>
              <td>&nbsp;</td>
            </tr>
            
             <?php 
	     //===================
             //modified by karen 2005-01-04
	     if($FinVeri){
	     	if($Status3!='W' && $Status3!='0'){
	     		echo "<tr><td width='200' height='25'>Action Date : </td>";
	     		echo "<td>".$Date3."<td></tr>";
	     	}
	     }	  
	     //===================
            ?>
          </table>
          </DIV>
<?php 
	}
     ?> 
     <?php  //modified by Karen 2004-09-22 ?>
     
      <?php  //modified by karen 2004-12-16 ?>
      
       <table width="100%" border="0" cellspacing="0" cellpadding="0">
       <tr>
          <td colspan="2" height="50"></td>
       </tr>
       <tr>
          <td colspan="2">
          <b>Payment authorization<br>
          ==================================================================</b>
          </td>
       </tr>
       </table>
       <?php  //modified by karen 2004-12-16 ?>
      
      <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($FinVerifiedBy){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Fin Verifier : </td>
                <td height="19"> 
                  <?php echo $StaffName[$FinVerifiedBy]?>
                  <?php 
                	echo "<font color='red'> ( ".$StatusName[$FinVerifiedStatus]." )</font>";
                	
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($FinVerifiedDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $FinVerifiedDate?><td>
              	<?php  } ?>
              </tr>
         </table>
         <?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
    
     
     <?php  //modified by karen 2004-11-26 
    if($FinApprover=='NA'){
    ?> 
     <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Fin Approver : </td>
                <td height="19"> 
                 (No need to select fin. approver)
                </td>
                <td height="19">&nbsp;</td>
                
              </tr>
              
               <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="200"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
             </tr>
         </table>   
    <?php  //modified by karen 2004-11-26 ?> 
     
     <?php  //modified by Karen 2004-09-20 ?>
<?php  }else if($FinApprover){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">Fin Approver : </td>
                <td height="19"> 
                    <?php 
                  //modified by karen 2007-07-19 #436
                  if($Act=='view' && $FinVeri=='1' && $New=='1'){
                  ?>
                  	<input type="hidden" name="Fin_Approver" value='<?php   echo $FinApprover; ?>'>
                  
                  
                  	<input type='text' class='W200' name='Fin_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $StaffName[$FinApprover]; ?>'>
        	        <a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Fin_ApproverName&ID=Fin_Approver&Type=CRF&Tol='+InputForm.ChqAmt.value+'&Requester=<?php echo $Requester?>&CR_Ccy=<?php echo $Ccy?>',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
                  <?php 	
                  }else{
                  
                       echo $StaffName[$FinApprover];
                  
                       echo "<font color='red'> ( ".$StatusName[$FinApprStatus]." )</font>";
		  
                  
                  }//end if-else?>
                  
                  
                  
                
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($FinApprDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $FinApprDate?><td>
              	<?php  } ?>
              </tr>
              
               <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="200"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
             </tr>
         
<?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
		<?php //RAVI RAI ADDED 10 Aug 2006?>
        <?php   if($CEO_Approver && ($Veri!='1' or ($Veri=='1' && $New!='1')) && ($FinVeri!='1' or ($FinVeri=='1' && $New!='1'))){ ?>
           <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="200" height="19">CEO Approver : </td>
                <td height="19"> 
                  <?php echo $StaffName[$CEO_Approver]?>
                  <?php 
                	echo "<font color='red'> ( ".$StatusName[$CEO_ApprStatus]." )</font>";
		   ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($CEO_ApprDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $CEO_ApprDate?><td>
              	<?php  } ?>
              </tr>
          </table>
          <?php  }else{ ?>
		  <?php //RAVI RAI ADDED 10 Aug 2006?> 
	<DIV ID="CEO_app" STYLE="DISPLAY:NONE;">
           <TABLE  width="100%">
          <tr>                 
                <td width="205" height="19">CEO Approver :
                <input type="hidden" name="CEO_Approver" value="">
                </td>
                <td height="19">&nbsp;
                <input type='text' class='W200' name='CEO_ApproverName' size='10' maxlength='30' disabled value="">
				<input type='hidden' class='W200' name='Hid_CEOName' size='10' maxlength='30' disabled value='<?php  echo $CEONameEnglish; ?>'>
				<input type='hidden' class='W200' name='Hid_CEOLogin' size='10' maxlength='30' disabled value='<?php  echo $CEO_Login; ?>'>
                </td>
                <td height="19">&nbsp;</td>
           </tr>
       	</TABLE>
	</DIV>
<?php  }//end if-else ?>
   
          <?php 
            //modified by karen 2004-09-23
            if($ProcessedBy){
          ?>  	
             <table width='100%' border='0' cellspacing='0' cellpadding='0'>
             <tr><td width='200' height='25'>Process By :</td>
             	<td height='25'>
             	 <?php 
                  //modified by karen 2007-07-23 #436
                  if($Act=='view' && $FinVeri=='1' && $New=='1'){
                 ?>
              		 <input type="hidden" name="Processor" value='<?php  echo $ProcessedBy; ?>'>
              		 <input type='text' class='W200' name='ProcessorName' size='10' maxlength='30' disabled value='<?php  echo $StaffName[$ProcessedBy]; ?>'>
                  	 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=InputForm&FieldName=ProcessorName&ID=Processor&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              
              <?php  }else{ 
                	echo $StaffName[$ProcessedBy]." "; 
              ?>  	
                	 <font color='red'> ( <?php  echo $StatusName[$ProcessStatus]; ?> )</font>
              <?php    }//end if-else ?>
                </td>
                </tr>
          <?php    
             //================================
             //modified by karen 2004-09-23 
             if($ProcessDate!='0000-00-00 00:00:00'){ 
         ?>
              	<tr><td width='200' height='25'>Process Date :</td>
              	<td height='25'><?php  echo $ProcessDate; ?>
              	</td><td height='25'></td></tr>
         <?php     }//end if ?>
             
              <tr><td width='200' height='25'>Payment Process By :</td>
              <td height='25'>
               <?php 
                  //modified by karen 2007-07-18 #436
                  if($Act=='view' && $FinVeri=='1' && $New=='1'){
               ?>
              		 <input type="hidden" name="Processor_2" value='<?php  echo $ProcessedBy_2; ?>'>
              		 <input type='text' class='W200' name='ProcessorName_2' size='10' maxlength='30' disabled value='<?php  echo $StaffName[$ProcessedBy_2]; ?>'>
                	 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=InputForm&FieldName=ProcessorName_2&ID=Processor_2&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
               <?php }else{
               		echo $StaffName[$ProcessedBy_2]; 
                 }//end if-else ?>
              </td></tr>
              </table>
<?php 
            }  
          ?>
          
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
          	<?php  //button(printbtn);  ?>
			
			<?php 
                		//modified by karen 2007-07-23 #436
                		if($Act=='view' && $FinVeri=='1' && $New=='1' && $StatusID=='VF')
                		echo "<input type=button value='Change fin. verifier' onclick='ChangeFinVeri();' class='W150'>";
			?>
			  <script>
	//	  function load() {
//var load = window.open('costR_Details_change.php','','scrollbars=no,menubar=no,height=300,width=500,resizable=yes,toolbar=no,location=no,status=no');
//}
/*
function OnButton2()
{
    document.InputForm.action = "costR_Details_change.php"
    document.InputForm.target = "_blank";    // Open in a new window
    document.InputForm.submit();             // Submit the page
    return true;
}
*/
</Script>
		<!--	  <a href='javascript:load()'><img src=buts.jpg border=0></a> -->
			  
		<!-- 
		<input type=hidden name=requests =<?php echo requests?>>
		<input type =hidden name=refNo =<?php echo refNo?>> 
		<INPUT type="button" value="Change Fun Verifier" name="button2 " onclick="return OnButton2();">
		-->
			<input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>

			<?php 
          	  if($Act=='view' && $StatusID=='S'){
            	  		if($Requester==$PHP_AUTH_USER){
            	  	 		//button(edit);
            	  	 		//button(submit); ?>
							<input type='button' value='Edit' onClick='javascript:edit();' class='W100'>
							<input type='button' value='Submit' onClick='javascript:GoToSubmit();' class='W100'>
<?php 
            	  		}
            	  
            	   //===================================
            	   //modifid by karen 2004-10-09
            	   }else if($Act=='view' && ($StatusID=='W'||$StatusID=='WF'||$StatusID=='WC')){
            	  		
            	  		//modifid by karen 2004-10-09
            	  		if(($Approver1==$PHP_AUTH_USER && $Status1=='W') || 
            	  		   ($Approver2==$PHP_AUTH_USER && $Status2=='W') || 
            	  		   ($Approver3==$PHP_AUTH_USER && $Status3=='W') ||
            	  		   ($FinAppr=='1' && $FinApprStatus=='WF')||
							($CeoAppr=='1' && $CEO_ApprStatus=='WC')){
            	  	 		//button(approve);
            	  	 		//button(hold); 
            	  	 		//button(deny); ?>
							<input type='button' value='Approve' onClick='javascript:approve();' class='W100'>
							<input type='button' value='Hold' onClick='javascript:hold();' class='W100'>
							<input type='button' value='Deny' onClick='javascript:deny();' class='W100'>

						
<?php 
            	  		}
            	   
            	   //===================================
            	   
            	   //===================================
            	   //modifid by karen 2004-10-09
            	   }else if($Act=='view' && $StatusID=='H'){
            	  		if(($Approver1==$PHP_AUTH_USER && $Status1=='H') || 
            	  		   ($Approver2==$PHP_AUTH_USER && $Status2=='H') || 
            	  		   ($Approver3==$PHP_AUTH_USER && $Status3=='H') ||
							($CeoAppr=='1' && $CEO_ApprStatus=='H')||
            	  		   ($FinAppr=='1' && $FinApprStatus=='H')){
            	  	 		//button(approve);
            	  	 		//button(deny); ?>
							<input type='button' value='Approve' onClick='javascript:approve();' class='W100'>
							<input type='button' value='Deny' onClick='javascript:deny();' class='W100'>
<?php 
            	  		}
            	   }else if(!$Act || $Act=='edit'){
            			//button(save);
            			//button(reset); ?>
						<input type='button' value='Save' onClick='javascript:save();' class='W100'>
						<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>

<?php 
            	   }
            	   
				   
            	  //======================================
            	   //modified by karen 2004-10-09
                  else if($Act=='view' && (($Veri=='1' && $StatusID=='V') || ($FinVeri=='1' && $StatusID=='VF') || ($CeoAppr=='1' && $StatusID=='WC'))){
                  	//button(verify);
                    //	button(deny); ?>
					<input type='button' value='Verify' onClick='javascript:verify();' class='W100'>
					<input type='button' value='Deny' onClick='javascript:deny();' class='W100'>

<?php 
                  }
                  //======================================
            	  
            	   //button(exitbtn); 
              ?>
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
                 <a href='javascript:exit2();'>Exit</a>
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
