<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$Action = _request_function('Action');
$Vendor = _request_function('Vendor');
$VendorList = _request_function('VendorList');
$Hid_PORef = _request_function('Hid_PORef');
$ReqDate = _request_function('ReqDate');
$Rec = _request_function('Rec');
$NoRecReason = _request_function('NoRecReason');
$Requester = _request_function('Requester');
$PositionID = _request_function('PositionID');
$DeptID = _request_function('DeptID');
$InvoiceNo = _request_function('InvoiceNo');
$Ccy = _request_function('Ccy');
$Rate = _request_function('Rate');
$PayType = _request_function('PayType');
$ChqAmt = _request_function('ChqAmt');
$Description = _request_function('Description');
$Payee = _request_function('Payee');
$Hid_DueDate = _request_function('Hid_DueDate');
$OffSet = _request_function('OffSet');
$PayMethod = _request_function('PayMethod');
$PayDesc = _request_function('PayDesc');
$CoEntity = _request_function('CoEntity');
$UrgentReason = _request_function('UrgentReason');
$InvoiceAmt = _request_function('InvoiceAmt');
$PmtAfterOffset = _request_function('PmtAfterOffset');
$Verifier = _request_function('Verifier');
$Verifier2 = _request_function('Verifier2');
$Verifier3 = _request_function('Verifier3');
$Approver1 = _request_function('Approver1');
$Approver2 = _request_function('Approver2');
$Approver3 = _request_function('Approver3');
$Fin_Verifier = _request_function('Fin_Verifier');
$Fin_Approver = _request_function('Fin_Approver');
$Processor = _request_function('Processor');
$CEO_Approver = _request_function('CEO_Approver');
$Processor_2 = _request_function('Processor_2');
$Attachment_lnk = _request_function('Attachment_lnk');
$circuit_number = _request_function('circuit_number');
$offset_number = _request_function('offset_number');
$err = _request_function('err');
if (array_key_exists ('userfile', $_FILES))
	$userfile_name = basename ((string) $_FILES ['userfile']['name']);
else
	$userfile_name = "";

     //Check user's group
  $SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$PHP_AUTH_USER'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($row->StaffRegionID); //file in /phpInc/function.inc.php


  
   //modified by karen 2004-09-14
  $file_dir="/Attachment";
  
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

<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>

<?php 
  
  if($Vendor){
   	$num=0;
   	$SQL="SELECT ID FROM tblVendor 
   	  WHERE CoName = '$Vendor' and Type='$UserType'";
   	$result=mysqli_query($insightDBLink,$SQL);  
   	$num=mysqli_num_rows($result);
   	if(!$num){ // not in list, insert into tblVendor
	$currdatetime=date("Y-m-d H:i:s");
   	  $SQL="INSERT INTO tblVendor 
   	    SET CoName='$Vendor', Type='$UserType', LastUpdatedBy='$PHP_AUTH_USER',
		LastModifiedOn='$currdatetime'";
   	  $result=mysqli_query($insightDBLink,$SQL);  
   	  
   	  $SQL = "SELECT Max(ID) AS ID FROM tblVendor";
          $result=mysqli_query($insightDBLink,$SQL);
          $IDrow=mysqli_fetch_object($result);
          $supplierid=$IDrow->ID;
          $suppliername=$Vendor;
   	}
   	else{
   	  $vendor_row=mysqli_fetch_object($result); 
   	  $supplierid=$vendor_row->ID;
   	  $suppliername=$Vendor;   	  
   	}   	
   }
   else if($VendorList!=''){
        $SQL="SELECT CoName FROM tblVendor 
   	  WHERE ID = '$VendorList'";
   	$result=mysqli_query($insightDBLink,$SQL); 
   	$row=mysqli_fetch_object($result); 
   	$supplierid=$VendorList;
   	$suppliername=$row->CoName;
   }
   
   
   if($Hid_PORef){
     $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4, Tol5, Tol6, Tol7, Tol8, Tol9
          FROM tblPO WHERE ID='$Hid_PORef'";
     $result=mysqli_query($insightDBLink,$SQL);
     $porow=mysqli_fetch_object($result); 
     $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
           $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8+$porow->Tol9;
   }
     
   $SQL="SELECT ACName FROM tblChqReqSer
          WHERE ACCode='$Costtype'";
   
   $result=mysqli_query($insightDBLink,$SQL);
   $typerow=mysqli_fetch_object($result); 
   $purchasetype=$typerow->ACName;
   $purchaseid=$Costtype;
  


  if(trim($Action)=='save'){
    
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
	
	
	if($userfile_name) $tmp_Attach= $userfile_name;
	else $tmp_Attach="";
   //===================================
    
    //modified by karen 2004-10-05
    //add CoEntity, UrgentReason
     //modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
    $SQL="INSERT INTO tblChqReq
      SET CreatedBy='$PHP_AUTH_USER', ReqDate='$ReqDate', RecRef='$Rec', NoRecReason='$NoRecReason',
      Requester='$Requester', Position='$PositionID', Department='$DeptID', InvoiceNo='$InvoiceNo',
      Type='Cost', Ccy='$Ccy', Rate='$Rate', PayType='$PayType', POID='$Hid_PORef', 
      PurchaseType='$purchaseid', ChqAmt='$ChqAmt', Description='$Description',
      Vendor='$supplierid', Payee='$Payee', DueDate='$Hid_DueDate', OffSet='$OffSet', 
      PayMethod='$PayMethod', PayDesc='$PayDesc',
      CoEntity='$CoEntity', UrgentReason='$UrgentReason',
      InvoiceAmt='$InvoiceAmt', PmtAfterOffset='$PmtAfterOffset',
      ";
   
   //===================================
   //modified by karen 2004-09-13  
   $SQL .= "$Attach ";
   //===================================    
      
  
  //===================================
  //modified by karen 2005-01-24
  if($Verifier) $NoOfVerifier=1;
  if($Verifier2) $NoOfVerifier=2;
  if($Verifier3) $NoOfVerifier=3;
  
  $SQL.=" NoOfVerifier='$NoOfVerifier', 
      	VerifiedBy='$Verifier', 
      	VerifiedBy2='$Verifier2', 
      	VerifiedBy3='$Verifier3', "; 
  //===================================
  
  
  //===============================
  //modified by karen 2005-01-17
  if($Approver1) $Approver=1;
  if($Approver2) $Approver=2;
  if($Approver3) $Approver=3;
  //===============================
  
  //===================================
  //modified by karen 2004-07-12
  $SQL.=" NoOfApprover='$Approver', 
      	Approver1='$Approver1', 
      	Approver2='$Approver2', 
      	Approver3='$Approver3', "; 
  //======================================
  //modified by karen 2004-09-20
  $SQL .="FinVerifiedBy='$Fin_Verifier', 
  	 FinApprover='$Fin_Approver', 
  	 ProcessedBy='$Processor',
	 CEOApprover='$CEO_Approver',
  	 ProcessedBy_2='$Processor_2', ";
  //================RAVI RAI ADDED CEO APPROVER 11 AUG 2006======================
  
  //===================================================
  //modified by karen 2004-11-02 - add Attachment_lnk
  $SQL .="Attachment_lnk='$Attachment_lnk', ";
  $tmp_AttachLnk=$Attachment_lnk;
  //===================================================
  
  $SQL.="FormStatus='$FormStatus'";
  
  //echo "<BR>".$SQL;
  //end modified by karen 2004-07-12
  //=================================== 
      
      
    if($result=mysqli_query($insightDBLink,$SQL)){
      $SQL = "SELECT Max(ID) AS ref FROM tblChqReq";
      $result=mysqli_query($insightDBLink,$SQL);
      $IDrow=mysqli_fetch_object($result);
      
      
      $ref=$IDrow->ref;
      if($ref<10){
       $RefNo='CR00000'.$ref;
      }
      else if($ref>=10 && $ref<100){
       $RefNo='CR0000'.$ref;
      }
      else if($ref>=100 && $ref<1000){
       $RefNo='CR000'.$ref;
      }
      else if($ref>=1000 && $ref<10000){
       $RefNo='CR00'.$ref;
      }
      else if($ref>=10000 && $ref<100000){
       $RefNo='CR0'.$ref;
      }
      else if($ref>=100000){
       $RefNo='CR'.$ref;
      }
      
      $Okay=1;
      $CostDetail=0;
      
      for($i=1;$i<=$circuit_number; $i++){
      	$Charge="Charge".$i;
      	$Customer="Customer".$i;
      	$Circuit="CircuitID".$i;
${$Charge} = $_POST[$Charge] ?? "";
      	$Charge=${$Charge};
${$Customer} = $_POST[$Customer] ?? "";
      	$Customer=${$Customer};
${$Circuit} = $_POST[$Circuit] ?? "";
      	$Circuit=${$Circuit};
      	if($Charge){
      		
      	  $CostDetail=1;	
      	  $SQL="INSERT INTO tblChqReqCost
      	   	SET ChqReqID='$ref', Customer='$Customer', CircuitID='$Circuit',
      	    	Amount='$Charge'";
      	  while ($Okay) {
      	    	if(mysqli_query($insightDBLink,$SQL)) break;
      	  }
      	}
      }
      
      $SQL="UPDATE tblChqReq
        SET CRRefNo='$RefNo'";
      if($CostDetail==1){
      	$SQL .= ", CircuitInfo='Y' WHERE ID='$ref'";
      }
      else{
        $SQL .= " WHERE ID='$ref'";
      }
      $result=mysqli_query($insightDBLink,$SQL);
      $chkcreate=$PHP_AUTH_USER;
      
      ////////////////////////////////////////
      //start edit by karen 11-8-2003
      $Okay=1;
      
      for($j=1;$j<=$offset_number;$j++){
      	  $OffSetAmt="OffsetAmt".$j;
      	  //echo "<BR>OffSetAmt=".$OffSetAmt;
${$OffSetAmt} = $_POST[$OffSetAmt] ?? "";
      	  $OffSetAmt=${$OffSetAmt};
      	  $OffSetTo="OffsetTo".$j;
${$OffSetTo} = $_POST[$OffSetTo] ?? "";
      	  $OffSetTo=${$OffSetTo};
      	  
      	  
      	  //start - edit by karen 2003-10-31
      	  //Get Type of Creator
      	  $SQL="Select StaffRegionID FROM tblReportingLevel where LoginName='$PHP_AUTH_USER'";
      	  $bdm_res=mysqli_query($insightDBLink,$SQL);
      	  $bdm_row=mysqli_fetch_object($bdm_res);
      	  //modified by karen 2007-09-04 7 region
  	  $UserType=Find_StaffMainRegion($bdm_row->StaffRegionID); //file in /phpInc/function.inc.php

      	  
      	  if($UserType=='CA') $table_str="tblInvoicePayment";
          else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
          else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
          
          $SQL="SELECT DebtorID FROM $table_str where ID='$OffSetTo'";
          $res=mysqli_query($insightDBLink,$SQL);
          $row=mysqli_fetch_object($res);
          $DebtorID=$row->DebtorID;      		
          //end - edit by karen 2003-10-31
      	  
      	  

	  $SQL="INSERT INTO tblChqReqOffset
	  	SET ChqReqID='$ref',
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
    }  
    else
      echo "SQL error";
      
  }else if (trim($Action)=='edit'){
   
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
			echo  "<div align='center'><font color='red'>Only attachment can not be added.</font><br>Duplicate filename or file already exist. <br>Please rename your file and upload again.</div>";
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
    
    //modified by karen 2004-10-03
    //add offset, CoEntity, UrgentReason
    //modified by karen 2005-03-23 - add Invoice amount
    $SQL="UPDATE tblChqReq
      SET ReqDate='$ReqDate', RecRef='$Rec', NoRecReason='$NoRecReason',
      Requester='$Requester', Position='$PositionID', Department='$DeptID',
      Type='Cost', Ccy='$Ccy', Rate='$Rate', PayType='$PayType', POID='$Hid_PORef', 
      PurchaseType='$purchaseid', ChqAmt='$ChqAmt', Description='$Description',
      Vendor='$supplierid', Payee='$Payee', DueDate='$Hid_DueDate', InvoiceNo='$InvoiceNo',
      PayMethod='$PayMethod', PayDesc='$PayDesc', OffSet='$OffSet',
      CoEntity='$CoEntity', UrgentReason='$UrgentReason', InvoiceAmt='$InvoiceAmt',
      ";
 
   //===================================
   //modified by karen 2004-09-13  
   $SQL .= "$Attach ";
   //===================================
      
   //===================================
  //modified by karen 2005-01-17
  if($Verifier) $NoOfVerifier=1;
  if($Verifier2) $NoOfVerifier=2;
  if($Verifier3) $NoOfVerifier=3;
  
  $SQL.=" NoOfVerifier='$NoOfVerifier', 
      	VerifiedBy='$Verifier', 
      	VerifiedBy2='$Verifier2', 
      	VerifiedBy3='$Verifier3', "; 
  //===================================
  
   //===============================
  //modified by karen 2005-01-17
  if($Approver1) $Approver=1;
  if($Approver2) $Approver=2;
  if($Approver3) $Approver=3;
  //===============================
  
  //===================================
  //modified by karen 2004-07-12
  $SQL.=" NoOfApprover='$Approver', 
      	Approver1='$Approver1', 
      	Approver2='$Approver2', 
      	Approver3='$Approver3', "; 
    
  //======================================
  //modified by karen 2004-09-20
  $SQL .="FinVerifiedBy='$Fin_Verifier', 
  	 FinApprover='$Fin_Approver', 
	 CEOApprover='$CEO_Approver',
  	 ProcessedBy='$Processor', 
  	 ProcessedBy_2='$Processor_2', ";
  //========RAVI RAI ADDED CEO APPROVER 11 AUG 2006==============================
  
  //===================================================
  //modified by karen 2004-11-02 - add Attachment_lnk
  if($Attachment_lnk) $tmp_AttachLnk=$Attachment_lnk;
  else if($doc_lnk) $tmp_AttachLnk=$doc_lnk;
  else $tmp_AttachLnk="";
  $SQL .="Attachment_lnk='$tmp_AttachLnk', ";
  //===================================================
  
    $SQL.="FormStatus='$FormStatus' WHERE ID='$RefNo'";
    //end modified by karen 2004-07-12
    //===================================  
      
    
    if($result=mysqli_query($insightDBLink,$SQL)){
    
        $SQL = "SELECT CRRefNo FROM tblChqReq
        WHERE ID='$RefNo'";
        $result=mysqli_query($insightDBLink,$SQL);
        $RefRow=mysqli_fetch_object($result);
    
        $chkcreate=$CreatorID;
        
        //delete tblChqReqCost
        $SQL="DELETE FROM tblChqReqCost WHERE ChqReqID='$RefNo'";
        if($result=mysqli_query($insightDBLink,$SQL)){
          $Okay=1;
          $CostDetail=0;
      
          for($i=1;$i<=$circuit_number; $i++){
      	    $Charge="Charge".$i;
      	    $Customer="Customer".$i;
      	    $Circuit="CircuitID".$i;
${$Charge} = $_POST[$Charge] ?? "";
      	    $Charge=${$Charge};
${$Customer} = $_POST[$Customer] ?? "";
      	    $Customer=${$Customer};
${$Circuit} = $_POST[$Circuit] ?? "";
      	    $Circuit=${$Circuit};
      	    if($Charge){
      	      $CostDetail=1;	
      	      $SQL="INSERT INTO tblChqReqCost
      	      SET ChqReqID='$RefNo', Customer='$Customer', CircuitID='$Circuit',
      	      Amount='$Charge'";
      	      while ($Okay) {
      	        if(mysqli_query($insightDBLink,$SQL)) break;
      	      } //end while
      	    } // end if
          } // end for
        } // end if
        else "Delete tblChqReqCost error!";
        
        if($CostDetail==1){
      	  $SQL="UPDATE tblChqReq SET CircuitInfo='Y' WHERE ID='$RefNo'";
      	  $result=mysqli_query($insightDBLink,$SQL);
        }else {
          $SQL="UPDATE tblChqReq SET CircuitInfo='' WHERE ID='$RefNo'";
      	  $result=mysqli_query($insightDBLink,$SQL);
        }
        
        ///////////////////////////////////
	//start edit by karen 12-8-03
	//delete tblChqReqOffset
	$SQL="DELETE FROM tblChqReqOffset WHERE ChqReqID='$RefNo'";
	if($result=mysqli_query($insightDBLink,$SQL)){
   		$Okay=1;
		for($i=1;$i<=$offset_number; $i++){
   			$OffSetAmt="OffsetAmt".$i;
   			//echo "<BR>OffSetAmt=".$OffSetAmt;
${$OffSetAmt} = $_POST[$OffSetAmt] ?? "";
  			$OffSetAmt=${$OffSetAmt};
     			$OffSetTo="OffsetTo".$i;
${$OffSetTo} = $_POST[$OffSetTo] ?? "";
     			$OffSetTo=${$OffSetTo};	//invoicepayment ID
     			
     			//start - edit by karen 2003-10-31
      	  		//Get Type of Creator
      	  		$SQL="Select StaffRegionID FROM tblReportingLevel where LoginName='$PHP_AUTH_USER'";
      	  		$bdm_res=mysqli_query($insightDBLink,$SQL);
      	  		$bdm_row=mysqli_fetch_object($bdm_res);
      	  		//modified by karen 2007-09-04 7 region
  			$UserType=Find_StaffMainRegion($bdm_row->StaffRegionID); //file in /phpInc/function.inc.php
      	  
      	  		if($UserType=='CA') $table_str="tblInvoicePayment";
          		else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
          		else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
          
          		$SQL="SELECT DebtorID FROM $table_str where ID='$OffSetTo'";
          		$res=mysqli_query($insightDBLink,$SQL);
          		$row=mysqli_fetch_object($res);
          		$DebtorID=$row->DebtorID;      		
          		//end - edit by karen 2003-10-31
     			
			$SQL="INSERT INTO tblChqReqOffset
			 	SET ChqReqID='$RefNo',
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
        
        
        
     }//end if
  } else
    echo "error";
  
// get english name of creater, requester, all approver
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName, tblCountry.Currency
    FROM tblStaffInfo
    LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID"; 
  $result=mysqli_query($insightDBLink,$SQL);
  while($row=mysqli_fetch_object($result)){
    $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
    if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

    if($chkcreate==$row->LoginName){
     $creator=$StaffNameEnglish;
    }
    if($Requester==$row->LoginName){
      $requester=$StaffNameEnglish;    
      $local_ccy=$row->Currency;
    }
    if($Approver1==$row->LoginName){
      $approver1=$StaffNameEnglish;
    }
    if($Approver2==$row->LoginName){
      $approver2=$StaffNameEnglish;
    }
    if($Approver3==$row->LoginName){
      $approver3=$StaffNameEnglish;
    }
    
    //================================
    //modified by karen 2004-07-05
    if($Verifier==$row->LoginName){
      $verifier=$StaffNameEnglish;
    }
    //================================
    
    //================================
    //modified by karen 2005-01-17
    if($Verifier2==$row->LoginName){
      $verifier2=$StaffNameEnglish;
    }
    if($Verifier3==$row->LoginName){
      $verifier3=$StaffNameEnglish;
    }
    //================================
    
     //================================
    //modified by karen 2004-09-20
    if($Fin_Verifier==$row->LoginName){
      $fin_verifier=$StaffNameEnglish;
    }
    if($Fin_Approver==$row->LoginName){
      $fin_approver=$StaffNameEnglish;
    }
	//RAVI RAI ADDED 11 AUG 2006
	if($CEO_Approver==$row->LoginName){
      $CEO_Approver=$StaffNameEnglish;
    }
	//RAVI RAI ADDED 11 AUG 2006
    if($Processor==$row->LoginName){
      $processor=$StaffNameEnglish;
    }
    if($Processor_2==$row->LoginName){
      $processor_2=$StaffNameEnglish;
    }
    //================================
  }
  
// get the name of Position  
  $SQL="SELECT TitleName 
    FROM tblTitle
    WHERE ID='$PositionID'"; 
  $result=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($result); 
  $position=$row->TitleName;
  
// get the name of Department
  $SQL="SELECT DeptName 
    FROM tblDepartment
    WHERE ID='$DeptID'"; 
  $result=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($result); 
  $department=$row->DeptName;
  

 
 
?>





<script>
function printbtn(){
	window.print();
}

function exitbtn(){ 
  opener.history.go(0);
  window.close();
}

function submit(){
 
  this.FrmCR.submit();
}
</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >

<?php 
  if(trim($Action)=='save'){
    echo "<img src='".$insight_root."/okay-icon.gif'><font size='2'>Your record has been saved!! Your reference number is </font>";
    echo "<font color='red' size='2'><b>$RefNo</b></font>";
  }else if(trim($Action)=='edit'){
    echo "<font size='2'>Your record with reference number : <font color='red'><b>$RefRow->CRRefNo</b></font> has been saved again!! </font>";  
  }
?>

<CENTER>
<form name="FrmCR" action="CR_Submit.php" method="post">
    <table width="700" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696">Payment Requisition
          <?php  
            if(trim($Action)=='save'){
      		echo "<input type='hidden' name='RefID' value='$IDrow->ref'>";
       	    }else if(trim($Action)=='edit'){
      		echo "<input type='hidden' name='RefID' value='$RefNo'>";
    	    }
    	  ?>
        </td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Created By :</td>
              <td width="300" height="25"> 
                <?php  echo $creator ?>
              </td>
              <td width="100" height="25">Request Date :</td>
              <td height="25"> 
                <?php  echo $ReqDate ?>
              </td>
            </tr>
            <tr> 
              <td width="100" height="25">Requester : </td>
              <td width="300" height="25"> 
                <?php  echo $requester; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : </td>
              <td width="300" height="25"> 
                <?php  echo $position; ?>
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : </td>
              <td width="300" height="25"> 
                <?php  echo $department; ?>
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
                    $SQL="SELECT * FROM tblCo_Entities
                      WHERE CoCode='$CoEntity'";
                    $result=mysqli_query($insightDBLink,$SQL);
                    $row=mysqli_fetch_object($result);
                    echo $row->CoName;
              ?>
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
      		<td><?php echo $UrgentReason?></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <?php //modified by karen 2004-10-05 ?>
      
      
      <tr class="TContent"> 
	  
        <td valign="top"> 
          
          <p><span class='Title'>Attachment</span></p>
          <?php   $attach=0;
            if ($Hid_PORef){ ?>
              <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
                <tr height='30'> 
                  <td width='50%'>P.O. Reference No. : <?php  echo $porow->PORefNo; ?></td>
                  <td align='right' width='50%'> 
                    <div align='left'>Amount in P.O. : <?php  echo $porow->Currency." ".number_format($potol,2); ?></div>
                  </td></tr>
              </table>
            <?php   $attach=1; 
            } ?>
            <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
            <?php for ($i=1;$i<=$circuit_number;$i++) {
            	$Customer="Customer".$i;
${$Customer} = $_POST[$Customer] ?? "";
            	$Customer=${$Customer};
            	$Circuit="CircuitID".$i;
${$Circuit} = $_POST[$Circuit] ?? "";
            	$Circuit=${$Circuit};
            	$Charge="Charge".$i;
${$Charge} = $_POST[$Charge] ?? "";
            	$Charge=${$Charge};
            	
            	$SQL="SELECT CustomerName FROM tblCustomer
            	  WHERE ID='$Customer'";
            	$result=mysqli_query($insightDBLink,$SQL);
            	$custrow=mysqli_fetch_object($result);
            	
            	
            	if($Customer=='CA_USE'){
            		$SQL="SELECT Description FROM tblIntUse
            	  		WHERE ID='$Circuit'";
            		$result=mysqli_query($insightDBLink,$SQL);
            		$cirrow=mysqli_fetch_object($result);  
            		$CircuitID=$cirrow->Description;
        	}
        	else{
            		$SQL="SELECT tblSale.ProductID, tblSale.siteserial, 
            			tblSale.serviceid, tblSale.serviceserial, 
            			tblSale.CircuitPrefix 
            			FROM tblSale
            			WHERE tblSale.CircuitID='$Circuit' AND 
            	  		tblSale.CustomerID='$Customer'";
            	  	/*	
            		$SQL="SELECT tblSWO.ProductID, tblSWO.siteserial, 
            			tblSWO.serviceid, tblSWO.serviceserial, 
            			tblSWO.CircuitPrefix 
            			FROM tblSWO
            			left join tblSale on tblSale.ID=tblSWO.SalesID
            	  		WHERE tblSWO.CircuitID='$Circuit' AND 
            	  		tblSale.CustomerID='$Customer'";
            		*/
            		
            		$result=mysqli_query($insightDBLink,$SQL);
            		$cirrow=mysqli_fetch_object($result);  
            		
            		//Chk if it is BTNA Product
            		if(isBtNAProd($cirrow->ProductID)) $CircuitID=formServiceID($Customer,$cirrow->siteserial,$cirrow->serviceid,$cirrow->serviceserial);
		  	else $CircuitID=$Customer."-".$Circuit."-".$cirrow->CircuitPrefix;
            		
            	}
            	if($Charge){
  	          echo "<tr height='30'>
  	          <td width='310'> 
                    Customer : $custrow->CustomerName
                  </td>
                  <td width='250'> 
                    Desc : $CircuitID
                  </td>
                 <td width='200'> 
                   Circuit Charge : ".number_format($Charge,2)."
                 </td>
                 </tr>";
                 $attach=1;
               }
  	    }?>
  	    </table>
  	      <?php  if(!$attach) echo "<font size='2'>-- No attachment --</font>";
          ?>
          <br>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            <?php  if($Rec){ ?>
            <tr height='30'> 
              <td colspan="2">Good Receive Note No. : 
                <?php  echo $Rec; ?>
              </td>
            </tr>
            <?php  } ?>
            <?php  if($NoRecReason){?>
            <tr height='30'> 
              <td colspan="2">Reason for missing REC : 
                <?php  echo $NoRecReason; ?>
              </td>
            </tr>
            <?php  } ?>
          </table>
          <p>&nbsp;</p><p><span class="Title">Currencies Setup</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="#999999">
            <tr height='20'> 
              <td class="Title" width="300" bgcolor="999999"><font color="#FFFFFF">Country 
                </font></td>
              <td class="Title" bgcolor="#999999" width="200"><font color="#FFFFFF">Ccy</font></td>
              <td class="Title" bgcolor="#999999"><font color="#FFFFFF">FX Rates</font></td>
            </tr>
            <tr height='20'> 
              <td width="300">Local</td>
              <td width="200"><?php  echo $local_ccy; ?></td>
              <td>1.000</td>
            </tr>
            <?php 
              if($Ccy!=''){
                echo "<tr height='20'><td width='300'>Foreign currency :</td>";
                echo "<td width='200'>$Ccy</td>";
                echo "<td>$Rate</td></tr>";
              }	
            ?> 
          </table>
          <p>&nbsp;</p>
          <p><span class="Title">Payment</span> 
            <?php 
                  if($PayType=='F') echo "-- -- Full payment";
                  else if($PayType=='P') echo "-- -- Partial payment";
                ?>
          </p>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
              <?php  //modified by karen 2004-10-14 ?>
             <tr> 
              <td width="200">Invoice Amount : </td>
              <td colspan= "3"> 
              <?php 
              	if($Ccy!='')echo $Ccy;
                else echo $local_ccy;
              	echo " ".number_format($InvoiceAmt,2); 
              ?>
              </td>
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Payment 
                Amount : </font></td>
              <td bgcolor="999999" width="250"><font color="#FFFFFF"><b>
                <?php  
                	if($Ccy!='')echo $Ccy;
                	else echo $local_ccy;
                	echo " ".number_format($ChqAmt,2); 
                ?>
                </b></font></td>
              <td class="Title" bgcolor="#999999" width="150"><font color="#FFFFFF"> 
                Local Amount : </font> </td>
              <?php  
                if($Rate) $Local_Amt=$ChqAmt*$Rate; 
                else $Local_Amt=$ChqAmt; 
                $Local_Amt=round(($Local_Amt)*100)/100;
              ?>
              <td width="100" bgcolor="999999"><font color="#FFFFFF"><b>
                <?php  echo $local_ccy." ".number_format($Local_Amt,2); ?>
                </b></font></td>
            </tr>
            <tr height="20">
              <td width="200" >Purchasing Type :</td>
              <td colspan="3"><?php  echo $purchasetype; ?>
              </td>
            </tr>
            <tr height="50"> 
              <td width="200" >Brief Description of expenditure incurred for :</td>
              <td colspan="3"> 
                <?php  
                if($Description)
                  echo str_replace("\n", "<br>", $Description); 
                else echo "&nbsp;";
              ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Vendor :</td>
              <td colspan="3">
                <?php 
				
				 $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 '$supplierid' and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 //echo $sql_count;
				 
				if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo $suppliername; ?><?php  if ( $vip_count > 0) { ?> </span><?php   }   
				
				 
				 
				 
				 ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payee :</td>
              <td colspan="3"> 
                <?php  
                  if($Payee) echo $Payee; 
                  else echo "&nbsp;";
                ?>
              </td>
            </tr>
             <tr height="20"> 
              <td width="200">Invoice number :</td>
              <td colspan="3"> 
                <?php  
                  echo $InvoiceNo; 
                ?>
              </td>
            </tr>
            <tr height="20">
              <td width="200">Offset with Invoice :</td>
              <td colspan="3">
                <?php 
                	if($OffSet=='Y'){
                		 echo "Yes";
                		 for($j=1;$j<=$offset_number;$j++){
                		 	$OffsetAmt="OffsetAmt".$j;
${$OffsetAmt} = $_POST[$OffsetAmt] ?? "";
                		 	$OffsetAmt=${$OffsetAmt};
                		 	$OffsetTo="OffsetTo".$j;
${$OffsetTo} = $_POST[$OffsetTo] ?? "";
                		 	$OffsetTo=${$OffsetTo}; //InvoicePaymentID
                		 	
                		 	$SQL="SELECT CONCAT(CoName,' (',Ccy,')') As CoName from $table_str
                		 		left join tblDebtor on $table_str.DebtorID=tblDebtor.ID
                		 		where $table_str.ID='$OffsetTo'";
                		 	
                		 	/*	
                		 	$SQL="SELECT CoName from tblDebtor where ID='$OffsetTo'";
                		 	*/
                		 	$db_res=mysqli_query($insightDBLink,$SQL);
                		 	$db_row=mysqli_fetch_object($db_res);
                		 	if($OffsetAmt){
                		 		echo "<br>Offset amount : ";
                				if($Ccy!='')echo $Ccy;
                				else echo $local_ccy;
                				echo number_format($OffsetAmt,2);
                				echo " / Offet To : ".$db_row->CoName;
                		 	}//end if
                		 }//end for
                		 //modified by karen 2004-10-14
                		echo "<BR>Payment after offset: ";
                		if($Ccy!='')echo $Ccy;
                		else echo $local_ccy;
                		echo " ".number_format($PmtAfterOffset,2);
              			//modified by karen 2004-10-14
                	}
                	else if($OffSet=='N')echo "No";
                ?>
              </td>
            </tr>
            <tr height="20">
              <td width="200">Payment Method:</td>
              <td colspan="3">
                 <?php  
                  if($PayMethod==1)  echo "By Cheque";
                  else if($PayMethod==2)  echo "By Remittance";
                  else if($PayMethod==3){
                  	  echo "Others -- ".$PayDesc;
                  }
                  
                ?>
              </td>
            </tr>
            <tr height="20"> 
              <td width="200">Payment Due Date :</td>
              <td colspan="3"> 
                <?php  
                  echo $Hid_DueDate; 
                  
                ?>
              </td>
            </tr>
            
            <?php  //modified by karen 2004-09-14 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. :</TD>
       		 <td colspan="3"><?php echo $tmp_Attach?>
       		 <?php 
         	 //modified by karen 2004-11-02
         	 if($tmp_AttachLnk){
         	 	if($tmp_Attach) echo ", ";
         	 	echo $tmp_AttachLnk." (slave)";
         	 }
         	 ?>
         	 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
         
          </table>
          <p>&nbsp;</p>
	</td>
      </tr>
      <tr class="TContent"> 
        <td valign="top">
          <p>&nbsp;</p>
         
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
           
           <?php  //modified by karen 2005-01-17 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="175" height="25">No. of Verifier :</td>
              <td height="25"> 
               <?php  echo $NoOfVerifier; ?></td>
            </tr>
            <tr> 
             <td height="25" width="190">Verifier 1 : </td>
             <td height="25" colspan="3"> 
             <?php  echo $verifier ?>
             </td>
           </tr>
        
        <?php 
          if($NoOfVerifier=='2'||$NoOfVerifier=='3'){
	      
            echo "<tr><td width='183' height='25'>Verifier 2: </td>";
            echo "<td>$verifier2</td></tr>";
          }
          if ($NoOfVerifier=='3'){
    	      
            echo "<tr><td width='183' height='25'>Verifier 3: </td>";
            echo "<td>$verifier3</td></tr>";
          }
        ?>
         
          </table> 
          <?php //end modified by karen 2005-01-17 ?>
         
       
          
          
          
         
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
              <td width="175" height="25">No. of Approver :</td>
              <td height="25"> 
               <?php  echo $Approver; ?></td>
            </tr>
            <tr> 
             <td height="25" width="190">Approver 1 : </td>
             <td height="25" colspan="3"> 
             <?php  echo $approver1 ?>
             </td>
           </tr>
        
        <?php 
          if($Approver=='2'||$Approver=='3'){
	      
            echo "<tr><td width='183' height='25'>Approver 2: </td>";
            echo "<td>$approver2</td></tr>";
          }
          if ($Approver=='3'){
    	      
            echo "<tr><td width='183' height='25'>Approver 3: </td>";
            echo "<td>$approver3</td></tr>";
          }
        ?>
        
         
         <?php  //modified by karen 2004-12-16 ?>
            <tr><td colspan="2" height="50"></td></tr>
           
            <tr>
            <td colspan="2">
            <b>Payment Authorization<br>
            ==================================================================</b>
            </td>
            </tr>
            <?php  //modified by karen 2004-12-16 ?>
         
         
         <?php  //modified by karen 2004-09-20 ?>
            <tr> 
             <td height="25" width="175">Fin. Verifier *:  </td>
             <td height="25"><?php  echo $fin_verifier ?>
             </td>
           </tr>
          <?php //end modified by karen 2004-09-20 ?>
         
         
         
          <?php  //modified by karen 2004-09-20 ?>
            <tr> 
             <td height="25" width="175">Fin. Approver *:  </td>
             <td height="25">
             <?php  
             //modified by karen 2004-11-26
             if($Fin_Approver=='NA') echo "(No need to select fin. approver)";
             else echo $fin_approver; 
             ?>
             </td>
           </tr>
		    <?php  //RAVI RAI ADDED 7 AUGUST 2006 ?>
		    <tr> 
             <td height="25" width="175">CEO Approver :  </td>
             <td height="25">
             <?php  
             //modified by karen 2004-11-26
             if($CEO_Approver=='NA') echo "(No need to select CEO approver)";
             else echo $CEO_Approver; 
             ?>
             </td>
           </tr>
			 <?php  //RAVI RAI ADDED 7 AUGUST 2006 ?>
           <tr> 
             <td height="25" width="175">Processor *:  </td>
             <td height="25"><?php  echo $processor; ?>
             </td>
           </tr>
           <tr> 
             <td height="25" width="175">Payment Processor *:  </td>
             <td height="25"><?php  echo $processor_2; ?>
             </td>
           </tr>
          <?php //end modified by karen 2004-09-20 ?>
          
          <tr> 
            <td width="190" height="25">Status : </td>
            <td height="25" width="574">Saved</td>
          </tr>
          <tr> 
            <td height="25" colspan="2"><div align="right"><?php  button(printbtn); ?> 
            <?php  
              if($PHP_AUTH_USER==$Requester){
                 button(submit); 
              }
           ?>
           <?php  button(exitbtn); ?>
           </div></td>
         </tr>
       </table>
       <p>&nbsp;</p>
     </td>
   </tr>
 </table>
</form>
</CENTER>

</BODY>
</HTML>

