<?php 

 $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once("CR_Common.php");
include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/helper/pct_common_helpers.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/logger.php');
global $logger;
global $insightDBLink;
global $PHP_AUTH_USER;

$ID = _request_function("ID");
$RecurTotal = _request_function("RecurTotal", 0);
$row_num = _request_function("row_num", 0);
$offset_number = _request_function("offset_number", 0);
$click_gen = _request_function("click_gen", 0);
$Creator = _request_function("Creator");
$CreatorID = _request_function("CreatorID");
$PositionID = _request_function("PositionID");
$Disable_Ccy = _request_function("Disable_Ccy", 0);
$potol = _request_function("potol", 0);
$Position = _request_function("Position");
$Department = _request_function("Department");
$DeptID = _request_function("DeptID");
$DupInvoice_Result = _request_function("DupInvoice_Result");
$Verifier = _request_function("Verifier");
$Verifier2 = _request_function("Verifier2");
$Verifier3 = _request_function("Verifier3");
$Action = _request_function("Action");
$Fin_Verifier = _request_function("Fin_Verifier");
$Fin_Approver = _request_function("Fin_Approver");
$Processor = _request_function("Processor");
$Processor_2 = _request_function("Processor_2");
$Str1 = _request_function("Str1");
$Str2 = _request_function("Str2");
$Str3 = _request_function("Str3");
$Str4 = _request_function("Str4");
$Str5 = _request_function("Str5");
$Str6 = _request_function("Str6");
$Str7 = _request_function("Str7");

  //Check user's group
  $SQL="SELECT StaffRegionID FROM tblReportingLevel WHERE LoginName='$PHP_AUTH_USER'";
  $res=mysqli_query($insightDBLink,$SQL);
  $row=mysqli_fetch_object($res);
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($row->StaffRegionID); //file in /phpInc/function.inc.php


	
  // get the creator's english name, position & dept
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname, LoginName, Department, 
  tblDepartment.DeptName, Title, tblTitle.TitleName,
  tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblDepartment on Department=tblDepartment.ID
  LEFT JOIN tblTitle on Title=tblTitle.ID
  LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  WHERE LoginName= '$PHP_AUTH_USER' ";
  $result=mysqli_query($insightDBLink,$SQL);
  
  $creatrow=mysqli_fetch_object($result);  
  $StaffNameEnglish=$creatrow->StaffNameLast.", ".$creatrow->StaffNameFirst;
  if($creatrow->StaffNickname) { $StaffNameEnglish .= ", ".$creatrow->StaffNickname; }
 

 //kit chu added 21 Mar 2011
//Default CFO approver
$SQL_CFO="SELECT a.StaffNameFirst, a.StaffNameLast, a.StaffNickname, a.LoginName
FROM tblStaffInfo a, tblStaffGps b 
WHERE a.loginName=b.loginName and b.GroupID= 'PRCFO' ";
$result_CFO=mysqli_query($insightDBLink,$SQL_CFO);
  
$row_CFO=mysqli_fetch_object($result_CFO);  
$CFONameEnglish=$row_CFO->StaffNameLast.", ".$row_CFO->StaffNameFirst;
if($row_CFO->StaffNickname) { $CFONameEnglish .= ", ".$row_CFO->StaffNickname; }

$CFO_Login=$row_CFO->LoginName;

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

?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<SCRIPT type="text/javascript" src="function_finance.js"></SCRIPT>
<script type="text/javascript" src="cr_common.js"></script>

<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>

<script>
<!--

<?php  



   	$SQL="SELECT *
    		FROM tblChqReq
    		WHERE ID= '$ID' ";
   	$result=mysqli_query($insightDBLink,$SQL);
   	$matchrow=mysqli_fetch_object($result);
   	
   	$NoOfApprover=$matchrow->NoOfApprover;
   	$NoOfVerifier=$matchrow->NoOfVerifier;
   	$VerifiedBy=$matchrow->VerifiedBy;
  	$VerifiedBy2=$matchrow->VerifiedBy2;
  	$VerifiedBy3=$matchrow->VerifiedBy3;
  	$FinVerifiedBy=$matchrow->FinVerifiedBy;
  	$FinApprover=$matchrow->FinApprover;
  	$CFOApprover=$matchrow->CFOApprover;
  	$CEOApprover=$matchrow->CEOApprover;
  	$ProcessedBy=$matchrow->ProcessedBy;
  	$ProcessedBy_2=$matchrow->ProcessedBy_2;
  	$CreatorID=$matchrow->CreatedBy;
  	$Requester=$matchrow->Requester;
  	$Approver1=$matchrow->Approver1;
  	$Approver2=$matchrow->Approver2;
  	$Approver3=$matchrow->Approver3;
  	$CRRefNo=$matchrow->CRRefNo;
  	$RefNo=$matchrow->ID;
  	$ReqDate=$matchrow->ReqDate;
  	$CoEntity=$matchrow->CoEntity;
  	$RegionCodeDb=$matchrow->RegionCode;
  	$UrgentReason=$matchrow->UrgentReason;
  	$Ccy=$matchrow->Ccy;
  	$PayType=$matchrow->PayType;
  	$InvoiceAmt=$matchrow->InvoiceAmt;
  	$ChqAmt=$matchrow->ChqAmt;
  	$Description=$matchrow->Description;
  	$VendorList=$matchrow->Vendor; 
  	$Payee=$matchrow->Payee;
  	$InvoiceNo=$matchrow->InvoiceNo;
  	$InvoiceDate=$matchrow->InvoiceDate;
  	$OffSet=$matchrow->OffSet;
  	$PmtAfterOffset=$matchrow->PmtAfterOffset;
  	$PayMethod=$matchrow->PayMethod;
  	$PayDesc=$matchrow->PayDesc;
  	$DueDate=$matchrow->DueDate;
  	$Attachment=$matchrow->Attachment;
  	$Attachment_lnk=$matchrow->Attachment_lnk;
  	$HoldReason=$matchrow->HoldReason;
  	
  	//modified by karen 2007-11-01 #448
  	$SQL="SELECT * FROM tblChqReq_Details 
  		WHERE ChqReqID='$ID' order by ID";
  	$des_res=mysqli_query($insightDBLink,$SQL);
  	while($des_row=mysqli_fetch_object($des_res)){
  	
  		$Chk[]="on";
  		
  		//modifeid by karen 2008-11-18 #805 CR phase 2
		$tmp_RegionCode=$des_row->RegionCode;
                $RegionCode[]=$tmp_RegionCode;
                    	
  		$tmp_Charge_Desc=$des_row->ChargeDesc;
		$Charge_Desc[]=str_replace("\'","'",$tmp_Charge_Desc);
			
		$tmp_Charge=$des_row->Amount;
	        $Charge[]=$tmp_Charge;
                    	
	        $RecurTotal+=$tmp_Charge;
        
	         $row_num++;
	}//end while
	
	//////////////////////////////////
   	//start edit by karen 12-8-03
   	$SQL="SELECT ChqReqID, OffSetAmt, DebtorID, InvoicePaymentID FROM tblChqReqOffset
   		WHERE ChqReqID='$ID'";
   	$db_result=mysqli_query($insightDBLink,$SQL);
   	$number=mysqli_num_rows($db_result);
   	if(!$offset_number) $offset_number=$number;
   	$count=1;
   	while($db_row=mysqli_fetch_object($db_result)){
                $OffsetAmt[$count]=$db_row->OffSetAmt;
                $OffsetTo[$count]=$db_row->InvoicePaymentID;
                $count++;
        }
                	
   	
   	//end edit by karen 12-8-03
   	//////////////////////////////////

   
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

    if(strlen($Str1)==0){
      $Str1 = "EnglishName = new Array( \"$StaffNameEnglish\" ";
    }else{
      $Str1=$Str1.", \"$StaffNameEnglish\" ";
    }
    
    if(strlen($Str2)==0){
      $Str2 = "LoginName = new Array( \"$row->LoginName\" ";
    }else{
      $Str2=$Str2.", \"$row->LoginName\" ";
    }
    	
    if(strlen($Str3)==0){
      $Str3 = "DeptID = new Array( \"$row->Department\" ";
    }else{
      $Str3=$Str3.", \"$row->Department\" ";
    } 
    
    if(strlen($Str4)==0){
      $Str4 = "Dept = new Array( \"$row->DeptName\" ";
    }else{
      $Str4=$Str4.", \"$row->DeptName\" ";
    }
    
    if(strlen($Str5)==0){
      $Str5 = "PositionID = new Array( \"$row->Title\" ";
    }else{
      $Str5=$Str5.", \"$row->Title\" ";
    } 
    
    if(strlen($Str6)==0){
      $Str6 = "Position = new Array( \"$row->TitleName\" ";
    }else{
      $Str6=$Str6.", \"$row->TitleName\" ";
    }
    
    if(strlen($Str7)==0){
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
   $Str7='';
  

   //make array of currency exchange
   $SQL="SELECT CurrencyFrom, CurrencyTo, Period, Rate
    FROM tblExchange
    ORDER by CurrencyTo ASC";
   $result=mysqli_query($insightDBLink,$SQL);
   
   while($row=mysqli_fetch_object($result)){
   		//$tmpRate = round(1 / ($row->Rate),3);
   	
     if(strlen($Str1)==0){
	$Str1 = "CcyFrm = new Array( \"$row->CurrencyFrom\" ";
     }else{
	$Str1=$Str1.", \"$row->CurrencyFrom\" ";
     }
     if(strlen($Str2)==0){
        $Str2 = "CcyTo = new Array( \"$row->CurrencyTo\" ";
     }else{
	$Str2=$Str2.", \"$row->CurrencyTo\" ";
     }	
     if(strlen($Str3)==0){
        $Str3 = "Period = new Array( \"$row->Period\" ";
     }else{
	$Str3=$Str3.", \"$$row->Period\" ";
     } 
     if(strlen($Str4)==0){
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
   
   //=======================================
   //modified by karen 2005-01-07
   $Str7 = "Auth_Appr_Name = new Array (\"Lovatt, Dan\", \"Liew, Denis\");\n";
   $Str8 = "Auth_Appr_ID = new Array (\"danl\", \"denisl\");\n";
   echo $Str7;
   echo $Str8;
  //=======================================
?>

function Offset_Generate(){
 str = "ShowSave.php";
 FrmCRApp.action = str;
 
 if (isNaN(document.FrmCRApp.offset_number.value)){
   alert("Your input for number of record for offset is invalid! Please enter again.");
   document.FrmCRApp.offset_number.value = "";
 }
 else if(document.FrmCRApp.offset_number.value.length){
   if(document.FrmCRApp.Ccy.disabled) document.FrmCRApp.Disable_Ccy.value=1;
   else document.FrmCRApp.Disable_Ccy.value=0;
   document.FrmCRApp.Ccy.disabled=false;
   document.FrmCRApp.Rate.disabled=false;
   document.FrmCRApp.click_gen.value=1;
   
   document.FrmCRApp.submit();
 }
}


<?php  //modified by karen 2004-10-14 
?>

function chkAmt(input){
 if (isNaN(input.value)){
   alert("Your input is invalid! Please enter again.");
   input.value = "";
   return false;
 }
 else{
 if (!isNaN(input.value))
 {
 	if (input.value > 0)
 	{
  if (document.FrmCRApp.Ccy[document.FrmCRApp.Ccy.selectedIndex].value=='JPY' || document.FrmCRApp.Ccy[document.FrmCRApp.Ccy.selectedIndex].value=='KRW')
	 input.value = Math.round(parseFloat(input.value)*1)/1;
  else
  	 input.value = Math.round(parseFloat(input.value)*100)/100;
  	 }
  
  }
   return true;
 }
}
function chkAmtChng()
{
	
var count;
if((document.FrmCRApp.Approver1.value=='') && (document.FrmCRApp.Approver2.value=='') && (document.FrmCRApp.Approver3.value=='') && (document.FrmCRApp.Fin_Approver.value==''))
	count=1;
else 
	count=0;
if(count==0)
	{
    document.FrmCRApp.Approver1.value='';
	document.FrmCRApp.Approver1Name.value='';
	document.FrmCRApp.Approver2.value='';
	document.FrmCRApp.Approver2Name.value='';
	document.FrmCRApp.Approver3.value='';
	document.FrmCRApp.Approver3Name.value='';
	document.FrmCRApp.Fin_Approver.value='';
	document.FrmCRApp.Fin_ApproverName.value='';
	displayCFO(0);
	displayCEO(0);
	alert("Approver(s) names have been reset as Payment Amount is changed");
	return false;
 }
 else 
	 return true;
}//end of function

function CalOffset(input){
 var offset_tol;
 offset_tol=0;
  		
 if(chkAmt(input)){
 	if(document.FrmCRApp.ChqAmt.value==''){
 		alert("Please input payment amount first");
 		input.value="";
 	}else{
 		<?php  for($j=1;$j<=$offset_number;$j++){?> 
  			amt=parseFloat(document.FrmCRApp.OffsetAmt<?php echo $j?>.value);
  			if(amt) offset_tol=offset_tol+amt;
  		<?php  } ?>
  		
  		document.FrmCRApp.PmtAfterOffset.value=parseFloat(document.FrmCRApp.ChqAmt.value) - offset_tol;
  	}
 }
 
}

function CopyPayAmt(){
	document.FrmCRApp.ChqAmt.value=document.FrmCRApp.InvoiceAmt.value;
    chkAmtChng();
	CalcUSD();	//RAVI RAI ADDED 7 AUG 2006
}
<?php  //modified by karen 2004-10-14 ?>


function exitbtn(){
  window.close();
}

function reset(){
  document.FrmCRApp.reset();
  this.document.all["approver2"].style.display = "none";
  this.document.all["approver3"].style.display = "none";
}
//RAVI RAI ADDED 7 AUG 2006
function CalcUSD()

{
 var usd_rate;
  
  //alert ("Inside CalcUSD");
  chqamt=document.FrmCRApp.ChqAmt.value;
  ccy=document.FrmCRApp.Ccy.value;
  
  tmp_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
  usd_amt=chqamt*usd_rate;
  document.FrmCRApp.USD_Amt.value=usd_amt;

//RAVI RAI ADDED 7 AUG 2006
}

function save(){
  
 <?php  //modified by karen 2004-09-06 ?>
  var extra_appr;
  var usd_rate;
  
  chqamt=document.FrmCRApp.ChqAmt.value;

  ccy=document.FrmCRApp.Ccy.value;

  tmp_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
  usd_amt=chqamt*usd_rate;
  
  if(usd_amt>100000) extra_appr=1;
 <?php  //modified by karen 2004-09-06 ?>
  
  <?php  //modified by karen 2005-01-17?>
  vr1name=document.FrmCRApp.VerifierName.value;
  vr2name=document.FrmCRApp.VerifierName2.value;
  vr3name=document.FrmCRApp.VerifierName3.value;
  
  appr1name=document.FrmCRApp.Approver1Name.value;
  appr2name=document.FrmCRApp.Approver2Name.value;
  appr3name=document.FrmCRApp.Approver3Name.value;
  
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
  verifier_id=document.FrmCRApp.Verifier.value;
  <?php  //modified by karen 2005-01-17?>
  verifier2_id=document.FrmCRApp.Verifier2.value;
  verifier3_id=document.FrmCRApp.Verifier3.value;
  
  approver1_id=document.FrmCRApp.Approver1.value;
  approver2_id=document.FrmCRApp.Approver2.value;
  approver3_id=document.FrmCRApp.Approver3.value;
   if(document.FrmCRApp.CEO_Approver.value==document.FrmCRApp.Hid_CEOLogin.value){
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
  	amt=parseFloat(document.FrmCRApp.OffsetAmt<?php echo $j?>.value);
  	offset_tol=offset_tol+amt;
  <?php  } ?> 
  
  var no;
  for (i=0;i<3;i++){
    if (document.FrmCRApp.NoOfApprover[i].checked == true) {
      no=i+1;
    }
  }
  
  <?php  //modified by karen 2005-01-17 ?>
  var vr_no;
  for (i=0;i<3;i++){
    if (document.FrmCRApp.NoOfVerifier[i].checked == true) {
      vr_no=i+1;
    }
  }
  
   <?php  //modified by karen 2008-08-01 ?>
  var tmp_RecurTotal;
  var tmp_InvoiceAmt;
  var tmp_chqamt;
  tmp_RecurTotal=0;
  tmp_InvoiceAmt=0;
  tmp_chqamt=0;
  
  tmp_RecurTotal=parseFloat(document.FrmCRApp.Hid_RecurTotal.value);
  tmp_InvoiceAmt=parseFloat(document.FrmCRApp.InvoiceAmt.value);
  tmp_chqamt=parseFloat(chqamt);
  <?php  //modified by peter 2009-05-14 ?>
  

  if(document.FrmCRApp.VendorList.value ==''){
      alert("Please choose vendor name!");
  }
  else if(document.FrmCRApp.DueDate.value.length==0){
      alert("Payment due date missing.");
  }

   else if(document.FrmCRApp.CoEntity.value==''){ 
    alert("Company name missing!");
  }

  
  

  <?php  //modified by karen 2004-10-14?>
  else if(document.FrmCRApp.InvoiceAmt.value.length==0){
    alert("Invoice Amount missing!");
    document.FrmCRApp.InvoiceAmt.focus();
  }
  else if(document.FrmCRApp.ChqAmt.value.length==0){
    alert("Payment Amount missing!");
    document.FrmCRApp.ChqAmt.focus();
  }
  else if(document.FrmCRApp.InvoiceNo.value==""){
  	alert("Please input invoice number!");
  }
  <?php  //modified by karen 2008-11-19 #805 ?>
  else if(document.FrmCRApp.DupInvoice_Result.value!='Invoice checked'){
  	alert("Please click 'check invoice' for invoice duplication check!");
  }
  else if(document.FrmCRApp.InvoiceDate.value.length==0){
      alert("Invoice date missing.");
  }
 <?php  for($j=1;$j<=$offset_number;$j++){?> 
  else if(document.FrmCRApp.OffSet[0].checked == true && document.FrmCRApp.OffsetAmt<?php echo $j?>.value==''){
  	alert("Please input offset amount!");
  }
  else if(document.FrmCRApp.OffSet[0].checked == true && document.FrmCRApp.OffsetTo<?php echo $j?>.value==''){
  	alert("Please input offset to!");
  }
 <?php  } ?>
  else if(offset_tol>parseFloat(document.FrmCRApp.ChqAmt.value)){
 	alert("Total offset amount cannot greater than the cheque amount!");
 }
 
  <?php  //modified by karen 2008-08-01 ?>
 //else if(tmp_RecurTotal!=tmp_InvoiceAmt){
 //	alert("Total amount should be the same as Invoice Amount!");
// }
 else if(tmp_chqamt>tmp_InvoiceAmt){
 	alert("Payment amount should be less than or equal to Invoice Amount!");
 }
 <?php  //modified by karen 2008-08-01 ?>
 
  else if(document.FrmCRApp.PayMethod.value==3 && document.FrmCRApp.PayDesc.value.length==0){
  	alert("Please input others payment method!");
  }
  <?php  //modified by karen 2008-10-08 ?>
  <?php  if($Attachment=='' && $Attachment_lnk==''){ ?>
  else if(document.FrmCRApp.userfile.value.length=="" && document.FrmCRApp.Attachment_lnk.value.length==""){
  	alert("Please upload the supporting doc. or select existing attachment from database!!");
  }
  <?php  } ?>
  <?php  //modified by karen 2004-11-02 ?>
  
   <?php  //modified by karen 2004-09-20 ?>
  else if (document.FrmCRApp.VerifierName.value.length == 0) {
    alert("Please select an verifier!");
  }
  else if (document.FrmCRApp.Fin_VerifierName.value.length == 0) {
    alert("Please select an fin. verifier!");
  }
  else if (document.FrmCRApp.Fin_ApproverName.value.length == 0) {
    alert("Please select an fin. approver!");
  }
  else if (document.FrmCRApp.ProcessorName.value.length == 0) {
    alert("Please select processor!");
  }
  else if (document.FrmCRApp.ProcessorName_2.value.length == 0) {
    alert("Please select payment processor!");
  }
  <?php  //modified by karen 2004-09-20 ?>
  
  <?php  //modified by karen 2004-12-17 ?>
 // else if(danl_found=='1' && spec_appr_found=='0'){
  //	alert("Since request need CEO Approval, you must have either "+appr_str+" as functional verifier or functional approver");
  //}
  <?php  //modified by karen 2004-12-17 ?>
  
  <?php  //modified by karen 2005-01-07 ?>
  //else if(auth_20000_appr=='1' && auth_20000_appr_found=='0'){
  	//alert("Since the total amount is greater than US$20,000, you must have either "+appr_20000_str+" as functional approver");
  //}
  //else if(auth_50000_appr=='1' && auth_50000_appr_found=='0'){
  	//alert("Since the total amount is greater than US$50,000, you must have either "+appr_50000_str+" as functional approver");
  //}
  <?php  //modified by karen 2005-01-07 ?>
  
   <?php  //modified by karen 2005-01-17 ?> 
  else if (document.FrmCRApp.VerifierName.value.length == 0) {
    alert("Please select an verifier for Verifier 1!");
  }
  else if(vr_no!='1' && (vr1name==vr2name || vr1name==vr3name || vr2name==vr3name)){
      alert("Verifier duplicate!");
  }
  <?php  //modified by karen 2005-01-17 ?> 
  
  else if (document.FrmCRApp.Approver1Name.value.length == 0) {
    alert("Please select an approver for Approver 1!");
  }
  else if(no!='1'){
    if(appr1name==appr2name || appr1name==appr3name || appr2name==appr3name){
      alert("Approver duplicate!");
    }

    else{
      tmp = document.FrmCRApp.ChqAmt.value;	 
      tmp = Math.round(tmp*100)/100;
      document.FrmCRApp.ChqAmt.value=tmp;
      
      document.FrmCRApp.Ccy.disabled=false;
      if(offset_tol){
      	<?php  //modified by karen 2004-10-14 ?>
      	if(document.FrmCRApp.PmtAfterOffset.value==''){
      		alert("Payment after offset missing!");
      	}	
      	<?php  //modified by karen 2004-10-14 ?>

      	else if(window.confirm('Have you double check the offset amount?')){
		if (chkApprlimit())
  		document.FrmCRApp.submit();
      	}
      }else{
      	<?php  //modified by karen 2004-09-06 ?> 
        if(extra_appr){
			if (chkApprlimit())
		if(window.confirm('IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon Insight approval!!')){
  			document.FrmCRApp.submit();
      		}
	}else{
	<?php  //modified by karen 2004-09-06 ?>
			if (chkApprlimit())
      		document.FrmCRApp.submit();
      	}
      	<?php  //modified by karen 2004-09-06 ?>
      }
    }  
  }
  else {
    tmp = document.FrmCRApp.ChqAmt.value;	 
    tmp = Math.round(tmp*100)/100;
    document.FrmCRApp.ChqAmt.value=tmp;
    
    document.FrmCRApp.Ccy.disabled=false;
     if(offset_tol){
      	if(document.FrmCRApp.PmtAfterOffset.value==''){
      		alert("Payment after offset missing!");
      	}	
      	
		else if(window.confirm('Have you double check the offset amount?')){
  		if (chkApprlimit())
		document.FrmCRApp.submit();
      	}
     }else{
    	if(extra_appr){
			if (chkApprlimit())
		if(window.confirm('IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon Insight approval!!')){
  			document.FrmCRApp.submit();
      		}
	}else{
	<?php  //modified by karen 2004-09-06 ?> 
			if (chkApprlimit())
			//alert(CRAmount+' > ' +Maxlimit);

      		document.FrmCRApp.submit();
      	}
      	<?php  //modified by karen 2004-09-06 ?>
     }
  }

}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}



<?php 
	 //Ravi rai 09-11-06
 $VerBudg1=0;
 $VerBudg2=0;
 $VerBudg3=0;
 $AprBudg1=0;
 $AprBudg2=0;
 $AprBudg3=0;
 
//modified by karen 2007-03-05 add CoCode
    if ($ID) {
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
    }
 ?>



function init(){

  var creator;
  var requester;
  var approver1;
  var approver2;
  var approver3;
  var approver1id;
  var approver2id;
  var approver3id;
  
  var verifier;
  var verifierid;
  var verifier2;
  var verifierid2;
  var verifier3;
  var verifierid3;

  var fin_verifier;
  var fin_verifierid;
  var fin_approver;
  var fin_approverid;
  var CFO_Approver;
  var CFO_ApproverID;
  var CEO_Approver;
  var CEO_ApproverID;
  var processor;
  var processorid;
  var processor_2;
  var processorid_2;
  
  
  numapp=<?php  echo $NoOfApprover; ?>;
  
  <?php  //modified by karen 2005-01-18 ?>
  numvr=<?php  echo $NoOfVerifier?>;
  
  for(i=0;i<LoginName.length;i++){
    
     if(numvr==1){
      	if(LoginName[i]=='<?php  echo $VerifiedBy; ?>'){
      	  verifier=EnglishName[i];
      	  verifierid=LoginName[i];
      	}
     }
     else if(numvr==2){
     	if(LoginName[i]=='<?php  echo $VerifiedBy; ?>'){
          verifier=EnglishName[i];
          verifierid=LoginName[i];
        }
        if(LoginName[i]=='<?php  echo $VerifiedBy2; ?>'){
          verifier2=EnglishName[i];
          verifierid2=LoginName[i];
        }
     }
     else if(numvr==3){
        if(LoginName[i]=='<?php  echo $VerifiedBy; ?>'){
          verifier=EnglishName[i];
          verifierid=LoginName[i];
        }
        if(LoginName[i]=='<?php  echo $VerifiedBy2; ?>'){
          verifier2=EnglishName[i];
          verifierid2=LoginName[i];
        }
        if(LoginName[i]=='<?php  echo $VerifiedBy3; ?>'){
          verifier3=EnglishName[i];
          verifierid3=LoginName[i];
        }
     }
    
    
    if(LoginName[i]=='<?php  echo $FinVerifiedBy; ?>'){
        fin_verifier=EnglishName[i];
        fin_verifierid=LoginName[i];
    }
    
    if('<?php  echo $FinApprover; ?>'==''){
        fin_approver="No need to select fin. approver";
        fin_approverid="";
    }
    else if(LoginName[i]=='<?php  echo $FinApprover; ?>'){
        fin_approver=EnglishName[i];
        fin_approverid=LoginName[i];
    }
	else if(LoginName[i]=='<?php  echo $CFOApprover; ?>'){
        CFO_Approver=EnglishName[i];
        CFO_ApproverID=LoginName[i];
    }
	else if(LoginName[i]=='<?php  echo $CEOApprover; ?>'){
        CEO_Approver=EnglishName[i];
        CEO_ApproverID=LoginName[i];
    }
        
    if(LoginName[i]=='<?php  echo $ProcessedBy; ?>'){
        processor=EnglishName[i];
        processorid=LoginName[i];
    }
     if(LoginName[i]=='<?php  echo $ProcessedBy_2; ?>'){
        processor_2=EnglishName[i];
        processorid_2=LoginName[i];
    }
      
    if(LoginName[i]=='<?php  echo $CreatorID; ?>'){
      creator=EnglishName[i];
    }
    if(LoginName[i]=='<?php  echo $Requester; ?>'){
      requester=EnglishName[i];
      deptId=DeptID[i];
      deptname=Dept[i];
      positionId=PositionID[i];
      position=Position[i];
      currency=Currency[i];
    }
    
  }  
  document.FrmCRApp.Creator.value=creator;
  document.FrmCRApp.RequesterName.value=requester;  
  document.FrmCRApp.DeptID.value=deptId;  
  document.FrmCRApp.Department.value=deptname;  
  document.FrmCRApp.PositionID.value=positionId;  
  document.FrmCRApp.Position.value=position;  
  
  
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
  
  if (numapp==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.FrmCRApp.Approver2Name.value = "";
    document.FrmCRApp.Approver2.value = "";
    document.FrmCRApp.Approver3Name.value = "";
    document.FrmCRApp.Approver3.value = "";
    
    document.FrmCRApp.Approver1Name.value=approver1;
    document.FrmCRApp.Approver1.value=approver1id;    
    
  } else if (numapp==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.FrmCRApp.Approver3Name.value = "";
    document.FrmCRApp.Approver3.value = "";
    
    document.FrmCRApp.Approver1Name.value=approver1;
    document.FrmCRApp.Approver1.value=approver1id;    
    document.FrmCRApp.Approver2Name.value=approver2;
    document.FrmCRApp.Approver2.value=approver2id;    
    
  } else if (numapp==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
    
    document.FrmCRApp.Approver1Name.value=approver1;
    document.FrmCRApp.Approver1.value=approver1id;    
    document.FrmCRApp.Approver2Name.value=approver2;
    document.FrmCRApp.Approver2.value=approver2id;    
    document.FrmCRApp.Approver3Name.value=approver3;
    document.FrmCRApp.Approver3.value=approver3id;    
  }  
  
  
  <?php  //modified by karen 2005-01-18 ?>
  if (numvr==1) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "none";
    document.all["verifier3"].style.display = "none";
    
    document.FrmCRApp.VerifierName2.value = "";
    document.FrmCRApp.Verifier2.value = "";
    document.FrmCRApp.VerifierName3.value = "";
    document.FrmCRApp.Verifier3.value = "";
    
    document.FrmCRApp.VerifierName.value=verifier;
    document.FrmCRApp.Verifier.value=verifierid;   
        
    
  } else if (numvr==2) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "block";  
    document.all["verifier3"].style.display = "none";
    
    document.FrmCRApp.VerifierName3.value = "";
    document.FrmCRApp.Verifier3.value = "";
    
    document.FrmCRApp.VerifierName.value=verifier;
    document.FrmCRApp.Verifier.value=verifierid;
    document.FrmCRApp.VerifierName2.value = verifier2;
    document.FrmCRApp.Verifier2.value = verifierid2;
    
  
  } else if (numvr==3) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "block";  
    document.all["verifier3"].style.display = "block";
    
    document.FrmCRApp.VerifierName.value=verifier;
    document.FrmCRApp.Verifier.value=verifierid;    
    document.FrmCRApp.VerifierName2.value=verifier2;
    document.FrmCRApp.Verifier2.value=verifierid2;    
    document.FrmCRApp.VerifierName3.value=verifier3;
    document.FrmCRApp.Verifier3.value=verifierid3; 
  
  }  
  
    //KIT CHU ADDED for CFO APPROVER
	displayCFO('<?php  echo (trim($CFOApprover))?1:0; ?>');
   //KIT CHU ADDED for CFO APPROVER
  
    //RAVI ADDED for CEO APPROVER
	displayCEO('<?php  echo (trim($CEOApprover))?1:0; ?>');
   //RAVI ADDED for CEO APPROVER

  
  <?php //modified by karen 2004-09-20 ?>
  if(fin_verifierid){
 	 document.FrmCRApp.Fin_VerifierName.value=fin_verifier;
 	 document.FrmCRApp.Fin_Verifier.value=fin_verifierid;  
  }
  if(fin_approverid){
 	 document.FrmCRApp.Fin_ApproverName.value=fin_approver;
 	 document.FrmCRApp.Fin_Approver.value=fin_approverid;  
  }
  //KIT CHU 2011-03-23
  if(CFO_ApproverID){
 	 document.FrmCRApp.CFO_Approver.value=CFO_ApproverID;
 	 document.FrmCRApp.CFO_ApproverName.value=CFO_Approver;  
  }
  //KIT CHU 2011-03-23
  //RAVI RAI 09 Aug 2006
  if(CEO_ApproverID){
 	 document.FrmCRApp.CEO_Approver.value=CEO_ApproverID;
 	 document.FrmCRApp.CEO_ApproverName.value=CEO_Approver;  
  }
   //RAVI RAI 09 Aug 2006
  if(processorid){
 	 document.FrmCRApp.ProcessorName.value=processor;
 	 document.FrmCRApp.Processor.value=processorid;  
  }
   if(processorid_2){
 	 document.FrmCRApp.ProcessorName_2.value=processor_2;
 	 document.FrmCRApp.Processor_2.value=processorid_2;  
  }
  <?php //end - modified by karen 2004-09-20 ?>
  
 
 CalcUSD();
}


<?php  //modified by karen 2004-09-13 ?>
function del_attach(ID, Attachment) {
	if(window.confirm('Are you sure to delete the attachment?')) {
		FrmDelAttach.ID.value=ID;
		FrmDelAttach.Attachment.value=Attachment;
		FrmDelAttach.submit();
	}
}
<?php  //modified by karen 2004-09-13 ?>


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
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" <?php  if(!$click_gen) echo "onLoad='init();'"; ?>>

<script>
<!--


function initRate(){

  document.FrmCRApp.Rate.value='';
  <?php  for($i=0; $i<$row_num; $i++){ ?>
	if (!isNaN(document.FrmCRApp.Charge_<?php  echo $i; ?>.value)){
		if (document.FrmCRApp.Charge_<?php  echo $i; ?>.value>0)
		{
	  		 if (document.FrmCRApp.Ccy[document.FrmCRApp.Ccy.selectedIndex].value=='JPY' || document.FrmCRApp.Ccy[document.FrmCRApp.Ccy.selectedIndex].value=='KRW')
	   			document.FrmCRApp.Charge_<?php  echo $i; ?>.value = Math.round(parseFloat(document.FrmCRApp.Charge_<?php  echo $i; ?>.value)*1)/1;
	   		else
	   			document.FrmCRApp.Charge_<?php  echo $i; ?>.value = Math.round(parseFloat(document.FrmCRApp.Charge_<?php  echo $i; ?>.value)*100)/100;
	   	}
	}
  <?php  } ?>
  sumTotal();
  chkAmt(document.FrmCRApp.InvoiceAmt);
  chkAmt(document.FrmCRApp.ChqAmt);
}


function showPODiv(){
 if (document.FrmCRApp.Hv_PO[0].checked == true){
   document.all["ChoosePO"].style.display = "block";
   document.all["ChooseCurr"].style.display = "none";
 }  
 else {
   document.all["ChoosePO"].style.display = "none";
   document.all["ChooseCurr"].style.display = "block";
 }  
}

function showapprover()
{
 //get the no of approvers
 var no;
 for (i=0;i<3;i++)
 {
  if (document.FrmCRApp.NoOfApprover[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "none";
    document.all["approver3"].style.display = "none";

    document.FrmCRApp.Approver2Name.value = "";
    document.FrmCRApp.Approver2.value = "";
    document.FrmCRApp.Approver3Name.value = "";
    document.FrmCRApp.Approver3.value = "";
    
 } else if (no==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.FrmCRApp.Approver3Name.value = "";
    document.FrmCRApp.Approver3.value = "";
    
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
  if (document.FrmCRApp.NoOfVerifier[i].checked == true) {
     no=i+1;
  }
 }

 if (no==1) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "none";
    document.all["verifier3"].style.display = "none";

    document.FrmCRApp.VerifierName2.value = "";
    document.FrmCRApp.Verifier2.value = "";
    document.FrmCRApp.VerifierName3.value = "";
    document.FrmCRApp.Verifier3.value = "";
    
 } else if (no==2) {
    document.all["verifier1"].style.display = "block";
    document.all["verifier2"].style.display = "block";  
    document.all["verifier3"].style.display = "none";

    document.FrmCRApp.VerifierName3.value = "";
    document.FrmCRApp.Verifier3.value = "";
    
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



function calLocal(){
    
    if(document.FrmCRApp.Ccy.value==''){
     document.FrmCRApp.Local_Amt.value=document.FrmCRApp.ChqAmt.value;	 
     
    }
    else{
     if(document.FrmCRApp.Rate.value.length==0){
     	 alert("Please input the currency rate!!");
     }	
     else{
       amt = document.FrmCRApp.Rate.value*document.FrmCRApp.ChqAmt.value;
       amt = parseFloat(amt);
       amt = Math.round(amt*100)/100;
       document.FrmCRApp.Local_Amt.value=amt;
     
       //tol=eval(this.FrmCAApp.Cash_LAmt_0.value);
      
       //tol = parseFloat(tol);
       //tol = Math.round(tol*100)/100;
       //this.FrmCAApp.Cash_Total.value=tol;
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
  if (document.FrmCRApp.NoOfApprover[i].checked == true) {
     no=i+1;
  }
 }
	
//ravi Added for counting Approver

verifier_id=document.FrmCRApp.Verifier.value;
verifier2_id=document.FrmCRApp.Verifier2.value;
verifier3_id=document.FrmCRApp.Verifier3.value;
approver1_id=document.FrmCRApp.Approver1.value;
approver2_id=document.FrmCRApp.Approver2.value;
approver3_id=document.FrmCRApp.Approver3.value;

if(verifier_id=='marc' || verifier2_id=='marc' || verifier3_id=='marc' || approver1_id=='marc') danl_found=1;
 
CRAmount=usd_amt;
//Budget1=parseFloat(document.FrmCRApp.VerBudg1.value);
//Budget2=parseFloat(document.FrmCRApp.VerBudg2.value);
//Budget3=parseFloat(document.FrmCRApp.VerBudg3.value);
Budget1=parseFloat(document.FrmCRApp.BudgetTo1.value);
Budget2=parseFloat(document.FrmCRApp.BudgetTo2.value);
Budget3=parseFloat(document.FrmCRApp.BudgetTo3.value);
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
	
	var alert_flag = 0;
	if ((document.FrmCRApp.CFO_Radio[0].checked) && (CRAmount > Maxlimit)) {
		//if one of the approver in the whole list greater CRAmount
		var ApproverStr = checkBudgetApprover('CR', document.FrmCRApp.USD_Amt.value, document.FrmCRApp.CoEntity.value);
		if (ApproverStr) {
			//check the whole list in approver
			var tmpStr = "The CR amount is more than the approval authority of the functional approver you selected. \nPlease pick the appropriate approver from this list.\n\n"+ApproverStr;
			alert(tmpStr);
			return false;
		} else {
			displayCFO(1);
			alert_flag = 1;
		}
	} else if (document.FrmCRApp.CFO_Radio[1].checked && (CRAmount > Maxlimit)) {
		//if one of the approver in the whole list greater CRAmount
		var ApproverStr = checkBudgetApprover('CR', document.FrmCRApp.USD_Amt.value, document.FrmCRApp.CoEntity.value);
		if (ApproverStr) {
			//check the whole list in approver
			var tmpStr = "The CR amount is more than the approval authority of the functional approver you selected. \nPlease pick the appropriate approver from this list.\n\n"+ApproverStr;
			alert(tmpStr);
			return false;
		}
	}
	
	//Check CEO Logic
	if ((CRAmount > Maxlimit) && (danl_found==0)){
		displayCEO(1);
		alert_flag = 1;
	}
	
	if (alert_flag == 1) alert ("The CR amount is more than the approval authority of any approver. The CR will be directed to BU CFO and CEO approvers.");
	
	if ((CRAmount < Maxlimit ) && (danl_found==0)){
		displayCEO(0);
	}
	
	if (approver2_id=='marc'){
		if (no==3)
		{
			document.FrmCRApp.Approver2.value=document.FrmCRApp.Approver3.value;
			document.FrmCRApp.Approver2Name.value=document.FrmCRApp.Approver3Name.value;
			//this.FrmECApp.Approver[2].checked = true;
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";

			document.FrmCRApp.Approver3Name.value = "";
			document.FrmCRApp.Approver3.value = "";
			
			this.document.all['CEO_app'].style.display="block";
			document.FrmCRApp.CEO_Approver.value=document.FrmCRApp.Hid_CEOLogin.value;
			document.FrmCRApp.CEO_ApproverName.value=document.FrmCRApp.Hid_CEOName.value;
		}
		if (no==2)
		{
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "none";  
			document.all["approver3"].style.display = "none";

			document.FrmCRApp.Approver2Name.value = "";
			document.FrmCRApp.Approver2.value = "";

			this.document.all['CEO_app'].style.display="block";
			document.FrmCRApp.CEO_Approver.value=document.FrmCRApp.Hid_CEOLogin.value;
			document.FrmCRApp.CEO_ApproverName.value=document.FrmCRApp.Hid_CEOName.value;
		}
		
	} 
	if (approver3_id=='marc'){
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";
			document.FrmCRApp.Approver3.value=''
			document.FrmCRApp.Approver3Name.value=''
			this.document.all['CEO_app'].style.display="block";
		document.FrmCRApp.CEO_Approver.value=document.FrmCRApp.Hid_CEOLogin.value;
		document.FrmCRApp.CEO_ApproverName.value=document.FrmCRApp.Hid_CEOName.value;
		
	}
	if (danl_found==1)
	{
		this.document.all['CEO_app'].style.display="none";
		document.FrmCRApp.CEO_Approver.value=' ';
		document.FrmCRApp.CEO_ApproverName.value=' ';
	}
	//ravi rai added 07-11-2006 Dan Lovatt Logic
	
	return true;
}


function chkOthers(){
	if(document.FrmCRApp.PayMethod.value==3){
		document.all['Others'].style.display = "block";
	}else{
		document.FrmCRApp.PayDesc.value='';
		document.all['Others'].style.display = "none";
	}
}


function Num_Gen(){
 str = "ShowSave.php";
 FrmCRApp.action = str;
 var temp1;

 if (isNaN(document.FrmCRApp.row_num.value)){
   alert("Your input for number of items is invalid! Please enter again.");
   document.FrmCRApp.row_num.value = "";
 }
 
 /*else if(document.FrmCRApp.row_num.value.length){
   document.FrmCRApp.click_gen.value=1;
   document.FrmCRApp.submit();

 }*/
 
 else if(document.FrmCRApp.row_num.value.length){
	document.FrmCRApp.Approver1.value='';
	document.FrmCRApp.Approver1Name.value='';
	document.FrmCRApp.Approver2.value='';
	document.FrmCRApp.Approver2Name.value='';
	document.FrmCRApp.Approver3.value='';
	document.FrmCRApp.Approver3Name.value='';
	document.FrmCRApp.Fin_Approver.value='';
	document.FrmCRApp.Fin_ApproverName.value='';
	document.FrmCRApp.CFO_Approver.value=' ';
	document.FrmCRApp.CFO_ApproverName.value=' ';
	this.document.all['CFO_app'].style.display="none";
	document.FrmCRApp.CEO_Approver.value=' ';
	document.FrmCRApp.CEO_ApproverName.value=' ';
	this.document.all['CEO_app'].style.display="none";
	alert("Approver(s) names have been reset as line items is changed");
	
   document.FrmCRApp.click_gen.value=1;
   document.FrmCRApp.submit();

 }
}

function chkCharge(Chk, Charge){

   //chk if charge is valid
   if(Charge.value){
   	if (isNaN(Charge.value)){
   		alert("Your input is invalid! Please enter again.");
   		Charge.value="";
   		Charge.focus();
   	}
   	else{
		  if (document.FrmCRApp.Ccy[document.FrmCRApp.Ccy.selectedIndex].value=='JPY' || document.FrmCRApp.Ccy[document.FrmCRApp.Ccy.selectedIndex].value=='KRW')
			 Charge.value = Math.round(parseFloat(Charge.value)*1)/1;
		  else
		  	 Charge.value = Math.round(parseFloat(Charge.value)*100)/100;
   		Chk.checked=true;
   		sumTotal();
   	}
   }
}

function sumTotal(){
	tol=0;
	<?php  for($j=0;$j<$row_num;$j++){ ?>
		if(document.FrmCRApp.Chk_<?php  echo $j; ?>.checked==true){
			tmp=eval(document.FrmCRApp.Charge_<?php  echo $j; ?>.value);
			if(!tmp) tmp=0;
			tol += tmp;
		}
    	<?php  } ?>
    	
    	<?php  //modified by karen 2008-12-24 debug for kevin ?>
    	tol=Math.round(parseFloat(tol)*100)/100;
    	
    	document.FrmCRApp.RecurTotal.value=tol;
    	document.FrmCRApp.Hid_RecurTotal.value=tol;
    
}

<?php  //start - modified by peter 2009-05-14 #1 ?>
function ChkDupInvoice() {
	if(document.FrmCRApp.InvoiceNo.value==''){
		alert("Please input invoice number first!");
	}else if(document.FrmCRApp.VendorList.value==''){
		alert("Please choose vendor first!");
	}else{
		ChkInvoice.document.ChkInvoice.Submit.value = '1';
		ChkInvoice.document.ChkInvoice.CRID.value = document.FrmCRApp.RefNo.value;
		ChkInvoice.document.ChkInvoice.InvoiceNo.value = document.FrmCRApp.InvoiceNo.value;
		
		ChkInvoice.document.ChkInvoice.VendorList.value = document.FrmCRApp.VendorList.value;
		ChkInvoice.document.ChkInvoice.submit();
	}
}

function ClrDupInvoice_Result(){
	document.FrmCRApp.DupInvoice_Result.value=' ';
}

function displayCFO(value) {
	if (value=="1") {
		document.FrmCRApp.CFO_Radio[1].checked='checked';
		this.document.all['CFO_app'].style.display="block";
		document.FrmCRApp.CFO_Approver.value=document.FrmCRApp.Hid_CFOLogin.value;
		document.FrmCRApp.CFO_ApproverName.value=document.FrmCRApp.Hid_CFOName.value;
		
	} else {
		document.FrmCRApp.CFO_Radio[0].checked='checked';
		this.document.all['CFO_app'].style.display="none";
		document.FrmCRApp.CFO_Approver.value=' ';
		document.FrmCRApp.CFO_ApproverName.value=' ';
	}
}

function displayCEO(value) {
	if (value=="1") {
		this.document.all['CEO_app'].style.display="block";
		document.FrmCRApp.CEO_Approver.value=document.FrmCRApp.Hid_CEOLogin.value;
		document.FrmCRApp.CEO_ApproverName.value=document.FrmCRApp.Hid_CEOName.value;
		
	} else {
		this.document.all['CEO_app'].style.display="none";
		document.FrmCRApp.CEO_Approver.value=' ';
		document.FrmCRApp.CEO_ApproverName.value=' ';
	}
}
<?php  //end - modified by karen 2008-11-19 #805 ?>

//-->

function UploadPurchaseDetails(){
	openWindow('purchase_details_upload.php?RoleUser=Purchase&ChqReqID=<?php  echo $ID ?>',500,400); 
	//openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=Veri',790,240);
}

function EditPurchaseDetails(){
	openWindow('purchase_details_add.php?RoleUser=Purchase&ChqReqID=<?php  echo $ID ?>',700,400); 
	//openWindow('AddAttach.php?ID=<?php echo $ID?>&AddType=Veri',790,240);
}
</script>

<CENTER>

<?php  //modified by karen 2004-09-14 ?>
<form name="FrmDelAttach" action="DelAttach.php" method="post" target="new">
<input type="hidden" name="ID" >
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
<form Enctype="multipart/form-data" name="FrmCRApp" action="CR_Save.php?Action=edit" method="post">
    <input type="hidden" name="ID" value="<?=$ID?>" />
<?php  //modified by karen 2004-09-14 ?>    
    <table width="1000" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696">Payment Requisition</td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Created By :</td>
              <td width="320" height="25"> 
                <input type='text' class='W200' name='Creator' readonly value="<?php echo $Creator?>">
                <input type='hidden' name='CreatorID' value='<?php  echo "$CreatorID";?>'>
              </td>
              <td width="130" height="25">Reference Number :</td>
              <td height="25"><?php  echo $CRRefNo; ?> 
              	<input type='hidden' name='CRRefNo' value='<?php echo $CRRefNo?>'>
      		<input type='hidden' name='RefNo' value='<?php echo $RefNo?>'></td>
            </tr>
            <tr> 
              <td width="100" height="25">Requester : 
                <input type='hidden' name='Requester' value='<?php echo $Requester?>'>
              </td>
              <td width="320" height="25"> 
              <?php 
              	if($Requester){
                	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname
  				FROM tblStaffInfo
  				WHERE LoginName= '$Requester' ";
 			$req_result=mysqli_query($insightDBLink,$SQL);
 			$req_row=mysqli_fetch_object($req_result); 			
 			$Requester_Name=$req_row->StaffNameLast.", ".$req_row->StaffNameFirst;
  			if($req_row->StaffNickname) { $Requester_Name .= ", ".$req_row->StaffNickname; }
                }
                ?>
               <input type='text' class='W200' name='RequesterName' size='10' maxlength='30' readonly value='<?php echo $Requester_Name?>'>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetStaffDetail.php?FormName=FrmCRApp&FieldName=RequesterName&ID=Requester&Type=CR&Ccy=1',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> </td>
              <td width="130" height="25">Request Date :</td>
              <td height="25"> 
                <?php  echo $ReqDate; ?> 
        	<input type='hidden' name='ReqDate' value='<?php echo $ReqDate?>'>
              </td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : 
                <input type='hidden' name='PositionID' value="<?php echo $PositionID?>">
              </td>
              <td width="320" height="25"> 
                <input type="text" class="W250" name="Position" size="10" maxlength="30" readonly value="<?php echo $Position?>">
              </td>
              <td width="130" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : 
             		<input type='hidden' name='DeptID' value="<?php echo $DeptID?>">
              </td>
              <td width="320" height="25"> 
                <input type="text" class="W200" name="Department" size="10" maxlength="30" readonly value="<?php echo $Department?>">
              </td>
              <td width="130" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            
             <?php  //modified by karen 2004-10-05 ?>   
            <tr> 
              <td width="100" height="25">Company : 
              </td>
              <td width="350" height="25"> 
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
                  </select></td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <?php  //modified by karen 2004-10-05 ?>
            
            <?php  //modified by karen 2008-11-18 #805 CR phase 2 remove Regioncode ?>
          
            
          </table>
          <hr size="1" noshade>
        </td>
      </tr>
      
      
       <?php //modified by karen 2004-10-05 ?>
      <tr class="TContent">
      <td>
      	<table width="100%" border="0" cellspacing="0" cellpadding="2">
      	<tr>
      		<td width="300"><b>Please input reason if you want this to be expedited :</b></td>
      		<td><textarea rows="4" cols="30" class="W400B" name="UrgentReason"><?php echo $UrgentReason?></textarea></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <?php //modified by karen 2004-10-05 ?>
      
      <tr class="TContent"> 
	      
        <td valign="top"> 
          <p>&nbsp;</p>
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
                <input type='hidden' name='L_Ccy' value='<?php  echo $creatrow->Ccy; ?>'>
                <input type='text' name='Local_Ccy' class='W50' disabled  value='<?php  echo $creatrow->Ccy; ?>' >
              </td>
              <td>1.000</td>
            </tr>
            <tr>
              <td width="300">Please choose if pay in foreign currency &gt;&gt; 
              </td>
               <input type='hidden' name='Disable_Ccy' value='<?php echo $Disable_Ccy?>'>
             
              <td width="200"> 
                <?php 
                $SQL="SELECT Distinct(Currency)
    		  FROM tblCountry WHERE Currency != '' 
    		  ORDER BY Currency ASC";
  		$result=mysqli_query($insightDBLink,$SQL);
  		$i=0;
  		if($potol) $disable="disabled";
  		else $disable="";
  		
  		echo "<select name='Ccy' onChange='initRate()' class='W100' $disable>";
  		echo "<option value=''>--Pls Select--</option>";
  		while($ccy_row=mysqli_fetch_object($result)){
  		  if($ccy_row->Currency==$Ccy){
		    echo "<option value='$ccy_row->Currency' selected>$ccy_row->Currency</option>";
		  }
		  else{
		    echo "<option value='$ccy_row->Currency'>$ccy_row->Currency</option>";
		  }  
		} 
                echo"</select>";
                ?>
              </td>
              <td>
                <?php 
                 //modified by karen 2008-10-02
                   
              
                  if($matchrow->Rate && $matchrow->Rate!='0.00')
                    echo "<input type='text' name='Rate' class='W50' onBlur=calLocal() value='$matchrow->Rate'>";
                  else
                    echo "<input type='text' name='Rate' class='W50' onBlur=calLocal() value='$Rate'>";
            
                ?>
              </td>
            </tr>
          </table>
          
         
         
        </td>
      </tr>
      
      
      <?php  //modified by karen 2007-10-31 #448?>
      <tr class="TContent">
      <td valign="top">
      	<p>&nbsp;</p>
          <table border="0" cellspacing="0" cellpadding="0">
          <tr>
                <td width="200"><b><span class="Title">Payment Details</span></b></td>
	  	<td><font size="1"></font></td>
          	<td>
          	      <input type='hidden' name='hid_row_num' value='<?php  echo $row_num; ?>'>
	  	      <input type='hidden' name='click_gen'>
          	      <font size="1">
          	      <input type='hidden' name='row_num' class='W50' value='<?php  echo $row_num; ?>'>
          	      <input type='hidden' name='Button' value='Generate' class='Button' onClick="Num_Gen();">
          	      </font>
          	</td>
          </tr>
          </table>
        </td>
        </tr>  
        <tr class="TContent"><td>
		
		       <table width="100%" border='1' cellspacing="0" cellpadding="0">
                  <tr>
                    
                    <?php  //modified by karen 2008-11-18 #805 ?>
                    <td width="200"><b><font size="1"><u>Region Code</u></font></b></td>
                  
                      <td width="400"><b><font size="1"><u>Charge Description</u></font></b></td>
                    <td width="60"><b><font size="1"><u>Amount</u></font></b></td>
                   </tr>
        <?php  
         	 for($i=0;$i<$row_num;$i++){?>
 					<tr>
	    	    <td> <font size=1><?php 
                    	 echo $RegionCode[$i]; ?>
  
				    </td>
	    	    <?php  //end - modified by karen 2008-11-18 #805 ?>
	    	    
                    <td>
                    	<font size=1><?php   echo str_replace("\n", "<br>", $Charge_Desc[$i]); ?>&nbsp</font>
                    </td>
                    <td>
                     	<font size=1><?php  echo $Charge[$i]; ?>&nbsp</font>
                    </td>
                 </tr>
        	<?php  } ?>
         	<?php   if($row_num){ ?>
          	<tr>
         		<?php  //modified by karen 2008-11-18 #805 change colspan from 4 to 5?>
  
  
         		<td colspan="2" align="right"><b>Total in <?php echo $matchrow->Ccy?>:</b></td>
         		<td>
         		<font size=1><?php  echo $RecurTotal; ?>&nbsp</font>
         		</td>
         	</tr>
			
			
         	<?php  } ?>
         	<tr>
 			
						<td colspan=3>		<input type="button" name="Button" class="W200" value="Edit Purchase Details" onClick="EditPurchaseDetails();">
					<input type="button" name="Button" class="W200" value="Upload Purchase Details" onClick="UploadPurchaseDetails();">
					</td>
		</tr>
         </table>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">

        
        <?php  for($i=0;$i<0;$i++){?>
        	 <tr>
                    <td>
                        <?php  
                    		if($Chk[$i]) $Chk_str="checked";
                    		else $Chk_str="";
                    	?>
                        <input type="checkbox" name="Chk_<?php  echo $i; ?>" <?php  echo $Chk_str; ?> onClick='sumTotal()'>
                    	<SELECT name='PC_Type_<?php echo $i;?>' class='W100B' disabled>
                    	<OPTION value="">--Pls Select--</OPTION>
                    	</SELECT>
                    </td>
	    	    
	    	    <td>
	    	    	<SELECT name='Sub_Type_<?php echo $i;?>' class='W150B' disabled>
                    	<OPTION value="">--Pls Select--</OPTION>
                    	</SELECT>
	    	    </td>
	    	     <td>
	    	    	<SELECT name='Chr_Type_<?php echo $i;?>' class='W150B' disabled>
                    	<OPTION value="">--Pls Select--</OPTION>
                    	</SELECT>
	    	    </td>
	    	    
	    	     <?php  //start - modified by karen 2008-11-18 #805 ?>
	    	    <td> 
			<select name="RegionCode_<?php  echo $i;?>" class="W75B">
                    	<option value=''>--Please Select--</option>
                    	<?php 
                    	$SQL="SELECT RegionCode FROM tblRegionCode WHERE Active='1'
                    	  ORDER by RegionCode ASC";
                    	$result=mysqli_query($insightDBLink,$SQL);
                    	while($row=mysqli_fetch_object($result)){
                      		if($row->RegionCode==$RegionCode[$i]){
					$select="selected";
				}else $select="";
                     		echo "<option value='$row->RegionCode' $select>$row->RegionCode</option>";
                    	}
                  	?>
                  	</select>
                    </td>
	    	    <?php  //end - modified by karen 2008-11-18 #805 ?>
	    	    
                    <td>
                    	<textarea name="Charge_Desc_<?php echo $i;?>" rows="3" cols="30" class="W250"><?php echo $Charge_Desc[$i]?></textarea>
                    </td>
                    <td>
                     	<input type='hidden' name='Charge_<?php  echo $i; ?>' class='W100B' onBlur='chkCharge(Chk_<?php  echo $i; ?>, Charge_<?php  echo $i; ?>)' value='<?php  echo $Charge[$i]; ?>'>
                    <?php  echo $Charge[$i]?>
                    </td>
                 </tr>
        <?php  } ?>
         <tr>
         <?php  //modified by karen 2008-11-18 #805 CR phase 2 change colspan from 4 to 5 ?>
         	<td colspan="5" align="right"><b></b></td>
         	<td>
         	<input type="hidden" name="Hid_RecurTotal" value="<?php  echo $RecurTotal; ?>" >
         	<input type="hidden" name="RecurTotal" value="<?php  echo $RecurTotal; ?>" disabled class='W100B'>
	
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
              <td width="200"><span class="Title">Payment</span></td>
              <?php 
                if($PayType=='F'){
                  echo"
                    <td height='30' width='150' bordercolor='999999'> 
                    <input type='radio' name='PayType' value='F' checked >
                    Full</td>
                    <td height='30' bordercolor='999999'> 
                    <input type='radio' name='PayType' value='P'>
                    Partial</td>";
                }
                else if($PayType=='P'){
                  echo"
                    <td height='30' width='150' bordercolor='999999'> 
                    <input type='radio' name='PayType' value='F'>
                    Full</td>
                    <td height='30' bordercolor='999999'> 
                    <input type='radio' name='PayType' value='P' checked>
                    Partial</td>";
                }
              ?>
              
            </tr>
          </table>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            
            <?php  //modified by karen 2004-10-14 ?>
            <tr> 
              <td width="200">Invoice Amount *:</td>
              <td colspan= "3"> 
                <input type='text' name='InvoiceAmt' class='W100' onBlur="if(chkAmt(document.FrmCRApp.InvoiceAmt)) CopyPayAmt();" value="<?php echo $InvoiceAmt?>">
              </td>
              
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            
            
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Payment 
                Amount* :</font></td>
              <td bgcolor="999999" width="250"> 
                <input type='text' name='ChqAmt' class='W100' onBlur="chkAmt(document.FrmCRApp.ChqAmt);" value="<?php  echo $ChqAmt; ?>" onChange="chkAmtChng();CalcUSD();">
              </td>
              
              <td class="Title" bgcolor="#999999" width="150"> 
                <input type="button" name="Button" class="W150" value="Calculate Local Amount"
                onClick=calLocal()>
              </td>
              <td width="100" bgcolor="999999"> 
                <?php 
                  if($matchrow->Ccy) $Localamt=$matchrow->Rate*$matchrow->ChqAmt;
                  else $Localamt=$matchrow->ChqAmt;
                  $Localamt=round(($Localamt)*100)/100;
                  
                ?>
                <input type='text' name='Local_Amt' class='W100' disabled value="<?php  echo $Localamt; ?>">
                <input type='hidden' name='USD_Amt' class='W100' disabled><!--Added by Ravi 7 Aug 2006-->
              </td>
             
            </tr>
           
            <tr> 
              <td width="200">Brief description of expenditure :</td>
              <td colspan="3"> 
                <textarea name="Description" rows="4" cols="30" class="W250"><?php  echo $Description; ?></textarea>
              </td>
            </tr>
            <tr> 
              <td width="200">Vendor * :</td>
              <td colspan="3"> 
                <?php  //modified by karen 2008-12-03 #805 add onfocus="javascript:ClrDupInvoice_Result();"?>
                <select name='VendorList' class="W400B" onfocus="javascript:ClrDupInvoice_Result();">
                  <option value=''>--Please Select--</option>
                  <?php 
				  
				    

	 
				    
				      //modified by Peter 2009-07-23 #1635 add vendor_status = 'A' and EpicorCode <> ''
                    //modified by karen 2006-04-27 - show vendor in all reigon
                    
                    //modified by karen 2008-12-04 #905 add EpicorCode
					//modified by karen 2010-05-24 #5892, only search CR_filtered=0 or original selected option
                    $SQL="SELECT ID, CoName, EpicorCode From tblVendor where vendor_status = 'A' and EpicorCode <> ''  
						and (CR_filtered='0' or ID='$VendorList')
						Order By CoName ASC";
						echo "<BR>".$SQL;
                    $result=mysqli_query($insightDBLink,$SQL);
                    while($row=mysqli_fetch_object($result)){
					
					
					  $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select ID from tblVendor where EpicorCode = '$row->EpicorCode' limit 1) and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
					
                    
                      //modified by karen 2008-12-04 #905
                      $tmpVendor=$row->CoName;
                      if($row->EpicorCode) $tmpVendor.=" (".$row->EpicorCode.")";
                     	  
		      if($row->ID==$VendorList)
			  
                     	if ($vip_count > 0 ) {
						
						echo "<option value='$row->ID' class='style1' selected>$tmpVendor</option>";
                   } else {
				   echo "<option value='$row->ID' selected>$tmpVendor</option>";
				   }
				   
				      else
                        
						if ($vip_count > 0 ) {
						
						echo "<option value='$row->ID' class='style1'>$tmpVendor</option>";
						} else {
						echo "<option value='$row->ID'>$tmpVendor</option>";
						
						}
                 
				    }	
                  ?>
                </select>
                <font size="1">Please choose from the menu</font> 
                <br>
              </td>
            </tr>
            <tr> 
              <td width="200">Payee :</td>
              <td colspan="3"> 
                <input type='text' name='Payee' class='W250' value="<?php  echo $Payee; ?>">
                ( If different from vendor ) </td>
            </tr>
            <tr> 
              <td width="200">Invoice number *  :</td>
              <td colspan="3"> 
                <?php  //modified by karen 2008-11-19 #805 add onfocus="javascript:ClrDupInvoice_Result();" ?>
              	<input type='text' name='InvoiceNo' class='W250' value="<?php  echo $InvoiceNo; ?>" onfocus="javascript:ClrDupInvoice_Result();">
                
                <?php  //modified by karen 2008-11-19 #805 ?>
                <input type="button" name="Button" class="W100" value="Check Invoice" onClick="javascript:ChkDupInvoice();">
              	>> <input type="text" readonly name="DupInvoice_Result" value="<?php  echo $DupInvoice_Result ?>" class="W150">
              	<iframe name='ChkInvoice' width='0' height='0' frameborder='0' src='ChkInvoice.php'></iframe>
              
               </td>
            </tr>
            
            <?php  //modified by karen 2007-12-12 ?>
            <tr> 
              <td width="200">Invoice date * :</td>
              <td colspan="3"> 
                <input type="text" name="InvoiceDate" readonly value="<?php  echo $InvoiceDate; ?>">
                <input type="hidden" name="Hid_InvoiceDate" value="<?php  echo $InvoiceDate; ?>">
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCRApp&field=InvoiceDate&hidfield=Hid_InvoiceDate',300,240)"> 
                <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a></td>
            </tr>
            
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
              		for ($j=1;$j<=$offset_number;$j++) { 
                	
                	?>
              		<tr>
                		<td height="19">Offset amount (in payment currency):</td>
                		<td height="19">
                		<?php  //modified by karen 2004-10-14?>
                		<input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="CalOffset(OffsetAmt<?php echo $j?>);" value="<?php echo $OffsetAmt[$j]?>">
                		<?php  //modified by karen 2004-10-14?>
                		<select name="OffsetTo<?php echo $j?>" class="W300B">
                			<option value=''>-- Offset To --</option>
                			<?php
                            $table_str = '';
                				if($UserType=='CA') $table_str="tblInvoicePayment";
                				else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
                				else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";

                                if ($table_str) {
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
                					<option value='<?php echo $dbt_row->ID?>' <?php  if($dbt_row->ID==$OffsetTo[$j]) echo "selected";?>><?php echo $dbt_row->CoName?></option>
                			<?php
                                    }
                				}//end while
                			?>
                		</select>
                		</td>
                	</tr>
              		<?php 
              		}//end for ?>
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
            <tr> 
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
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
              </td>
            </tr>
            <tr> 
              <td width="200">Payment due date * :</td>
              <td colspan="3"> 
                <input type="text" name="DueDate" readonly value="<?php  echo $DueDate; ?>">
                <input type="hidden" name="Hid_DueDate" value="<?php  echo $DueDate; ?>">
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCRApp&field=DueDate&hidfield=Hid_DueDate',300,240)"> 
                <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a></td>
            </tr>
            
             <?php  //modified by karen 2004-09-14 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. *:</TD>
       		 <td colspan="3">
       		 <input type="hidden" name="Attachment" value="<?php echo $Attachment?>">
       		 <?php  if($Attachment) { 
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment)."')>$Attachment</a>"; 
       		 ?>
       		 	&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_attach(<?php  echo $RefNo; ?>, '<?php  echo $Attachment; ?>')">[ Delete ]</a>
       		 	<input type="hidden" name="supt_doc" value="<?php echo $Attachment?>">
       		 <?php 
       		    }else{
       		 ?>
       		 	<input type="file" name="userfile">
         	 <?php  } ?>
         	 
         	 <?php  //modified by karen 2004-11-02 ?>
       		 <?php  if($Attachment_lnk){ 
       		 	if($Attachment) echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp/&nbsp&nbsp&nbsp";
       		 	echo "<a href=javascript:openWindowForAttachment('".getFileLoc($Attachment_lnk)."')>$Attachment_lnk</a> (slave)"; 
       		 ?> 
       		 	&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a href="javascript:del_lnk(<?php  echo $RefNo; ?>, 'Attachment_lnk')">[ Delete ]</a>
       		 	<input type="hidden" name="doc_lnk" value="<?php echo $Attachment_lnk?>">
       		 	<input type="hidden" name="Attachment_lnk" value="<?php echo $Attachment_lnk?>">
       		 <?php  }else{ ?>
       		 	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 	browse from existing doc. >>
       		 	<input type="text" name="Attachment_lnk" readonly value="<?php echo $Attachment_lnk?>"> 
       		 	<a href="javascript:openWindow('GetAttachmentLink.php?FormName=FrmCRApp&FieldName=Attachment_lnk&Type=user',550,200)">
       		 	<img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 	</a>
       		 <?php  } ?>
       		 <?php  //modified by karen 2004-11-02 ?>
       		 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
         
          </table>
          <?php  if($Action=='hold'){ ?>
          	<table width="100%" border="0" cellspacing="0" cellpadding="0">
          	<tr><td height="10">&nbsp</td></tr>
          	<tr><td width="200" valign="top"><span class="Title">Hold Reason :</span></td>
          	<td><font color="blue"><b><?php  echo str_replace("\r\n", "<br>", $HoldReason); ?></b></font></td>
          	</tr>
          	<tr><td height="10">&nbsp</td></tr>
          	</table>
          <?php  } ?>  
         
         <br><br>
         <?php  //modified by Karen 2004-07-05 ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
               <?php  //modified by karen 2004-12-16 ?>
               <tr>
               <td colspan="2">
               <b>Spending authorization<br>
               ==================================================================</b>
               </td>
               </tr>
               <?php  //modified by karen 2004-12-16 ?>
         </table>
         
         
          <?php  //modified by karen 2005-01-17 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
           
             <tr> 
              <td width="210" height="25">No. of Verifier :</td>
              <td height="25"> 
              <?php 
                 
                 
                 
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
                <input type="radio" name="NoOfVerifier" value="1" 
      onClick="showverifier()" <?php  echo $one_vr_chk; ?>>
                1 
                <input type="radio" name="NoOfVerifier" value="2" 
      onClick="showverifier()" <?php  echo $two_vr_chk; ?>>
                2 
                <input type="radio" name="NoOfVerifier" value="3" 
      onClick="showverifier()" <?php  echo $three_vr_chk; ?>>
                3 
                 <a href="javascript:openWindow('../eForm_Approver_List.xls',500,500)"> 
                [ List of verifiers, approvers and processors ]</a></td>
            </tr>
          </table>
        <?php  //modified by karen 2005-01-17 ?>
               
        
         <DIV ID="verifier1" STYLE="DISPLAY:BLOCK;">
	 <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="210" height="19">Verifier 1 :
			<input type="hidden" name="VerBudg1" value='<?php echo $VerBudg1;?>'>
                  	<input type="hidden" name="Verifier" value='<?php echo $Verifier?>'>
                </td>
                <td height="19"> 
                  <?php  
                  
                    if($Verifier){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Verifier'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Veriname=$StaffNameEnglish;
                     }
                     else
                       $Veriname='';
              
                  
                  echo "<input type='text' class='W200' name='VerifierName' size='10' maxlength='30' disabled value='$Veriname'>"; ?>
                   <?php  //modified by karn 2004-11-26 ?>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=VerifierName&ID=Verifier&VerBudgetFld=VerBudg1&Type=CRV&CoCode='+document.FrmCRApp.CoEntity.value,300,200)">  
                 <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
          <?php 
          if($NoOfVerifier==''|| $NoOfVerifier<='1' )
          	echo "<DIV ID='verifier2' STYLE='DISPLAY:NONE;'>";
          else if($NoOfVerifier>1)
                echo "<DIV ID='verifier2' STYLE='DISPLAY:BLOCK;'>";
          ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="210">Verifier 2 : 
			<input type="hidden" name="VerBudg2" value='<?php echo $VerBudg2;?>'>
                  	<input type="hidden" name="Verifier2" value='<?php echo $Verifier2?>'>
                </td>
              <td> 
                <?php 
                //modified by karen 2004-10-04
                     if($Verifier2){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Verifier2'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Veriname2=$StaffNameEnglish;
                     }
                     else
                       $Veriname2='';
               ?>
               
                <?php  echo "<input type='text' class='W200' name='VerifierName2' size='10' maxlength='30' disabled value='$Veriname2'>"; ?>
                 <?php  //modified by karn 2004-11-26  ?>
                 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=VerifierName2&ID=Verifier2&VerBudgetFld=VerBudg2&Type=CRV&CoCode='+document.FrmCRApp.CoEntity.value,300,200)">  
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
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
                <td width="210">Verifier 3 :
			<input type="hidden" name="VerBudg3" value='<?php echo $VerBudg3;?>'>
                  	<input type="hidden" name="Verifier3" value='<?php echo $Verifier3?>'>
                </td>
              <td> 
                <?php 
                //modified by karen 2004-10-04
                     if($Verifier3){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Verifier3'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Veriname3=$StaffNameEnglish;
                     }
                     else
                       $Veriname3='';
               ?>
                <?php  echo "<input type='text' class='W200' name='VerifierName3' size='10' maxlength='30' disabled value='$Veriname3'>"; ?>
                 <?php  //modified by karn 2004-11-26  ?>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=VerifierName3&ID=Verifier3&VerBudgetFld=VerBudg3&Type=CRV&CoCode='+document.FrmCRApp.CoEntity.value,300,200)"> 
                 <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
        
         <?php  //end modified by karen 2004-07-05 ?>
          <?php //================================
              //modified by karen 2004-09-07
         ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
             <td colspan="3">
             	<br>**********************************************************************************************<br>
             	<font size="1">IMPORTANT : If the total amount requested > <font color='red'>US$100,000</font>.<br>
             	You should get further approval from PCCW group finance upon Insight approval</font><br>
               	**********************************************************************************************
             </td>
            </tr>
         </table>
         <?php   
              //================================
         ?> 
         
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="210" height="25">No. of Approver :</td>
              <td height="25"> 
              <?php 
              		if($NoOfApprover==1){
              			$chk_1="checked";
              			$chk_2="";
              			$chk_3="";
              		}else if($NoOfApprover==2){
              			$chk_2="checked";
              			$chk_1="";
              			$chk_3="";
              		}else if($NoOfApprover==3){
              			$chk_3="checked";
              			$chk_1="";
              			$chk_2="";
              		}
              			
              ?> 
                <input type="radio" name="NoOfApprover" value="1" 
      onClick="showapprover()" <?php  echo $chk_1; ?>>
                1 
                <input type="radio" name="NoOfApprover" value="2" 
      onClick="showapprover()" <?php  echo $chk_2; ?>>
                2 
                <input type="radio" name="NoOfApprover" value="3" 
      onClick="showapprover()" <?php  echo $chk_3; ?>>
                3 </td>
            </tr>
          </table>
          <DIV ID="approver1" STYLE="DISPLAY:BLOCK;">
	     <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="210" height="19">Approver 1 :
			<input type="hidden" name="BudgetTo1" value='<?php echo $AprBudg1;?>'>
                  	<input type="hidden" name="Approver1" value='<?php  echo $Approver1; ?>'>
                </td>
                <td height="19"> 
                  <?php 
                     if($Approver1){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Approver1'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Appr1name=$StaffNameEnglish;
                     }
                     else
                       $Appr1name='';
                  ?> 
                  
                  <input type='text' class='W200' name='Approver1Name' size='10' maxlength='30' disabled value='<?php  echo $Appr1name; ?>'>
                   <?php  //modified by karn 2004-11-26 ?>
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver1Name&ID=Approver1&BudgetFldName=BudgetTo1&Type=CR&Tol='+document.FrmCRApp.ChqAmt.value+'&Requester='+document.FrmCRApp.Requester.value+'&CR_Ccy='+document.FrmCRApp.Ccy.value+'&CoCode='+document.FrmCRApp.CoEntity.value,300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
           <?php 
          if($NoOfApprover==''|| $NoOfApprover<='1' )
          	echo "<DIV ID='approver2' STYLE='DISPLAY:NONE;'>";
          else if($NoOfApprover>1)
                echo "<DIV ID='approver2' STYLE='DISPLAY:BLOCK;'>";
          ?><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="210">Approver 2 :
			<input type="hidden" name="BudgetTo2" value='<?php echo $AprBudg2;?>'>
                  	<input type="hidden" name="Approver2" value='<?php  echo $Approver2; ?>'>
                </td>
              <td> 
                 <?php 
                     if($Approver2){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Approver2'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Appr2name=$StaffNameEnglish;
                     }
                     else
                       $Appr2name='';
                ?> 
                <input type='text' class='W200' name='Approver2Name' size='10' maxlength='30' disabled value='<?php  echo $Appr2name; ?>'>
                 <?php  //modified by karn 2004-11-26  ?>
               <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver2Name&ID=Approver2&BudgetFldName=BudgetTo2&Type=CR&Tol='+document.FrmCRApp.ChqAmt.value+'&Requester='+document.FrmCRApp.Requester.value+'&CR_Ccy='+document.FrmCRApp.Ccy.value+'&CoCode='+document.FrmCRApp.CoEntity.value,300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
          <?php 
          if($NoOfApprover=='' || $NoOfApprover<=2)
          	echo "<DIV ID='approver3' STYLE='DISPLAY:NONE;'>";
          else if($NoOfApprover>2)
                echo "<DIV ID='approver3' STYLE='DISPLAY:BLOCK;'>";
          ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="210">Approver 3 :
			<input type="hidden" name="BudgetTo3" value='<?php echo $AprBudg3;?>'>
                  	<input type="hidden" name="Approver3" value='<?php  echo $Approver3; ?>'>
                </td>
              <td> 
                <?php 
                     if($Approver3){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Approver3'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Appr3name=$StaffNameEnglish;
                     }
                     else
                       $Appr3name='';
                ?> 
                
                <input type='text' class='W200' name='Approver3Name' size='10' maxlength='30' disabled value='<?php  echo $Appr3name; ?>'>
                 <?php  //modified by karn 2004-11-26  ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver3Name&ID=Approver3&BudgetFldName=BudgetTo3&Type=CR&Tol='+document.FrmCRApp.ChqAmt.value+'&Requester='+document.FrmCRApp.Requester.value+'&CR_Ccy='+document.FrmCRApp.Ccy.value+'&CoCode='+document.FrmCRApp.CoEntity.value,300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
		  <table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td width="210"></td>
				<td>
				<font color='red' size=1>
				BU CFO may be selected as functional approver. If selected as functional approver, BU CFO's name would display twice in the form, but approving the form only once would be sufficient.
				</font>
				</td>
			</tr>
          </table>
          <br><br><br>
		  
            <?php  //modified by Karen 2004-09-20 ?>
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <?php  //modified by karen 2004-12-16 ?>
               <tr>
               <td colspan="2">
               <b>Payment authorization<br>
               ==================================================================</b>
               </td>
               </tr>
               <?php  //modified by karen 2004-12-16 ?>
               
               <?php 
                //modified by karen 2004-10-04
                
                     if($Fin_Verifier){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Fin_Verifier'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $FinVeriname=$StaffNameEnglish;
                     }
                     else
                       $FinVeriname='';
               ?>
               
               <tr> 
                <td width="210" height="19">Fin. Verifier *: 
                  <input type="hidden" name="Fin_Verifier" value='<?php echo $Fin_Verifier?>'>
                </td>
                <td height="19"> 
                  <?php  echo "<input type='text' class='W200' name='Fin_VerifierName' size='10' maxlength='30' disabled value='$FinVeriname'>"; ?>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=Fin_VerifierName&ID=Fin_Verifier&Type=CRVF',300,200)"> 
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
              </tr>
         </table>
         <?php  //end modified by karen 2004-09-20 ?>
          
           <?php  // modified by karen 2004-09-20 ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
                <td width="210" height="19">Fin. Approver *: 
                  <input type="hidden" name="Fin_Approver" value='<?php  echo $Fin_Approver; ?>'>
                </td>
                <td height="19">
                  <?php 
                     if($Fin_Approver){
                     	
                     	//============================================
                     	//modified by karen 2004-11-26
                     	if($Fin_Approver=='NA') $Fin_Apprname="No need to select fin. approver";
                     	else{
                     		$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                        	   WHERE LoginName='$Fin_Approver'";
                        	$res=mysqli_query($insightDBLink,$SQL);
                        	$row=mysqli_fetch_object($res);
                        	$StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
				if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        	$Fin_Apprname=$StaffNameEnglish;
                	}//end if-else
                	//============================================
                     	
                     }
                     else
                       $Fin_Apprname='';
                  ?> 
                  <input type='text' class='W200' name='Fin_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $Fin_Apprname; ?>'>
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Fin_ApproverName&ID=Fin_Approver&Type=CRF&Tol='+document.FrmCRApp.ChqAmt.value+'&Requester='+document.FrmCRApp.Requester.value+'&CR_Ccy='+document.FrmCRApp.Ccy.value,300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
            
             <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="210"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO 
                <br>and/or the Group Director of Finance.
                </font>
                </td>
               </tr>
          </table>
            
			<?php  //Added by kit chu 21 March 2011 ?>
			<TABLE width="100%" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="210" height="19">BU CFO Approver :</td>
					<td height="19">
						<input type="radio" name="CFO_Radio" value="0" onClick="displayCFO(this.value)" <?php  echo (!$CFOApprover)?'CHECKED':''; ?>> No
						<input type="radio" name="CFO_Radio" value="1" onClick="displayCFO(this.value)" <?php  echo ($CFOApprover)?'CHECKED':''; ?>> Yes
					</td>
					<td height="19">&nbsp;</td>
				</tr>
			</TABLE>
			
			<DIV ID="CFO_app" STYLE="DISPLAY:NONE;">
				<TABLE width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr>
						<td width="210" height="19">BU CFO Approver Name :
							<input type="hidden" name="CFO_Approver" value="">
						</td>
						<td height="19">
							<input type='text' class='W200' name='CFO_ApproverName' size='10' maxlength='30' disabled value="">
							<input type='hidden' class='W200' name='Hid_CFOName' size='10' maxlength='30' disabled value='<?php  echo $CFONameEnglish; ?>'>
							<input type='hidden' class='W200' name='Hid_CFOLogin' size='10' maxlength='30' disabled value='<?php  echo $CFO_Login; ?>'>
						</td>
						<td height="19">&nbsp;</td>
					</tr>
				</TABLE>
			</DIV>
			<?php  //Added by kit chu 21 March 2011 ?>
			
            <?php  // modified by karen 2004-09-20 ?>
               <?php  //Added by Ravi Rai 9 August 2006 ?>
        
          <DIV ID="CEO_app" STYLE="DISPLAY:NONE;">
              	 <TABLE width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>                 
                <td width="210" height="19">CEO Approver :
                <input type="hidden" name="CEO_Approver" value="">
                </td>
                <td height="19">
                <input type='text' class='W200' name='CEO_ApproverName' size='10' maxlength='30' disabled value="">
				<input type='hidden' class='W200' name='Hid_CEOName' size='10' maxlength='30' disabled value='<?php  echo $CEONameEnglish; ?>'>
				<input type='hidden' class='W200' name='Hid_CEOLogin' size='10' maxlength='30' disabled value='<?php  echo $CEO_Login; ?>'>
                </td>
                <td height="19">&nbsp;</td>
           </tr>
       </TABLE>
		 </DIV>
            <?php  //Added by Ravi Rai 9 August 2006 ?>
            
            <?php  // modified by karen 2004-09-20 ?>
            
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
                <td width="210" height="19">Processor *: 
                  <input type="hidden" name="Processor" value='<?php  echo $Processor; ?>'>
                </td>
                <td height="19">
                  <?php 
                     if($Processor){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Processor'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Processorname=$StaffNameEnglish;
                     }
                     else
                       $Processorname='';
                  ?> 
                  <input type='text' class='W200' name='ProcessorName' size='10' maxlength='30' disabled value='<?php  echo $Processorname; ?>'>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=FrmCRApp&FieldName=ProcessorName&ID=Processor&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
            
            <tr>
                <td width="210" height="19">Payment Processor *: 
                  <input type="hidden" name="Processor_2" value='<?php  echo $Processor_2; ?>'>
                </td>
                <td height="19">
                  <?php 
                     if($Processor_2){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Processor_2'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Processorname_2=$StaffNameEnglish;
                     }
                     else
                       $Processorname_2='';
                  ?> 
                  <input type='text' class='W200' name='ProcessorName_2' size='10' maxlength='30' disabled value='<?php  echo $Processorname_2; ?>'>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=FrmCRApp&FieldName=ProcessorName_2&ID=Processor_2&Type=PCR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
          </table>  
            <?php  // modified by karen 2004-09-20 ?>
          
          
          <BR>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="210" height="15">
<input type="hidden" name="FormStatus" value="S">
                Form Status :</td>
              <?php  if($Action=='hold'){ ?>
              <td><div align="left">On Hold </div>
              <?php  }else{ ?>
              <td><div align="left">Saved </div>
              <?php  } ?>
              
              </td>
                <td height="19">&nbsp;</td>
            </tr>           
              
          </table>
          <div align="right">
		   <input type='button' value='Save' onClick="javascript:save();" class='W100'>
		   <input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
		   <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
          </div>
          </td>
      </tr>
    </table>
</form>
</CENTER>
</BODY>
</HTML>



