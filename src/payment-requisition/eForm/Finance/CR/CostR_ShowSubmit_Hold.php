<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$Approver = _request_function('Approver');
$Act = _request_function('Act');
$FinAppr = _request_function('FinAppr');
$Frm = _request_function('Frm');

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
  //Edit or View mode
  //=====================================
  if($Act && $Act!='save' && $Act!='add'){ //view mode or edit mode
  	
  	//modified by karen 2004-10-09 - FinApprSttus
  	//modified by karen 2004-10-14 - add InvoiceAmt, PmtAfterOffset
  	//modified by karen 2007-07-23 - add InvoiceNo_Log
  	$SQL="SELECT
  		tblChqReq.InvoiceNo_Log,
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
		tblChqReq.FinApprStatus,
		tblChqReq.CEOApprover,
		tblChqReq.CEOApprDate,
		tblChqReq.CEOAppStatus,
  		tblVendor.CoName AS VendorName,
  		tblChqReq.InvoiceAmt,
  		tblChqReq.PmtAfterOffset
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
  	$OffSetAmt=$row->OffSetAmt;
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
	$CEO_Approver=$row->CEOApprover;
	$CEO_ApprStatus=$row->CEOAppStatus;
	$CEO_ApprDate=$row->CEOApprDate;
  	$ProcessedBy=$row->ProcessedBy;
  	$ProcessStatus=$row->ProcessStatus;
  	$ProcessDate=$row->ProcessDate;
  	$StatusID=$row->FormStatus;
  	
  	//modified by karen 2004-10-14
  	$InvoiceAmt=$row->InvoiceAmt;
  	$PmtAfterOffset=$row->PmtAfterOffset;
  	
  	//modified by karen 2004-10-09
  	$FinApprStatus=$row->FinApprStatus;
  	
  	$InvoiceNo=$row->InvoiceNo;
  	
  	//modified by karen 2007-07-23 #436
  	$InvoiceNo_Log=$row->InvoiceNo_Log;
  		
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
  		
  	}//end while
  	$tol=sizeof($View_CustID);
  	$PartnerID=$View_PtnrID[0];
  	
  	////////////////////////////////
  	//start edit by karen - 14-8-03
  	if($OffSet=='Y'){
  		
  		//==================================
  		//modified by karen 2004-10-14
  		$SQL="SELECT Type FROM tblStaffInfo WHERE LoginName='$Requester'";
  		$type_res=mysqli_query($insightDBLink,$SQL);
  		$type_row=mysqli_fetch_object($type_res);
  		$UserType=$type_row->Type;
  	
  		if($UserType=='CA') $table_str="tblInvoicePayment";
        	else if($UserType=='BTN') $table_str="tblInvoicePayment_BTN";
        	else if($UserType=='BTNA') $table_str="tblInvoicePayment_BTNA";
  	
  		$SQL="SELECT ChqReqID, OffSetAmt, CONCAT(tblDebtor.CoName, ' (', $table_str.Ccy,')') As CoName
  			FROM tblChqReqOffset
  			LEFT JOIN $table_str on $table_str.ID=tblChqReqOffset.InvoicePaymentID
  			LEFT JOIN tblDebtor on tblDebtor.ID=$table_str.DebtorID
  			WHERE ChqReqID='$ID'";
  		/*
  		$SQL="SELECT ChqReqID, OffSetAmt, tblDebtor.CoName, DebtorID
  			FROM tblChqReqOffset
  			LEFT JOIN tblDebtor on tblDebtor.ID=tblChqReqOffset.DebtorID
  			WHERE ChqReqID='$ID'";
  		*/
  		$db_result=mysqli_query($insightDBLink,$SQL);
        	$number=mysqli_num_rows($db_result);
        	
        	while($db_row=mysqli_fetch_object($db_result)){
  			$View_OffSetAmt[]=$db_row->OffSetAmt;
  			$View_DebtorID[]=$db_row->DebtorID;
  			$View_DebtorName[]=$db_row->CoName;
  		
  		}//end while
        	
        	if(!$offset_number) $offset_number=$number;
  	}
  	//end edit by karen - 14-8-03
  	////////////////////////////////
  	
  }//end if view mode or edit mode
  
  

?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<script>
<!--


function chkAmt(){
 if (isNaN(document.InputForm.ChqAmt.value)){
   alert("Your input for payment amount is invalid! Please enter again.");
   document.InputForm.ChqAmt.value = "";
 }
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

function save(){ 
  if(this.InputForm.HoldReason.value==''){
  	alert("Please input hold reason!");
  }else{
	this.InputForm.action="CostR_ApprAction.php";
	this.InputForm.Act.value='hold';
	this.InputForm.submit();
  }
}

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=1,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}

//-->
</script>

<TITLE>Payment Requisition</TITLE>	
</HEAD>
	
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">

<form name="FrmHold" action="CostsR_ShowSubmit_Hold.php?ID=<?php  echo $ID ?>&Approver=<?php  echo $PHP_AUTH_USER ?>&Action=new&Frm=<?php  echo $Frm; ?>" method="post">
</form>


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



    
//-->
</script>

<CENTER>
<form name="InputForm" action="" method="post">
<input type='hidden' name='Act' value='<?php  echo $Act; ?>'>
<input type='hidden' name='ID' value='<?php  echo $ID; ?>'>
<input type='hidden' name='Frm' value='<?php  echo $Frm; ?>'>

<?php  //modified by karen 2004-09-23 ?>
<input type="hidden" name="FinAppr" value="<?php echo $FinAppr?>">
<input type="hidden" name="CeoAppr" value="<?php echo $CeoAppr?>">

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
                <?php  if($Act=='view'){
                		if($Ccy) echo "<font color='#ffffff' size='3'><b>$Ccy $ChqAmt</b></font>";
                		else echo "<font color='#ffffff' size='3'><b>$LocalCcy[$Requester] $ChqAmt</b></font>";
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
                		echo "<font color='#ffffff'><b>$LocalCcy[$Requester] $Local_Amt</b></font>";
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
              <td width="200"><b>Vendor / Partner * :<b/></td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>><b> 
                <?php  if($Act=='view'){
                		echo $Vendor;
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
                		 		//===============================
                				//modified by karen 2004-10-14
                				if($Ccy) echo $Ccy; 
                   				else echo $LocalCcy[$Requester];
                		 		//===============================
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
                				<input type='text' class='W75' name='OffsetAmt<?php echo $j?>' size='10' onBlur="chkAmt(OffsetAmt<?php echo $j?>);" value="<?php echo $tmp_OffsetAmt?>">
                				<select name="OffsetTo<?php echo $j?>" class="W200B">
                					<option value=''>-- Offset To --</option>
                				<?php 
                					$SQL="SELECT ID, CoName FROM tblDebtor
                						WHERE type='$UserType'
                						ORDER By CoName";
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
              			</table>
               		</DIV>
                <?php 
                }//end if-else
                ?>
              </td>
            </tr>
           
           
           
            <tr> 
              <td width="200">Offset with Invoice * :</td>
              <td colspan="3" <?php  if($Act=='view') echo "height=20"; ?>>
                <?php  if($Act=='view'){
                		if($OffSet=='Y') {
                			echo "Yes";
                			if($OffSetAmt) {
                				echo " ( Offset amount : ";
                				if($Ccy!='') echo $Ccy; 
                   				else echo $LocalCcy[$Requester];
                				echo number_format($OffSetAmt,2)." )";
                			}
                		}
                		else echo "No";
                   }else{
                   		if($OffSet=='Y') {
                   			$chk_y="checked"; 
                   			$chk_n="";
                   		}else {
                   			$chk_y=""; 
                   			$chk_n="checked";
                   		}
                ?>
                	<input type="radio" name="OffSet" value="Y" <?php  echo $chk_y; ?>>
                	Yes 
                	<input type="radio" name="OffSet" value="N" <?php  echo $chk_n; ?>>
                	No
                <?php  }//end if-else ?>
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
      					LEFT JOIN tblSale ON tblSale.CircuitID=tblPtnrPayment_Log.CircuitID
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
          <p>&nbsp;</p>
          
          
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
          
          <p><span class="Title">Please input hold reason</span><br>
            <br>
            <textarea name="HoldReason" rows="4" class="W400B"></textarea>
          </p>
          
          <p>&nbsp;</p><table width="100%" border="0" cellspacing="0" cellpadding="0">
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
                  	<a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver1Name&ID=Approver1&Type=CR',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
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
                	<a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver2Name&ID=Approver2&Type=CR',300,200)"> 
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
                	<a href="javascript:openWindow('GetApprover.php?FormName=InputForm&FieldName=Approver3Name&ID=Approver3&Type=CR',300,200)"> 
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
          
          <?php  if($ProcessedBy){ ?>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="200" height="15">
			 Process By :</td>
              <td><div align="left">
              		<?php  echo $StaffName[$ProcessedBy];
              		   if($ProcessStatus) echo "<font color='red'> ($StatusName[$ProcessStatus])</font>";
              		?>
              	  </div>
              </td>
            </tr>           
            <tr>
              <td width="200" height="15">
			 Process Date :</td>
              <td><div align="left">
              		<?php  echo $ProcessDate;?>
              	  </div>
              </td>
            </tr>           
              
          </table>
          <?php  } ?>
          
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
          	<?php  button(printbtn);  
          	  if($Act=='view' && $StatusID=='S'){
            	  		if($Requester==$PHP_AUTH_USER){
            	  	 		button(edit);
            	  	 		button(submit);
            	  		}
            	   //=============================================		
            	   //modified by karen 2004-10-09 - $FinAppr == 1
            	   }else if($Act=='view' && ($StatusID=='W' || $StatusID=='WF'||$StatusID=='WC'||$StatusID=='H') ){
            	  		if(($Approver1==$PHP_AUTH_USER && $Status1=='W') || 
            	  		   ($Approver2==$PHP_AUTH_USER && $Status2=='W') || 
            	  		   ($Approver3==$PHP_AUTH_USER && $Status3=='W') ||
							($CeoAppr=='1' && $CEO_ApprStatus=='WC')||
							($FinAppr=='1' && $FinApprStatus=='WF')){
            	  	 		button(save);
            	  	 		
            	  		}
            	   //=============================================
            	   }else if(!$Act || $Act=='edit'){
            			button(save);
            			button(reset);
            	   }
            	   button(exitbtn); 
              ?>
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
	  		button(submit);
	  		button(exitbtn); 
	  	 }
	  ?>
<?php  } ?>

</form>
</CENTER>
</BODY>
</HTML>



