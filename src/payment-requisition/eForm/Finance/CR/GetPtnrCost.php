<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  
  
  
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=big5">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">

<script>
<!--
function date_compare(date1,date2){    
    
     splitstring = date1.split("-");
	//add 0 if the month only 1 digit
	if(splitstring[1]<10){
		if(splitstring[1].length==1)
		splitstring[1]="0"+splitstring[1];
	}
	date1=splitstring[0]+splitstring[1];
	
  	splitstring = date2.split("-");
  	if(splitstring[1]<10){
		if(splitstring[1].length==1)
		splitstring[1]="0"+splitstring[1];
	}
  	date2=splitstring[0]+splitstring[1];
	
	if(date2<date1)	return 1;
	else return 0;
}

function chkPtnr(){
	if (document.InputForm.PartnerID.value==''){
  		 alert("Please choose Partner first!");
  	}else if(document.InputForm.PayFrm.value=='' || document.InputForm.PayTo.value==''){
  		alert("Please choose payment period!");
  	}else if(date_compare(document.InputForm.PayFrm.value, document.InputForm.PayTo.value)){
  		alert("Cover period invalid!");
   	}else{
   		document.InputForm.PartnerName.disabled=false;
   		document.InputForm.submit();
   	}
}
function chkAmt(item, payment){
	
	if (isNaN(payment.value)){
		alert("Payment input is invalid in item "+item+"!");
		payment.value="";
		payment.focus();
	}
	
}



function exitbtn(){
  window.close();
}

function reset(){
  this.InputForm.reset();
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

//-->
</script>

<CENTER>
  <form name="InputForm" action="" method="post">
  
    <table width="760" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="THeader" width="696"> Monthly Partner Cost</td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="100" height="25">Partner :</td>
              <td height="25" width="250"> 
                <input type='hidden' name='PartnerID' value='<?php  echo $PartnerID; ?>'>
                <input type='text' name='PartnerName' class='W200' value='<?php  echo $PartnerName; ?>' disabled>
                <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetPartner.php?FormName=InputForm&FieldName=PartnerName&ID=PartnerID',300,200)"><img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a> 
              </td>
              <td height="25" width="100">Invoice Number :</td>
              <td height="25"><input type="text" name="InvoiceNo" class="W125" value="<?php  echo $InvoiceNo; ?>"></td>
              <?php  $date=date("Y-m-d H:i:s"); ?>
            </tr>
            <tr> 
              <td width="100" height="25">Payment Type :</td>
              <td height="25"> 
                <SELECT name='Pay_ACCode' class="W200B">
                  <OPTION value=''>--ALL--</OPTION>
                  <?php 
                		$SQL="SELECT ACCode, ACName FROM tblChqReqSer
                			WHERE Type='Cost_R' ORDER By ACName";
                		$res=mysqli_query($insightDBLink,$SQL);
                		while($row=mysqli_fetch_object($res)){
                	?>
                  <OPTION  value="<?php  echo $row->ACCode; ?>" <?php  if($row->ACCode==$Pay_ACCode) echo "selected"; ?>> 
                  <?php  echo $row->ACName; ?>
                  </OPTION>
                  <?php 
                		}
                	?>
                </SELECT>
              </td>
              <td height="25">Pay From :
              		<select name='PayFrm' class="W100B">
              		<OPTION value=''>--Pls Select--</OPTION>
			     <?php 
            			$MthArray[1] = "Jan";
					$MthArray[2] = "Feb";
					$MthArray[3] = "Mar";
					$MthArray[4] = "Apr";
					$MthArray[5] = "May";
					$MthArray[6] = "Jun";
					$MthArray[7] = "Jul";
					$MthArray[8] = "Aug";
					$MthArray[9] = "Sep";
					$MthArray[10] = "Oct";
					$MthArray[11] = "Nov";
					$MthArray[12] = "Dec";
								
					$YY = date('Y');
					
					
					
					for ($i=$YY;$i>=$YY-3;$i--) {
						if ($i==$YY) $t=date('n'); else $t=12;
						for ($j=$t;$j>0;$j--) {
							$tmp_date=$i."-".$j;
            ?>
            					<option value='<?php  echo $tmp_date; ?>' <?php  if($tmp_date==$PayFrm) echo "selected"; ?>><?php  echo $i." ".$MthArray[$j]; ?></option>
            <?php 
            				}//end for
            			}//end for
            ?>
                </select>
              </td>
              <td height="25">Pay To : 
                <select name='PayTo' class="W100B">
                	<OPTION value=''>--Pls Select--</OPTION>
			     <?php 
            			$MthArray[1] = "Jan";
					$MthArray[2] = "Feb";
					$MthArray[3] = "Mar";
					$MthArray[4] = "Apr";
					$MthArray[5] = "May";
					$MthArray[6] = "Jun";
					$MthArray[7] = "Jul";
					$MthArray[8] = "Aug";
					$MthArray[9] = "Sep";
					$MthArray[10] = "Oct";
					$MthArray[11] = "Nov";
					$MthArray[12] = "Dec";
								
					$YY = date('Y');
					
					
					
					for ($i=$YY;$i>=$YY-3;$i--) {
						if ($i==$YY) $t=date('n'); else $t=12;
						for ($j=$t;$j>0;$j--) {
							$tmp_date=$i."-".$j;
            		?>
            					<option value='<?php  echo $tmp_date; ?>' <?php  if($tmp_date==$PayTo) echo "selected"; ?>><?php  echo $i." ".$MthArray[$j]; ?></option>
            		<?php 
            				}//end for
            			}//end for
            		?>         
            		
                </select>
                <input type="button" value="Go" onClick="chkPtnr();" name="button">
              </td>
            </tr>
          </table>
          <hr size="1" noshade>
          <?php 
      	if($PartnerID){
      		if($Pay_ACCode){
      			$SQL="SELECT ID FROM tblPartnerXCharge
      				LEFT JOIN tblChqReqSer ON tblPartnerXCharge.Description=tblChqReqSer.ACName
      				WHERE tblChqReqSer.ACCode='$Pay_ACCode'";      		
      			$res=mysqli_query($insightDBLink,$SQL);
      			$row=mysqli_fetch_object($res);
      			$ChargeID=$row->ID;
      			$ChargeSQL= "AND tblPtnrPayment_Log.ChargeID='$ChargeID'";
      			$Cir_ChargeSQL="AND ChargeID='$ChargeID'";
      		}else{
      			//Get all $Pay_ACCode
      			$SQL="SELECT ACCode FROM tblChqReqSer
                			WHERE Type='Cost_R' ORDER By ACCode";
                	$res=mysqli_query($insightDBLink,$SQL);
                	$k=0;
                	while($row=mysqli_fetch_object($res)){
                		if(!$k) $tmp_sql.="tblChqReqSer.ACCode='$row->ACCode'";
                		else $tmp_sql.="or tblChqReqSer.ACCode='$row->ACCode'";
                		$k++;
                	}
                	
                	$SQL="SELECT ID FROM tblPartnerXCharge
      				LEFT JOIN tblChqReqSer ON tblPartnerXCharge.Description=tblChqReqSer.ACName
      				WHERE $tmp_sql";      		
      			$res=mysqli_query($insightDBLink,$SQL);
      			$k=0;
      			$ChargeSQL="AND (";
      			$Cir_ChargeSQL="AND (";
      			while($row=mysqli_fetch_object($res)){
      				if(!$k){
      					 $ChargeSQL.="tblPtnrPayment_Log.ChargeID='$row->ID'";
      					 $Cir_ChargeSQL.="ChargeID='$row->ID'";
      				}
      				else {
      					$ChargeSQL.=" or tblPtnrPayment_Log.ChargeID='$row->ID'";
      					$Cir_ChargeSQL.=" or ChargeID='$row->ID'";
      				}
      				$k++;
      			}
      			$ChargeSQL.=")";
      			$Cir_ChargeSQL.=")";
      		}//end if-else
      		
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
      		//==================================================================
          	//Get PayFrm full date yyyy-mm-dd
          	$tmp_PayFrm = explode ("-", (string) $PayFrm);
          	$year=$tmp_PayFrm[0];
          	$mon=$tmp_PayFrm[1];
          	$tmp_PayFrm= mktime(0,0,0,$mon,1,$year);
			$tmp_PayFrm=date("Y-m-d", $tmp_PayFrm);
			
			//Get PayTo full date yyyy-mm-dd
          	$tmp_PayTo = explode ("-", (string) $PayTo);
          	$year=$tmp_PayTo[0];
          	$mon=$tmp_PayTo[1];
          	if($mon==12){
				$mon = 1;
				$year = $year+1;
			}else{
				$mon = $mon+1;
			}
          	$tmp_PayTo= mktime(0,0,0,$mon,0,$year);
			$tmp_PayTo=date("Y-m-d", $tmp_PayTo);
			
			//==================================================================
			//Create array for partner charge change
			//Step 1 - select unique charge ID
			if(!$ChargeID){
				$SQL="SELECT DISTINCT ChargeID FROM tblPtnrPayment_Log
					 WHERE tblPtnrPayment_Log.PartnerID='$PartnerID' AND
      				 tblPtnrPayment_Log.Payment!=tblPtnrPayment_Log.Charge AND
      				 tblPtnrPayment_Log.CoverFrm>='$tmp_PayFrm' AND
      				 tblPtnrPayment_Log.CoverTo<='$tmp_PayTo' 
      				$ChargeSQL";
				//echo $SQL;
				$res=mysqli_query($insightDBLink,$SQL);
				while($row=mysqli_fetch_object($res)){
					$Ary_ChargeID[]=$row->ChargeID;
				}
			}else{
				$Ary_ChargeID[]=$ChargeID;
			}//end if-else
			
			
			
			//Step 2 - get partner cost changes during the request period if necessary
			$SQL="SELECT ChargeID, DetailsID, Frm_Charge, Frm_Ccy, To_Charge, To_Ccy, EffDate, CircuitID
				FROM tblCir_LPS_Log
				WHERE PayAll=0 AND
					 EffDate>='$tmp_PayFrm' AND 
					 EffDate<='$tmp_PayTo' 
					 $Cir_ChargeSQL";
			//echo "<br>".$SQL;
			$res=mysqli_query($insightDBLink,$SQL);
			while($row=mysqli_fetch_object($res)){
				$tmp_cirID=$row->CircuitID;
				$CirLPS[$tmp_cirID][ChargeID][]=$row->ChargeID;
				$CirLPS[$tmp_cirID][DetailsID][]=$row->DetailsID;
				$CirLPS[$tmp_cirID][Frm_Charge][]=$row->Frm_Charge;
				$CirLPS[$tmp_cirID][Frm_Ccy][]=$row->Frm_Ccy;
				$CirLPS[$tmp_cirID][To_Charge][]=$row->To_Charge;
				$CirLPS[$tmp_cirID][To_Ccy][]=$row->To_Ccy;
				$CirLPS[$tmp_cirID][EffDate][]=$row->EffDate;
				$CirLPS[$tmp_cirID][CircuitID][]=$row->CircuitID;
			}
			
			
			
			//==================================================================
			//Get all partner cost
          	$SQL="SELECT
          			tblPtnrPayment_Log.ID,
          			tblPtnrPayment_Log.ActualCostID,
          			tblPtnrPayment_Log.ChargeID,
          			tblPtnrPayment_Log.CircuitID,
          			tblPtnrPayment_Log.DetailsID,
          			tblPtnrPayment_Log.Ccy,
          			tblPtnrPayment_Log.Charge,
          			tblPtnrPayment_Log.CoverFrm,
          			tblPtnrPayment_Log.CoverTo,
          			tblPtnrPayment_Log.Payment,
          			tblCirCost_Header.SalesID,
          			tblSale.CustomerID,
      				tblSale.SaleStatusID,
      				tblSale.OperationD,
      				tblSale.TermD,
      				CONCAT(tblSale.CustomerID,'-',tblSale.CircuitID,'-',tblSale.CircuitPrefix) AS Format_CircuitID
      			FROM tblPtnrPayment_Log
      			LEFT JOIN tblCirCost_Header ON tblCirCost_Header.ID=tblPtnrPayment_Log.ActualCostID
      			LEFT JOIN tblSale ON tblSale.ID=tblCirCost_Header.SalesID
      			WHERE 
      				tblPtnrPayment_Log.PartnerID='$PartnerID' AND
      				tblPtnrPayment_Log.PayAll=0 AND
      				tblPtnrPayment_Log.CoverFrm>='$tmp_PayFrm' AND
      				tblPtnrPayment_Log.CoverTo<='$tmp_PayTo' 
      				$ChargeSQL
      			ORDER By tblSale.CustomerID, tblSale.CircuitID, tblPtnrPayment_Log.ChargeID, tblPtnrPayment_Log.CoverFrm
          	";
          	//echo "<br>".$SQL;
      		$res=mysqli_query($insightDBLink,$SQL);
      		$tol=mysqli_num_rows($res);
      		if($tol){
      			
		  ?>
		  	<?php // -----------------------------------------------------?>
		  	<?php // this is a javascript for checking/clearing all boxes.?>
		  	<?php // -----------------------------------------------------?>
			<script>			
			function SetCheck() {
				<?php  for($i=1;$i<=$tol;$i++){ ?>	 				
					this.InputForm.Check_<?php  echo $i; ?>.checked=true;
				<?php  } ?>
			}
			function SetClear() {
				<?php  for($i=1;$i<=$tol;$i++){ ?>	 				
					this.InputForm.Check_<?php  echo $i; ?>.checked=false;
				<?php  } ?>
			}
			
			function setValue(){
				id_str="";
				pay_str="";
				os_str="";
				<?php  for($i=1;$i<=$tol;$i++){ ?>	 				
					if(this.InputForm.Check_<?php  echo $i; ?>.checked){
						id_str += this.InputForm.ID_<?php  echo $i; ?>.value+"/";
						os_str += this.InputForm.Hid_OutStand_<?php  echo $i; ?>.value+"/";
						pay_str += this.InputForm.Payment_<?php  echo $i; ?>.value+"/";
					}
				<?php  } ?>
				id_str = id_str.slice(0,-1);
				pay_str = pay_str.slice(0,-1);
				os_str = os_str.slice(0,-1);
				if(opener.document.InputForm.L_Ccy.value != this.InputForm.Ccy.value){
					opener.document.InputForm.Ccy.value = this.InputForm.Ccy.value;
					
				}else{
					opener.document.InputForm.Ccy.value="";
					opener.document.InputForm.Rate.value="";
				}
				opener.document.InputForm.Ccy.disabled=false;
				opener.document.InputForm.Rate.disabled=false;
				
				opener.document.InputForm.ID_str.value = id_str;
				opener.document.InputForm.Pay_str.value = pay_str;
				opener.document.InputForm.OS_str.value = os_str;
				opener.document.InputForm.InvoiceNo.value = this.InputForm.InvoiceNo.value;
				opener.document.InputForm.PartnerID.value = this.InputForm.PartnerID.value;
				opener.document.InputForm.Vendor.value = this.InputForm.PartnerName.value;
				opener.document.InputForm.submit();
				self.close();
			}
			
			function ok(){
				check=0;
				ccy_diff=0;
				chk_ccy="";
				<?php  for($i=1;$i<=$tol;$i++){ ?>	 				
					if(this.InputForm.Check_<?php  echo $i; ?>.checked){
						check=1;
						if(this.InputForm.Ccy_<?php  echo $i; ?>.value!=chk_ccy && chk_ccy!=""){
							ccy_diff=1;
						}
						else chk_ccy=this.InputForm.Ccy_<?php  echo $i; ?>.value;
					}
					
				<?php  } ?>
				
				
				if(this.InputForm.InvoiceNo.value.length==0){
					alert("Please input invoice number!");
					this.InputForm.InvoiceNo.focus();
				}
				else if(this.InputForm.Check_1.checked && this.InputForm.Payment_1.value.length==0){
					alert("Payment in item 1 missing");
					this.InputForm.Payment_1.focus();
				}
				<?php  for($i=2;$i<=$tol;$i++){ ?>	 				
					else if(this.InputForm.Check_<?php  echo $i; ?>.checked && this.InputForm.Payment_<?php  echo $i; ?>.value.length==0){
						alert("Payment in item <?php  echo $i; ?> missing");
						this.InputForm.Payment_<?php  echo $i; ?>.focus();
					}
				<?php  } ?>
				else if(!check){
					alert("Please check the item you want to pay first!");
				}
				else if(ccy_diff){
					alert("Cannot select payment in different currency!");
				}
				else{
					this.InputForm.Ccy.value=chk_ccy;
					setValue();
				}
			}
			
			
			</script>		  
		  	<?php // --------------------------------------------?>						
          <input type="hidden" name="total" value="<?php  echo $tol; ?>">	  		
          <table width="100%" border="1" cellspacing="0" cellpadding="0" bordercolor="999999">
            <tr bgcolor="999999" valign="top"> 
              <td><b>&nbsp</b></td>
              <td width="100"><b><font color="#FFFFFF" size="1">Customer</font></b></td>
              <td width="140"><b><font color="#FFFFFF" size="1">Circuit ID</font></b></td>
              <td width="50"><b><font color="#FFFFFF" size="1">Status</font></b></td>
              <td width="50"><b><font color="#FFFFFF" size="1">Operation<br>Date</font></b></td>
              <td width="80"><b><font color="#FFFFFF" size="1">Charge <br>
                Description</font></b></td>
              <td width="110"><b><font color="#FFFFFF" size="1">Monthly<br>
                Charge </font></b></td>
              <td width="100"><b><font color="#FFFFFF" size="1">Cover Period</font></b></td>
              <td width="80"><b><font color="#FFFFFF" size="1">Outstanding</font></b></td>
              <td width="50"><b><font color="#FFFFFF" size="1">Payment</font></b></td>
            </tr>
            <?php       				
      			$i=1;
      			while($row=mysqli_fetch_object($res)){
      				//echo "<br>detailsID=".$row->DetailsID;
      				$tmp_ID=$row->ID;
      				$tmp_cirID=$row->CircuitID;
      				$tmp_DetailsID=$row->DetailsID;
      				$tmp_ChargeID=$row->ChargeID;
      				$tmp_CoverFrm=$row->CoverFrm;
      				$tmp_CoverFrm=explode("-",$tmp_CoverFrm);
      				$year=$tmp_CoverFrm[0];
      				$mon=$tmp_CoverFrm[1];
      				if($mon==12){
						$mon = 1;
						$year = $year+1;
					}else{
						$mon = $mon+1;
					}
					$no_of_day=date("d", mktime(0,0,0,$mon,0,$year));
					$tmp_CoverTo=$row->CoverTo;
					$tmp_CoverTo=explode("-",$tmp_CoverTo);
					$day_CoverTo=$tmp_CoverTo[2];
					
					
      				//Check if partner charge change
      				$amt=0;
      				
      				$nextSt_Date=$row->CoverFrm;
      				$nextSt_Date=explode("-",$nextSt_Date);
      				$nextSt_Date=$nextSt_Date[2];
      				$nextSt_Price=$row->Charge;
      				
      				for($j=0;$j<sizeof($CirLPS[$tmp_cirID][ChargeID]);$j++){
      					if($CirLPS[$tmp_cirID][ChargeID][$j]==$tmp_ChargeID &&
      					   $CirLPS[$tmp_cirID][DetailsID][$j]==$tmp_DetailsID &&
      					   $CirLPS[$tmp_cirID][EffDate][$j]>=$row->CoverFrm &&
      					   $CirLPS[$tmp_cirID][EffDate][$j]<=$row->CoverTo){
      					   	//echo "<br>go to if-".$CirLPS[$tmp_cirID][EffDate][$j];
      						$tmp_EffDate=explode("-",(string) $CirLPS[$tmp_cirID][EffDate][$j]);
      					  	$tmp_EffDate=$tmp_EffDate[2];
      					  	
      					  	$amt+=$nextSt_Price/$no_of_day*($tmp_EffDate-$nextSt_Date);
      					  	//echo "<br>$amt+=$nextSt_Price/$no_of_day*($tmp_EffDate-$nextSt_Date)";
      					  	//echo "<br>amt=".number_format($amt,2);
							$nextSt_Date=$tmp_EffDate;
      						$nextSt_Price=$CirLPS[$tmp_cirID][To_Charge][$j];
      					}//end if
      				}//end for
      				
      				//echo "<br>$amt+=$nextSt_Price/$no_of_day*($day_CoverTo-$nextSt_Date+1)";
      				$amt+=$nextSt_Price/$no_of_day*($day_CoverTo-$nextSt_Date+1);
      					
      				//echo "<br>amt=".number_format($amt,2);
      				
      				
      				
      			
      	  ?>
            <tr valign="top"> 
              <td align="center"><font size="1"><?php  echo $i; ?></font> 
                <input type="hidden" name="ID_<?php  echo $i; ?>" value="<?php  echo $tmp_ID; ?>">
                <input type="checkbox" name="Check_<?php  echo $i; ?>" value="on">
              </td>
              <td><font size="1"> 
                <?php  echo $CustName[$row->CustomerID]; ?>
                </font></td>
              <td><font size="1"> 
                <?php  echo $row->Format_CircuitID; ?>
                </font></td>
              <td><font size="1"> 
                <?php  echo $StatusName[$row->SaleStatusID]; ?>
                </font></td>
              <td><font size="1"> 
                <?php  echo $row->OperationD; 
                   if($row->TermD!='0000-00-00')echo "<br><font color='red'>Term. on ".$row->TermD."</font>";
	            ?>
                </font></td>
              <td><font size="1"> 
                <?php  echo $PayDescACName[$row->ChargeID]; ?>
                </font></td>
              <td><font size="1"> 
                <?php  echo $row->Ccy." ".number_format($amt,2); ?>
                <?php  if($row->Charge!=$amt) echo "(Original:<br>".$row->Ccy." ".$row->Charge.")"; ?>
                </font></td>
              <td><font size="1"> 
                <?php  echo $row->CoverFrm." to<br>".$row->CoverTo; ?>
                </font></td>
              <td><font size="1"> 
                <?php   $OutStanding=$amt-$row->Payment;
                	echo $row->Ccy." ".number_format($OutStanding,2,".",NULL);  ?>
                </font>
                <input type="hidden" name="Hid_OutStand_<?php  echo $i; ?>" value="<?php  echo number_format($OutStanding,2,".",NULL); ?>">
              </td>
              <td> 
                <div align="left"><font size="1"> 
                  <input type='hidden' name='Ccy_<?php  echo $i; ?>' class='W50' value='<?php  echo $row->Ccy; ?>'>
                  <input type='text' name='Payment_<?php  echo $i; ?>' class='W50' value='<?php  echo number_format($OutStanding,2,".",NULL); ?>' onBlur="chkAmt(<?php  echo $i; ?>, Payment_<?php  echo $i; ?>);">
                  </font></div>
              </td>
            </tr>
            <?php 		
      				$i++;
      				$tmp_Ccy=$row->Ccy;
      			}//end while ?>
      	  <tr>
      	  	<td><input type="hidden" name="Ccy" value="<?php  echo $tmp_Ccy; ?>"></td>
      	  	<td><font size="1"><a href="javascript:SetCheck()">Check All</a></font></td>
      	  	<td><font size="1"><a href="javascript:SetClear()">Clear All</a></font></td>
      	     <td colspan="7" align="right"><b>No. of record(s) : <?php  echo $i-1; ?></b></td>
      	  </tr>
          </table>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
          	<tr>
          		<td align="right"><font size="1"><b>Please check the box above</b></font></td>
          		<td align="right" width="300">
          			<?php // button(ok);?>
          			<?php // button(reset);?>
          			<?php // button(exitbtn);?>	
			<input type='button' value='OK' onClick='javascript:ok();' class='W100'>
			<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
          		</td>
          	</tr>
          </table>
<?php 	}else{ ?>
      		<font size="1"><b>No record found!</b></font>
      	<?php  	}//end if-else ?>
<?php 	}//end if have partner id ?>
          
          <p>&nbsp;</p>
        </td>
      </tr>
      
    </table>
</form>
</CENTER>
</BODY>
</HTML>




