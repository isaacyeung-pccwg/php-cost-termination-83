<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$row_number = _request_function('row_number');
$Str1 = _request_function('Str1');
$Str2 = _request_function('Str2');
$Str3 = _request_function('Str3');
$Str4 = _request_function('Str4');
$RefNo = _request_function('RefNo');
$Rate = _request_function('Rate');
$tolamt = _request_function('tolamt');
$CircuitID = _request_function('CircuitID');
$Description = _request_function('Description');
$Vendor = _request_function('Vendor');
$Payee = _request_function('Payee');
$Hid_DueDate = _request_function('Hid_DueDate');
$Approver = _request_function('Approver');
$Approver1 = _request_function('Approver1');
$Approver2 = _request_function('Approver2');
$Approver3 = _request_function('Approver3');

  if(!$row_number) $row_number=1;
  
	
  // get the creator's english name, position & dept
  $SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname,
  LoginName, Department, 
  tblDepartment.DeptName, Title, tblTitle.TitleName,
  tblCountry.Currency AS Ccy
  FROM tblStaffInfo
  LEFT JOIN tblDepartment on Department=tblDepartment.ID
  LEFT JOIN tblTitle on Title=tblTitle.ID
  LEFT JOIN tblCountry on OfficeLocation=tblCountry.ID
  WHERE LoginName= '$PHP_AUTH_USER' ";
  $result=mysqli_query($insightDBLink,$SQL);
  
  $creatrow=mysqli_fetch_object($result);  
  $CreatName=$creatrow->StaffNameLast.", ".$creatrow->StaffNameFirst;
  if($creatrow->StaffNickname) { $CreatName .= ", ".$creatrow->StaffNickname; }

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
  
?>
function chkAmt(){
 if (isNaN(document.FrmCRApp.ChqAmt.value)){
   alert("Your input for cheque amount is invalid! Please enter again.");
   document.FrmCRApp.ChqAmt.value = "";
 }
}


function exitbtn(){
  window.close();
}

function reset(){
  this.FrmCRApp.reset();
  this.document.all["approver2"].style.display = "none";
  this.document.all["approver3"].style.display = "none";
}

function save(){
  
  if(this.FrmCRApp.RefNo.value) str = "Cost_Save.php?Action=edit";
  else str = "Cost_Save.php?Action=save";
  FrmCRApp.action=str;
  
  appr1name=this.FrmCRApp.Approver1Name.value;
  appr2name=this.FrmCRApp.Approver2Name.value;
  appr3name=this.FrmCRApp.Approver3Name.value;
  
  var no;
  
  for (i=0;i<3;i++){
    if (document.FrmCRApp.Approver[i].checked == true) {
      no=i+1;
    }
  }
  
  if(FrmCRApp.Costtype.value==''){
    alert("Purchasing Type missing!");
  }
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
  else if(this.FrmCRApp.Local_Amt.value.length==0){
    alert("Local Amount missing!");
  }
  else if(this.FrmCRApp.Ccy.value==this.FrmCRApp.Local_Ccy.value){
    alert("Foreign currency can not be the same as local currency!");
  }	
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
      
      this.FrmCRApp.submit();
    }  
  }
  else {
    this.FrmCRApp.circuit_number.value="<?php  echo $row_number; ?>";
    
    tmp = this.FrmCRApp.ChqAmt.value;	 
    tmp = Math.round(tmp*100)/100;
    this.FrmCRApp.ChqAmt.value=tmp;
    
    
      
    this.FrmCRApp.submit();
  }

}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=1,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}

//-->
</script>

<TITLE>Cheque Requisition</TITLE>	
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
<form name="FrmCRApp" action="" method="post">
<input type="hidden" name="circuit_number">
<input type='hidden' name='RefNo' value='<?php  echo $RefNo; ?>'>
    <table width="760" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696">Cheque Requisition</td>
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
          </table>
          <hr size="1" noshade>
        </td>
      </tr>
      <tr class="TContent"> 
	      
        <td valign="top" nowrap> 
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr> 
              <td width="110"><span class="Title">Type</span></td>
              <td>Cost Cheque Requisition - Lump Sum / One Time Payment for circuit 
              </td>
            </tr>
          </table>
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
              <td width="200"> 
                <?php 
                $SQL="SELECT Distinct(Currency)
    		  FROM tblCountry WHERE Currency != '' 
    		  ORDER BY Currency ASC";
  		$result=mysqli_query($insightDBLink,$SQL);
  		$i=0;
  		echo "<select name='Ccy' onChange='initRate()' class='W100'>";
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
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Cheque 
                Amount</font></td>
              <td bgcolor="999999" width="250"> 
                <input type='text' name='ChqAmt' class='W100' onBlur="chkAmt();" value='<?php  echo $tolamt; ?>'>
              </td>
              <td class="Title" bgcolor="#999999" width="150"> 
                <input type="button" name="Button" class="W150" value="Calculate Local Amount"
                onClick=calLocal()>
              </td>
              <td width="100" bgcolor="999999"> 
                <input type='text' name='Local_Amt' class='W100' disabled>
              </td>
            </tr>
            <tr> 
              <td width="200">Purchasing Type * : </td>
              <td colspan="3"> 
                <select name="Costtype">
                  <option value=''>--Please Select--</option>
                  <?php 
                    $SQL="SELECT ACCode, ACName FROM tblChqReqSer
                      WHERE Type='Cost'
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
              <td width="200">Circuit ID :</td>
              <td colspan="3">
                <input type='text' name='CircuitID' class='W250' onBlur=calLocal() value='<?php  echo $CircuitID; ?>'>
              </td>
            </tr>
            <tr> 
              <td width="200">Brief Description of expenditure incurred for :</td>
              <td colspan="3"> 
                <textarea name="Description" rows="4" cols="30" class="W250"><?php  echo $Description; ?></textarea>
              </td>
            </tr>
            <tr> 
              <td width="200">Vendor / Partner * :</td>
              <td colspan="3"> 
                <input type='text' name='Vendor' class='W250' onBlur=calLocal() value='<?php  echo $Vendor; ?>'>
                <select name='VendorList' class="W200">
                  <option value=''>--Please Select--</option>
                  <?php 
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
              <td width="200">Offset with Invoice * :</td>
              <td colspan="3"> 
                <input type="radio" name="OffSet" value="Y" >
                Yes 
                <input type="radio" name="OffSet" value="N" checked >
                No</td>
            </tr>
            <tr> 
              <td width="200">Payment due date * :</td>
              <td colspan="3"> 
                <input type="text" name="DueDate" disabled value='<?php  echo $Hid_DueDate; ?>'>
                <input type="hidden" name="Hid_DueDate" value='<?php  echo $Hid_DueDate; ?>'>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCRApp&field=DueDate&hidfield=Hid_DueDate',300,240)"> 
                <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a></td>
            </tr>
          </table>
          <p>&nbsp;</p><table width="100%" border="0" cellspacing="0" cellpadding="0">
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
                <td width="200" height="19">Approver 1 : 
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
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver1Name&ID=Approver1&Type=CR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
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
                <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver2Name&ID=Approver2&Type=CR',300,200)"> 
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
                <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver3Name&ID=Approver3&Type=CR',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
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
      		<?php // button(save); ?>
      		<?php // button(reset); ?>
      		<?php // button(exitbtn); ?>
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



