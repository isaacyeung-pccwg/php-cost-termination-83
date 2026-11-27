<?php 
	include_once(getenv("INSIGHT_CONFIG"));
	include_once($insight_phpInc_path . "/encrypt.inc.php");
	include_once($insight_phpInc_path . "/auth.inc.php");
	include_once($insight_phpInc_path . "/function.inc.php");
	include_once('purchase_details_common.php');
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$RoleUser = _request_function('RoleUser');
$ChqReqID = _request_function('ChqReqID');
$delRecords = _request_function('delRecords');
$totalRecords = _request_function('totalRecords');
$newProduct = _request_function('newProduct');
$newProdId = _request_function('newProdId');

	$jsCalling = new jsCalling();
?>

<HTML>
<HEAD>
	<META HTTP-EQUIV="Content-Type" CONTENT="text/html;">
	<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
	
	<TITLE>Edit Purchase Details</TITLE>	
	
	
<style>
.hidden2 {
	display:none;
}
.maintable td {
	font-weight: bold;
	font-size: 13px;
	border: 1px solid #000;
}
.shortern {
	width: 50px;
}
.long {
	width: 300px;
}
.mandate {
	color: red;
	font-weight: bold;
}
.errRow {
	border: 5px solid red;
}
.masterTbl {
	table-layout:fixed;
}
</style>	
</HEAD>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<script src="<?php echo $insight_root?>/Lib/jquery/jquery-1.6.1.min.js"></script>
<script src="./purchase_details_add_Lib.js"></script>



<script>
//---single global var setting for currentRowNum
currRowNum = 0;
totalRowNum = 0;
</script>
<DIV>
<TABLE Align="Center" CLASS=Border WIDTH="98%" CELLSPACING="0" CELLPADDING="2" BORDER="0">
<TR>
<TD>
</TD>
</TR>
</TABLE>
</DIV>
<DIV>
<FORM ID='ChangeMA' ACTION="purchase_details_add.php" METHOD="POST">
<TABLE Align="Center" CLASS=Border WIDTH="98%" CELLSPACING="0" CELLPADDING="2" BORDER="0">
<TR><TD COLSPAN="2" CLASS="CalendarTH">Purchase Details</TR>
<TR>
<TD COLSPAN="2" CLASS="Content">
	<INPUT TYPE="HIDDEN" NAME="Submit" VALUE="">
	<br /><br />
	<table cellspacing=0 cellpadding=5 border=0 class=masterTbl>

		<tr>
			<td valign="top" width=49>
				&nbsp;
			</td>
			<td width=150>
				RegionCode<span class="mandate">*</span>
			</td>
			<td width=250>
				Charge Description<span class="mandate">*</span>
			</td>
			<td width=160>
				Amount<span class="mandate">*</span>
			</td>

		</tr>

		
		<!-- template starts here -->
		<tr id=row0 style="display:none;">
			<td valign="top">
				<button type="button" class="deleteBtn0" onclick="deleteThisRow($(this).attr('id'))">Del</button>
                     	<input type='hidden' width='W150B' class="productid0">
			</td>
			<td valign="top">
				<select class="region0">
					<?php echo getRegionCode();?>
				</select>
			</td>

                    <td valign="top" >
                    	<textarea rows="3" cols="30" width="W250" class="segment0"></textarea>
                    </td>
                    <td valign="top" >
                     	<input type='text' width='W150B' class="role0">
                    
                    </td>
		</tr>
		
		<!-- template ends here -->
	</table>
	
	
	
	<TABLE BORDER="0" WIDTH='100%'>
	

	<TR>
	<td ><span>Total of record(s): </span><span id="displayCounter"></span></td>
	<td colspan="3" align=right>
	<input id="delRecords" name="delRecords" type="hidden" value="" />
	<input type="hidden" id="resetBtn" value="Reset" onclick="resetAllRow()" />
	<input type="button" id="addBtn" value="Exit" onclick='javascript:window.close();' />
	<input type="button" id="addBtn" value="Add" onclick="createNewRow()" />
	<input type='button' id="btn2"  value='Confirm' onclick="preChkForm('<?php echo $ChqReqID?>')" class='W100' >
	<input id="totalRecords" name="totalRecords" type="hidden" value="" />
	<input id="ChqReqID" name="ChqReqID" type="hidden" value="<?php echo $ChqReqID?>" />
	<?php echo ($_GET['newProdId'] ? '<input id="newProduct" name="newProduct" type="hidden" value="'.$_GET["newProdId"].'" />' : '')?>
	<div id="returnResult">&nbsp;</div>
	</TD>
	</TR>
	</TABLE>
</TR>
</TABLE>
</FORM>
<?php  
$ID=124199;
$SQL="Select * from tblChqReq_Details where ChqReqID=$ChqReqID";
$i=0;
    $result=mysqli_query($insightDBLink,$SQL);
	$tmpArray[] = [];
		while($row=mysqli_fetch_object($result)){
		$i++;
		$ChargeDesc=str_replace('"','\"',$row->ChargeDesc);

		echo "<script>createNewRow('$row->ID', '$row->RegionCode', \"$ChargeDesc\", '$row->Amount');</script>";	
	}
	if ($i==0) echo "<script>createNewRow();</script>";	
?>
</DIV>
<script>

</script>
</BODY>
</HTML>