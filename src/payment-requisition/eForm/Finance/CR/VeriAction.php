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
  
$ID = _request_function('ID');
$Verifier = _request_function('Verifier');
$Frm = _request_function('Frm');
$approw = _request_function('approw');
$FinVeri = _request_function('FinVeri');
$Action = _request_function('Action');
$okay = _request_function('okay');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";
$Attachment_lnk = _request_function('Attachment_lnk');
$Fin_Approver = _request_function('Fin_Approver');
$Processor = _request_function('Processor');
$Processor_2 = _request_function('Processor_2');
$CFO_Approver = _request_function('CFO_Approver');
$NoDocReason = _request_function('NoDocReason');
$supt_doc = _request_function('supt_doc');
$Veri_Comments = _request_function('Veri_Comments');
$Veri_Comments2 = _request_function('Veri_Comments2');
$Veri_Comments3 = _request_function('Veri_Comments3');
$Approver = _request_function('Approver');
$Approver1 = _request_function('Approver1');
$Approver2 = _request_function('Approver2');
$Approver3 = _request_function('Approver3');
$CEO_Approver = _request_function('CEO_Approver');
$Old_InvoiceNo = _request_function('Old_InvoiceNo');
$InvoiceNo = _request_function('InvoiceNo');
$FinVeri_Comments = _request_function('FinVeri_Comments');
$OffSet = _request_function('OffSet');
$PayMethod = _request_function('PayMethod');
$PayDesc = _request_function('PayDesc');
$ChqAmt = _request_function('ChqAmt');
$PmtAfterOffset = _request_function('PmtAfterOffset');
//$UploadAttach
//$Attachment
//$UploadLink
//$Options_
$Appr1_Comments = _request_function('Appr1_Comments');
$Appr2_Comments = _request_function('Appr2_Comments');
$Appr3_Comments = _request_function('Appr3_Comments');
$FinAppr_Comments = _request_function('FinAppr_Comments');
$CFO_Radio = _request_function('CFO_Radio');
$message = _request_function('message');
$select_str = '';
$offset_number = _request_function('offset_number');
$err = _request_function('err');
$total = _request_function('total');
$subject = _request_function('subject');
$row_num = _request_function('row_num');
$table_str = _request_function('table_str');

 //echo "<BR>ChqAmt=".$ChqAmt;
 //echo "<BR>PmtAfterOffset=".$PmtAfterOffset;
 
 //echo "<BR>Approver=".$Approver;
 
  //modified by karen 2004-09-22
  $file_dir="/Attachment";
  
   //Check user's group
  $SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$PHP_AUTH_USER'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($row->StaffRegionID); //file in /phpInc/function.inc.php


   // ======= Added (26 Jan 2003) By Desmond  ========= //
// Get BtNA Product List (26 Jan 2003) By Desmond
$SQL = "SELECT * FROM tblProduct WHERE type='BTNA'";
$btnaprodrs = mysqli_query($insightDBLink,$SQL);
while($btnaprodrow=mysqli_fetch_object($btnaprodrs)){
        $btnaProd[]=$btnaprodrow->ID;
}

function isBtNAProd($inID){
	return btNAProd($inID);
}

?>
<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<?php   
  
  //modified by karen 2007-07-19 #436
  if($FinVeri=='1'){
	  $SQL="UPDATE tblChqReq set
	  	FinApprover='$Fin_Approver',
	  	ProcessedBy='$Processor',
	  	ProcessedBy_2='$Processor_2'
	  	WHERE ID='$ID'";
	if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>Error! Cannot change fin approver, processor or payment processor!!";	  
  }//end if
  
  
  // get action date
  $date=date("Y-m-d H:i:s");
  // get the all info 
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
    
    //=================================
    //modified by karen 2004-09-22
    /*
    $Approver=$matchrow->NoOfApprover;
    $Approver1=$matchrow->Approver1;
    $Approver2=$matchrow->Approver2;
    $Approver3=$matchrow->Approver3;
    */
    $Fin_Verifier=$matchrow->FinVerifiedBy; 
    
    //modified by karen 2004-12-16
    $FinApprover=$matchrow->FinApprover;
	$CEOApprover=$matchrow->CEOApprover;	//RAVI RAI ADDED 7 AUG 2006
    //=================================
    
    //========================================
    //modified by karen 2005-01-19
    $VerifiedBy=$matchrow->VerifiedBy;
    $VerifiedStatus=$matchrow->VerifiedStatus;
    $VerifiedBy2=$matchrow->VerifiedBy2;
    $VerifiedStatus2=$matchrow->VerifiedStatus2;
    $VerifiedBy3=$matchrow->VerifiedBy3;
    $VerifiedStatus3=$matchrow->VerifiedStatus3;
    //========================================
   
    $requester=$matchrow->Requester;
    $CRRefNo=$matchrow->CRRefNo;
    $ReqDate=$matchrow->ReqDate;
    $formtype=$matchrow->Type;
    
    
    
    $PurchaseID=$matchrow->PurchaseType;
    $PurchaseType=$matchrow->ACName; //for cost and general only
    
    $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo
       	LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
       	WHERE LoginName='$approw->Requester'";
    $ccy_result=mysqli_query($insightDBLink,$SQL);
    $ccy_row=mysqli_fetch_object($ccy_result);
    if($matchrow->Ccy=='') $Ccy=$ccy_row->Ccy;
    else $Ccy=$matchrow->Ccy;
    
   //modified by karen 2004-10-14
   // $ChqAmt=$matchrow->ChqAmt;
    $Description=$matchrow->Description;
    $Vendor=$matchrow->VendorName;
    $Payee=$matchrow->Payee;
    $DueDate=$matchrow->DueDate;
    $CircuitInfo=$matchrow->CircuitInfo;
    
    
  
    
    // get requester location currency
   $SQL="SELECT tblCountry.Currency AS Ccy FROM tblStaffInfo LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID WHERE LoginName='$requester'";
   $ccy_result=mysqli_query($insightDBLink,$SQL);
   $ccy_row=mysqli_fetch_object($ccy_result);

    
   

// prepare the amount from different curreccy


  

    
  if(trim($Action)=='veri'){
    if(EmailToReq('verified')){
	
	// KIT CHU 2011-03-24
	if ($CFO_Radio) {
		$SQL="UPDATE tblChqReq SET CFOApprover='$CFO_Approver' WHERE ID=".$ID;
		$list_res=mysqli_query($insightDBLink,$SQL);
	}
    	
    	
   //===============================
   //modified by karen 2005-01-19
   if(!$FinVeri && $VerifiedBy==$PHP_AUTH_USER){
   	$SQL="SELECT Count(*) as num FROM tblCRVeri_CheckList where Active=1";
   	$list_res=mysqli_query($insightDBLink,$SQL);
   	$list_row=mysqli_fetch_object($list_res);
   	$list_num=$list_row->num;
   	
  	//modified by karen 2009-04-02 #1855 remove checklist first
  	$SQL="delete from tblCRXVeriChecklist where ChqReqID='$ID'";
  	if(!mysqli_query($insightDBLink,$SQL)) echo "<br>Delete tblCRXVeriChecklist error!";
  
  
   	for($k=1;$k<=$list_num;$k++){
   		$Options="Options_".$k;
${$Options} = $_POST[$Options] ?? "";
   		$Options=${$Options};
   		
   		$SQL="INSERT INTO tblCRXVeriChecklist 
   			SET ChqReqID='$ID',
   			ChecklistID='$k',
   			Options='$Options'";
   		//echo "<BR>".$SQL;
   		if(!mysqli_query($insightDBLink,$SQL)) echo "INSERT into tblCRXVeriChecklist ERROR - ChecklistID : ".$k;
   	}
   }//end if
   //===================================
    	
   //===================================
   //modified by karen 2004-09-22 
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
	
	if($FinVeri=='1'){
		if($userfile_name && !$err) $Attach = "FinVeri_Attachment='$userfile_name', ";
		else $Attach="";
		
		//modified by karen 2004-11-2
		$Attach_lnk="FinVeri_Attachment_lnk='$Attachment_lnk', ";
		
		//modified by karen 2004-11-19
		$NoDocReason=" FinVeri_NoDocReason='$NoDocReason', ";
	}else{
		//======================================
		//modified by karen 2005-01-19
		//only check attachment for 1st verifier
		if($VerifiedBy==$PHP_AUTH_USER){
			if($userfile_name && !$err) $Attach = "FunVeri_Attachment='$userfile_name', ";
			else $Attach="";
		
			//modified by karen 2004-11-2
			$Attach_lnk="FunVeri_Attachment_lnk='$Attachment_lnk', ";
		
			//modified by karen 2004-11-19
			$NoDocReason=" FunVeri_NoDocReason='$NoDocReason', ";
		}//end if
		//======================================
	}
	
	
	if($userfile_name) $tmp_Attach=$userfile_name;
	else if($supt_doc) $tmp_Attach=$supt_doc;
	else $tmp_Attach="";
   //===================================	
    	
    	
      $SQL="UPDATE tblChqReq SET "; 
      
      //==============================
      //modified by karen 2004-12-16
      if(!$FinVeri){
      	
      	//===================================
      	//modified by karen 2005-01-19
      	//it is functional verifier
      	if($VerifiedBy==$PHP_AUTH_USER){ //1st verifier
      		
      		//echo "<BR>into 1st verifier....";
      		$SQL.="Veri_Comments='$Veri_Comments', VerifiedStatus='F', VerifiedBy='$PHP_AUTH_USER', 
      		VerifiedDate='$date', ";
      		
      		if($VerifiedBy2 && !$VerifiedStatus2) $SQL.="VerifiedStatus2='V', FormStatus='V', ";
      		else if($VerifiedBy3 && !$VerifiedStatus3) $SQL.="VerifiedStatus3='V', FormStatus='V', ";
      		else $SQL.="FormStatus='W', Status1='W', ";
      		
      		$SQL .= "$Attach_lnk ";
      		$SQL .= "$Attach ";
      		$SQL .= "$NoDocReason ";
     
      	
	}else if($VerifiedBy2==$PHP_AUTH_USER){ //2nd verifier
		$SQL.="Veri_Comments2='$Veri_Comments2', VerifiedStatus2='F', VerifiedBy2='$PHP_AUTH_USER', 
      		VerifiedDate2='$date', ";
      		
      		if($VerifiedBy3 && !$VerifiedStatus3) $SQL.="VerifiedStatus3='V', FormStatus='V', ";
      		else $SQL.="FormStatus='W', Status1='W', ";
	
	}else if($VerifiedBy3==$PHP_AUTH_USER){ //3rd verifier
		$SQL.="Veri_Comments3='$Veri_Comments3', VerifiedStatus3='F', VerifiedBy3='$PHP_AUTH_USER', 
      		VerifiedDate3='$date', ";
      		
      		$SQL.="FormStatus='W', Status1='W', ";
	}
	
	$SQL .=" NoOfApprover='$Approver', 
      		Approver1='$Approver1', 
      		Approver2='$Approver2', 
      		Approver3='$Approver3',
			CEOApprover='$CEO_Approver',";

        //=============Added Ravi Rai ======================
      	 
      }else{ //Financial verifier
      
      	 //modified by karen 2007-07-19 #436
      	 if($Old_InvoiceNo!=$InvoiceNo){
      	 	$tmpInv_str="Old Invoice No: $Old_InvoiceNo";
      	 	
      	 	$SQL.="InvoiceNo='$InvoiceNo', InvoiceNo_Log='$tmpInv_str', ";
      	 }//end if
      	 
      	 
      	 $SQL.="FormStatus='WF', FinApprStatus='WF', ";
      	 
      	 $SQL .= "$Attach_lnk ";
     	 $SQL .= "$Attach ";
      	 $SQL .= "$NoDocReason ";
     
      	 $SQL.="FinVeri_Comments='$FinVeri_Comments', FinVerifiedStatus='FF', FinVerifiedBy='$PHP_AUTH_USER', 
      		FinVerifiedDate='$date', ";
      }//end if
      //==============================
      
      $SQL .="
      	OffSet='$OffSet', 
      	PayMethod='$PayMethod', 
      	PayDesc='$PayDesc', 
      	ChqAmt='$ChqAmt',
      	PmtAfterOffset='$PmtAfterOffset'  WHERE ID='$ID'";
      
      //======================================
      
    //echo "<BR>".$SQL;
      
      if($result=mysqli_query($insightDBLink,$SQL)){
      	
      	///////////////////////////////////
	//modified by karen 2004-09-22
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
     			$OffSetTo=${$OffSetTo}; 	//Invoicepayment ID
     			
     			//start - edit by karen 2003-10-31
      	  		//Get Type of Creator
      	  		//modified by karen 2007-09-07 7 region
      	  		$SQL="Select StaffRegionID FROM tblReportingLevel where LoginName='$PHP_AUTH_USER'";
      	  		$bdm_res=mysqli_query($insightDBLink,$SQL);
      	  		$bdm_row=mysqli_fetch_object($bdm_res);
      	  		//modified by karen 2007-09-04 7 region
  			$UserType=Find_StaffMainRegion($bdm_row->StaffRegionID); //file in /phpInc/function.inc.php

      	  
      	  		if($UserType=='CA') $table_str="tblInvoicePayment";
          		else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
          		else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";

                  if ($table_str) {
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
                  }

   		} // end for
	} // end if
	else "Delete tblChqReqOffset error!";
	//modified by karen 2004-09-22
	
	
	//modified by karen 2007-11-08 #448
	for($z=0;$z<$row_num;$z++){
		$tmp_DetailsID="ChargeID_".$z;
${$tmp_DetailsID} = $_POST[$tmp_DetailsID] ?? "";
		$tmp_DetailsID=${$tmp_DetailsID};
		
		$tmp_ChrType="Chr_Type_".$z;
${$tmp_ChrType} = $_POST[$tmp_ChrType] ?? "";
		$tmp_ChrType=${$tmp_ChrType};
		
		$tmp_SRID="SRID_".$z;
${$tmp_SRID} = $_POST[$tmp_SRID] ?? "";
		$tmp_SRID=${$tmp_SRID};
		
		$tmp_Desc="Charge_Desc_".$z;
${$tmp_Desc} = $_POST[$tmp_Desc] ?? "";
      		$tmp_Desc=${$tmp_Desc};
      		
      		//modified by karen 2008-11-18 #805 CR phase 2
      		$tmp_RegionCode="RegionCode_".$z;
${$tmp_RegionCode} = $_POST[$tmp_RegionCode] ?? "";
      		$tmp_RegionCode=${$tmp_RegionCode};
      		      		
      		$tmp_Charge="Charge_".$z;
${$tmp_Charge} = $_POST[$tmp_Charge] ?? "";
      		$tmp_Charge=${$tmp_Charge};
      		
      		$tmpDBChargeID="tmpChargeID_".$z;
${$tmpDBChargeID} = $_POST[$tmpDBChargeID] ?? "";
      		$tmpDBChargeID=${$tmpDBChargeID};
      		//if(!$tmpDBChargeID) {
      			$chargeID_str="ChargeID='$tmp_ChrType', SalesID='$tmp_SRID',";
      		//}else {
      		//	$chargeID_str="";
      		//}//end if-else
      		
      		//modified by karen 2008-11-18 #805 CR phase 2 
      		$SQL="UPDATE tblChqReq_Details
      			SET $chargeID_str      			
      			ChargeDesc='$tmp_Desc',
      			RegionCode='$tmp_RegionCode',
      			Amount='$tmp_Charge'
      			WHERE ID='$tmp_DetailsID' and ChqReqID='$ID'";
      	//	echo "<BR>".$SQL;
      		if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>Update tblChqReq_Details error. SQL : ".$SQL;
      		
	}//end for
	
	
	///////////////////////////////////
      	
      	//=============================
      	//modified by karen 2004-12-16
      	
      	if($FinVeri=='1'){
	      	//send email to fin. approver
	  	//if(EmailToAppr()) $okay=1; 
	  	
	  	if(EmailToFinAppr()) $okay=1;
	      	else $okay=0;
	  	
  	}else{
	      	//====================================
	      	//modified by karen 2005-01-19
	      	//functional verifier
	      	
	      	$SQL="SELECT VerifiedBy2, VerifiedBy3, VerifiedStatus2, VerifiedStatus3
	      		FROM tblChqReq
	      		WHERE ID='$ID'";
	      	$veri_res=mysqli_query($insightDBLink,$SQL);
	      	$veri_row=mysqli_fetch_object($veri_res);
	      	$VerifiedBy2=$veri_row->VerifiedBy2;
	      	$VerifiedBy3=$veri_row->VerifiedBy3;
	      	$VerifiedStatus2=$veri_row->VerifiedStatus2;
	      	$VerifiedStatus3=$veri_row->VerifiedStatus3;
	      	
	      	
	      	
	      	if(($VerifiedBy2 && $VerifiedStatus2=='V') || ($VerifiedBy3 && $VerifiedStatus3=='V')){ //not the last verifier
	      		
	      		//echo "<BR>EmailToVeri..";
	      		if(EmailToVeri()) $okay=1;
	      		else $okay=0;
	      	}else{
	      		//echo "<BR>EmailToAppr..";
	      		
	      		if(EmailToAppr()) $okay=1;  
	  		else $okay=0;
	      	}//end if-else
	}//end if-else
      	//=============================
      }
      else{
        $okay=0;
      }  
    }
    else echo "Error when send email to requester.";
  	
  }
  
  else if(trim($Action)=='deny'){
    
    
    if(EmailToReq('denied')){
      
      
      //======================================
      //modified by karen 2004-09-22
      if($FinVeri=='1'){
      	//modified by karen 2004-10-18 - FinVeri_Comments
      	$SQL="UPDATE tblChqReq
      	  SET
      	  FinVeri_Comments='$FinVeri_Comments', 
      	  FinVerifiedStatus='D', FinVerifiedBy='".$PHP_AUTH_USER."', FinVerifiedDate='";
      }else{
      	
      	//==================================
      	//modified by karen 2005-01-19
      	if($VerifiedBy==$PHP_AUTH_USER){ //1st verifier
      		$SQL="UPDATE tblChqReq
      	  		SET
      	  		Veri_Comments='$Veri_Comments', 
      	  		VerifiedStatus='D', VerifiedBy='".$PHP_AUTH_USER."', VerifiedDate='";
      	
      	}else if($VerifiedBy2==$PHP_AUTH_USER){ //2nd verifier
      		$SQL="UPDATE tblChqReq
      	  		SET
      	  		Veri_Comments2='$Veri_Comments2', 
      	  		VerifiedStatus2='D', VerifiedBy2='".$PHP_AUTH_USER."', VerifiedDate2='";
      	
      	}else if($VerifiedBy3==$PHP_AUTH_USER){ //3rd verifier
      		$SQL="UPDATE tblChqReq
      	  		SET
      	  		Veri_Comments3='$Veri_Comments3', 
      	  		VerifiedStatus3='D', VerifiedBy3='".$PHP_AUTH_USER."', VerifiedDate3='";
      	}
      	//==================================
      }
      //======================================
      $SQL.= $date."', FormStatus='D' WHERE ID='$ID'";
  
  //    echo "<BR>".$SQL;
      if($result=mysqli_query($insightDBLink,$SQL)){
      	$okay=1;
      }	
      else {
      	echo "SQL error";
      	$okay=0;
      }	
    }
    else $okay=0;
  }
  
  
  
  function EmailToReq($Type){
global $insightDBLink;
    
    global $ID;
    global $PHP_AUTH_USER;
    global $server_path;
global $insight_root;
  
    global $HoldReason;
    global $formtype;
    
    //modified by karen 2004-10-18
    global $Veri_Comments;
    global $FinVeri_Comments;
    
    //========================================
    //modified by karen 2005-01-21
    global $Veri_Comments2;
    global $Veri_Comments3;
    //========================================
    
    
    //modified by karen 2004-10-19
    global $FinVeri;
    
    
    //send email to requester 
    // get requester email
    $SQL="SELECT CRRefNo, Requester, tblStaffInfo.Email
      FROM tblChqReq
      LEFT JOIN tblStaffInfo ON Requester=tblStaffInfo.LoginName
      WHERE tblChqReq.ID='$ID'";
    $result=mysqli_query($insightDBLink,$SQL);
    $reqrow=mysqli_fetch_object($result);
  
    // get verifier email
    $SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname  
      FROM tblStaffInfo
      WHERE LoginName='$PHP_AUTH_USER'";
    $result=mysqli_query($insightDBLink,$SQL);
    $vfrow=mysqli_fetch_object($result);
    if($vfrow->StaffNickname=='')
      $FromTitle=$vfrow->StaffNameLast." ".$vfrow->StaffNameFirst;
    else
      $FromTitle=$vfrow->StaffNickname." ".$vfrow->StaffNameLast;
  
  
    // recipients
    $recipient[] = $reqrow->Email;
    
    
    //modified by karen 2004-10-19
    if($FinVeri && $Type=='denied'){
    	$SQL="SELECT Email, StaffNameFirst, StaffNameLast, StaffNickname   FROM tblChqReq
    		LEFT JOIN tblStaffInfo on tblStaffInfo.LoginName=tblChqReq.VerifiedBy
    		WHERE tblChqReq.ID='$ID'";
    	$ver_res=mysqli_query($insightDBLink,$SQL);
    	$ver_row=mysqli_fetch_object($ver_res);
    	$recipient[]=$ver_row->Email;
    	if($ver_row->StaffNickname=='')
      		$Veri_Name=$ver_row->StaffNameLast." ".$ver_row->StaffNameFirst;
    	else
      		$Veri_Name=$ver_row->StaffNickname." ".$ver_row->StaffNameLast;
    }
    
   
    // subject
    $subject = "Your Payment Requisition Application : ".$reqrow->CRRefNo." is ".$Type;

    // sender mail 
    $headers = $vfrow->Email;
  
  	
    // message
    //modified by karen 2004-10-19
    $message .= "To : ".$reqrow->Email;
    if($FinVeri && $Type=='denied') $message .= "\r\nCopy to : ".$Veri_Name."\r\n\n";
    else $message .="\r\n\n";
    
    $message .= "This is to notify you that your payment requisition application is ".$Type.".\r\n";
    $message .= "Reference number : ";
    $message .= $reqrow->CRRefNo."\r\n";
     
   
    if($Type=='on hold'){
    		$message .= "Hold Reason : $HoldReason\r\n";
    }
    
     //=========================================
     //modified by karen 2004-10-18
     if(!$Veri_Comments) $select_str="Veri_Comments";
     if(!$FinVeri_Comments){
     	if($select_str) $select_str.=", ";
     	$select_str.="FinVeri_Comments";
     }
     
     //============================================
     //modified by karen 2005-01-21
     if(!$Veri_Comments2){
     	if($select_str) $select_str.=", ";
     	$select_str.="Veri_Comments2";
     }
     if(!$Veri_Comments3){
     	if($select_str) $select_str.=", ";
     	$select_str.="Veri_Comments3";
     }
     //============================================
     
     if($select_str){
     	$SQL="Select $select_str FROM tblChqReq WHERE ID='$ID'";
     	$comment_res=mysqli_query($insightDBLink,$SQL);
     	$comment_row=mysqli_fetch_object($comment_res);
     	if(!$Veri_Comments) $Veri_Comments=$comment_row->Veri_Comments;
     	if(!$FinVeri_Comments) $FinVeri_Comments=$comment_row->FinVeri_Comments;
     	
     	//============================================
     	//modified by karen 2005-01-21
     	if(!$Veri_Comments2) $Veri_Comments2=$comment_row->Veri_Comments2;
     	if(!$Veri_Comments3) $Veri_Comments3=$comment_row->Veri_Comments3;
     	//============================================
     	
     	
     }
     
     if($Veri_Comments) {
    	$message .= "\nComments from verifier : ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     
     //============================================
     //modified by karen 2005-01-21
     if($Veri_Comments2) {
    	$message .= "\nComments from verifier 2: ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
     if($Veri_Comments3) {
    	$message .= "\nComments from verifier 3: ";
    	$message .= $Veri_Comments3."\r\n\n";
     }
     //============================================
     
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

    
    if($formtype=='Cost'){
      $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowRec.php?ID=";
    }
   
    //modified by karen 2004-07-13
    else if($formtype=='Cost_R'){
    	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_Details.php?Act=view&Veri=1&ID=";
    }
    //end - modified by karen 2004-07-13
   
    else{
      $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowRec.php?ID=";
    }
   
    $message .= $ID;
    if($Type=='processed'){
      $message .= "&Action=proc";
    }
    else if($Type=='denied'){
      $message .= "&Action=den";
    }
    else if($Type=='cancelled'){
      $message .= "&Action=can";
    }
    
 
	
    // here I send the email
    if(smtp_mail($recipient, $subject, $message, $headers, $FromTitle)){
      $send=1;
      return true;
    }else{
      $send=0;
      return false;
    }
  }
  
 
 
 
 //modified by karen 2004-07-07
function  EmailToAppr(){
global $insightDBLink;
 	
 	global $requester;
    	global $Approver;
    	global $Approver1;
    	global $Approver2;
    	global $Approver3;
    	global $PHP_AUTH_USER;
    	global $ID;
    	global $CRRefNo;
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
        
        
    //modified by karen 2004-10-18
    global $Veri_Comments;
    global $FinVeri_Comments;    
    
    //modified by karen 2005-01-21 
    global $Veri_Comments2;
    global $Veri_Comments3; 
    	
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
  
  	//======================================
  	//modified by karen 2008-07-25 #499 - start
  	if($appr1email){
  		//modified by karen 2008-07-25 check if approver is in exception table
  		$SQL="SELECT * from tblEmailException where GroupID='CR' and LoginName='$appr1'";
  		$ap1_res=mysqli_query($insightDBLink,$SQL);
  		if(!mysqli_num_rows($ap1_res))	$recipient[] = $appr1email;
  	}
  	else if($appr2email) {
  		//modified by karen 2008-07-25 check if approver is in exception table
  		$SQL="SELECT * from tblEmailException where GroupID='CR' and LoginName='$appr2'";
  		$ap2_res=mysqli_query($insightDBLink,$SQL);
  		if(!mysqli_num_rows($ap2_res))	$recipient[] = $appr2email;
  	}
  	else if($appr3email) {
  		//modified by karen 2008-07-25 check if approver is in exception table
  		$SQL="SELECT * from tblEmailException where GroupID='CR' and LoginName='$appr3'";
  		$ap3_res=mysqli_query($insightDBLink,$SQL);
  		if(!mysqli_num_rows($ap3_res))	$recipient[] = $appr3email;
  	}

	if(!sizeof($recipient)){
		$send=1;
	}else{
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
 	 	$subject .= "Payment Requisition Application : ".$CRRefNo." is waiting for your approval";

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
	  	$message .= $CRRefNo."\r\n";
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
  
 	 	
		  $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID='$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
  
 	 //$message .= "Vendor : ".$Vendor."\r\n";
 	if ( $vip_count > 0 ) {
	 
	  $message .= "Vendor : ".$Vendor."  \r\n";
	 } else {
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
	 
	 }
		
		//$message .= "Vendor : ".$Vendor."\r\n";
 	 	
		
		if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 	$message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 	//=========================================
     		//modified by karen 2004-10-18
     		if(!$Veri_Comments) $select_str="Veri_Comments";
     		if(!$FinVeri_Comments){
     			if($select_str) $select_str.=", ";
     			$select_str.="FinVeri_Comments";
     		}
    
     		//=========================================
     		//modified by karen 2004-10-18
     		if(!$Veri_Comments2){
     			if($select_str) $select_str.=", ";
     			$select_str.="Veri_Comments2";
     		}
     		if(!$Veri_Comments3){
     			if($select_str) $select_str.=", ";
     			$select_str.="Veri_Comments3";
     		}
     		//=========================================
    
    
     		if($select_str){
     			$SQL="Select $select_str FROM tblChqReq WHERE ID='$ID'";
     			//echo "<BR>SQL".$SQL;
     			$comment_res=mysqli_query($insightDBLink,$SQL);
     			$comment_row=mysqli_fetch_object($comment_res);
     			if(!$Veri_Comments) $Veri_Comments=$comment_row->Veri_Comments;
     			if(!$FinVeri_Comments) $FinVeri_Comments=$comment_row->FinVeri_Comments;
     		}
     		if($Veri_Comments) {
    			$message .= "\nComments from verifier 1: ";
    			$message .= $Veri_Comments."\r\n\n";
     		}
     		//================================
     		//modified by karen 2005-01-21
     		if($Veri_Comments2) {
    			$message .= "\nComments from verifier 2: ";
    			$message .= $Veri_Comments2."\r\n\n";
     		}
     		if($Veri_Comments3) {
    			$message .= "\nComments from verifier 3: ";
    			$message .= $Veri_Comments3."\r\n\n";
     		}
     		//================================
     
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
 	
	}//end if-else
  	//modified by karen 2008-07-25 #499 - end
	//======================================
  	
 	return $send;
}
//end modified by karen 2004-07-07
 
 
//=========================================== 
// modified by karen 2005-01-19
function EmailToVeri(){
global $insightDBLink;
  
   
   global $requester;
   global $Fin_Verifier;
   global $ID;
   global $CRRefNo;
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
 
   //============================
   //modified by karen 2005-01-19
   global $VerifiedBy;
   global $VerifiedBy2;
   global $VerifiedBy3;
   //============================
   global $server_path;
global $insight_root;
   
 //modified by karen 2004-10-18
    global $Veri_Comments;
    global $FinVeri_Comments;
    
   //============================
   //modified by karen 2005-01-19
    global $Veri_Comments2;
    global $Veri_Comments3;
    //============================
  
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
  
  
  //==============================================
  //modified by karen 2005-01-19
  if($VerifiedBy==$PHP_AUTH_USER){
  	if($VerifiedBy2) $tmp_Verifier=$VerifiedBy2;
  	else if($VerifiedBy3) $tmp_Verifier=$VerifiedBy3;
  }else if($VerifiedBy2==$PHP_AUTH_USER){
  	if($VerifiedBy3) $tmp_Verifier=$VerifiedBy3;
  }
  
  if($tmp_Verifier){
  	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, Email  
   	   FROM tblStaffInfo
   	   WHERE LoginName='$tmp_Verifier'";
      
   	$veri_result=mysqli_query($insightDBLink,$SQL);
   	$veri_row=mysqli_fetch_object($veri_result);
   	$veri_email=$veri_row->Email;
   	$recipient[] = $veri_email;
   }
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
   
   $subject .= "Payment Requisition : ".$CRRefNo." is waiting for your verification";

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
  
  $message .= $headers." who is waiting for your verification\r\n\n";
  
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
            	  	
            		$btna_result=mysqli_query($insightDBLink,$SQL);
            		$btna_row=mysqli_fetch_object($btna_result);
            		if($btna_row->siteserial && $btna_row->serviceid && $btna_row->serviceserial) $CircuitName=formServiceID($row->Customer,$btna_row->siteserial,$btna_row->serviceid,$btna_row->serviceserial);
		  	else $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
		  		  
                      
                  }
                  
  	          $message .="Customer: ".$row->CustomerName." : ".$CircuitName."\r\n";
  	          $message .="Charge: ".$Ccy." ".number_format($row->Amount,2)."\r\n\n";
                }
         }
  
 	 $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID='$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
  
 	 //$message .= "Vendor : ".$Vendor."\r\n";
 	if ( $vip_count > 0 ) {
	 
	  $message .= "Vendor : ".$Vendor."  \r\n";
	 } else {
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
	 
	 }
	
	
	 //$message .= "Vendor : ".$Vendor."\r\n";
 	
	
	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
     
     //=========================================
     //modified by karen 2005-01-19
     if($VerifiedBy==$PHP_AUTH_USER){
     	$SQL="Select Veri_Comments FROM tblChqReq WHERE ID='$ID'";
     	$comment_res=mysqli_query($insightDBLink,$SQL);
     	$comment_row=mysqli_fetch_object($comment_res);
     	if(!$Veri_Comments) $Veri_Comments=$comment_row->Veri_Comments;
     	$message .= "\nComments from previous verifier : ";
    	$message .= $Veri_Comments."\r\n\n";
     }
     else if($VerifiedBy2==$PHP_AUTH_USER){
     	$SQL="Select Veri_Comments2 FROM tblChqReq WHERE ID='$ID'";
     	$comment_res=mysqli_query($insightDBLink,$SQL);
     	$comment_row=mysqli_fetch_object($comment_res);
     	if(!$Veri_Comments2) $Veri_Comments2=$comment_row->Veri_Comments2;
     	$message .= "\nComments from previous verifier : ";
    	$message .= $Veri_Comments2."\r\n\n";
     }
    //======================================================

        //============================================================
	//modified by karen 2005-03-03
	$message .= "************************************************************\r\n";
	$message .= "Please Note: If clicking on the URL does not work, \r\n";
	$message .= "please copy and paste the entire URL in your browser window\r\n";
	$message .= "************************************************************\r\n";
	//============================================================
 
  if($approw->Type=='Cost'){
  		  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/Cost_ShowSubmit.php?Veri=1&ID=";
  }
  //modified by karen 20004-07-13
  else if($approw->Type=='Cost_R'){
 	 	$message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/CostR_ShowSubmit.php?Veri=1&Act=view&New=1&ID=";
  }
  //end - modified by karen 20004-07-13
  else {
  	  $message .= "$server_path"."$insight_root"."/payment-requisition/eForm/Finance/CR/ShowSubmit.php?Veri=1&ID=";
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
 

//===========================================
//modified by karen 2004-12-16 
function EmailToFinAppr(){
global $insightDBLink;
 	
 	global $requester;
    	global $Approver;
    	global $Approver1;
    	global $Approver2;
    	global $Approver3;
    	global $PHP_AUTH_USER;
    	global $ID;
    	global $CRRefNo;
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
    	
 	 $subject .= "Payment Requisition Application : ".$CRRefNo." is waiting for your approval (Financial)";

	  // sender mail 
	  $headers = $reqrow->Email;

    $message = '';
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
	  $message .= $CRRefNo."\r\n";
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
  
 	 $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID='$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
  
 	 //$message .= "Vendor : ".$Vendor."\r\n";
 	if ( $vip_count > 0 ) {
	 
	  $message .= "Vendor : ".$Vendor."  \r\n";
	 } else {
  
 	 $message .= "Vendor : ".$Vendor."\r\n";
	 
	 }
	
	
	 //$message .= "Vendor : ".$Vendor."\r\n";
 	 
	 
	 if($Payee) $message .= "Payee : ".$Payee."\r\n";
 	 $message .= "Payment Due Date : ".$DueDate."\r\n";
 	 
 	 
 	 
 	 //=========================================
     //modified by karen 2004-10-18
     if(!$Appr1_Comments) $select_str=", Appr1_Comments";
     if(!$Appr2_Comments) $select_str.=", Appr2_Comments";
     if(!$Appr3_Comments) $select_str.=", Appr3_Comments";
     if(!$FinAppr_Comments) $select_str.=", FinAppr_Comments";
     
     //==========================================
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
//modified by karen 2004-12-16  
//===========================================  
?>





<script>
function exitbtn(){ 
	<?php  if ($Frm!='Outlook') {?>
  if(opener){
    opener.history.go(0);
  }
  <?php  } ?>
  window.close();
}
</script>

<title>Payment requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >

<?php 

  
if($okay){
  if(trim($Action)=='veri'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition Applications with reference number <font color='red'><b>$matchrow->CRRefNo</b></font> has been verified.</font>";
    echo "<p>";
  }
  else if(trim($Action)=='deny'){
    echo "<center>";
    echo "<font><img src='".$insight_root."/okay-icon.gif'>The Payment Requisition Application with reference number <font color='red'><b>$matchrow->CRRefNo</b></font> has been denied.</font>";
    echo "<p>";
  }  
  
  //button(exitbtn); ?>
  <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php 
  echo "</center>";
}
?>



</BODY>
</HTML>
