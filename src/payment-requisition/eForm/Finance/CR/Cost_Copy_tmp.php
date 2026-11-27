<?php 
  $GpsAuth = NULL;  
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  
  
	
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
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
<!--

<?php  
  
   $SQL="SELECT *
    FROM tblChqReq
    WHERE ID= '$ID' ";
   $result=mysqli_query($insightDBLink,$SQL);
   $matchrow=mysqli_fetch_object($result);
   
   if($matchrow->CircuitInfo=='Y'){
      $SQL="SELECT ChqReqID, tblChqReqCost.Customer, tblCustomer.CustomerName,
        tblChqReqCost.CircuitID, tblSale.CircuitPrefix, Amount 
        FROM tblChqReqCost
        LEFT JOIN tblCustomer ON tblChqReqCost.Customer=tblCustomer.ID
        LEFT JOIN tblSale ON tblChqReqCost.CircuitID=tblSale.CircuitID
        WHERE ChqReqID='$ID'";	
              
      $cir_result=mysqli_query($insightDBLink,$SQL);
      $number=mysqli_num_rows($cir_result);
      if(!$row_number) $row_number=$number;
      
   }
   
   ////////////////////////////////
  //start edit by karen - 12-8-03
  if($matchrow->OffSet=='Y'){
  	$SQL="SELECT ChqReqID, OffSetAmt, tblDebtor.CoName
  		FROM tblChqReqOffset
  		LEFT JOIN tblDebtor on tblDebtor.ID=tblChqReqOffset.DebtorID
  		WHERE ChqReqID='$ID'";
  	//echo "<BR>SQL=".$SQL;
  	$db_result=mysqli_query($insightDBLink,$SQL);
        $number=mysqli_num_rows($db_result);
        if(!$offset_number) $offset_number=$number;
  }
  //end edit by karen - 12-8-03
  ////////////////////////////////
   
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
function chkAmt(this){
 if (isNaN(this.value)){
   alert("Your input is invalid! Please enter again.");
   this.value = "";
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
  
  str = "Cost_Save.php?Action=save";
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
    
    alert("Please input Circuit information for item 1! ");	
  }
  <?php  for($i=2; $i<=$row_number; $i++){ ?>
    else if((FrmCRApp.Costtype.value=='640340' || FrmCRApp.Costtype.value=='608000') && 
    (FrmCRApp.Charge<?php  echo $i; ?>.value.length==0 || FrmCRApp.CustomerName<?php  echo $i; ?>.value.length==0 || FrmCRApp.Circuit<?php  echo $i; ?>.value.length==0)){
      alert("Please input Circuit information for item <?php  echo $i; ?>! ");	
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
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}

function init(){

  var creator;
  var requester;
  var approver1;
  var approver2;
  var approver3;
  var approver1id;
  var approver2id;
  var approver3id;
  
  numapp=<?php  echo $matchrow->NoOfApprover; ?>;
  
  for(i=0;i<LoginName.length;i++){
    if(LoginName[i]=='<?php  echo $matchrow->CreatedBy; ?>'){
      creator=EnglishName[i];
    }
    if(LoginName[i]=='<?php  echo $matchrow->Requester; ?>'){
      requester=EnglishName[i];
      deptId=DeptID[i];
      deptname=Dept[i];
      positionId=PositionID[i];
      position=Position[i];
      currency=Currency[i];
    }
    
  }  
  this.FrmCRApp.Creator.value=creator;
  this.FrmCRApp.RequesterName.value=requester;  
  this.FrmCRApp.L_Ccy.value=currency;  
  this.FrmCRApp.Local_Ccy.value=currency;  
  this.FrmCRApp.DeptID.value=deptId;  
  this.FrmCRApp.Department.value=deptname;  
  this.FrmCRApp.PositionID.value=positionId;  
  this.FrmCRApp.Position.value=position;  
  
  
  for(i=0;i<LoginName.length;i++){
    if(numapp==1){
      if(LoginName[i]=='<?php  echo $matchrow->Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
    }
    else if(numapp==2){
      if(LoginName[i]=='<?php  echo $matchrow->Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver2; ?>'){
        approver2=EnglishName[i];
        approver2id=LoginName[i];
      }
    }
    else if(numapp==3){
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver1; ?>'){
        approver1=EnglishName[i];
        approver1id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver2; ?>'){
        approver2=EnglishName[i];
        approver2id=LoginName[i];
      }
      
      if(LoginName[i]=='<?php  echo $matchrow->Approver3; ?>'){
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
    
    this.FrmCRApp.Approver1Name.value=approver1;
    this.FrmCRApp.Approver1.value=approver1id;    
    
  } else if (numapp==2) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "none";

    document.FrmCRApp.Approver3Name.value = "";
    document.FrmCRApp.Approver3.value = "";
    
    this.FrmCRApp.Approver1Name.value=approver1;
    this.FrmCRApp.Approver1.value=approver1id;    
    this.FrmCRApp.Approver2Name.value=approver2;
    this.FrmCRApp.Approver2.value=approver2id;    
    
  } else if (numapp==3) {
    document.all["approver1"].style.display = "block";
    document.all["approver2"].style.display = "block";  
    document.all["approver3"].style.display = "block";
    
    this.FrmCRApp.Approver1Name.value=approver1;
    this.FrmCRApp.Approver1.value=approver1id;    
    this.FrmCRApp.Approver2Name.value=approver2;
    this.FrmCRApp.Approver2.value=approver2id;    
    this.FrmCRApp.Approver3Name.value=approver3;
    this.FrmCRApp.Approver3.value=approver3id;    
  }  
}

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

<TITLE>Cheque Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" onLoad="init();">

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

function CalTol(Charge, PrevCharge)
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
   
 }    
    
 
}


//-->
</script>

<CENTER>

<form name="FrmCRApp" action="" method="post">
<input type="hidden" name="circuit_number">
    <table width="760" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696">Cheque Requisition</td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Created By :</td>
              <td width="320" height="25"> 
                <input type='text' class='W200' name='Creator' disabled>
                <input type='hidden' name='CreatorID' value='<?php  echo "$matchrow->CreatedBy";?>'>
              </td>
              <td width="130" height="25">Request Date :</td>
              <td height="25">
              <?php  $date=date("Y-m-d H:i:s"); ?>
              <?php  echo "$date"; ?>
              <input type="hidden" name="ReqDate" value="<?php  echo "$date"; ?>">
            </tr>
            <tr> 
              <td width="100" height="25">Requester : 
                <?php 
      		  echo "<input type='hidden' name='Requester' value='$matchrow->Requester'>";
      		?>
              </td>
              <td width="320" height="25"> 
                <?php  echo
      		"<input type='text' class='W200' name='RequesterName' 
      		size='10' maxlength='30' disabled>";
      		?>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetStaffDetail.php?FormName=FrmCRApp&FieldName=RequesterName&ID=Requester&Type=CR&Ccy=1',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> </td>
              <td width="130" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Position : 
                <?php 
      echo "<input type='hidden' name='PositionID'>";
      ?>
              </td>
              <td width="320" height="25"> 
                <input type="text" class="W250" name="Position" size="10" maxlength="30" disabled >
              </td>
              <td width="130" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
            <tr> 
              <td width="100" height="25">Department : 
                <?php 
      echo "<input type='hidden' name='DeptID'>";
      ?>
              </td>
              <td width="320" height="25"> 
                <input type="text" class="W200" name="Department" size="10" maxlength="30" disabled>
              </td>
              <td width="130" height="25">&nbsp;</td>
              <td height="25">&nbsp;</td>
            </tr>
          </table>
          <hr size="1" noshade>
        </td>
      </tr>
      <tr class="TContent"> 
	      
        <td valign="top"> 
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr bgcolor="999999"> 
              <td width="550" bgcolor="999999"><font color="#FFFFFF"><span class="Title">Please input the total number of 
                circuit for payment &gt;&gt;</span></font></td>
              <td> 
                <input type='text' name='row_number' class='W50'>
                <input type="button" name="Button" class="W100" value="Generate"
                onClick="Generate();">
              </td>
            </tr>
          </table>
          <table width="100%" border="0" cellspacing="0" cellpadding="2">
            <tr>
              <td width="110"><span class="Title">Type</span></td>
              
              
              <td>Cost Cheque Requisition</td>
            </tr>
          </table>
          <p><span class='Title'>Attachment</span></p>
          <table width="100%" border="1" cellspacing="0" cellpadding="2" bordercolor="999999">
            <tr height='30'> 
              <td width="170">P.O. Reference No. :<br>
                <font size="1"><i>(Optional) </i></font></td>
              <td width="120"> 
                <?php 
                    $SQL="SELECT PORefNo, Currency, Tol1, Tol2, Tol3, 
                     Tol4, Tol5, Tol6, Tol7, Tol8
                     FROM tblPO WHERE ID='$matchrow->POID' AND POType='cost'";
                    $result=mysqli_query($insightDBLink,$SQL);
                    $porow=mysqli_fetch_object($result);
                    $potol=$porow->Tol1+$porow->Tol2+$porow->Tol3+$porow->Tol4+
                    	   $porow->Tol5+$porow->Tol6+$porow->Tol7+$porow->Tol8;
                    if($potol=='0.00') $potol='';
                  ?>
                <div align="left"> 
                  <input type="text" name="PORef" class='W100' disabled value='<?php  echo $porow->PORefNo; ?>'>
                  <input type="hidden" name="Hid_PORef" value="<?php  echo $matchrow->POID; ?>">
                </div>
              </td>
              <td align='right' width="120">Amount in P.O. : </td>
              <td align='right' width="200"> 
                <div align="left"> 
                  <input type="text" name="POCcy" class='W50' disabled value="<?php  echo $porow->Currency; ?>">
                  <input type="text" name="POAmt" class='W100' disabled value="<?php  echo $potol; ?>">
                  <input type='hidden' name='PrevPOAmt' value="<?php  echo $potol; ?>">
                </div>
              </td>
              <td colspan=2 align='right'> 
                <div align="left"> 
                  <input type="button" name="Button" class="W150" value="Select P.O. Ref."
                onClick="openWindow('<?php echo $insight_root?>/Lib/GetPO.php?Form=FrmCRApp&Field1=PORef&ID1=Hid_PORef&Field2=POAmt&Field3=Ccy&Field4=Rate&Field5=ChqAmt&Field6=Local_Amt&Field7=VendorList&Field8=POCcy&Field9=Costtype&Field10=PrevPOAmt&PvPoAmt='+FrmCRApp.PrevPOAmt.value+'&Amt='+FrmCRApp.ChqAmt.value+'&Field11=test&Field12=test&Field13=test&Field14=test&Type=CR_ct',500,300)">
                </div>
              </td>
          </table>
          
          
          <table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='999999'>
		<?php   
		if($matchrow->CircuitInfo=='Y'){ ?>
		<tr>
              	  <td colspan='3'><i><font size='1'>Your <b>must</b> input Circuit 
                Information for DDN or Local Partner Share Payment</font></i></td>
          </tr>
          <?php 
                $i=1;
                while($row=mysqli_fetch_object($cir_result)){
                  if($row->Customer=='CA_USE'){
                      // get description
                      $SQL="SELECT Description FROM tblIntUse WHERE ID='$row->CircuitID'";
                      $des_res=mysqli_query($insightDBLink,$SQL);
                      $des_row=mysqli_fetch_object($des_res);
                      $CircuitName=$des_row->Description;
                  }
                  else{
                      $CircuitName=$row->Customer."-".$row->CircuitID."-".$row->CircuitPrefix;
                  }
                  echo"<tr height='30'>
  	          <td width='310'> 
                  <div align='left'><input type='checkbox' name='Chk$i' checked> Customer : 
                  <input type='hidden' name='Customer$i' value='$row->Customer'>
                  <input type='text' name='CustomerName$i' class='W150' disabled value='$row->CustomerName'>
                  <input type='button' name='SearchCustomer' value='Search' class='W50'
                  onClick=\"openWindow('<?php echo $insight_root?>/Lib/GetCustomer.php?FormName=FrmCRApp&FieldName=CustomerName$i&ID=Customer$i',380,240)\">
                  </div>
                  </td>
                  <td width='250'> 
                  <div>Desc : 
                  <input type='hidden' name='CircuitID$i' value='$row->CircuitID'>
                  <input type='text' name='Circuit$i' class='W100' value='$CircuitName'>
                  <input type='button' name='Search' value='Search' class='W50'
                  onClick=\"openWindow('<?php echo $insight_root?>/Lib/GetCircuit.php?FormName=FrmCRApp&FieldName=Circuit$i&ID=CircuitID$i&C='+FrmCRApp.Customer$i.value,380,240)\">
                  </div>
                  </td>
                  <td align='right' width='200'> Circuit Charge : 
                  <input type='text' name='Charge$i' class='W100' onBlur=\"CalTol(Charge$i, PrevCharge$i);\" value='$row->Amount'>
                  <input type='hidden' name='PrevCharge$i' value='$row->Amount'>
                  </td>
                  </tr>";
                  $i++;
  	        }
  	      }  ?>
  	      </table>
  	      <table width="100%" border="1" cellspacing="0" cellpadding="2" bordercolor="999999">
            <tr height='30' valign="top"> 
              <td height="30" width="300">Good Receive Note No. :</td>
              <td height="30"> 
                <div align="left"> 
                  <input type="hidden" name="HvRec" class='W100' value='<?php  if($matchrow->RecRef || $matchrow->NoRecReason) echo "1"; ?>'>
                  <input type="text" name="Rec" class='W100' value="<?php  echo $matchrow->RecRef; ?>">
                </div>
              </td>
            <tr height='30' valign="top"> 
              <td width="300">Please specify if no Good Receive Note No.</td>
              <td> 
                <textarea name="NoRecReason" rows="4" cols="30" class="W250"><?php  echo $matchrow->NoRecReason; ?></textarea>
              </td>
          </table>
          <p>&nbsp;</p>
          
    <p align="left"><span class="Title">Currencies Setup</span></p>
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
                <input type='hidden' name='L_Ccy' >
                <input type='text' name='Local_Ccy' class='W50' disabled >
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
  		  if($ccy_row->Currency==$matchrow->Ccy){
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
                  if($matchrow->Rate!='0.00')
                    echo "<input type='text' name='Rate' class='W50' onBlur=calLocal() value='$matchrow->Rate'>";
                  else
                    echo "<input type='text' name='Rate' class='W50' onBlur=calLocal()>";
                ?>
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
                if($matchrow->PayType=='F'){
                  echo"
                    <td height='30' width='150' bordercolor='999999'> 
                    <input type='radio' name='PayType' value='F' checked >
                    Full</td>
                    <td height='30' bordercolor='999999'> 
                    <input type='radio' name='PayType' value='P'>
                    Partial</td>";
                }
                else if($matchrow->PayType=='P'){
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
            <tr> 
              <td class="Title" bgcolor="999999" width="200"><font color="#FFFFFF">Cheque 
                Amount</font></td>
              <td bgcolor="999999" width="250"> 
                <input type='text' name='ChqAmt' class='W100' onBlur="chkAmt(FrmCRApp.ChqAmt);" value="<?php  echo $matchrow->ChqAmt; ?>">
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
              </td>
            </tr>
            <tr> 
              <td width="200">Purchasing Type : </td>
              <td colspan="3"> 
                <select name="Costtype">
                  <option value=''>--Please Select--</option>
                  <?php 
                    $SQL="SELECT ACCode, ACName FROM tblChqReqSer
                      WHERE Type='Cost'
                      ORDER by ACName ASC";
                    $result=mysqli_query($insightDBLink,$SQL);
                    while($row=mysqli_fetch_object($result)){
                      if($row->ACCode==$matchrow->PurchaseType && $matchrow->Type=='Cost'){	
                        echo "<option value='$row->ACCode' selected>$row->ACName</option>";
                      }
                      else{
                        echo "<option value='$row->ACCode'>$row->ACName</option>";
                      }	
                      
                    }
                  ?>
                </select>
              </td>
            </tr>
            <tr> 
              <td width="200">Brief Description of expenditure incurred for :</td>
              <td colspan="3"> 
                <textarea name="Description" rows="4" cols="30" class="W250"><?php  echo $matchrow->Description; ?></textarea>
              </td>
            </tr>
            <tr> 
              <td width="200">Vendor :</td>
              <td colspan="3"> 
                <input type='text' name='Vendor' class='W250' onBlur=calLocal()>
                <select name='VendorList' class="W200">
                  <option value=''>--Please Select--</option>
                  <?php 
                    $SQL="SELECT ID, CoName From tblVendor Order By CoName ASC";
                    $result=mysqli_query($insightDBLink,$SQL);
                    while($row=mysqli_fetch_object($result)){
		      if($row->ID==$matchrow->Vendor)
                     	echo "<option value='$row->ID' selected>$row->CoName</option>";
                      else
                        echo "<option value='$row->ID'>$row->CoName</option>";
                    }	
                  ?>
                </select>
                <br>
                <font size="1">Please input a new vendor or choose from the menu</font> 
              </td>
            </tr>
            <tr> 
              <td width="200">Payee :</td>
              <td colspan="3"> 
                <input type='text' name='Payee' class='W250' onBlur=calLocal() value="<?php  echo $matchrow->Payee; ?>">
                ( If difference to Vendor name ) </td>
            </tr>
             <tr> 
              <td width="200">Invoice number :</td>
              <td colspan="3"> 
                <input type='text' name='InvoiceNo' class='W250' value="<?php  echo $matchrow->InvoiceNo; ?>">
              </td>
            </tr>
            <tr>
              <td width="200">Offset with Invoice * :</td>
              <td colspan="3">
                
                <input type="radio" name="OffSet" value="Y" 
                <?php  if ($matchrow->OffSet=='Y') echo "checked"; ?>
                onClick="showoffset()">
                Yes 
                <input type="radio" name="OffSet" value="N" 
                <?php  if ($matchrow->OffSet=='N') echo "checked"; ?>
                onClick="showoffset()">
                No
                <?php  if ($matchrow->OffSet=='Y'){ ?>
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
              		$j=1;
                	while($db_row=mysqli_fetch_object($db_result)){
                		$OffsetAmt=$db_row->OffSetAmt;
                		$OffsetTo=$db_row->DebtorID;
                	?>
              		<tr>
                		<td height="19">Offset amount (in payment currency):</td>
                		<td height="19">
                		<input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="chkAmt(OffsetAmt<?php echo $j?>);" value="<?php echo $OffsetAmt?>">
                		<select name="OffsetTo<?php echo $j?>" class="W200B">
                			<option value=''>-- Offset To --</option>
                			<?php 
                				$SQL="SELECT ID, CoName FROM tblDebtor
                					WHERE type='$UserType'
                					ORDER By CoName";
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
              		</table>
               </DIV>
                </td>
            </tr>
            <tr>
              <td width="200">Payment Method :</td>
              <td colspan="3"> 
                <select name="PayMethod" onChange="chkOthers();" class="W100">
                	<option value="1" <?php  if($matchrow->PayMethod==1) echo "selected"; ?>>By Cheque</option>
                	<option value="2" <?php  if($matchrow->PayMethod==2) echo "selected"; ?>>By Remittance</option>
                	<option value="3" <?php  if($matchrow->PayMethod==3) echo "selected"; ?>>Others</option>
                </select>
                <br>
                <?php  if($matchrow->PayMethod==3){ ?>
                	<DIV ID='Others' style="display:block;">
                <?php  }else{ ?>
                	<DIV ID='Others' style="display:none;">
                <?php  } ?>
                 <table>
                 	<tr><td>Others Description : <input type="text" name="PayDesc" class="W200B" value="<?php  echo $matchrow->PayDesc; ?>"></td></tr>
                 </table>
                 </DIV>
              </td>
            </tr>
            <tr> 
              <td width="200">Payment due date :</td>
              <td colspan="3"> 
                <input type="text" name="DueDate" disabled value="<?php  echo $matchrow->DueDate; ?>">
                <input type="hidden" name="Hid_DueDate" value="<?php  echo $matchrow->DueDate; ?>">
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCRApp&field=DueDate&hidfield=Hid_DueDate',300,240)"> 
                <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a></td>
            </tr>
          </table>
          <p>&nbsp;</p><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="200" height="25">No. of Approver :</td>
              <td height="25">
              <?php 
                if($matchrow->NoOfApprover=='1'){
                	$one_chk="checked";
                	$two_chk="";
                	$three_chk="";
                }
                else if($matchrow->NoOfApprover=='2'){
                	$one_chk="";
                	$two_chk="checked";
                	$three_chk="";
                }
                else if($matchrow->NoOfApprover=='3'){
                	$one_chk="";
                	$two_chk="";
                	$three_chk="checked";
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
                  <input type="hidden" name="Approver1">
                </td>
                <td height="19"> 
                  <?php  echo "<input type='text' class='W200' name='Approver1Name' size='10' maxlength='30' disabled>"; ?>
                  <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver1Name&ID=Approver1&Type=CR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
                <td height="19">&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
          <DIV ID="approver2" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="200">Approver 2 : 
                  <input type="hidden" name="Approver2">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver2Name' size='10' maxlength='30' disabled>"; ?>
                <a href="javascript:openWindow('GetApprover.php?FormName=FrmCRApp&FieldName=Approver2Name&ID=Approver2&Type=CR',300,200)"> 
                <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a></td>
              <td>&nbsp;</td>
            </tr>
          </table>
          </DIV>
          
          <DIV ID="approver3" STYLE="DISPLAY:NONE;">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td width="200">Approver 3 : 
                  <input type="hidden" name="Approver3">
                </td>
              <td> 
                <?php  echo "<input type='text' class='W200' name='Approver3Name' size='10' maxlength='30' disabled>"; ?>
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
      		<?php  button(save); ?>
      		<?php  button(reset); ?>
      		<?php  button(exitbtn); ?>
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



