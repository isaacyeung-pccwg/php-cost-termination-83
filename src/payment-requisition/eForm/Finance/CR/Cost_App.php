<?php 


  $GpsAuth = 'CRC';
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$row_number = _request_function('row_number', "");
$offset_number = _request_function('offset_number', "");
$OffSet = _request_function('OffSet', "");
$RefNo = _request_function('RefNo', "");
$CreatorID = _request_function('CreatorID', "");
$UrgentReason = _request_function('UrgentReason', "");
$Hid_PORef = _request_function('Hid_PORef', "");
$HvRec = _request_function('HvRec', "");
$NoRecReason = _request_function('NoRecReason', "");
$Disable_Ccy = _request_function('Disable_Ccy', "");
$Ccy = _request_function('Ccy', "");
$Rate = _request_function('Rate', "");
$PayType = _request_function('PayType', "");
$InvoiceAmt = _request_function('InvoiceAmt', "");
$Costtype = _request_function('Costtype', "");
$Description = _request_function('Description', "");
$Vendor = _request_function('Vendor', "");
$Payee = _request_function('Payee', "");
$InvoiceNo = _request_function('InvoiceNo', "");
$Hid_DueDate = _request_function('Hid_DueDate', "");
$NoOfVerifier = _request_function('NoOfVerifier', "");
$Verifier = _request_function('Verifier', "");
$Verifier2 = _request_function('Verifier2', "");
$Verifier3 = _request_function('Verifier3', "");
$Approver = _request_function('Approver', "");
$Approver1 = _request_function('Approver1', "");
$Approver2 = _request_function('Approver2', "");
$Approver3 = _request_function('Approver3', "");
$Fin_Verifier = _request_function('Fin_Verifier', "");
$Fin_Approver = _request_function('Fin_Approver', "");
$Processor = _request_function('Processor', "");
$Processor_2 = _request_function('Processor_2', "");

  if(!$row_number) $row_number=1;
  if(!$offset_number) $offset_number=1;
  if(!$OffSet) $OffSet="N";
	
  // get the creator's english name, position & dept
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname,
  tblStaffInfo.LoginName, tblStaffInfo.Department, StaffRegionID,
  tblDepartment.DeptName, Title, tblTitle.TitleName,
  tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblDepartment on Department=tblDepartment.ID
  LEFT JOIN tblTitle on Title=tblTitle.ID
  LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  left join tblReportingLevel on tblReportingLevel.LoginName=tblStaffInfo.LoginName
  WHERE tblStaffInfo.LoginName= '$PHP_AUTH_USER' ";
  $result=mysqli_query($insightDBLink,$SQL);
  
  $creatrow=mysqli_fetch_object($result);  
  $CreatName=$creatrow->StaffNameLast.", ".$creatrow->StaffNameFirst;
  if($creatrow->StaffNickname) { $CreatName .= ", ".$creatrow->StaffNickname; }
  
  //modified by karen 2007-09-04 7 region
  $UserType=Find_StaffMainRegion($creatrow->StaffRegionID); //file in /phpInc/function.inc.php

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

?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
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

//Added by Ravi 

function chkAmtChng()
{
var count;
if((this.FrmCRApp.Approver1.value=='') && (this.FrmCRApp.Approver2.value=='') && (this.FrmCRApp.Approver3.value=='') && (this.FrmCRApp.Fin_Approver.value==''))
	count=1;
else 
	count=0;
if(count==0)
	{
    this.FrmCRApp.Approver1.value='';
	this.FrmCRApp.Approver1Name.value='';
	this.FrmCRApp.Approver2.value='';
	this.FrmCRApp.Approver2Name.value='';
	this.FrmCRApp.Approver3.value='';
	this.FrmCRApp.Approver3Name.value='';
	this.FrmCRApp.Fin_Approver.value='';
	this.FrmCRApp.Fin_ApproverName.value='';
	this.FrmCRApp.CEO_Approver.value='';;
	this.FrmCRApp.CEO_ApproverName.value='';;
	this.document.all['CEO_app'].style.display="none";
	alert("Approver(s) names have been reset as Payment Amount is changed");
	return false;
 }
 else 
	 return true;
}//end of function


// End Ravi


function CalOffset(input){
 var offset_tol;
 offset_tol=0;
  		
 if(chkAmt(input)){
 	if(this.FrmCRApp.ChqAmt.value==''){
 		alert("Please input payment amount first");
 		input.value="";
 	}else{
 		<?php  for($j=1;$j<=$offset_number;$j++){?> 
  			amt=parseFloat(this.FrmCRApp.OffsetAmt<?php echo $j?>.value);
  			if(amt) offset_tol=offset_tol+amt;
  		<?php  } ?>
  		
  		this.FrmCRApp.PmtAfterOffset.value=parseFloat(this.FrmCRApp.ChqAmt.value) - offset_tol;
  	}
 }
 
}

function CopyPayAmt(){
	this.FrmCRApp.ChqAmt.value=this.FrmCRApp.InvoiceAmt.value;
	CalcUSD();	//RAVI RAI ADDED 11 AUG 2006
}
<?php  //modified by karen 2004-10-14 ?>


function exitbtn(){
  window.close();
}

function reset(){
  this.FrmCRApp.reset();
  this.document.all["approver2"].style.display = "none";
  this.document.all["approver3"].style.display = "none";
}

//RAVI RAI ADDED 7 AUG 2006
function CalcUSD()

{
 var usd_rate;
  
  //alert ("Inside CalcUSD");
  chqamt=this.FrmCRApp.ChqAmt.value;
  localccy=this.FrmCRApp.L_Ccy.value;
  ccy=this.FrmCRApp.Ccy.value;
  
  if(ccy=='' && localccy!='') tmp_ccy=localccy;
  else if(ccy!='') tmp_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
  usd_amt=chqamt*usd_rate;
  this.FrmCRApp.USD_Amt.value=usd_amt;
/*   if (parseFloat(this.FrmCRApp.USD_Amt.value) >= 200)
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

function save(){
  
  <?php  //modified by karen 2004-09-06 ?>
  var extra_appr;
  var usd_rate;
  
  chqamt=this.FrmCRApp.ChqAmt.value;
  localccy=this.FrmCRApp.L_Ccy.value;
  ccy=this.FrmCRApp.Ccy.value;
 
  if(ccy=='' && localccy!='') tmp_ccy=localccy;
  else if(ccy!='') tmp_ccy=ccy;
  
  for(i=0;i<CcyFrm.length;i++){
  	if(CcyFrm[i]==tmp_ccy && CcyTo[i]=='USD') usd_rate=Rate[i];
  }
 
  usd_amt=chqamt*usd_rate;
  
  if(usd_amt>100000) extra_appr=1;
  
 <?php  //modified by karen 2004-09-06 ?>  
 
 
 <?php  //modified by karen 2005-01-17?>
  vr1name=this.FrmCRApp.VerifierName.value;
  vr2name=this.FrmCRApp.VerifierName2.value;
  vr3name=this.FrmCRApp.VerifierName3.value;
  
  
  if(this.FrmCRApp.RefNo.value) str = "Cost_Save.php?Action=edit";
  else str = "Cost_Save.php?Action=save";
  FrmCRApp.action=str;
  
  appr1name=this.FrmCRApp.Approver1Name.value;
  appr2name=this.FrmCRApp.Approver2Name.value;
  appr3name=this.FrmCRApp.Approver3Name.value;
  
  
  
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
  verifier_id=this.FrmCRApp.Verifier.value;
  <?php  //modified by karen 2005-01-17?>
  verifier2_id=this.FrmCRApp.Verifier2.value;
  verifier3_id=this.FrmCRApp.Verifier3.value;
  
  approver1_id=this.FrmCRApp.Approver1.value;
  approver2_id=this.FrmCRApp.Approver2.value;
  approver3_id=this.FrmCRApp.Approver3.value;
  if(this.FrmCRApp.CEO_Approver.value==this.FrmCRApp.Hid_CEOLogin.value){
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
  	amt=parseFloat(this.FrmCRApp.OffsetAmt<?php echo $j?>.value);
  	offset_tol=offset_tol+amt;
  <?php  } ?> 
  
  var no;
  
  for (i=0;i<3;i++){
    if (document.FrmCRApp.Approver[i].checked == true) {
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

    



  if(FrmCRApp.Costtype.value==''){
    alert("Purchasing Type missing!");
  }
   <?php  //modified by karen 2004-10-05 ?>
  else if(this.FrmCRApp.CoEntity.value==''){ 
    alert("Company name missing!");
  }
  <?php  //modified by karen 2004-10-05 ?>
  else if(FrmCRApp.DueDate.value.length==0){
      alert("Payment due date missing.");
  }
  else if((FrmCRApp.Costtype.value=='640340' || FrmCRApp.Costtype.value=='608000') &&
    (FrmCRApp.Charge1.value.length==0 || FrmCRApp.CustomerName1.value.length==0 || FrmCRApp.Circuit1.value.length==0)){
    
    alert("Please input Circuit information in item 1! ");	
  }
  <?php  for($i=2; $i<=$row_number; $i++){ ?>
    else if((FrmCRApp.Costtype.value=='640340' || FrmCRApp.Costtype.value=='608000') && 
    (FrmCRApp.Charge<?php  echo $i; ?>.value.length==0 || FrmCRApp.CustomerName<?php  echo $i; ?>.value.length==0 || 
     FrmCRApp.Circuit<?php  echo $i; ?>.value.length==0)){
      alert("Please input Circuit information in item <?php  echo $i; ?>! ");	
    }    
  <?php  } ?>
  else if(offset_tol>parseFloat(this.FrmCRApp.ChqAmt.value)){
 	alert("Total offset amount cannot greater than the cheque amount!");
  }
  else if(this.FrmCRApp.HvRec.value=='1' && 
  		this.FrmCRApp.NoRecReason.value.length==0 &&
  		this.FrmCRApp.Rec.value.length=='0'){ 
    alert("Please input good receive note reference or reason for missing good receive note reference!");
  }
  
  else if(FrmCRApp.Vendor.value.length!=0 && FrmCRApp.VendorList.value!=''){
      alert("Duplicate entry in vendor name!");
  }
  else if(FrmCRApp.Vendor.value.length==0 && FrmCRApp.VendorList.value==''){
    alert("Please input company name of vendor! ");
  }
   <?php  //modified by karen 2004-10-14?>
  else if(this.FrmCRApp.InvoiceAmt.value.length==0){
    alert("Invoice Amount missing!");
  }
  <?php  //modified by karen 2004-10-14?>
  else if(this.FrmCRApp.Local_Amt.value.length==0){
    alert("Local Amount missing!");
  }
  else if(this.FrmCRApp.Ccy.value==this.FrmCRApp.Local_Ccy.value){
    alert("Foreign currency can not be the same as local currency!");
  }
  else if(this.FrmCRApp.InvoiceNo.value==""){
  	alert("Please input invoice number!");
  }
 <?php  for($j=1;$j<=$offset_number;$j++){?> 
  else if(this.FrmCRApp.OffSet[0].checked == true && this.FrmCRApp.OffsetAmt<?php echo $j?>.value==''){
  	alert("Please input offset amount!");
  }
  else if(this.FrmCRApp.OffSet[0].checked == true && this.FrmCRApp.OffsetTo<?php echo $j?>.value==''){
  	alert("Please input offset to!");
  }
 <?php  } ?> 
  else if(this.FrmCRApp.PayMethod.value==3 && this.FrmCRApp.PayDesc.value.length==0){
  	alert("Please input others payment method!");
  }
  <?php  //modified by karen 2004-11-03 ?>
  else if(this.FrmCRApp.userfile.value.length=="" && this.FrmCRApp.Attachment_lnk.value.length==""){
  	alert("Please upload the supporting doc. or select existing attachment from database!!");
  }
  <?php  //modified by karen 2004-11-03 ?>
  
  <?php  //modified by karen 2004-09-20 ?>
  else if (this.FrmCRApp.Fin_VerifierName.value.length == 0) {
    alert("Please select an fin. verifier!");
  }
  else if (this.FrmCRApp.Fin_ApproverName.value.length == 0) {
    alert("Please select an fin. approver!");
  }
  else if (this.FrmCRApp.ProcessorName.value.length == 0) {
    alert("Please select processor!");
  }
   else if (this.FrmCRApp.ProcessorName_2.value.length == 0) {
    alert("Please select payment processor!");
  }
  <?php  //modified by karen 2004-09-20 ?>
  
  <?php  //modified by karen 2004-12-17 ?>
  //else if(danl_found=='1' && spec_appr_found=='0'){
	//alert("Since request need CEO Approval, you must have either "+appr_str+" as functional verifier or functional approver");
	//}
  <?php  //modified by karen 2004-12-17 ?>
  
  <?php  //modified by karen 2005-01-07 ?>
  //else if(auth_20000_appr=='1' && auth_20000_appr_found=='0'){
  	//alert("Since the total amount is greater than US$20,000, you must have either "+appr_20000_str+" as functional approver");
  //}
//  else if(auth_50000_appr=='1' && auth_50000_appr_found=='0'){
  //	alert("Since the total amount is greater than US$50,000, you must have either "+appr_50000_str+" as functional approver");
  //}
  <?php  //modified by karen 2005-01-07 ?>
  
  <?php  //modified by karen 2005-01-17 ?> 
  else if (this.FrmCRApp.VerifierName.value.length == 0) {
    alert("Please select an verifier for Verifier 1!");
  }
  else if(vr_no!='1' && (vr1name==vr2name || vr1name==vr3name || vr2name==vr3name)){
      alert("Verifier duplicate!");
  }
  <?php  //modified by karen 2005-01-17 ?> 
  
  else if (this.FrmCRApp.Approver1Name.value.length == 0) {
    alert("Please select an approver for Approver 1!");
  }
  else if(no!='1'){
    if(appr1name==appr2name || appr1name==appr3name || appr2name==appr3name){
      alert("Approver duplicate!");
    }
    else{
      this.FrmCRApp.circuit_number.value="<?php  echo $row_number; ?>";
      
      tmp = this.FrmCRApp.ChqAmt.value;	 
      tmp = Math.round(tmp*100)/100;
      this.FrmCRApp.ChqAmt.value=tmp;
      
      this.FrmCRApp.Ccy.disabled=false;
      this.FrmCRApp.Rate.disabled=false;
      if(offset_tol){
      	<?php  //modified by karen 2004-10-14 ?>
      	if(this.FrmCRApp.PmtAfterOffset.value==''){
      		alert("Payment after offset missing!");
      	}	
      	<?php  //modified by karen 2004-10-14 ?>
      	else if(window.confirm('Have you double check the offset amount?')){
  		chkApprlimit();
		this.FrmCRApp.submit();
      	}
      }else{
      		<?php  //modified by karen 2004-09-06 ?> 
        	if(extra_appr){
			if(window.confirm('IMPORTANT : Since the total amount is greater than US$100,000, you should get further approval from PCCW group finance upon EVO approval!!')){
  				chkApprlimit();
				this.FrmCRApp.submit();
      			}
		}else{
		<?php  //modified by karen 2004-09-06 ?> 
				chkApprlimit();
      			this.FrmCRApp.submit();
      		}
      		<?php  //modified by karen 2004-09-06 ?> 
      }
    }  
  }
  else {
    this.FrmCRApp.circuit_number.value="<?php  echo $row_number; ?>";
    
    tmp = this.FrmCRApp.ChqAmt.value;	 
    tmp = Math.round(tmp*100)/100;
    this.FrmCRApp.ChqAmt.value=tmp;
    
    this.FrmCRApp.Ccy.disabled=false;
    this.FrmCRApp.Rate.disabled=false;
      
    if(offset_tol){
      	<?php  //modified by karen 2004-10-14 ?>
      	if(this.FrmCRApp.PmtAfterOffset.value==''){
      		alert("Payment after offset missing!");
      	}	
      	<?php  //modified by karen 2004-10-14 ?>
      	else if(window.confirm('Have you double check the offset amount?')){
			chkApprlimit();
  		this.FrmCRApp.submit();
      	}
    }else{
       <?php  //modified by karen 2004-09-06 ?> 
       	if(extra_appr){
		if(window.confirm('IMPORTANT : Since the total amount is greater than US$100,000, you should get the further approval from PCCW group finance upon EVO approval!!')){
  			chkApprlimit();
			this.FrmCRApp.submit();
      		}
	}else{
	<?php  //modified by karen 2004-09-06 ?> 
      		chkApprlimit();
			this.FrmCRApp.submit();
      	}
      	<?php  //modified by karen 2004-09-06 ?> 
    }
  }

}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=1,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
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
  if (document.FrmCRApp.Approver[i].checked == true) {
     no=i+1;
  }
 }
	
//ravi Added for counting Approver
verifier_id=this.FrmCRApp.Verifier.value;
verifier2_id=this.FrmCRApp.Verifier2.value;
verifier3_id=this.FrmCRApp.Verifier3.value;
approver1_id=this.FrmCRApp.Approver1.value;
approver2_id=this.FrmCRApp.Approver2.value;
approver3_id=this.FrmCRApp.Approver3.value;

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
	
if ((CRAmount > Maxlimit ) && (danl_found==0)){
	this.document.all['CEO_app'].style.display="block";
		this.FrmCRApp.CEO_Approver.value=this.FrmCRApp.Hid_CEOLogin.value;;
		this.FrmCRApp.CEO_ApproverName.value=this.FrmCRApp.Hid_CEOName.value;;
		alert ("Approver limit lower than Claim amount. Need CEO approval");
	}

if ((CRAmount < Maxlimit ) && (danl_found==0)){
	this.document.all['CEO_app'].style.display="none";
		this.FrmCRApp.CEO_Approver.value=' ';
		this.FrmCRApp.CEO_ApproverName.value=' ';
	} 

	if (approver2_id=='marc'){
		if (no==3)
		{
			this.FrmCRApp.Approver2.value=this.FrmCRApp.Approver3.value;
			this.FrmCRApp.Approver2Name.value=this.FrmCRApp.Approver3Name.value;
			//this.FrmECApp.Approver[2].checked = true;
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";

			document.FrmCRApp.Approver3Name.value = "";
			document.FrmCRApp.Approver3.value = "";
			
			this.document.all['CEO_app'].style.display="block";
			this.FrmCRApp.CEO_Approver.value=this.FrmCRApp.Hid_CEOLogin.value;;
			this.FrmCRApp.CEO_ApproverName.value=this.FrmCRApp.Hid_CEOName.value;;
		}
		if (no==2)
		{
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "none";  
			document.all["approver3"].style.display = "none";

			document.FrmCRApp.Approver2Name.value = "";
			document.FrmCRApp.Approver2.value = "";

			this.document.all['CEO_app'].style.display="block";
			this.FrmCRApp.CEO_Approver.value=this.FrmCRApp.Hid_CEOLogin.value;;
			this.FrmCRApp.CEO_ApproverName.value=this.FrmCRApp.Hid_CEOName.value;;
		}
		
	} 
	if (approver3_id=='marc'){
			document.all["approver1"].style.display = "block";
			document.all["approver2"].style.display = "block";  
			document.all["approver3"].style.display = "none";
			this.FrmCRApp.Approver3.value=''
			this.FrmCRApp.Approver3Name.value=''
			this.document.all['CEO_app'].style.display="block";
		this.FrmCRApp.CEO_Approver.value=this.FrmCRApp.Hid_CEOLogin.value;;
		this.FrmCRApp.CEO_ApproverName.value=this.FrmCRApp.Hid_CEOName.value;;
		
	}
	if (danl_found==1)
	
	{
		this.document.all['CEO_app'].style.display="none";
		this.FrmCRApp.CEO_Approver.value=' ';
		this.FrmCRApp.CEO_ApproverName.value=' ';
		
		
	}
	//ravi rai added 07-11-2006 Dan Lovatt Logic

}

function chkOthers(){
	if(this.FrmCRApp.PayMethod.value==3){
		document.all['Others'].style.display = "block";
	}else{
		this.FrmCRApp.PayDesc.value='';
		document.all['Others'].style.display = "none";
	}
}
//-->
</script>

<TITLE>Payment Amount Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">

<script>
<!--

function initRate(){
  
  	document.FrmCRApp.Rate.value='';
    //document.FrmCRApp.Ccy.value=document.FrmCAApp.CS_Cty_0.value;
    //document.FrmCAApp.hid_CS_Ccy_0.value=document.FrmCAApp.CS_Cty_0.value;
    //for(i=0; i<CcyTo.length;i++){
    //  if(CcyTo[i]==document.FrmCRApp.Local_Ccy.value){
    //    if(CcyFrm[i]==document.FrmCRApp.Ccy.value){
    //      document.FrmCRApp.Rate.value=Rate[i];
    //    }
    //  }
   // }
   // calLocal();
    //addCcy(document.FrmCAApp.CS_Ccy_0.value,document.FrmCAApp.CS_Rate_0.value);
    //if (document.FrmCAApp.CS_Cty_0.selectedIndex!=0)
   // 	document.FrmCAApp.CS_C_0.value = CodeArray[document.FrmCAApp.CS_Cty_0.selectedIndex-1];
   // else
   // 	document.FrmCAApp.CS_C_0.value = '';
  
  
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
  if (document.FrmCRApp.Approver[i].checked == true) {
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
    
    if(this.FrmCRApp.Ccy.value==''){
     this.FrmCRApp.Local_Amt.value=this.FrmCRApp.ChqAmt.value;	 
     
    }
    else{
     if(this.FrmCRApp.Rate.value.length==0){
     	 alert("Please input the currency rate!!");
     }	
     else{
       amt = this.FrmCRApp.Rate.value*this.FrmCRApp.ChqAmt.value;
       amt = parseFloat(amt);
       amt = Math.round(amt*100)/100;
       this.FrmCRApp.Local_Amt.value=amt;
     
       //tol=eval(this.FrmCAApp.Cash_LAmt_0.value);
      
       //tol = parseFloat(tol);
       //tol = Math.round(tol*100)/100;
       //this.FrmCAApp.Cash_Total.value=tol;
    }
  }
  
}

function Generate(){
 str = "Cost_App.php";
 FrmCRApp.action = str;
 
 if (isNaN(document.FrmCRApp.row_number.value)){
   alert("Your input for number of circuit is invalid! Please enter again.");
   document.FrmCRApp.row_number.value = "";
 }
 else if(document.FrmCRApp.row_number.value.length){
   if(document.FrmCRApp.Ccy.disabled) document.FrmCRApp.Disable_Ccy.value=1;
   else document.FrmCRApp.Disable_Ccy.value=0;
 
   document.FrmCRApp.submit();
 }
}

function Offset_Generate(){
 str = "Cost_App.php";
 FrmCRApp.action = str;
 
 if (isNaN(document.FrmCRApp.offset_number.value)){
   alert("Your input for number of record for offset is invalid! Please enter again.");
   document.FrmCRApp.offset_number.value = "";
 }
 else if(document.FrmCRApp.offset_number.value.length){
   if(document.FrmCRApp.Ccy.disabled) document.FrmCRApp.Disable_Ccy.value=1;
   else document.FrmCRApp.Disable_Ccy.value=0;
   this.FrmCRApp.Ccy.disabled=false;
   this.FrmCRApp.Rate.disabled=false;
  
   document.FrmCRApp.submit();
 }
}

function CalTol(Charge, PrevCharge, Chk)
{
  if (Charge.value.length != 0)
    floCharge = parseFloat(Charge.value);
  else
    floCharge = 0;
  
  if(isNaN(floCharge)){
   alert("Your input for circuit charge is invalid! Please enter again.");
   Charge.value = "";
   
  }else{
   
   Total = document.FrmCRApp.ChqAmt.value; 
   if(Total.length !=0 )
     Total = parseFloat(Total);
   else
     Total = 0;
   if(!PrevCharge.value){  //first input
     Total += floCharge;
     PrevCharge.value=floCharge;
   }  
   else {
     floPrevCharge = parseFloat(PrevCharge.value);
     Total = Total - floPrevCharge + floCharge;
     PrevCharge.value=floCharge;
   }
   Total = parseFloat(Total);
   Total = Math.round(Total*100)/100;
   document.FrmCRApp.ChqAmt.value = Total;
   
   Chk.checked=true;
   
   
 }    
} 
    
//-->
</script>

<CENTER>
<?php  //modified by karen 2004-09-14 ?>
<form Enctype="multipart/form-data"  name="FrmCRApp" action="" method="post">
<?php  //modified by karen 2004-09-14 ?>

<input type="hidden" name="circuit_number">
<input type='hidden' name='RefNo' value='<?php  echo $RefNo; ?>'>
    <table width="860" border="0" cellspacing="0" cellpadding="0">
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
                   if($CreatorID){
                     $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE
                           LoginName='$CreatorID'";
                     $res=mysqli_query($insightDBLink,$SQL);
                     $row=mysqli_fetch_object($res);
                     $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
		     if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                     echo $StaffNameEnglish;
                   }
                   else
                     echo $CreatName;
                ?>
                <input type='hidden' name='CreatorID' value='<?php  
                	if($CreatorID) echo $CreatorID;
                        else echo $PHP_AUTH_USER; ?>'>
              </td>
              <td width="100" height="25">Request Date :</td>
                <?php  $date=date("Y-m-d H:i:s"); ?>
              <td height="25"> 
                <?php  echo "$date"; ?>
                <input type="hidden" name="ReqDate" value="<?php  echo "$date"; ?>">
              </td>
            </tr>
            <tr> 
              <td width="100" height="25">Requester : 
                <?php  echo "<input type='hidden' name='Requester' value='$PHP_AUTH_USER'>"; ?>
              </td>
              <td width="350" height="25"> 
                <?php  echo "<input type='text' class='W200' name='RequesterName' size='10' maxlength='30' value= '$CreatName' disabled>"; ?>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetStaffDetail.php?FormName=FrmCRApp&FieldName=RequesterName&ID=Requester&Type=CR&Ccy=1',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : 
                <?php  echo "<input type='hidden' name='PositionID' value='$creatrow->Title'>"; ?>
              </td>
              <td width="350" height="25"> 
                <input type="text" class="W250" name="Position" size="10" maxlength="30" disabled value="<?php  echo $creatrow->TitleName; ?>">
              </td>
              <td width="100" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : 
                <?php  echo "<input type='hidden' name='DeptID' value='$creatrow->Department'>"; ?>
              </td>
              <td width="350" height="25"> 
                <input type="text" class="W200" name="Department" size="10" maxlength="30" disabled value="<?php  echo $creatrow->DeptName; ?>">
              </td>
              <td width="100" height="25">&nbsp;</td>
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
      		<td><textarea rows="4" cols="30" class="W400B" name="UrgentReason"><?php echo $UrgentReason?></textarea></td>
      	</tr>
      	</table>
      </td>
      </tr>
      <?php //modified by karen 2004-10-05 ?>
      
      <tr class="TContent"> 
	      
        <td valign="top" nowrap> 
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr bgcolor="999999"> 
              <td width="550" bgcolor="999999"><font color="#FFFFFF"><span class="Title">Please input the total number of 
                circuit for payment &gt;&gt;</span></font></td>
              <td> 
                <input type='text' name='row_number' class='W50' value='<?php echo $row_number?>'>
                <input type="button" name="Button" class="W100" value="Generate"
                onClick="Generate();">
              </td>
            </tr>
          </table>
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr> 
              <td width="110"><span class="Title">Type</span></td>
              <td width="350">Cost Payment Requisition</td>
              <td class="Title" width="150">&nbsp;</td>
              <td>&nbsp; </td>
            </tr>
          </table>
          <p>&nbsp;</p>
          
          <p><span class="Title">Attachment</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="2" bordercolor="999999">
            <tr height='30'> 
              <td width="170">P.O. Reference No. :<br>
                <i><font size="1">(Optional) </font></i></td>
              <td width="120"> 
                <div align="left"> 
                  <?php 
                    if($Hid_PORef){
                    	$SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, Tol4,
                    	      Tol5, Tol6,Tol7, Tol8
                    	      FROM tblPO WHERE ID='$Hid_PORef'";
                    	
                    	$res=mysqli_query($insightDBLink,$SQL);
                    	$row=mysqli_fetch_object($res);
                    	$poref=$row->PORefNo;
                    	$poccy=$row->Currency;
                    	$potol=$row->Tol1+$row->Tol2+$row->Tol3+$row->Tol4
                    	      +$row->Tol5+$row->Tol6+$row->Tol7+$row->Tol8;
                    }
                    else {
                    	$poref='';
                    	$poccy='';
                    	$potol='';
                    }
                  ?>
                  <input type="text" name="PORef" class='W100' disabled value='<?php  echo $poref; ?>'>
                  <input type="hidden" name="Hid_PORef" value='<?php  echo $Hid_PORef; ?>'>
                </div>
              </td>
              <td align='right' width="120">Amount in P.O. : </td>
              <td align='right' width="200"> 
                <div align="left"> 
                  <input type="text" name="POCcy" class='W50' disabled value='<?php  echo $poccy; ?>'>
                  <input type="text" name="POAmt" class='W100' disabled value='<?php  echo $potol; ?>'>
                  <input type='hidden' name='PrevPOAmt' value='0'>
                </div>
              </td>
              <td colspan=2 align='right'> 
                <div align="left"> 
                  <input type="button" name="Button" class="W150" value="Select P.O. Ref."
                onClick="openWindow('<?php echo $insight_root?>/Lib/GetPO.php?Form=FrmCRApp&Field1=PORef&ID1=Hid_PORef&Field2=POAmt&Field3=Ccy&Field4=Rate&Field5=ChqAmt&Field6=Local_Amt&Field7=VendorList&Field8=POCcy&Field9=Costtype&Field10=PrevPOAmt&PvPoAmt='+FrmCRApp.PrevPOAmt.value+'&Amt='+FrmCRApp.ChqAmt.value+'&Field11=test&Field12=test&Field13=test&Field14=test&Type=CR_ct&Requester='+FrmCRApp.Requester.value,500,300)">
                </div>
              </td>
          </table>
          <table width="100%" border="1" cellspacing="0" cellpadding="2" bordercolor="999999">
          <tr>
              <td colspan='3'><i><font size="1">Your <b>must</b> input Circuit 
                Information for DDN or Local Partner Share Payment</font></i></td>
          </tr>
            <?php 
              $tolamt = $potol;
              for ($i=1;$i<=$row_number;$i++) {
              	$chk = "Chk".$i;
              	
${$chk} = $_POST[$chk] ?? "";
              	if(${$chk}=='on'){
              	  $chk="checked";
              	  $cust = "Customer".$i;
${$cust} = $_POST[$cust] ?? "";
              	  $cust = ${$cust};
              	
              	  $cir = "CircuitID".$i;
${$cir} = $_POST[$cir] ?? "";
              	  $cir = ${$cir};
              	
              	  $cirname = "Circuit".$i;
${$cirname} = $_POST[$cirname] ?? "";
              	  $cirname = ${$cirname};
              	
              	  $charge = "Charge".$i;
${$charge} = $_POST[$charge] ?? "";
              	  $charge = ${$charge};
              	  $tolamt += $charge;
              	}
              	else{
              	  $chk="";
              	  $cust="";
              	  $cir="";
              	  $cirname="";
              	  $charge="";
              	}  
              	
              	echo "<tr height='30'>
                   
  	          <td width='310'> 
                  <div align='left'><input type='checkbox' name='Chk$i' $chk> Customer : 
                  <input type='hidden' name='Customer$i' value='$cust'>";
                  
              	  if($cust){
              	  	$SQL="SELECT CustomerName FROM tblCustomer
              	  	     WHERE ID='$cust'";
              	  	$res=mysqli_query($insightDBLink,$SQL);
              	  	$row=mysqli_fetch_object($res);
              	  	$custname=$row->CustomerName;
              	  }
              	  else
              	  	$custname="";
               echo "    
                  <input type='text' name='CustomerName$i' class='W150' disabled value='$custname'>
                  <input type='button' name='SearchCustomer' value='Search' class='W50'
                  onClick=\"openWindow('<?php echo $insight_root?>/Lib/GetCustomer.php?FormName=FrmCRApp&FieldName=CustomerName$i&ID=Customer$i',380,240)\">
                </div>
                </td>
                <td width='250'> 
                <div>Desc : 
                  <input type='hidden' name='CircuitID$i' value='$cir'>
                  <input type='text' name='Circuit$i' class='W100' value='$cirname'>
                  <input type='button' name='Search' value='Search' class='W50'
                  onClick=\"openWindow('<?php echo $insight_root?>/Lib/GetCircuit.php?FormName=FrmCRApp&FieldName=Circuit$i&ID=CircuitID$i&CustID=Customer$i&Cust=CustomerName$i&C='+FrmCRApp.Customer$i.value,380,240)\">
                </div>
              </td>
              <td align='right' width='200'> Circuit Charge : 
                <input type='text' name='Charge$i' class='W100' onBlur=\"CalTol(Charge$i, PrevCharge$i, Chk$i);\" value='$charge'>
                <input type='hidden' name='PrevCharge$i' value='0'>
              </td>
              </tr>";
  	      }
  	    ?>
          </table>
           <table width="100%" border="1" cellspacing="0" cellpadding="2" bordercolor="999999">
              <tr height='30' valign="top"> 
                <td height="30" width="300">Good Receive Note No. :</td>
                <td height="30"> 
                  <div align="left"> 
                    <input type="hidden" name="HvRec" class='W100' value='<?php echo $HvRec?>'>
                    <input type="text" name="Rec" class='W100' value='<?php echo $Rec?>'>
                  </div>
                </td>
              <tr height='30' valign="top"> 
                <td width="300">Please specify if no Good Receive Note No.</td>
                <td> 
                  <textarea name="NoRecReason" rows="4" cols="30" class="W250"><?php echo $NoRecReason?></textarea>
                </td>
            </table> 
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
                <input type='hidden' name='L_Ccy' value=<?php  echo $creatrow->Ccy; ?>>
                <input type='text' name='Local_Ccy' class='W50' disabled value=<?php  echo $creatrow->Ccy; ?>>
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
  		if($Disable_Ccy) $disable="disabled";
  		else $disable="";
  		
  		echo "<select name='Ccy' onChange='initRate()' class='W100' $disable>";
  		echo "<option value=''>--Pls Select--</option>";
  		while($ccy_row=mysqli_fetch_object($result)){
  		  if($ccy_row->Currency==$Ccy) $select="selected";
  		  else $select="";
		  echo "<option value='$ccy_row->Currency' $select>$ccy_row->Currency</option>";
		} 
                echo"</select>";
                ?>
              </td>
              <td><input type='text' name='Rate' class='W50' onBlur=calLocal() value='<?php  echo $Rate; ?>'></td>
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
              <td height="30" width="150" bordercolor="999999"> 
                <?php 
                 if($PayType){
                 	if($PayType=='F') $f_chk="checked";
                 	else $f_chk="";
                 	if($PayType=='P') $p_chk="checked";
                 	else $p_chk="";
                 }
                 else{
                 	$f_chk="checked";
                 	$p_chk="";
                 }
                ?>
                <input type="radio" name="PayType" value="F" <?php  echo $f_chk; ?> >
                Full</td>
              <td height="30" bordercolor="999999"> 
                <input type="radio" name="PayType" value="P" <?php  echo $p_chk; ?>>
                Partial</td>
            </tr>
          </table>
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            <?php  //modified by karen 2004-10-14 ?>
            <tr> 
              <td width="200">Invoice Amount *:</td>
              <td colspan= "3"> 
                <input type='text' name='InvoiceAmt' class='W100' onBlur="if(chkAmt(FrmCRApp.InvoiceAmt)) CopyPayAmt();;" value="<?php echo $InvoiceAmt?>" onChange="chkAmtChng()">
              </td>
              
            </tr>
            <?php  //modified by karen 2004-10-14 ?>
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Payment
                Amount</font></td>
              <td bgcolor="999999" width="250"> 
                <input type='text' name='ChqAmt' class='W100' onBlur="chkAmt(FrmCRApp.ChqAmt);" value='<?php  echo $tolamt; ?>' ><?php //changed Ravi Rai 10 jan 2006?>
              </td>
              <td class="Title" bgcolor="#999999" width="150"> 
                <input type="button" name="Button" class="W150" value="Calculate Local Amount"
                onClick=calLocal()>
              </td>
              <td width="100" bgcolor="999999"> 
                <input type='text' name='Local_Amt' class='W100' disabled>
				<input type='hidden' name='USD_Amt' class='W100' disabled><!--Added by Ravi 7 Aug 2006-->
              </td>
            </tr>
            <tr> 
              <td width="200">Purchasing Type * : </td>
              <td colspan="3"> 
                <select name="Costtype">
                  <option value=''>--Please Select--</option>
                  <?php 
                    $SQL="SELECT ACCode, ACName FROM tblChqReqSer
                      WHERE Type='Cost' AND Active=1
                      ORDER by ACName ASC";
                    $result=mysqli_query($insightDBLink,$SQL);
                    while($row=mysqli_fetch_object($result)){
                      if($row->ACCode==$Costtype) $select="selected";
                      else $select="";
                      echo "<option value='$row->ACCode' $select>$row->ACName</option>";
                    }
                  ?>
                </select>
              </td>
            </tr>
            <tr> 
              <td width="200">Brief Description of expenditure incurred for :</td>
              <td colspan="3"> 
                <textarea name="Description" rows="4" cols="30" class="W250"><?php  echo $Description; ?></textarea>
              </td>
            </tr>
            <tr> 
              <td width="200">Vendor * :</td>
              <td colspan="3"> 
                <input type='text' name='Vendor' class='W250' onBlur=calLocal() value='<?php  echo $Vendor; ?>'>
                <select name='VendorList' class="W200">
                  <option value=''>--Please Select--</option>
                  <?php 
                    //modified by karen 2006-04-27 - show vendor in all region
                    //$SQL="SELECT ID, CoName From tblVendor WHERE Type='$UserType' Order By CoName ASC";
                    $SQL="SELECT ID, CoName From tblVendor Order By CoName ASC";
                    $result=mysqli_query($insightDBLink,$SQL);
                    while($row=mysqli_fetch_object($result)){
			  if($row->ID==$VendorList) $select="selected";
			  else $select="";
                     	  echo "<option value='$row->ID' $select>$row->CoName</option>";
                    }	
                  ?>
                </select>
                <br>
                <font size="1">Please input a new vendor or choose from the menu</font> 
                <br>
              </td>
            </tr>
            <tr> 
              <td width="200">Payee :</td>
              <td colspan="3"> 
                <input type='text' name='Payee' class='W250' onBlur=calLocal() value='<?php  echo $Payee; ?>'>
                ( If difference to Vendor name ) </td>
            </tr>
            <tr> 
              <td width="200">Invoice number * :</td>
              <td colspan="3">
              	<input type="text" name="InvoiceNo" value="<?php  echo $InvoiceNo; ?>" >
              </td>
            </tr>
            <tr>
              <td width="200">Offset with Invoice * :</td>
              <td colspan="3">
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
              		<?php 	 for ($j=1;$j<=$offset_number;$j++) { 
              				$OffsetAmt = "OffsetAmt".$j;
${$OffsetAmt} = $_POST[$OffsetAmt] ?? "";
              	  			$OffsetAmt = ${$OffsetAmt};
              	  			
              	  			$OffsetTo = "OffsetTo".$j;
${$OffsetTo} = $_POST[$OffsetTo] ?? "";
              	  			$OffsetTo = ${$OffsetTo};
              		?>
             
              		<tr>
                		<td height="19">Offset amount (in payment currency):</td>
                		<td height="19">
                			<?php  //modified by karen 2004-10-14?>
                			<input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="CalOffset(OffsetAmt<?php echo $j?>);" value="<?php echo $OffsetAmt?>">
                			<?php  //modified by karen 2004-10-14?>
                			<select name="OffsetTo<?php echo $j?>" class="W450B">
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
                                        $db_res=mysqli_query($insightDBLink,$SQL);
                                        while($db_row=mysqli_fetch_object($db_res)){
                				?>
                						<option value='<?php echo $db_row->ID?>' <?php  if($db_row->ID==$OffsetTo) echo "selected";?>><?php echo $db_row->CoName?></option>
                				<?php 	
                					    }//end while
                                    }
                				?>
                			</select>
                		</td>
              		</tr>
<?php  } ?>
              		<?php  //modified by karen 2004-10-14?>
              		<tr>
              		<td height="19">Payment after offset: </td>
              		<td><input type='text' class='W75' name='PmtAfterOffset' size='10' readonly ></td>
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
                	<option value="1">By Cheque</option>
                	<option value="2">By Remittance</option>
                	<option value="3">Others</option>
                </select>
                <br>
                <DIV ID='Others' style="display:none;">
                 <table>
                 	<tr><td>Others Description : <input type="text" name="PayDesc" class="W200B"></td></tr>
                 </table>
                 </DIV>
              </td>
            </tr>
            <tr> 
              <td width="200">Payment due date * :</td>
              <td colspan="3"> 
                <input type="text" name="DueDate" disabled value='<?php  echo $Hid_DueDate; ?>'>
                <input type="hidden" name="Hid_DueDate" value='<?php  echo $Hid_DueDate; ?>'>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCRApp&field=DueDate&hidfield=Hid_DueDate',300,240)"> 
                <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a></td>
            </tr>
            
             <?php  //modified by karen 2004-09-14 ?> 
            <TR class=TContent> 
        	<TD width="200">Supporting Doc. * :</TD>
       		 <td colspan="3"><input type="file" name="userfile">
         	 
         	 <?php  //modified by karen 2004-11-03 ?>
       		 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OR&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
       		 browse from existing doc. >>
       		 <input type="text" name="Attachment_lnk" readonly> 
       		 <a href="javascript:openWindow('GetAttachmentLink.php?FormName=FrmCRApp&FieldName=Attachment_lnk&Type=user',550,200)">
       		 <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       		 </a>
       		 <?php  //modified by karen 2004-11-03 ?>
         	 </TD>
      	   </TR>
           <?php  //modified by karen 2004-09-14 ?> 
         
          </table>
          <p>&nbsp;</p>
          
          <?php  //modified by Karen 2004-07-12 ?>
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
              <td width="200" height="25">No. of Verifier :</td>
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
               <?php 
                //modified by karen 2004-10-04
                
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
               ?>
               
                <td width="200" height="19">Verifier 1*:
				<input type="hidden" name="VerBudg1" value='0'>
                  <input type="hidden" name="Verifier" value='<?php echo $Verifier?>'>
                </td>
                <td height="19"> 
                  <?php  echo "<input type='text' class='W200' name='VerifierName' size='10' maxlength='30' disabled value='$Veriname'>"; ?>
                 <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=VerifierName&ID=Verifier&VerBudgetFld=VerBudg1&Type=CRV&CoCode='+this.FrmCRApp.CoEntity.value,300,200)">  
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
                
                <?php  //modified by karen 2004-10-03 ?>
                
                
              </tr>
         </table>
         </DIV>
         <?php  //end modified by karen 2004-07-12 ?>
         
         
         <?php 
          if($NoOfVerifier==''|| $NoOfVerifier<='1' )
          	echo "<DIV ID='verifier2' STYLE='DISPLAY:NONE;'>";
          else if($NoOfVerifier>1)
                echo "<DIV ID='verifier2' STYLE='DISPLAY:BLOCK;'>";
          ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
         	<tr> 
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
                <td width="200" height="19">Verifier 2*: 
				<input type="hidden" name="VerBudg2" value='0'>
                  <input type="hidden" name="Verifier2" value='<?php echo $Verifier2?>'>
                </td>
                <td height="19"> 
                  <?php  echo "<input type='text' class='W200' name='VerifierName2' size='10' maxlength='30' disabled value='$Veriname2'>"; ?>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=VerifierName2&ID=Verifier2&VerBudgetFld=VerBudg2&Type=CRV&CoCode='+this.FrmCRApp.CoEntity.value,300,200)"> 
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
                <?php  //modified by karen 2004-10-03 ?>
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
               
               
               
                <td width="200" height="19">Verifier 3*:
				<input type="hidden" name="VerBudg3" value='0'>
                  <input type="hidden" name="Verifier3" value='<?php echo $Verifier3?>'>
                </td>
                <td height="19"> 
                  <?php  echo "<input type='text' class='W200' name='VerifierName3' size='10' maxlength='30' disabled value='$Veriname3'>"; ?>
                  <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetVerifier.php?FormName=FrmCRApp&FieldName=VerifierName3&ID=Verifier3&VerBudgetFld=VerBudg3&Type=CRV&CoCode='+this.FrmCRApp.CoEntity.value,300,200)"> 
                  <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
                <?php  //modified by karen 2004-10-03 ?>
              </tr>
          </table>
          </DIV>
         
          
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
              <?php 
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
                 }
              ?>
                <input type="radio" name="Approver" value="1" 
      onClick="showapprover()" <?php  echo $one_chk; ?>>
                1 
                <input type="radio" name="Approver" value="2" 
      onClick="showapprover()" <?php  echo $two_chk; ?>>
                2 
                <input type="radio" name="Approver" value="3" 
      onClick="showapprover()" <?php  echo $three_chk; ?>>
                3 </td>
            </tr>
          </table>
          <DIV ID="approver1" STYLE="DISPLAY:BLOCK;">
	  <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="200" height="19">Approver 1 *:
				<input type="hidden" name="BudgetTo1" value='0'>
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
                  
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver1Name&ID=Approver1&BudgetFldName=BudgetTo1&Type=CR&Tol='+FrmCRApp.ChqAmt.value+'&Requester='+FrmCRApp.Requester.value+'&CR_Ccy='+FrmCRApp.Ccy.value+'&CoCode='+this.FrmCRApp.CoEntity.value,300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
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
                <td width="200">Approver 2 :
				<input type="hidden" name="BudgetTo2" value='0'>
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
                
                 
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver2Name&ID=Approver2&BudgetFldName=BudgetTo2&Type=CR&Tol='+FrmCRApp.ChqAmt.value+'&Requester='+FrmCRApp.Requester.value+'&CR_Ccy='+FrmCRApp.Ccy.value+'&CoCode='+this.FrmCRApp.CoEntity.value,300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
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
				<input type="hidden" name="BudgetTo3" value='0'>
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
                 
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver3Name&ID=Approver3&BudgetFldName=BudgetTo3&Type=CR&Tol='+FrmCRApp.ChqAmt.value+'&Requester='+FrmCRApp.Requester.value+'&CR_Ccy='+FrmCRApp.Ccy.value+'&CoCode='+this.FrmCRApp.CoEntity.value,300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
           <br><br><br><br><br>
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
               
               <tr> 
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
               
                <td width="200" height="19">Fin. Verifier *: 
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
          <table>
          <tr>
                <td width="210" height="19">Fin. Approver *: 
                  <input type="hidden" name="Fin_Approver" value='<?php  echo $Fin_Approver; ?>'>
                </td>
                <td height="19">
                  <?php 
                     if($Fin_Approver){
                     	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo 
                           WHERE LoginName='$Fin_Approver'";
                        $res=mysqli_query($insightDBLink,$SQL);
                        $row=mysqli_fetch_object($res);
                        $StaffNameEnglish=$row->StaffNameLast.", ".$row->StaffNameFirst;
			if($row->StaffNickname) { $StaffNameEnglish .= ", ".$row->StaffNickname; }

                        $Fin_Apprname=$StaffNameEnglish;
                     }
                     else
                       $Fin_Apprname='';
                  ?> 
                  <input type='text' class='W200' name='Fin_ApproverName' size='10' maxlength='30' disabled value='<?php  echo $Fin_Apprname; ?>'>
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Fin_ApproverName&ID=Fin_Approver&Type=CRF&Tol='+FrmCRApp.ChqAmt.value+'&Requester='+FrmCRApp.Requester.value+'&CR_Ccy='+FrmCRApp.Ccy.value,300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
            
             <?php  //modified by karen 2006-07-24 add note for fin. approval limit ?>
               <tr> 
                <td width="210"></td>
                <td><font color='red' size=1>
                For financial approval of over USD100,000, the Finance Controller must also seek an approved IGC from the Group CFO and/or the Group Director of Finance.
                </font>
                </td>
               </tr>
          </table>  
            <?php  // modified by karen 2004-09-20 ?>
               <?php  //Added by Ravi Rai 7 August 2006 ?>
        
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

            <?php  //Added by Ravi Rai 7 August 2006 ?>
             <?php  // modified by karen 2004-09-20 ?>
          <table>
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
          <table width="300" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="200" height="15">
<input type="hidden" name="FormStatus" value="S">
                Form Status :</td>
              <td><div align="left">New </div>
              </td>
            </tr>           
              
          </table>
          <div align="right">
      		<?php  //button(save); ?>
      		<?php  //button(reset); ?>
      		<?php  //button(exitbtn); ?>
		   <input type='button' value='Save' onClick='javascript:save();' class='W100'>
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



