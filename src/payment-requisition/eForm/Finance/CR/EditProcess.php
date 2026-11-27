<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
global $insightDBLink;

$ID = _request_function('ID');
$Action = _request_function('Action');
$VoucherProcBy = _request_function('VoucherProcBy');
$Prev_VoucherProcBy = _request_function('Prev_VoucherProcBy');
$HiddenVoucherProc = _request_function('HiddenVoucherProc');
$VoucherReference = _request_function('VoucherReference');
$ChqDeliverBy = _request_function('ChqDeliverBy');
$Prev_ChqDeliverBy = _request_function('Prev_ChqDeliverBy');
$HiddenChqDelivery = _request_function('HiddenChqDelivery');
$PmtReference = _request_function('PmtReference');
$vp_name = _request_function('vp_name');
$cd_name = _request_function('cd_name');


if($Action=='edit'){
	


  $SQL="SELECT tblChqReq.ID, Requester, CRRefNo, Vendor, tblVendor.CoName, Payee, 
  	ChqDelivery, ChqDeliverBy, ChqDeliveryLog, PmtReference,
  	VoucherProc, VoucherProcBy, VoucherProcLog, VoucherReference
    FROM tblChqReq
    left join tblVendor on tblVendor.ID=tblChqReq.Vendor
    WHERE tblChqReq.ID= '$ID'";
  //echo "<BR>".$SQL;
  $result=mysqli_query($insightDBLink,$SQL);
  $matchrow=mysqli_fetch_object($result);
  
  
 
  
  
}else if($Action=='save'){
	
	$SQL="SELECT VoucherProcLog, VoucherProc, ChqDeliveryLog, ChqDelivery  
		FROM tblChqReq
		WHERE ID='$ID'";
	$log_res=mysqli_query($insightDBLink,$SQL);
	$log_row=mysqli_fetch_object($log_res);
	$Prev_VoucherProcLog=$log_row->VoucherProcLog;
	$Prev_VoucherProc=$log_row->VoucherProc;
	$Prev_ChqDeliveryLog=$log_row->ChqDeliveryLog;
	$Prev_ChqDelivery=$log_row->ChqDelivery;
	
	if($Prev_VoucherProcBy && $VoucherProcBy && $Prev_VoucherProcBy!=$VoucherProcBy){
		$tmp_VoucherProcLog = $Prev_VoucherProcLog."\r\nPayment voucher processed by ".$Prev_VoucherProcBy." on ".$Prev_VoucherProc;
	}else   $tmp_VoucherProcLog = $Prev_VoucherProcLog;
	 
	if($Prev_ChqDeliverBy && $ChqDeliverBy && $Prev_ChqDeliverBy!=$ChqDeliverBy){
		$tmp_ChqDeliveryLog = $Prev_ChqDeliveryLog."\r\nCheque delivered by ".$Prev_ChqDeliverBy." on ".$Prev_ChqDelivery;
	}else   $tmp_ChqDeliveryLog = $Prev_ChqDeliveryLog;
	
	$SQL="UPDATE tblChqReq SET 
		VoucherProcBy='$VoucherProcBy', VoucherProc='$HiddenVoucherProc', VoucherProcLog='$tmp_VoucherProcLog', 
		ChqDeliverBy='$ChqDeliverBy', ChqDelivery='$HiddenChqDelivery', PmtReference='$PmtReference', VoucherReference='$VoucherReference',
		ChqDeliveryLog='$tmp_ChqDeliveryLog'
		WHERE ID='$ID'";
		
		//echo "<BR>".$SQL;
	if(!mysqli_query($insightDBLink,$SQL)){
		$err=1;
		$msg="Update Payment Details error - ".$ID;
	}else{
		$err=0;
		$msg="Payment details are updated sucessfully!";
	
	}
	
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

<script>
function openWindow(file, width, height){       
  temp = "toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

function printbtn(){
	window.print();
}

function save(){ 
   if(FrmCR.VoucherProcBy.value!='' && FrmCR.HiddenVoucherProc.value==''){
    alert("Please input voucher process date!");
   }
   <?php  //modified by karen 2004-10-18 ?>
   else if(FrmCR.VoucherProcBy.value!='' && FrmCR.VoucherReference.value==''){
    alert("Please input voucher reference!");
   }
   <?php  //modified by karen 2004-10-18 ?>
   else if(FrmCR.ChqDeliverBy.value!='' && FrmCR.HiddenChqDelivery.value==''){
    alert("Please input cheque delivery date!");
   }
   else if(FrmCR.ChqDeliverBy.value!='' && FrmCR.PmtReference.value==''){
    alert("Please input payment reference!");
   }
   else this.FrmCR.submit(); 
 
}

function exitbtn(){
  opener.history.go(0);
  window.close();
}

</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" 
alink="#336699" >


<CENTER>

<form name="FrmCR" action="EditProcess.php?ID=<?php  echo $ID ?>&Action=save" method="post">
<input type='hidden' name='ID' value='<?php  echo $ID ?>'>
<?php  if($Action=='edit'){ ?>
    <table width="700" border="0" cellspacing="5" cellpadding="5">
      <tr> 
        <td class="THeader" width="696">Payment Requisition Application</td>
      </tr>
      <tr class="TContent" valign="top"> 
        <td> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td width="300" height="25">Reference Number :</td>
      		<td height="25"> 
      			<?php  echo $matchrow->CRRefNo ; ?> 
      			<?php  echo "<input type='hidden' name='RefNo' value='$matchrow->ID'>"; ?>
      		</td>
            </tr>
            <tr> 
              <td width="300" height="25">Vendor : </td>
              <td height="25"> 
                <?php  
				    $sql_count = "Select count(*) from tblVendorAttr where VendorID = 
 (Select Vendor from tblChqReq where ID = '$ID') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
 $DBT1_max_id = mysqli_query($insightDBLink,$sql_count);
 $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
 $vip_count = $DBTrow_2[0];
 
 if ( $vip_count > 0) { ?> <span class="style1"> <?php   }  ?>&nbsp;<?php  echo $matchrow->CoName; ?><?php  if ( $vip_count > 0) { ?> </span><?php   } 
				
				
				
				
				?> 
              </td>
              
            </tr>
            <tr> 
              <td width="300" height="25">Payee (if different from Vendor) : </td>
              <td height="25"> 
                <?php  echo $matchrow->Payee; ?>
              </td>
              
            </tr>
            
            
            <?php  
            //================================
            //modified by karen 2004-10-11
            ?>
            <tr> 
              <td colspan="2"><hr>
              </td>
            </tr>
            <tr> 
              <td width=300><font size=2>(1) Payment voucher processed by: </font></td>
              <td>
               <input type="hidden" name="VoucherProcBy" value='<?php echo $matchrow->VoucherProcBy?>'>
	       <input type="hidden" name="Prev_VoucherProcBy" value='<?php echo $matchrow->VoucherProcBy?>'>
	      
	      <?php 
	      	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname
	      		FROM tblStaffInfo
  			WHERE LoginName='$matchrow->VoucherProcBy'";
  		$vp_res=mysqli_query($insightDBLink,$SQL);
  		$vp_row=mysqli_fetch_object($vp_res);
  		if($matchrow->VoucherProcBy){
  			$vp_name=$vp_row->StaffNameLast.", ".$vp_row->StaffNameFirst;
  			if($vp_row->StaffNickname) $vp_name .= ", ".$vp_row->StaffNickname; 
		}
	      ?>
	      <input type='text' class='W200' name='VoucherProcBy_Name' size='10' maxlength='30' disabled value='<?php  echo $vp_name; ?>'>
	       <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=FrmCR&FieldName=VoucherProcBy_Name&ID=VoucherProcBy&Type=PCR',300,200,0,1)">
	      <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
	  
              </td>
            </tr>
            <tr> 
              <td width=300><font size=2>Payment Voucher Process Date :</font></td>
              <td>
               <input type="text" name="VoucherProc" disabled class="W75" value='<?php  if($matchrow->VoucherProc!='0000-00-00') echo $matchrow->VoucherProc;?>'>
	       <input type="hidden" name="HiddenVoucherProc" value='<?php  if($matchrow->VoucherProc!='0000-00-00') echo $matchrow->VoucherProc;?>'>
	       <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCR&field=VoucherProc&hidfield=HiddenVoucherProc',300,240,0,1)">
	       <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a>
              </td>
            </tr>
             <tr> 
              <td><font size=2>Voucher Ref. :</font></td>
              <td><textarea name='VoucherReference' class="W400B"><?php echo $matchrow->VoucherReference;?></textarea></td>
            </tr>
           
            <tr> 
              <td><font size=2>Payment Voucher Log. : </font></td>
              <td><?php  echo str_replace("\r\n", "<br>", $matchrow->VoucherProcLog); ?></td>
            </tr>
            <tr> 
              <td colspan="2"><hr>
              </td>
            </tr>
            <tr> 
              <td width=300><font size=2>(2) Cheque Deliver By :</font></td>
              <td>
               <input type="hidden" name="ChqDeliverBy" value='<?php echo $matchrow->ChqDeliverBy?>'>
	       <input type="hidden" name="Prev_ChqDeliverBy" value='<?php echo $matchrow->ChqDeliverBy?>'>
	      <?php 
	      	$SQL="SELECT StaffNameFirst, StaffNameLast, StaffNickname
	      		FROM tblStaffInfo
  			WHERE LoginName='$matchrow->ChqDeliverBy'";
  		$cd_res=mysqli_query($insightDBLink,$SQL);
  		$cd_row=mysqli_fetch_object($cd_res);
  		if($matchrow->ChqDeliverBy){
  			$cd_name=$cd_row->StaffNameLast.", ".$cd_row->StaffNameFirst;
  			if($cd_row->StaffNickname) $cd_name .= ", ".$cd_row->StaffNickname; 
	      	}
	      ?>
	      <input type='text' class='W200' name='ChqDeliverBy_Name' size='10' maxlength='30' disabled value='<?php  echo $cd_name; ?>'>
	       <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/GetProcessor.php?FormName=FrmCR&FieldName=ChqDeliverBy_Name&ID=ChqDeliverBy&Type=PCR',300,200,0,1)">
	      <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'></a>
	  
              </td>
            </tr>
           
            <tr> 
              <td width=300><font size=2>Cheque Delivery Date :</font></td>
              <td>
              <input type="text" name="ChqDelivery" disabled class="W75" value='<?php  if($matchrow->ChqDelivery!='0000-00-00') echo $matchrow->ChqDelivery;?>'>
	      <input type="hidden" name="HiddenChqDelivery" value='<?php  if($matchrow->ChqDelivery!='0000-00-00') echo $matchrow->ChqDelivery;?>'>
	      <a href="javascript:openWindow('<?php echo $insight_root?>/Lib/DatePick.php?form=FrmCR&field=ChqDelivery&hidfield=HiddenChqDelivery',300,240,0,1)">
	      <img src='<?php echo $insight_root?>/Lib/popdate.gif' border=0 align='absmiddle'></a>
	  
              </td>
            </tr>
            <tr> 
              <td><font size=2>Payment Ref. :</font></td>
              <td><textarea name='PmtReference' class="W400B"><?php echo $matchrow->PmtReference;?></textarea></td>
            </tr>
            <tr> 
              <td><font size=2>Cheque Delivery Log. :</font></td>
              <td><?php  echo str_replace("\r\n", "<br>", $matchrow->ChqDeliveryLog); ?></td>
            </tr>
          <?php  
          //=============================
           ?>
        </table>
    
          
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            
            <tr>
              <td width="175" height="25">&nbsp;</td>
              <td> 
                <div align="right"><?php  //button(printbtn); ?> 
    	      <input type='button' value='Print' onClick='javascript:printbtn();' class='W100'>

                  <?php  
                  if($Action=='edit'){
                    //button(save); ?>
			      <input type='button' value='Save' onClick='javascript:save();' class='W100'>
				<?php 
                  }
                  ?>
                  <?php  //button(exitbtn); ?>
			        <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>

		            </div>
              </td>
            </tr>
          </table>
          <p>&nbsp;</p>
        </td>
      </tr>
    </table>

<?php  }else{ ?>
  	<?php echo $msg;?>
	<br><br>
	<?php  //button(exitbtn); ?>
    <input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>

  
<?php  } ?>
</form>
</CENTER>

</BODY>
</HTML>
