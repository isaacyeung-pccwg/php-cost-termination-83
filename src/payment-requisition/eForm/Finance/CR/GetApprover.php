<?php
// #58254 File holder by Nandini 6th Sep 2019

$GpsAuth = NULL;
include_once(getenv("INSIGHT_CONFIG"));
// include authorization
include($insight_phpInc_path . '/auth.inc.php');
//include_once("../config.inc.php");
include($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/helper/pct_common_helpers.php');

$FormName = _request_function("FormName");
$FieldName = _request_function("FieldName");
$ID = _request_function("ID");
$CR_Ccy = _request_function("CR_Ccy");
$Type = _request_function("Type");
$CoCode = _request_function("CoCode");
$Requester = _request_function("Requester");
$Tol = _request_function("Tol");
$BudgetFldName = _request_function("BudgetFldName");
$NoBudgetTo = _request_function("NoBudgetTo", false);

//XSS
function customCharEscape($inputstr){
	$inputstr = str_replace(";", "", $inputstr);
	$inputstr = str_replace("<", "&lt;", (string) $inputstr);
	$inputstr = str_replace(">", "&gt;", $inputstr);
	$inputstr = str_replace(":", "", $inputstr);
	return $inputstr;
}
$FormName = customCharEscape($FormName);
$FieldName = customCharEscape($FieldName);
$ID = htmlentities((string) $ID);
$CR_Ccy = htmlentities((string) $CR_Ccy);
$Type = htmlentities((string) $Type);
$CoCode = htmlentities((string) $CoCode);
$Requester = htmlentities((string) $Requester);
$Tol = htmlentities((string) $Tol);
$BudgetFldName = htmlentities((string) $BudgetFldName);
$NoBudgetTo = htmlentities((string) $NoBudgetTo);

//echo "OTRef=".$OTRef;
/*
echo "<BR>tol=".$Tol;
echo "<BR>requester=".$Requester;
echo "<BR>CP_CCY=".$CP_Ccy;
*/

//=====================================
//update by karen 2004-06-01
global $insightPDOConn;
$Type = trim($Type);
$where_sql = "";
//prepare stmt array
$stmt_arr = [];

if ($Requester && $Tol) {

	if ($FormName == 'FrmCPApp' || $Type == 'CNA' || $Type == 'CNF') {
		$local_ccy = $CP_Ccy;
	} else {

		if (($FormName == 'FrmCRApp' || $FormName == 'InputForm') && $CR_Ccy) 
			$local_ccy = $CR_Ccy;
		else {
			//Find the total in US
			//1 - get the local currency
			// $SQL = "SELECT Currency from tblCountry
			// 	left join tblStaffInfo on tblStaffInfo.OfficeLocation=tblCountry.ID
			// 	where tblStaffInfo.LoginName='$Requester'";

			$stmt = $insightPDOConn->prepare("SELECT Currency from tblCountry
			left join tblStaffInfo on tblStaffInfo.OfficeLocation=tblCountry.ID
			where tblStaffInfo.LoginName=:Requester");

			$stmt->execute([':Requester' => $Requester]);
			$row = $stmt->fetch(PDO::FETCH_OBJ);
			$local_ccy = $row->Currency;
			//echo "<BR>local ccy-".$local_ccy;
		}
	}

	//2 - get USD rate
	$SQL = "SELECT Rate from tblExchange where CurrencyFrom='$local_ccy' and CurrencyTo='USD'";
	$stmt = $insightPDOConn->prepare("SELECT Rate from tblExchange where CurrencyFrom=:local_ccy and CurrencyTo='USD'");
	$stmt->execute([':local_ccy' => $local_ccy]);
	$row = $stmt->fetch(PDO::FETCH_OBJ);
	$usd_rate = $row->Rate;
	//echo "<BR>usd rate=".$usd_rate;

	//3 - calculate the tol in USD
	$USD_Tol = $Tol * $usd_rate;
	//echo "<BR>usd tol=".$USD_Tol;

	if ($USD_Tol && ($Type == 'CRF' || $Type == 'ECF' || $Type == 'CNF')) {
		$where_sql = "and tblStaffGps.BudgetFrm<=:USD_Tol and tblStaffGps.BudgetTo>=:USD_Tol";
		$stmt_arr['USD_Tol'] = $USD_Tol;
	}
} //end if




$SQL = "SELECT 
	Distinct(tblStaffGps.LoginName), 
	tblStaffInfo.StaffNameFirst, 
    	tblStaffInfo.StaffNameLast, 
    	tblStaffInfo.StaffNickname,
	tblStaffGps.BudgetFrm,
	tblStaffGps.BudgetTo
    	FROM tblStaffGps
    	LEFT JOIN tblStaffInfo on tblStaffGps.LoginName=tblStaffInfo.LoginName
    	WHERE tblStaffGps.GroupID=:_Type and tblStaffInfo.DateQuit IS NULL " . $where_sql . "
	ORDER BY StaffNameLast ASC";

$stmt =  $insightPDOConn->prepare($SQL);
$stmt_arr[':_Type'] = $Type;

//echo "<BR>".$SQL;			
//-----------------echo "<br>".$SQL."<br>";
//$res=mysqli_query($insightDBLink,$SQL);
$stmt->execute($stmt_arr);
while ($row = $stmt->fetch(PDO::FETCH_OBJ)) {
	$StaffNameEnglish = $row->StaffNameLast . ", " . $row->StaffNameFirst;

	//modified by karen 2007-01-24
	$tmpBudgetTo = $row->BudgetTo;

	if ($row->StaffNickname) {
		$StaffNameEnglish .= ", " . $row->StaffNickname;
	}
	//Ravi Rai Added for Bret 06 11 2006
	if ($Type == 'ECV' || $Type == 'ECVF' || $Type == 'EC' || $Type == 'ECF' || $Type == 'CRV' || $Type == 'CR' || $Type == 'CRVF' || $Type == 'CRF' || $Type == 'CNA' || $Type == 'CNF') {
		if ($CoCode == '012' and $row->LoginName == 'xxxbrehart')

			//$row->BudgetTo=100000;
			$tmpBudgetTo = 100000;
		if ($CoCode != '012' and $row->LoginName == 'xxxbrehart')
			//$row->BudgetTo=20000;
			$tmpBudgetTo = 20000;
	}
	//Ravi Rai Added for Bret 06 11 2006	
	$EngName[] = $StaffNameEnglish;
	$LoginName[] = $row->LoginName;
	$BdgtFrm[] = $row->BudgetFrm;
	// $BdgtTo[] = $row->BudgetTo;
	$BdgtTo[] = $tmpBudgetTo;
} //end while



?>


<HTML>
<meta http-equiv='content-type' content='text/html;charset=BIG5'>
<LINK REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root ?>/mainStyle.css">

<BODY BGCOLOR=#ffffff TOPMARGIN=0 LEFTMARGIN=0 MARGINWIDTH=0 MARGINHEIGHT=0>

	<script>
		function setword(a, b, c) {

			//if(opener.document.FrmLvApp.Requester.value != null)
			opener.document.<?php echo $FormName ?>.<?php echo $FieldName ?>.value = a;
			opener.document.<?php echo $FormName ?>.<?php echo $ID ?>.value = b;
			//alert(a);
			//alert(b);
			//alert('opener.document.<?php echo $FormName ?>.<?php echo $ID ?>.value');
			<?php
			global $Type;
			if ($Type == 'EC' || $Type == 'ECV' || $Type == 'ECVF' || $Type == 'CNV' || $Type == 'CNA' || $Type == 'CNF' || $Type == 'CR') { ?>
				opener.document.<?php echo $FormName ?>.<?php echo $BudgetFldName ?>.value = c;
			<?php } ?>
			window.close();
		}
	</script>

	<form name="Staff">
		<?php if ($FormName == 'FrmECApp' || $FormName == 'FrmCPApp' || $FormName == 'FrmCRApp' || $Type == 'CNA' || $Type == 'CNF') {

			if ($Requester) {
		?>
				<table border=0 width=260 cellpadding=0 cellspacing=0 align="center">
					<TR>
						<!--<TD class="CalendarTH">Search Approver Info</TD>-->
					</TR>
					<TR>
						<TD class="CalendarTH">Approver</TD>
						<?php if ($Type == 'ECV' || $Type == 'ECVF' || $Type == 'EC' || $Type == 'ECF' || $Type == 'CRV' || $Type == 'CR' || $Type == 'CRVF' || $Type == 'CRF' || $Type == 'CNA' || $Type == 'CNF') { ?>
							<!--<TD class="CalendarTH">Budget From</TD>
			<TD class="CalendarTH">Budget To</TD>-->
						<?php  } ?>
					</TR>
					<?php
					//$length=sizeof($EngName);
					if ($EngName)
						for ($i = 0; $i < sizeof($EngName); $i++) {
							if (($i % 2) == 0) {
								echo "<TR Class='TOdd'>";
							} else {
								echo "<TR Class='TEven'>";
							}

							if ($NoBudgetTo == "true") {
								echo "<TD height=20><a href=\"javascript:setword('$EngName[$i]','$LoginName[$i]', 0)\">" . $EngName[$i] . "</A></TD>";
							} else {
								echo "<TD height=20><a href=\"javascript:setword('$EngName[$i]','$LoginName[$i]', $BdgtTo[$i])\">" . $EngName[$i] . "</A></TD>";
							}
							if ($Type == 'ECV' || $Type == 'ECVF' || $Type == 'EC' || $Type == 'ECF' || $Type == 'CRV' || $Type == 'CR' || $Type == 'CRVF' || $Type == 'CRF' || $Type == 'CNA' || $Type == 'CNF') {
								/*echo "<td height=20 width=15%>$BdgtFrm[$i]</td>";
								echo "<td height=20>$BdgtTo[$i]</td>";*/
							}
							echo "</TR>";
						} //end for

					?>
				</table>
<?php

			} else {
			?>
				<table border=0 width=260 cellpadding=0 cellspacing=0 align="center">
					<TR>
						<TD>Please input the total amount first!!</TD>
					</TR>
				</table>
			<?php
			} //end if-else

		} else {
			?>
			<table border=0 width=260 cellpadding=0 cellspacing=0 align="center">
				<TR>

					<TD class="CalendarTH">Approver</TD>
					<?php if ($Type == 'ECV' || $Type == 'ECVF' || $Type == 'EC' || $Type == 'ECF' || $Type == 'CRV' || $Type == 'CR' || $Type == 'CRVF' || $Type == 'CRF' || $Type == 'CNA' || $Type == 'CNF') { ?>
						<!--<TD class="CalendarTH">Budget From</TD>
			<TD class="CalendarTH">Budget To</TD>-->
					<?php  } ?>
				</TR>
				<?php
				//$length = sizeof($EngName);
				if ($EngName)
					for ($i = 0; $i < sizeof($EngName); $i++) {
						if (($i % 2) == 0) {
							echo "<TR Class='TOdd'>";
						} else {
							echo "<TR Class='TEven'>";
						}


						if ($NoBudgetTo == "true") {
							echo "<TD height=20><a href=\"javascript:setword('$EngName[$i]','$LoginName[$i]', 0)\">" . $EngName[$i] . "</A></TD>";
						} else {
							echo "<TD height=20><a href=\"javascript:setword('$EngName[$i]','$LoginName[$i]', $BdgtTo[$i])\">" . $EngName[$i] . "</A></TD>";
						}
						if ($Type == 'ECV' || $Type == 'ECVF' || $Type == 'EC' || $Type == 'ECF' || $Type == 'CRV' || $Type == 'CR' || $Type == 'CRVF' || $Type == 'CRF' || $Type == 'CNA' || $Type == 'CNF') {
							/*echo "<td height=20 width=15%>$BdgtFrm[$i]</td>";
		echo "<td height=20>$BdgtTo[$i]</td>";*/
						}
						echo "</TR>";
					} //end for

				?>
			</table>


<?php

		}

		?>




	</form>

</BODY>

</HTML>