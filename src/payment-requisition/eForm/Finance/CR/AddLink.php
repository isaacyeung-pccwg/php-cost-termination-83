<?php 
  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
  
$ID = _request_function('ID');
$AddType = _request_function('AddType');
$Act = _request_function('Act');
 
 if($Act=='Add'){
 	
 	
 	if($AddType=='Veri') $add_str="FunVeri_Attachment_lnk";
 	else if ($AddType=='FinVeri') $add_str="FinVeri_Attachment_lnk";
 	
 	$SQL="UPDATE tblChqReq SET $add_str='$Attachment_lnk'
    		WHERE ID='$ID'";
    	//echo "<BR>".$SQL;
    	if(!mysqli_query($insightDBLink,$SQL)) echo "Update tbhChqReq error!";
    	else $msg="<div align='center'>Attachment link is uploaded successfully.</div>";
 
 
 	
	
  
 }//end if Act=='Add'
 
?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">




<script>
function printbtn(){
	window.print();
}

function exitbtn(){ 
  opener.history.go(0);
  window.close();
}

function reset(){
  this.InputForm.reset();
}

function save(){
  if(this.InputForm.Attachment_lnk.value.length==""){
  	alert("Please select existing doc. from database!");
  }else{
  	this.InputForm.Act.value='Add';
  	this.InputForm.submit();
  }
}

<?php  //modified by karen 2004-11-2 ?>
function openWindow(file, width, height){       
  temp = "alwaysLowered=0,alwaysRaised=yes,dependent=no,directories=0,fullscreen=0,hotkeys=1,location=0,menubar=0,resizable=1,scrollbars=1, status=0,titlebar=1,toolbar=0,z-lock=0, width="+width+", height="+height+",left=0, top=0";
  window.open(file,'',temp);
}
<?php  //modified by karen 2004-11-2 ?>

</script>

<title>Payment Requisition</title>	
</head>
	
<body text="Black" bgcolor="#FFFFFF" link="Black" vlink="#333333" alink="#336699" >
<form Enctype="multipart/form-data" name="InputForm" action="AddLink.php" method="post">
<CENTER>
<?php  if($Act!='Add'){ ?>
<input type='hidden' name='ID' value='<?php echo $ID?>'>
<input type='hidden' name='AddType' value='<?php echo $AddType?>'>
<input type='hidden' name='Act'>


<table>
 <TR> 
       <TD colspan="2"><b>Reference Number: <?php  if($ID) echo "CR".sprintf("%06d",$ID); ?></b></TD>
 </TR>
 <TR class=THeader> 
       <TD colspan="2">Please select existing document <?php if($AddType=='Veri') echo "for verifier"; else if($AddType=='FinVeri') echo "for fin. verifier"; ?></TD>
 </TR>
 <TR class=TContent> 
       <TD>Supporting Doc. * :</TD>
       <td>
       <input type="text" name="Attachment_lnk" readonly> 
       <a href="javascript:openWindow('GetAttachmentLink.php?FormName=InputForm&FieldName=Attachment_lnk&Type=<?php if($AddType=='Veri') echo "verifier"; else if($AddType=='FinVeri') echo "finverifier";?>',550,200)">
       <img src='<?php echo $insight_root?>/Lib/search.gif' border=0 align='absmiddle'>
       </a>
       </TD>
 </TR>
 
 <TR> 
 	<td colspan="2">
 	<?php // button(save); ?>
        <?php // button(reset); ?>
        <?php // button(exitbtn); ?>
			<input type='button' value='Save' onClick='javascript:save();' class='W100'>
			<input type='button' value='Reset' onClick='javascript:reset();' class='W100'>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
        </td>
 </tr>
</table>
<?php  }else{?>
 <?php  
 echo $msg."<br><br>";
// button(exitbtn); 
 ?>
			<input type='button' value='Exit' onClick='javascript:exitbtn();' class='W100'>
<?php  } ?>
</CENTER>
</form>
</BODY>
</HTML>
