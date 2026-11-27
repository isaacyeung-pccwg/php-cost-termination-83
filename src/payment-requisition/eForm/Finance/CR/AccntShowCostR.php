<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$Act = _request_function('Act');
$ID = _request_function('ID');
$ID_str = _request_function('ID_str');
$Pay_str = _request_function('Pay_str');
$OS_str = _request_function('OS_str');
  
  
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
  //modified by karen 2004-08-15 - add ChqDelivery and PmtReference
  if($Act && $Act!='save' && $Act!='add'){ //view mode or edit mode
  
  //modified by karen 2004-09-14 - add Attachment
  //modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
  //modified by karen 2004-10-18 - add all kind of comments
  //modified by karen 2004-11-3 - add attachment link
  //modified by karen 2004-11-25 - add FunVeri_NoDocReason, FinVeri_NoDocReason
  //modified by karen 2006-08-15 - add VoucherProcBy,VoucherProc,VoucherReference,ChqDelivery, ChqDeliverBy
  //modified by karen 2007-07-23 - InvoiceNo_Log
  	$SQL="SELECT
  		tblChqReq.InvoiceNo_Log,
  		tblChqReq.Attachment,FunVeri_Attachment, FinVeri_Attachment,
  		tblChqReq.Attachment_lnk,FunVeri_Attachment_lnk, FinVeri_Attachment_lnk,
  		tblChqReq.Veri_Comments, 
  		tblChqReq.Veri_Comments2, 
  		tblChqReq.Veri_Comments3, 
  		FinVeri_Comments, Appr1_Comments, Appr2_Comments, Appr3_Comments, FinAppr_Comments,     
  		tblChqReq.NoOfVerifier,
  		tblChqReq.VerifiedBy,
  		tblChqReq.VerifiedStatus,
  		tblChqReq.VerifiedDate,
  		tblChqReq.VerifiedBy2,
  		tblChqReq.VerifiedStatus2,
  		tblChqReq.VerifiedDate2,
  		tblChqReq.VerifiedBy3,
  		tblChqReq.VerifiedStatus3,
  		tblChqReq.VerifiedDate3,
  		tblChqReq.FinVerifiedBy,
  		tblChqReq.FinVerifiedStatus,
  		tblChqReq.FinVerifiedDate,
  		tblChqReq.FinApprover,
  		tblChqReq.FinApprStatus,
  		tblChqReq.FinApprDate,
  		tblChqReq.ChqDelivery,			
  		tblChqReq.PmtReference,			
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
  		tblChqReq.ProcessedBy_2, 
  		tblChqReq.ProcessDate,
  		tblChqReq.ProcessStatus,
  		tblChqReq.FormStatus,
  		tblChqReq.HoldReason,
  		tblChqReq.InvoiceAmt,
  		tblChqReq.PmtAfterOffset,
  		tblVendor.CoName AS VendorName,
  		tblChqReq.FunVeri_NoDocReason, tblChqReq.FinVeri_NoDocReason,
  		tblChqReq.VoucherProcBy,tblChqReq.VoucherProc,tblChqReq.VoucherReference,tblChqReq.ChqDelivery, tblChqReq.ChqDeliverBy
     		FROM tblChqReq
  		LEFT JOIN tblVendor ON tblVendor.ID=tblChqReq.Vendor
  		WHERE tblChqReq.ID='$ID'		
  			";
  	//echo $SQL;
  	$res=mysqli_query($insightDBLink,$SQL);
  	$row=mysqli_fetch_object($res);
  	
  	$CreatorID=$row->CreatedBy;
  	$ReqDate=$row->ReqDate;
  	$Requester=$row->Requester;
  	
  	//=================================
  	//modified by karen 2004-08-15
  	$SQL="SELECT Type FROM tblStaffInfo WHERE LoginName='$Requester'";
  	$type_res=mysqli_query($insightDBLink,$SQL);
  	$type_row=mysqli_fetch_object($type_res);
  	$Req_BDMType=$type_row->Type;
  	$ChqDelivery=$row->ChqDelivery;
  	$PmtReference=$row->PmtReference;
  	
  	//=====================================
  	//modified by karen 2006-08-15
  	$VoucherProcBy=$row->VoucherProcBy;
  	$VoucherProc=$row->VoucherProc;
  	$VoucherReference=$row->VoucherReference;
  	$ChqDelivery=$row->ChqDelivery;
  	$ChqDeliverBy=$row->ChqDeliverBy;
     	//=================================
  	  
  	//modified by karen 2004-10-14
  	$InvoiceAmt=$row->InvoiceAmt;
  	$PmtAfterOffset=$row->PmtAfterOffset;
  	  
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
  	$ProcessedBy_2=$row->ProcessedBy_2;
  	$ProcessStatus=$row->ProcessStatus;
  	$ProcessDate=$row->ProcessDate;
  	$StatusID=$row->FormStatus;
  	$HoldReason=$row->HoldReason;
  	$NoOfVerifier=$row->NoOfVerifier;
  	$VerifiedStatus=$row->VerifiedStatus;
  	$VerifiedDate=$row->VerifiedDate;
  	$VerifiedStatus2=$row->VerifiedStatus2;
  	$VerifiedDate2=$row->VerifiedDate2;
  	$VerifiedStatus3=$row->VerifiedStatus3;
  	$VerifiedDate3=$row->VerifiedDate3;
  	$FinVerifiedStatus=$row->FinVerifiedStatus;
  	$FinVerifiedDate=$row->FinVerifiedDate;
  	$FinApprStatus=$row->FinApprStatus;
  	$FinApprDate=$row->FinApprDate;
  	
  	if($Rate>0){
  		$Local_Amt=$ChqAmt*$Rate;
  		$Local_Amt=number_format($Local_Amt,2,".",NULL);
  	}
  	else $Local_Amt=$ChqAmt;
  	
  	//=======================
  	//modified by karen 2004-10-19
  	//modified by karen 2004-10-18
  	$Veri_Comments=$row->Veri_Comments;
  	$Veri_Comments2=$row->Veri_Comments2;
  	$Veri_Comments3=$row->Veri_Comments3;
  	$FinVeri_Comments=$row->FinVeri_Comments;
  	$Appr1_Comments=$row->Appr1_Comments;
  	$Appr2_Comments=$row->Appr2_Comments;
  	$Appr3_Comments=$row->Appr3_Comments;
  	$FinAppr_Comments=$row->FinAppr_Comments;
  	$VerifiedBy=$row->VerifiedBy;
  	$VerifiedBy2=$row->VerifiedBy2;
  	$VerifiedBy3=$row->VerifiedBy3;
  	$FinVerifiedBy=$row->FinVerifiedBy;
  	$FinApprover=$row->FinApprover;
  	//=======================
  	
  	//=======================
  	//modified by karen 2004-09-14
  	$Attachment=$row->Attachment;
  	$FunVeri_Attachment=$row->FunVeri_Attachment;
  	$FinVeri_Attachment=$row->FinVeri_Attachment;
  	//=======================
  	
  	//===================================
  	//modified by karen 2004-11-03
  	$Attachment_lnk=$row->Attachment_lnk;
  	$FunVeri_Attachment_lnk=$row->FunVeri_Attachment_lnk;
  	$FinVeri_Attachment_lnk=$row->FinVeri_Attachment_lnk;
  	//===================================
  	
  	//====================================
  	//modified by karen 2004-11-25
  	$FunVeri_NoDocReason=$row->FunVeri_NoDocReason;
  	$FinVeri_NoDocReason=$row->FinVeri_NoDocReason;
  	//====================================
  	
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
  		$View_PtnrPayLogID[]=$cir_row->PtnrPayLogID;
  		//$InvoiceNo=$cir_row->InvoiceNo;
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
        $table_str = '';
  		if($UserType=='CA') $table_str="tblInvoicePayment";
        	else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        	else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";

            if ($table_str) {
                $SQL="SELECT $table_str.ID, ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  			FROM tblChqReqOffset
  			LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  			LEFT JOIN tblDebtor on tblDebtor.ID=$table_str.DebtorID
  			WHERE ChqReqID='$ID'";
                //echo "<BR>".$SQL;
                $db_result=mysqli_query($insightDBLink,$SQL);
                $number=mysqli_num_rows($db_result);
                while($db_row=mysqli_fetch_object($db_result)){
                    $View_OffSetAmt[]=$db_row->OffSetAmt;
                    $View_DebtorName[]=$db_row->CoName;
                }//end while

                if(!$offset_number) $offset_number=$number;
            }

  	}
  	//end edit by karen - 14-8-03
  	////////////////////////////////
  	
  }//end if view mode or edit mode
  
  //=====================================
  //Add mode
  //=====================================
  if($Act=='add'){
  	
  	//Get ID from tblVendor
  	$SQL="SELECT ID FROM tblVendor where CoName='$Vendor'"; 
  	$res=mysqli_query($insightDBLink,$SQL);
  	$num=mysqli_num_rows($res);
  	if($num){
  	  $row=mysqli_fetch_object($res);
   	  $vendorID=$row->ID;
   	  
     }else{  // not in list, insert into tblVendor
       $SQL="INSERT INTO tblVendor SET CoName='$Vendor'";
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
  			PayMethod='$PayMethod',
  			PayDesc='$PayDesc',
  			NoOfApprover='$Approver',
  			Approver1='$Approver1',
  			Approver2='$Approver2',
  			Approver3='$Approver3', 
  			FormStatus='S'
  		";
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
				InvoiceNo='$InvoiceNo',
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
  	$SQL="SELECT ID FROM tblVendor where CoName='$Vendor'"; 
  	$res=mysqli_query($insightDBLink,$SQL);
  	$num=mysqli_num_rows($res);
  	if($num){
  	  $row=mysqli_fetch_object($res);
   	  $vendorID=$row->ID;
   	  
     }else{  // not in list, insert into tblVendor
       $SQL="INSERT INTO tblVendor SET CoName='$Vendor'";
   	  mysqli_query($insightDBLink,$SQL);  
   	  
   	  $SQL = "SELECT Max(ID) AS ID FROM tblVendor";
          $result=mysqli_query($insightDBLink,$SQL);
          $IDrow=mysqli_fetch_object($result);
          $vendorID=$IDrow->ID;
   	}  
  	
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
  			PayMethod='$PayMethod',
  			PayDesc='$PayDesc',
  			NoOfApprover='$Approver',
  			Approver1='$Approver1',
  			Approver2='$Approver2',
  			Approver3='$Approver3', 
  			FormStatus='S'
  		WHERE ID='$ID'
  		";
  	if(!mysqli_query($insightDBLink,$SQL)) echo "Update record error!";
  	else {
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
					InvoiceNo='$InvoiceNo',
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
  
?>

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

function submit(){
	this.InputForm.action="CostR_Submit.php";
	this.InputForm.submit();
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

//-->
</script>

<TITLE>Payment Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">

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
<form name="InputForm" action="CostR_Details.php" method="post">
<input type='hidden' name='Act' value='<?php  echo $Act; ?>'>
<input type='hidden' name='ID' value='<?php  echo $ID; ?>'>
<input type='hidden' name='Frm' value='<?php  echo $Frm; ?>'>
<?php  if($Act!='add' && $Act!='save'){?>
    <table width="760" border="0" cellspacing="0" cellpadding="0">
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
          </table>
          <hr size="1" noshade>
        </td>
      </tr>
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
				$tmp_ID=explode("/",$ID_str);
				$tol=sizeof($tmp_ID);
				$tmp_OS=explode("/",$OS_str);
				$tmp_Pay=explode("/",$Pay_str);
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
      					LEFT JOIN tblSale ON tblSale.CircuitID=tblPtnrPayment_Log.CircuitID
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
              			<input type='text' name='Rate' class='W50' onBlur=calLocal() value='<?php  if($Rate>0)echo $Rate; ?>' <?php  if(!$Ccy) echo "disabled"; ?>>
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
			
			appr1name=this.InputForm.Approver1Name.value;
  			appr2name=this.InputForm.Approver2Name.value;
  			appr3name=this.InputForm.Approver3Name.value;
  
  			var no;
	  
			for (i=0;i<3;i++){
    				if (document.InputForm.Approver[i].checked == true) {
      				no=i+1;
    				}
  			}
  
  			if(InputForm.DueDate.value.length==0){
      			alert("Payment due date missing.");
  			}
  			else if(this.InputForm.Local_Amt.value.length==0){
    				alert("Local Amount missing!");
  			}
  			else if(this.InputForm.Ccy.value==this.InputForm.Local_Ccy.value){
	    			alert("Foreign currency can not be the same as local currency!");
  			}	
  			else if(this.InputForm.PayMethod.value==3 && this.InputForm.PayDesc.value.length==0){
  				alert("Please input others payment method!");
  			}
  			<?php  for($i=1;$i<=$tol;$i++){ ?>
  				else if(document.all['Justify_<?php  echo $i; ?>'].style.display=="block" &&
					this.InputForm.Justification_<?php  echo $i; ?>.value==""){
						alert("Justificatin of item <?php  echo $i; ?> missing");
				}
  			<?php  } ?>
			else if (this.InputForm.Approver1Name.value.length == 0) {
  	  			alert("Please select an approver for Approver 1!");
  			}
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
      				this.InputForm.submit();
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
    	 			this.InputForm.submit();
  			}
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
                  if($Ccy) echo $Ccy;
                  else echo $LocalCcy[$Requester];
                   
                   echo " ".number_format($InvoiceAmt,2);
                ?>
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
                		echo " ".$ChqAmt;
                		echo "</b></font>";
                   }else{
                ?>
                	<input type='text' name='ChqAmt' class='W100' value="<?php  echo $ChqAmt; ?>" disabled >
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
                		echo $Vendor;
                   }else{
                ?>
                	<input type='text' name='Vendor' class='W250' value='<?php  echo $Vendor; ?>'>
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
              <td width="200">Invoice number :</td>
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
        	<TD width="200">Supporting Doc. :</TD>
       		 <td colspan="3">
       		 <?php  if($Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment)."')>$Attachment</a>"; 
       		 
       		    } 
       		 ?>
       		 
       		 <?php  if($Attachment_lnk) { 
       		 	if($Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment_lnk)."')>$Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
           
           <?php  //modified by karen 2004-11-3 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. by Verifier :</TD>
       		 <td colspan="3">
       		 <?php  if($FunVeri_Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FunVeri_Attachment)."')>$FunVeri_Attachment</a>"; 
       		 
       		    } 
       		 ?>
       		 
       		 <?php  if($FunVeri_Attachment_lnk) { 
       		 	if($FunVeri_Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($FunVeri_Attachment_lnk)."')>$FunVeri_Attachment_lnk</a> (slave)"; 
       		    } 
       		 ?>
       		 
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
           <?php  //modified by karen 2004-11-3 ?> 
          </table>
          
          
           <?php 
          //==================================
          //modified by karen 2004-08-15
          //modified by karen 2006-08-15
          
          $SQL="SELECT Type FROM tblStaffInfo WHERE LoginName='$Requester'";
  	  $type_res=mysqli_query($insightDBLink,$SQL);
  	  $type_row=mysqli_fetch_object($type_res);
  	  $Req_BDMType=$type_row->Type;
          ?>
           <p><p>
           <table width="100%" border="0" cellspacing="0" cellpadding="5">
            <tr> 
              <td width=300><font size=2><b>(1) Payment voucher processed by: </b></font></td>
              <td>
              <?php 
	      	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname
	      		FROM tblStaffInfo
  			WHERE LoginName='$VoucherProcBy'";
  		$vp_res=mysqli_query($insightDBLink,$SQL);
  		$vp_row=mysqli_fetch_object($vp_res);
  		if($VoucherProcBy){
  			$vp_name=$vp_row->StaffNameLast.", ".$vp_row->StaffNameFirst;
  			if($vp_row->StaffNickname) $vp_name .= ", ".$vp_row->StaffNickname; 
		}
		echo $vp_name;
	      ?>
	      </td>
            </tr>
            <tr> 
              <td width=300><font size=2><b>Payment Voucher Process Date :</b></font></td>
              <td>
               <?php if($VoucherProc!='0000-00-00') echo $VoucherProc; ?>
              </td>
            </tr>
             <tr> 
              <td><font size=2><b>Voucher Ref. :</b></font></td>
              <td><?php  echo $VoucherReference;?></td>
            </tr>
            <tr> 
              <td>&nbsp</td>
              <td>&nbsp</td>
            </tr>
            <tr> 
              <td width=300><font size=2><b>(2) Cheque Deliver By :</b></font></td>
              <td>
              <?php 
	      	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname
	      		FROM tblStaffInfo
  			WHERE LoginName='$ChqDeliverBy'";
  		$cd_res=mysqli_query($insightDBLink,$SQL);
  		$cd_row=mysqli_fetch_object($cd_res);
  		if($ChqDeliverBy){
  			$cd_name=$cd_row->StaffNameLast.", ".$cd_row->StaffNameFirst;
  			if($cd_row->StaffNickname) $cd_name .= ", ".$cd_row->StaffNickname; 
	      	}
	      ?>
	      <?php  echo $cd_name; ?>
              </td>
            </tr>
            <tr> 
              <td width=200><font size=2><b>Cheque Delivery Date : </b></font></td>
              <td>
              <?php  if($ChqDelivery!='0000-00-00') echo $ChqDelivery;?>
	      </td>
            </tr>
            <tr> 
              <td><font size=2><b>Payment Ref. : </b></font></td>
              <td><?php  echo $PmtReference;?></td>
            </tr>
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
          	//=================================
          ?>
            
          
           <?php //modified by karen 2004-10-18 ?>   
          <?php  if($VerifiedBy){ ?>
          <p><p><font color="red"><b>Comments for verifier 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	
          	if($Veri_Comments)
          			echo str_replace("\r\n", "<br>", $Veri_Comments);
       	 	else echo "&nbsp";
       	 ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php //modified by karen 2004-10-18 ?>   
          <?php  if($VerifiedBy2){ ?>
          <p><p><font color="red"><b>Comments for verifier 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	
          	if($Veri_Comments2)
          			echo str_replace("\r\n", "<br>", $Veri_Comments2);
       	 	else echo "&nbsp";
       	 ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php //modified by karen 2004-10-18 ?>   
          <?php  if($VerifiedBy3){ ?>
          <p><p><font color="red"><b>Comments for verifier 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          
          <?php  	
          	if($Veri_Comments3)
          			echo str_replace("\r\n", "<br>", $Veri_Comments3);
       	 	else echo "&nbsp";
       	 ?>
          </td></tr></table>
          <?php  } ?>
          
           <?php  if($FinVerifiedBy){ ?>
          <p><font color="red"><b>Comments for fin. verifier</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          <?php  	if($FinVeri_Comments)
          			echo str_replace("\r\n", "<br>", $FinVeri_Comments);
          	 	else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
          <?php  if($Approver1){ ?>
          <p><font color="red"><b>Comments for approver 1</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	if($Appr1_Comments)
          		echo str_replace("\r\n", "<br>", $Appr1_Comments);
          	else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php  if($Approver2){ ?>
          <p><font color="red"><b>Comments for approver 2</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
          <tr><td>
          <?php  	if($Appr2_Comments)
          		echo str_replace("\r\n", "<br>", $Appr2_Comments);
          	else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
          
          <?php  if($Approver3){ ?>
          <p><font color="red"><b>Comments for approver 3</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          <?php  	if($Appr3_Comments)
          		echo str_replace("\r\n", "<br>", $Appr3_Comments);
          	 else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
         <?php //modified by karen 2004-10-18 ?>
       
       <?php  if($FinApprover){ ?>
          <p><font color="red"><b>Comments for finanical approver</font>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
           <tr><td>
          <?php  	if($FinAppr_Comments)
          		echo str_replace("\r\n", "<br>", $FinAppr_Comments);
          	 else echo "&nbsp";
          ?>
          </td></tr></table>
          <?php  } ?>
         <?php //modified by karen 2004-10-18 ?>
         
         
         
         
          <?php  //modified by karen 2004-12-16 ?>
           <table width="100%" border="0" cellspacing="0" cellpadding="0">
             <tr>
             <td colspan="2">
             <b>Spending Authorization<br>
             ==================================================================</b>
             </td>
             </tr>
           </table>
           <?php  //modified by karen 2004-12-16 ?>
          
           <?php  //modified by karen 2005-01-19 ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $NoOfVerifier; ?></td>
            </tr>
          </table>  
        <?php  //modified by karen 2005-01-19 ?>
        
           <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($VerifiedBy){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Verifier 1: </td>
                <td height="19"> 
                  <?php echo $StaffName[$VerifiedBy]?>
                  <?php 
	                if($VerifiedStatus) echo "<font color='red'> ($StatusName[$VerifiedStatus])</font>";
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
         <?php  //end modified by karen 2004-09-20 ?>
         
         <?php  if($VerifiedBy2){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Verifier 2: </td>
                <td height="19"> 
                  <?php echo $StaffName[$VerifiedBy2]?>
                  <?php 
	                if($VerifiedStatus2) echo "<font color='red'> ($StatusName[$VerifiedStatus2])</font>";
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
         
         <?php  if($VerifiedBy3){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Verifier 3: </td>
                <td height="19"> 
                  <?php echo $StaffName[$VerifiedBy3]?>
                  <?php 
	                if($VerifiedStatus3) echo "<font color='red'> ($StatusName[$VerifiedStatus3])</font>";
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
        
       
          
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Approver :</td>
              <td height="25"> 
               <?php  echo $Approver; ?></td>
            </tr>
          </table>  
          <?php  
            if($Approver>=1){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Approver 1 : </td>";
              echo "<td>".$StaffName[$Approver1]." ";
              if($Status1) echo "<font color='red'> ($StatusName[$Status1])</font>";
                 
             echo "</td></tr>";
	      if($Status1!='W' && $Status1!='0'){
	        	echo "<tr><td width='175' height='25'>Action Date : </td>";
	        	echo "<td>".$Date1."<td></tr></table>";
	        			
	      	}  
            }
              
            if($Approver>=2){
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Approver 2 : </td>";
              echo "<td>".$StaffName[$Approver2]." ";
              
              if($Status2) echo "<font color='red'> ($StatusName[$Status2])</font>";
              
              echo "</td></tr>";
	      	if($Status2!='W' && $Status2!='0'){
	        	echo "<tr><td width='175' height='25'>Action Date : </td>";
	        	echo "<td>".$Date2."<td></tr></table>";
	      	}  
            }

            if($Approver==3){             
              echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'>";
              echo "<tr><td width='175' height='25'>Approver 3 : </td>";
              echo "<td>".$StaffName[$Approver3]." ";
              if($Status3) echo "<font color='red'> ($StatusName[$Status3])</font>";
              	echo "</td></tr>";
	      	if($Status3!='W' && $Status3!='0'){
	        	echo "<tr><td width='175' height='25'>Action Date : </td>";
	        	echo "<td>".$Date3."<td></tr></table>";
	      	}  
            }
          ?>
          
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
         <?php  if($FinVerifiedBy){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Fin Verifier *: </td>
                <td height="19"> 
                  <?php echo $StaffName[$FinVerifiedBy]?>
                  <?php 
                	
                	if($FinVerifiedStatus) echo "<font color='red'> ($StatusName[$FinVerifiedStatus])</font>";
                	
                	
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
         
         
                 <?php  //modified by Karen 2004-09-20 ?>
         <?php  if($FinApprover){ ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <tr> 
                <td width="175" height="19">Fin Approver *: </td>
                <td height="19"> 
                  <?php echo $StaffName[$FinApprover]?>
                  <?php 
                	if($FinApprStatus) echo "<font color='red'> ($StatusName[$FinApprStatus])</font>";
                
                	
                 ?>
                </td>
                <td height="19">&nbsp;</td>
                <?php  if($FinApprDate!='0000-00-00 00:00:00'){?>
                	<tr><td width='175' height='25'>Action Date : </td>
	        	<td><?php echo $FinApprDate?><td>
              	<?php  } ?>
              </tr>
              
              <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="175"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
               </tr>
         </table>
<?php  } ?>
         <?php  //end modified by karen 2004-09-20 ?>
         
          
          
          <?php  if($ProcessedBy){ ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="175" height="19">
			 Process By :</td>
              <td><div align="left">
              		<?php  echo $StaffName[$ProcessedBy];
              		   if($ProcessStatus) echo "<font color='red'> ($StatusName[$ProcessStatus])</font>";
              		?>
              	  </div>
              </td>
            </tr>           
            <tr>
              <td width="175" height="19">
			 Process Date :</td>
              <td><div align="left">
              		<?php  echo $ProcessDate;?>
              	  </div>
              </td>
            </tr>    
            
            <tr>
                <td width="175" height="19">Payment Processor *: 
                  
                </td>
                <td height="19">
                <?php echo $StaffName[$ProcessedBy_2];?>
                </td>
            </tr>       
              
          </table>
          <?php  } ?>
          
          
          <BR>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="175" height="19">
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
          	  /* if($Act=='view' && $StatusID=='S'){
            	  		if($Requester==$PHP_AUTH_USER){
            	  			button(printbtn); 
            	  	 	//	button(edit);
            	  	 	//	button(submit);
            	  		}
            	   }else if($Act=='view' && $StatusID=='W'){
            	  		if(($Approver1==$PHP_AUTH_USER && $Status1=='W') || 
            	  		   ($Approver2==$PHP_AUTH_USER && $Status2=='W') || 
            	  		   ($Approver3==$PHP_AUTH_USER && $Status3=='W')){
            	  		   	button(printbtn); 
            	  	 	//	button(approve);
            	  	 	//	button(deny);
            	  		}
            	   }else if($Act=='view' && $StatusID=='A'){
            	  		if($processor){
            	  		   	button(printbtn); 
            	  	 	//	button(preproc);
            	  	 	//	button(deny);
            	  	 	//	button(cancel);
            	  		}else{
            	  			button(printbtn); 
            	  		}
            	   }else if($Act=='view' && $StatusID=='R'){
            	  		if($processor){
            	  		   	button(printbtn); 
            	  	 	//	button(undopp);
            	  	 	//	button(deny);
            	  	 	//	button(cancel);
            	  		}else{
            	  			button(printbtn); 
            	  		}
            	   }else if(!$Act || $Act=='edit'){
            			//button(save);
            		//	button(reset);
            	   }
                */
            	   //button(printbtn); 
            	   //button(exitbtn); 
              ?>
			  <input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>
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
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php 
	  	 }
	  ?>
<?php  } ?>

</form>
</CENTER>
</BODY>
</HTML>



