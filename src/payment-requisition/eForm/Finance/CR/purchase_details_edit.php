<?php 
 $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$Act = _request_function('Act');
$row_num = _request_function('row_num');
$RecurTotal = _request_function('RecurTotal', 0);

  if ($Act=="Save") 
  {
	for($j=0;$j<$row_num;$j++){	
	  	$ChargeID="ChargeID_".$j;
${$ChargeID} = $_POST[$ChargeID] ?? "";
   		$ChargeID=${$ChargeID};	
	
	  	$Chr_Type="Chr_Type_".$j;
${$Chr_Type} = $_POST[$Chr_Type] ?? "";
   		$Chr_Type=${$Chr_Type};
 
	  	$SRID="SRID_".$j;
${$SRID} = $_POST[$SRID] ?? "";
   		$SRID=${$SRID};

		$RegionCode="RegionCode_".$j;
${$RegionCode} = $_POST[$RegionCode] ?? "";
   		$RegionCode=${$RegionCode};

		$Charge_Desc="Charge_Desc_".$j;
${$Charge_Desc} = $_POST[$Charge_Desc] ?? "";
		$Charge_Desc=${$Charge_Desc};

		$Charge="Charge_".$j;
${$Charge} = $_POST[$Charge] ?? "";
   		$Charge=${$Charge};

		$SQL="update tblChqReq_Details set ChargeID='$Chr_Type', SalesID='$SRID', RegionCode='$RegionCode', ChargeDesc='$Charge_Desc'
				where ID=$ChargeID";
		//echo $SQL."<br>";
     	if(!mysqli_query($insightDBLink,$SQL)) 
		{
			echo "<BR>Update tblChqReq_Details error. SQL : ".$SQL."<BR>Please contact System Admin for help";
			exit();
		}
 
	 }
		echo "<table width='100%' border='0' cellspacing='0' cellpadding='0'><tr><td align='center'>
		<input type='button' name='Button' class='W50' value='Exit' onclick='javascript:opener.history.go(0);window.close();'>
		</td></tr></table>";
		exit();
   } else
 {
   $SQL="SELECT 
  	tblChqReq.InvoiceNo_Log,
  	tblChqReq.FunVeri_Attachment, tblChqReq.FinVeri_Attachment, tblChqReq.CoEntity,
  	tblChqReq.FinVerifiedBy, tblChqReq.FinVerifiedStatus, tblChqReq.FinVerifiedDate,
  	tblChqReq.FinApprover, tblChqReq.FinApprStatus, tblChqReq.FinApprDate,
  	tblChqReq.ID, tblChqReq.ReqDate, tblChqReq.CRRefNo , 
  	tblChqReq.Veri_Comments, FinVeri_Comments, Appr1_Comments, Appr2_Comments, Appr3_Comments, FinAppr_Comments,
  	tblChqReq.Attachment,
  	tblChqReq.NoOfVerifier,
  	tblChqReq.VerifiedBy, tblChqReq.VerifiedStatus, tblChqReq.VerifiedDate,
  	tblChqReq.VerifiedBy2, tblChqReq.VerifiedStatus2, tblChqReq.VerifiedDate2, Veri_Comments2,
  	tblChqReq.VerifiedBy3, tblChqReq.VerifiedStatus3, tblChqReq.VerifiedDate3, Veri_Comments3,
  	tblChqReq.CreatedBy, tblChqReq.Requester, tblChqReq.Position, tblChqReq.Department,
  	tblChqReq.Type, tblChqReq.PurchaseType, tblChqReq.DueDate, tblChqReq.CapexID,
  	tblChqReq.POID, tblChqReq.RecRef, tblChqReq.NoRecReason, tblChqReq.CircuitInfo,
  	tblChqReq.Ccy, tblChqReq.Rate, tblChqReq.PayType, tblChqReq.ChqAmt, tblChqReq.Description,
  	tblChqReq.Vendor, tblChqReq.Payee, tblChqReq.OffSet, tblChqReq.InvoiceNo, tblChqReq.InvoiceDate,
  	tblChqReq.PayMethod, tblChqReq.PayDesc, tblChqReq.NoOfApprover,
  	tblChqReq.Approver1, tblChqReq.Date1, tblChqReq.Status1,
  	tblChqReq.Approver2, tblChqReq.Date2, tblChqReq.Status2,
  	tblChqReq.Approver3, tblChqReq.Date3, tblChqReq.Status3,
	tblChqReq.CFOApprover, tblChqReq.CFOApprDate, tblChqReq.CFOAppStatus, tblChqReq.CFOAppr_Comments,
	tblChqReq.CEOApprover, tblChqReq.CEOApprDate, tblChqReq.CEOAppStatus, tblChqReq.CEOAppr_Comments,
  	tblChqReq.ProcessedBy, tblChqReq.ProcessedBy_2, tblChqReq.ProcessDate, tblChqReq.ProcessStatus,
  	tblChqReq.FormStatus, tblChqReq.HoldReason,
  	tblChqReq.CapexRef, tblChqReq.PORef,
  	tblVendor.CoName AS Vendor,
  	tblCo_Entities.CoName, UrgentReason,
  	tblChqReq.InvoiceAmt, tblChqReq.PmtAfterOffset,
  	tblChqReq.Attachment_lnk, tblChqReq.FunVeri_Attachment_lnk, tblChqReq.FinVeri_Attachment_lnk,
  	tblChqReq.FunVeri_NoDocReason, tblChqReq.FinVeri_NoDocReason
  FROM tblChqReq
  LEFT JOIN tblVendor ON tblChqReq.Vendor=tblVendor.ID
  LEFT JOIN tblCo_Entities ON tblCo_Entities.CoCode=tblChqReq.CoEntity
  WHERE tblChqReq.ID= '$ID'";
  
  //=========================================
  
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
 
    $SQL="SELECT * FROM tblChqReq_Details 
  	WHERE ChqReqID='$ID' order by ID";
//	echo $SQL;
  $des_res=mysqli_query($insightDBLink,$SQL);
  $row_num=0;
  while($des_row=mysqli_fetch_object($des_res)){
  	
  	$Details_ID[]=$des_row->ID;
  	
  	$ChargeID[]=$des_row->ChargeID;
  	
  	$SRID[]=$des_row->SalesID;
  	
  	//modified by karen 2008-11-21 #805
  	if($des_row->SalesID) {
  	
  		//modified by karen 2008-12-03 #805 get epicor product id
  		$SQL="SELECT ID_for_Epicor from tblProduct, tblSale
  			WHERE tblProduct.ID=tblSale.ProductID and
  			tblSale.ID='$des_row->SalesID'";
  		//echo "<BR>".$SQL;
  		$epd_res=mysqli_query($insightDBLink,$SQL);
  		$epd_row=mysqli_fetch_object($epd_res);
  	
  		$SRec[] = "SR".sprintf("%06d",$des_row->SalesID);
  		
  		//modified by karen 2008-11-21 #805
  		$Epicor_Pd_ID[]=$epd_row->ID_for_Epicor;
  	}else {
  		$SRec[]="";
  		$Epicor_Pd_ID[]="";
  	}//end if-else
  	
  	
  	//modified by karen 2008-11-18 #805 CR phase 2
  	$tmp_RegionCode=$des_row->RegionCode;
        $RegionCode[]=$tmp_RegionCode;
        
  	$tmp_Charge_Desc=$des_row->ChargeDesc;
	$Charge_Desc[]=str_replace("\'","'",$tmp_Charge_Desc);
			
	$tmp_Charge=$des_row->Amount;
        $Charge[]=$tmp_Charge;
                    	
        $RecurTotal+=$tmp_Charge;
        
         $row_num++;
  }//end while
  
  } //else save mode
?>


<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<SCRIPT>
<?php
$PCType_Ary = [];
    $SQL = "select Distinct(PurchaseType) from tblChqReq_ChargeMapping 
  	WHERE Active=1 and Company like '%$matchrow->CoEntity%'
  	order by PurchaseType";
	//echo $SQL;
  $pc_res = mysqli_query($insightDBLink,$SQL);
  while($pc_row = mysqli_fetch_object($pc_res)){
	$PCType_Ary[] = $pc_row->PurchaseType;
 }
?>
var SubType = new Array();
var ChrType = new Array();

<?php //modified by karen 2007-11-07 #448 
	for($k=0;$k<sizeof($PCType_Ary);$k++){
		$tmp_PCType=$PCType_Ary[$k];
		$SQL = "SELECT DISTINCT tblChqReq_ChargeMapping.SubType, 
			tblChqReq_SubType.SubType AS TypeDesc
			FROM tblChqReq_ChargeMapping , tblChqReq_SubType
			WHERE tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID
			AND Active =1
			AND PurchaseType = '$tmp_PCType'
			AND Company like '%$matchrow->CoEntity%'
			ORDER BY TypeDesc
		";
		$sub_res = mysqli_query($insightDBLink,$SQL);
		
		$subtype_Str='';
		while($sub_row = mysqli_fetch_object($sub_res)){
			
			if(strlen($subtype_Str)==0){
				$subtype_Str= "SubType[$k] = new Array(\"\",\"--Pls Select--\", \"$sub_row->SubType\", \"$sub_row->TypeDesc\" ";
     			}else{
				$subtype_Str=$subtype_Str.", \"$sub_row->SubType\", \"$sub_row->TypeDesc\" ";
     			}//end if-else
     			
     			//modified by karen 2008-11-17 #805 CR phase add EpicorCode
     			$SQL="SELECT tblChqReq_ChargeMapping.ID, tblChqReq_ChargeMapping.ChargeType, tblChqReq_ChargeType.ChargeType as TypeDesc,
     				tblChqReq_ChargeMapping.EpicorCode
				FROM tblChqReq_ChargeMapping , tblChqReq_ChargeType
				WHERE tblChqReq_ChargeMapping.ChargeType = tblChqReq_ChargeType.ID
				AND SubType ='$sub_row->SubType'
				AND Company like '%$matchrow->CoEntity%'
				AND Active = 1
				order by TypeDesc";
			$chr_res=mysqli_query($insightDBLink,$SQL);
			$chrtype_Str='';
			while($chr_row=mysqli_fetch_object($chr_res)){
				if(strlen($chrtype_Str)==0){
					//modified by karen 2008-11-17 #805 CR phase add EpicorCode
     					$chrtype_Str= "ChrType[$sub_row->SubType] = new Array(\"\",\"--Pls Select--\", \"$chr_row->ID\", \"$chr_row->TypeDesc ($chr_row->EpicorCode)\" ";
     				}else{
					//modified by karen 2008-11-17 #805 CR phase add EpicorCode
     					$chrtype_Str=$chrtype_Str.", \"$chr_row->ID\", \"$chr_row->TypeDesc ($chr_row->EpicorCode)\" ";
     				}//end if-else
			}//end while
			
			$chrtype_Str = $chrtype_Str . ");\n";
  			echo $chrtype_Str;
	
     		}//end while
     		
     		$subtype_Str = $subtype_Str . ");\n";
  		echo $subtype_Str;
  		

	} // end-for

?>

function PopUp_SubType(box1,box2,box3){
	with(window.document.InputForm){
	        var number = box1.value;
	        
	       
	        if (isNaN(number)) return;
	        var list;
	       
		list = SubType[number];
		
	        while (box2.options.length) box2.options[0] = null;
	        for(i=0;i<list.length;i+=2){
	                box2.options[i/2] = new Option(list[i+1],list[i]);
	        }
	        
	        while (box3.options.length) box3.options[0] = null;
	}
	
}


function PopUp_ChrType(box1,box2){
	with(window.document.InputForm){
	        var number = box1.value;
	        
	       
	        if (isNaN(number)) return;
	        var list;
	       
		list = ChrType[number];
		
	        while (box2.options.length) box2.options[0] = null;
	        for(i=0;i<list.length;i+=2){
	                box2.options[i/2] = new Option(list[i+1],list[i]);
	        }
	        
	    
	}
	
}

<?php  for($j=0;$j<$row_num;$j++){ ?>
function SR_Details_<?php echo $j?>(){
	 if (document.InputForm.Chr_Type_<?php echo $j;?>.value == '12' || document.InputForm.Chr_Type_<?php echo $j;?>.value == '85')
 	   document.all["Show_SR_<?php echo $j;?>"].style.display = "block"; 
 	   
 	else{
    		document.InputForm.SRID_<?php echo $j;?>.value='';
    		document.InputForm.SRec_<?php echo $j;?>.value='';
    		document.all["Show_SR_<?php echo $j;?>"].style.display = "none"; 
    		
    	}
  
}

<?php  } ?>

function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}

function SavePurchaseDetails() {
	document.InputForm.Act.value="Save";
    document.InputForm.submit();

}

</SCRIPT>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form Enctype="multipart/form-data" name="InputForm" action="purchase_details_edit.php" method="post">
<input type="hidden" name="ID" value="<?php echo $ID?>">
<input type="hidden" name="Act" value="">

<table width="100%" border='0' cellspacing="0" cellpadding="0">
 
     <tr> 
        <td colspan="6" class="THeader" width="696">Payment Requisition Application</td>
      </tr>
 
 <tr class="TContent" >
                    <td width="200"><b><font size="1"><u>Purchase Type</u></font></b></td>
	    	    <td width="200"><b><font size="1"><u>Sub-Type</u></font></b></td>
                    <td width="200"><b><font size="1"><u>Charge-Type</u></font></b></td>
                    
                    <?php  //modified by karen 2008-11-18 #805 ?>
                    <td width="200"><b><font size="1"><u>Region Code</u></font></b></td>
                  
                      <td width="200"><b><font size="1"><u>Charge Description</u></font></b></td>
                    <td width="60"><b><font size="1"><u>Amount</u></font></b></td>
                   </tr>
				   
       	 <input type="hidden" name="row_num" value="<?php echo $row_num?>">
        	<?php  for($i=0;$i<$row_num;$i++){
        		 $tmpChargeID=$ChargeID[$i];
        		 if($tmpChargeID){
        		 	//modified by karen 2008-11-17 #805 CR phase 2 - add EpicorCode, tblChqReq_ChargeMapping.SubType, tblChqReq_ChargeMapping.ChargeType
        		 	$SQL="SELECT EpicorCode, PurchaseType, tblChqReq_ChargeMapping.SubType, 
        		 		tblChqReq_SubType.SubType as SubTypeDesc, 
        		 		tblChqReq_ChargeMapping.ChargeType, tblChqReq_ChargeType.ChargeType as ChargeTypeDesc
					FROM tblChqReq_ChargeMapping , tblChqReq_SubType, tblChqReq_ChargeType
					WHERE tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID
					AND tblChqReq_ChargeMapping.ChargeType = tblChqReq_ChargeType.ID
					AND tblChqReq_ChargeMapping.ID = '$tmpChargeID'
				";
			//	echo "<BR>".$SQL;
        			$det_res=mysqli_query($insightDBLink,$SQL);
        			$det_row=mysqli_fetch_object($det_res);
        		 }else{
        		 	$tmpChargeID=0;
        		 }//end if
        	?>
        	 <tr class="TContent" >
                    <td>
                    	<input type="hidden" name="ChargeID_<?php  echo $i;?>" value="<?php echo $Details_ID[$i]?>">
                    	<input type="hidden" name="tmpChargeID_<?php  echo $i;?>" value="<?php echo $tmpChargeID?>">
                    	<?php  //modified by karen 2008-11-21 #805, always show as edit mode for verifier ?>
                    	<SELECT name='PC_Type_<?php echo $i;?>' class='W200B' onchange='PopUp_SubType(PC_Type_<?php echo $i;?>,Sub_Type_<?php echo $i;?>, Chr_Type_<?php echo $i;?>)'>
                    		<OPTION value="">--Pls Select--</OPTION>
                    		<?php 
                    		for($Z=0;$Z<sizeof($PCType_Ary);$Z++){
                    		?>
                    		<?php  //modified by karen 2008-11-21 #805 ?>
                    		<OPTION value="<?php echo $Z?>" <?php  if($tmpChargeID && $PCType_Ary[$Z]==$det_row->PurchaseType) echo "selected"; ?>><?php echo $PCType_Ary[$Z]?></OPTION>
<?php 	
                    		}//end for
                    		?>
                    	</SELECT>
                    	
                    </td>
	    	    
	    	    <td>
	    	    
	    	    	<SELECT name='Sub_Type_<?php echo $i;?>' class='W200B' onchange='PopUp_ChrType(Sub_Type_<?php echo $i;?>, Chr_Type_<?php echo $i;?>)'>
                    	<OPTION value="">--Pls Select--</OPTION>
                    	<?php 
                    	if($tmpChargeID){
                    		$SQL="SELECT DISTINCT (tblChqReq_ChargeMapping.SubType), tblChqReq_SubType.SubType AS SubTypeDesc
					FROM tblChqReq_ChargeMapping, tblChqReq_SubType
					WHERE purchasetype = '$det_row->PurchaseType' AND 
					tblChqReq_ChargeMapping.SubType = tblChqReq_SubType.ID AND
					tblChqReq_ChargeMapping.Company like '%$matchrow->CoEntity%'
					Order by tblChqReq_SubType.SubType";
				//echo $SQL;
                    		$sub_res=mysqli_query($insightDBLink,$SQL);
                    		while($sub_row=mysqli_fetch_object($sub_res)){
                    	?>
                    		<OPTION value="<?php echo $sub_row->SubType?>" <?php  if($sub_row->SubType==$det_row->SubType) echo "selected"; ?>><?php echo $sub_row->SubTypeDesc?></OPTION>
                    	<?php 	
                    		}//end while
                    	}//end if
                    	?>
                    	
                    	</SELECT>
                
	    	    </td>
	    	     <td>
	    	  	<SELECT name='Chr_Type_<?php echo $i;?>' class='W250B' onchange="SR_Details_<?php echo $i;?>();">
                    	<OPTION value="">--Pls Select--</OPTION>
                    	<?php  if($tmpChargeID){ 
                    	
                    		$SQL="SELECT tblChqReq_ChargeMapping.ID, tblChqReq_ChargeMapping.ChargeType,
                    		 	tblChqReq_ChargeType.ChargeType AS ChargeTypeDesc, 
                    		 	tblChqReq_ChargeMapping.EpicorCode
					FROM tblChqReq_ChargeMapping, tblChqReq_ChargeType
					WHERE tblChqReq_ChargeMapping.ChargeType = tblChqReq_ChargeType.ID AND 
					SubType = '$det_row->SubType' AND 
					Company LIKE '%$matchrow->CoEntity%' AND 
					Active =1
					ORDER BY ChargeTypeDesc";
				$ch_res=mysqli_query($insightDBLink,$SQL);
				while($ch_row=mysqli_fetch_object($ch_res)){
			?>
			     		<OPTION value="<?php echo $ch_row->ID?>" <?php  if($ch_row->ID==$tmpChargeID) echo "selected"; ?>><?php  echo $ch_row->ChargeTypeDesc." (".$ch_row->EpicorCode.")"; ?></OPTION>
               
			<?php 	
				}//end while
			?>
			
<?php  }//end if ?>
			</OPTION>
                    	</SELECT>
                    		<?php  if($tmpChargeID=='12' || $tmpChargeID=='85'){ ?>
                    		<DIV ID="Show_SR_<?php echo $i;?>" STYLE="DISPLAY:BLOCK;">
                    		<?php  }else{ ?>
                    		<DIV ID="Show_SR_<?php echo $i;?>" STYLE="DISPLAY:NONE;">
                    		<?php  } ?>
				<table border="0" cellspacing="0" cellpadding="0">
           			<tr> 
             			<td> 
               			<?php  //modified by karen 2007-12-11 ?>
                 		<input type='hidden' name='SRID_<?php  echo $i; ?>' value='<?php  echo $SRID[$i]; ?>'>
                 		Sales Record: <input type='text' name='SRec_<?php  echo $i; ?>' class='W75B' readonly value='<?php  echo $SRec[$i]; ?>'>
                 		<a href="javascript:openWindow('GetSales.php?FormName=InputForm&FieldName=SRec_<?php  echo $i; ?>&ID=SRID_<?php  echo $i; ?>&CoEntities=<?php  echo $matchrow->CoEntity; ?>',700,500,0,1)"> <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
	    	 		</td>
           			</tr>
         			</table>
       				</DIV>
                    </td>
                    
                     <?php  //start - modified by karen 2008-11-18 #805 ?>
	    	    <td> 
			<select name="RegionCode_<?php echo $i;?>" class="W75B">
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
                    	<textarea name="Charge_Desc_<?php echo $i;?>" rows="3" cols="30" class="W150"><?php echo $Charge_Desc[$i]?></textarea>
                    </td>
                    <td align="right" >
                     	<?php 
                     	echo number_format($Charge[$i],2);
						?>
                    
                    </td>
                 </tr>
<?php  } ?>
				   <tr class="TContent">
				   <td colspan=6 >
					<input type="button" name="Button" class="W200" value="Save Purchase Details" onClick="SavePurchaseDetails();">
				   </td>
				   </tr>
				   
				   
</table>
</form>
</BODY>
</HTML>
  
