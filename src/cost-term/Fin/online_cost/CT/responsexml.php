<?php 
// include('../../../../phpInc/config.inc.php');
// include('../../../Lib/common.inc.php');
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once("common.inc.php");
include_once($insight_helper_path . "/db_helpers.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once("functions_ct.php");
// migration log start
include_once($insight_lib_path . '/log4php/apache-log4php-2.3.0/src/main/php/Logger.php');
$logger = Logger::getLogger('ct-log'); // declare default logger as $logger
// migration log end

global $insightDBLink;

$type = _request_function('type');

$SignedCo = _request_function('SignedCo');
_var_check_XSS_isnumeric($SignedCo);
$signedco = _request_function('signedco');
_var_check_XSS_isnumeric($signedco);
$signed_co = _request_function('signed_co');
_var_check_XSS_isnumeric($signed_co);

$BudgetID = _request_function('BudgetID');
$CostItemID = _request_function('CostItemID');
$GLCode = _request_function('GLCode');
$TotalUsdAmt = _request_function('TotalUsdAmt');

$glac = _request_function('glac');
$loc = _request_function('loc');

$line = _request_function('line');
$po_num = _request_function('po_num');
$ct_id = _request_function('ct_id');

if (_get_function("type")=="checkold") {
	$id=_get_function("id");
	$id = floor(str_ireplace("CI", "", $id));
	$query = mysqli_query($insightDBLink, "select ID,OccupyFlag,ItemStatus FROM tblPCCostItem WHERE ID = '$id'");
	if ($value = mysqli_fetch_array($query)){
		if ($value['OccupyFlag'] != 0) echo '-1';
		else if ($value['ItemStatus'] != 'Active') echo '-2';
		else echo '1';
	} else echo '0';

} elseif (_get_function("type")=="checkcanvoid") {
	$id=_get_function("id");
	$sql = "select id from tblPCCostItem where TermReqID = $id";
	$query = mysqli_query ( $insightDBLink, $sql );
	$CTCostItemID = dbSelectColumnFromQuery($query, 0);
	

	$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in (select ID from tblPCReceipts where CostItemID = $CTCostItemID) ";
	$query = mysqli_query ( $insightDBLink, $sql_spceial );
	$valid_8045_1 = dbSelectColumnFromQuery($query, 0);
	
	if ($valid_8045_1 > 0) {
		echo 0;
	}
	else {
		echo 1;
	}
	
}elseif (_get_function("type")=="fillin") {
	
	$id=_get_function("id");
	$id = floor(str_ireplace("CI", "", $id));
	$query = mysqli_query($insightDBLink, "SELECT * FROM tblPCCostItem WHERE ID = '$id'");
	$result = mysqli_fetch_array($query,MYSQLI_ASSOC);
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='CostType' AND CodeValue = '".($result["CostType"] ??  "")."'");
	$result["CostType"] = dbSelectColumnFromQuery($query, 0);
	if ($result["VendorCode"] ?? false) {
		$query = mysqli_query($insightDBLink, "SELECT CoName FROM tblVendor WHERE EpicorCode  = '".$result["VendorCode"]."'");
		$result["VendorCode"] = dbSelectColumnFromQuery($query, 0);
	}
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblCCC WHERE CCC = '".($result["CCC"] ?? "")."'");
	if (is_array(dbSelectColumnFromQuery($query, 0)))
		$result["CCC"] = ($result["CCC"] ?? "")." - ".implode(dbSelectColumnFromQuery($query, 0) ?? []);
	else
		$result["CCC"] = ($result["CCC"] ?? "")." - ".(dbSelectColumnFromQuery($query, 0) ?? "");
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='UOM' and CodeValue = '".($result["UOM"] ?? "")."'");
	$result["UOM"] = dbSelectColumnFromQuery($query, 0) ?? '';
	$result["POFlag"] = ($result["POFlag"] ?? false) ? 'Yes' : 'No';
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='CostCat' and CodeValue = '".($result["CostCat"] ?? "")."'");
	$result["CostCat"] = dbSelectColumnFromQuery($query, 0) ?? '';
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='CostSubcat' and CodeValue = '".($result["CostSubcat"] ?? "")."'");
	$result["CostSubcat"] = dbSelectColumnFromQuery($query, 0) ?? '';
	if ($result["ReachCost"] ?? false) {
		$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='ReachCost' and CodeValue = '".($result["ReachCost"] ?? "")."'");
		$result["ReachCost"] = dbSelectColumnFromQuery($query, 0) ?? '';
	} else {
		$result["ReachCost"] = '';
	}
	$result["Currencyshort"] = $result["Currency"] ?? "";
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='CompCurr' and CodeValue = '".($result["Currency"] ?? "")."'");
	$result["Currency"] = ($result["Currency"] ?? "").' - '.(dbSelectColumnFromQuery($query, 0) ?? '');
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='VendorType' and CodeValue = '".($result["VendorType"] ?? "")."'");
	$result["VendorType"] = dbSelectColumnFromQuery($query, 0) ?? '';
	$query = mysqli_query($insightDBLink, "SELECT Description FROM tblGenericCode WHERE CodeType='BillPeriod' and CodeValue = '".($result["BillingPeriod"] ?? "")."' AND CodeType = 'BillPeriod'");
	$result["BillingPeriod"] = dbSelectColumnFromQuery($query, 0) ?? '';
	$result["SignedCoNum"] = $result["SignedCo"] ?? "";
	$query = mysqli_query($insightDBLink, "SELECT CASE WHEN Branch IS NULL THEN CoName ELSE concat(CoName, ' - ', Branch) END as CoName FROM tblRegisteredCo WHERE ID = '".($result["SignedCo"] ?? "")."'");
	$result["SignedCo"] = dbSelectColumnFromQuery($query, 0) ?? '';
	if (($result["PODate"] ?? false) && ($result["PODate"]=='0000-00-00' || $result["PODate"] =='')) $result["PODate"] = "";
	else $result["PODate"] = date("d-M-Y",strtotime(($result["PODate"] ?? "")));
	if (($result["StartDate"] ?? false) && $result["StartDate"]=='0000-00-00' || $result["StartDate"] =='') $result["nfStartDate"]="";
	else $result["nfStartDate"] = date("d-M-Y",strtotime(($result["StartDate"] ?? "")));
	if (($result["EndDate"] ?? false) &&  $result["EndDate"]=='0000-00-00' || $result["EndDate"] =='') $result["nfEndDate"]="";
	else $result["nfEndDate"] = date("d-M-Y",strtotime(($result["EndDate"] ?? "")));
	if (($result["SRNum"] ?? false)) $result["SRNum"] = SRID($result["SRNum"]);
	if (!($result["TermNoticeDay"] ?? false)) $result["TermNoticeDay"] = 0;
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';
	foreach ($result as $key => $value) {
		echo "<".$key.">".rawurlencode( (is_string($value) ? $value : ''))."</".$key.">";
	}

	echo '</item>';
	
} elseif (_get_function("type")=="approver") {
	$signedco=_get_function("signedco");
	
	//kriz 22315: merge group ID to PCA, PCB, PCC respectively
	/* $query = mysqli_query($insightDBLink, "SELECT tblStaffGps.LoginName, 
		CASE WHEN Staffnickname = ''
			THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
			ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
			END AS FullStaffName
		FROM tblStaffGps
			INNER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
		WHERE DateQuit is NULL 
			AND GroupID = 'TMA' 
			AND Region = $signedco 
		ORDER BY FullStaffName ASC"); */
		$query = mysqli_query($insightDBLink, "SELECT tblStaffGps.LoginName,
			CASE WHEN Staffnickname = ''
			THEN concat( StaffNameLast, ', ', StaffNameFirst )
			ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname )
			END AS FullStaffName
			FROM tblStaffGps
			INNER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
			WHERE DateQuit is NULL
			AND GroupID = 'PCA'
			AND SignedCo = $signedco
			ORDER BY FullStaffName ASC");
	//end kriz 22315
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while($value = mysqli_fetch_array($query)) {
		echo '<approver>';	
		echo "<loginname>".($value['LoginName'] ?? "")."</loginname>";
		echo "<fullstaffname>".($value['FullStaffName'] ?? "")."</fullstaffname>";
		echo '</approver>';
	}
	echo '</item>';	
	
} elseif (_get_function("type")=="region") {
	$loginname=_get_function("loginname");

	$query = mysqli_query($insightDBLink, "SELECT CASE WHEN RegionParent = '' THEN StaffRegionID ELSE RegionParent END AS StaffRegionID
		FROM `tblReportingLevel` LEFT OUTER JOIN tblStaffRegion ON StaffRegionID = tblStaffRegion.ID
		WHERE tblReportingLevel.LoginName = '$loginname'");
	$value = mysqli_fetch_array($query);
	$tempRegion=($value["StaffRegionID"] ?? "");
	
	//kriz 22315: merge group ID to PCA, PCB, PCC respectively
	/* 
	 	$query = mysqli_query($insightDBLink, "SELECT tblStaffGps.LoginName FROM tblStaffGps
		LEFT OUTER JOIN tblReportingLevel ON tblStaffGps.LoginName = tblReportingLevel.LoginName
		LEFT OUTER JOIN tblStaffRegion ON StaffRegionID = tblStaffRegion.ID
		WHERE tblStaffGps.GroupID in ('TMC', 'TMB','TMA') AND ( RegionParent = '$tempRegion' OR tblStaffRegion.ID = '$tempRegion')"); 
	*/
	$query = mysqli_query($insightDBLink, "SELECT tblStaffGps.LoginName FROM tblStaffGps
			LEFT OUTER JOIN tblReportingLevel ON tblStaffGps.LoginName = tblReportingLevel.LoginName
			LEFT OUTER JOIN tblStaffRegion ON StaffRegionID = tblStaffRegion.ID
			WHERE tblStaffGps.GroupID in ('PCC', 'PCB','PCA') AND ( RegionParent = '$tempRegion' OR tblStaffRegion.ID = '$tempRegion')");
	//end kriz 22315
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while($value = mysqli_fetch_array($query)) {
		echo '<region>';	
		echo "<loginname>".($value['LoginName'] ?? "")."</loginname>";
		echo '</region>';
	}
	echo '</item>';	

} elseif ($type == "billto") {
	$query = mysqli_query($insightDBLink, "SELECT Address From tblRegisteredCo where Active_Purchase = 1 AND ID = $signedco");
	$res = dbSelectColumnFromQuery($query, 0); //May be array return
	if(is_array($res)){
		foreach($res as $value) {
			echo $value;
		}
	}else{
		echo $res;
	}

} elseif ($type == "curr"){
	$codecat = _get_function("codecat");
	$query = mysqli_query($insightDBLink, "SELECT b.Description, a.CodeValue FROM tblGenericCode a, tblGenericCode b WHERE b.CodeType = 'CurrCode' AND a.CodeValue = b.CodeValue AND a.CodeType = 'CompCurr' AND a.CodeCat = '$codecat' AND a.ActiveFlag = 1 ORDER BY a.Sequence");
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".($result['CodeValue'] ?? "")."</code><description>".($result['CodeValue'] ?? "").' - '.($result['Description'] ?? "")."</description></option>";
	echo '</item>';

} elseif ($type == "loc") {
	$SignedCo = _get_function("SignedCo", '');
	$locations = getEpicorLocationList();
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';
	foreach ($locations as $location) {
		echo "<option><location>" . ($location["Location"] ?? "") . "</location><name>" . ($location["Name"] ?? "") . "</name></option>";
	}
	echo '</item>';
} elseif ($type == "addr") {
	$signedco = _get_function("signedco", '');
	$loc = _get_function("loc", '');
	$locations = getEpicorLocationsByLocation($loc);

	header("Content-type: application/xml");
	echo "<?xml version=\"1.0\"?>";
	echo "<item>";
	foreach ($locations as $location) {
		echo "<option>";
		echo "<name>" . rawurlencode($location["Name"] ?? "") . "</name>";
		echo "<addr1>" . rawurlencode($location["Addr1"] ?? "") . "</addr1>";
		echo "<addr2>" . rawurlencode($location["Addr2"] ?? "") . "</addr2>";
		echo "<addr3>" . rawurlencode($location["Addr3"] ?? "") . "</addr3>";
		echo "<city>" . rawurlencode($location["City"] ?? "") . "</city>";
		echo "<state>" . rawurlencode($location["State"] ?? "") . "</state>";
		echo "<zip>" . rawurlencode($location["Zip"] ?? "") . "</zip>";
		echo "</option>";
	}
	echo "</item>";
} elseif ($type == "pohead") {
	$signed_co = _get_function("signed_co", "");
	$po_num = _get_function("po_num", "");
	$userKey = $_SESSION['PHP_AUTH_USERKEY'];
	if ($userKey) {
		$poRestClient = new PORestClient($userKey, $wso2_api_key, $wso2_gateway);
		$epicorComp = getEpicorCompany($signed_co);
		$header = $poRestClient->fetchPoHeader($epicorComp, $po_num);

		header("Content-type: application/xml");
		echo "<?xml version=\"1.0\"?>";
		echo "<item>";
		if ($header) {
			echo "<option><vendor_no>" . ($header->VendorVendorID ?? "") . "</vendor_no><curr_key>" . ($header->CurrencyCode ?? "") . "</curr_key></option>";
		}
		echo "</item>";
	}
} elseif ($type == "poline") {
	$signed_co = _get_function("signed_co", "");
	$po_num = _get_function("po_num", "");
	$userKey = $_SESSION['PHP_AUTH_USERKEY'];
	if ($userKey) {
		$poRestClient = new PORestClient($userKey, $wso2_api_key, $wso2_gateway);
		$epicorComp = getEpicorCompany($signed_co);
		$details = $poRestClient->fetchPoDetails($epicorComp, $po_num);
		echo(sizeof($details));
	}
} elseif ($type == "podtl") {
	$signed_co = _get_function("signed_co", "");
	$po_num = _get_function("po_num", "");
	$line = _get_function("line", "");

	$lineNum = -1;
	if (is_numeric($line)) {
		$lineNum = intval($line);
	}

	header("Content-type: application/xml");
	echo "<?xml version=\"1.0\"?>";
	echo "<item>";

	$userKey = $_SESSION['PHP_AUTH_USERKEY'];
	if ($userKey) {
		$poRestClient = new PORestClient($userKey, $wso2_api_key, $wso2_gateway);
		$epicorComp = getEpicorCompany($signed_co);
		$details = $poRestClient->fetchPoDetails($epicorComp, $po_num);

		if ($lineNum > 0) {
			foreach ($details as $detail) {
				if ($lineNum == $detail->POLine) {
					echo "<option><curr_cost>" . ($detail->CurrencyCode == 'JPY' || $detail->CurrencyCode == 'KRW' ? formatDecimal($detail->DocScrUnitCost, 0) : formatDecimal($detail->DocScrUnitCost, 2)) . "</curr_cost><qty_ordered>" . $detail->CalcOurQty . "</qty_ordered></option>";
				}
			}
		}
	}
	echo "</item>";
} elseif ($type == "pooci") {
	$query = mysqli_query($insightDBLink, "SELECT COUNT(*) AS counter FROM tblPCCostItem WHERE PONum = '$po_num' AND POLineNum = $line");
	echo dbSelectColumnFromQuery($query, 0);

}  elseif ($type == "findBudget_capex") {
 
 
    $BudgetID = intval(substr($BudgetID, 3));
 
    $sql = "SELECT ApprovedCapEx - AllocatedCapEx FROM tblBRBudget where ID = '$BudgetID'";
	
	$query = mysqli_query($insightDBLink, $sql);
			
	echo dbSelectColumnFromQuery($query, 0);	
	//echo $sql;
	
} elseif ($type == "findBudget_opex") {

$BudgetID = intval(substr($BudgetID, 3));
	
	$query = mysqli_query($insightDBLink, "SELECT ApprovedOpEx - AllocatedOpEx FROM tblBRBudget where ID = '$BudgetID'");
			
	echo dbSelectColumnFromQuery($query, 0);	
	//echo $BudgetID;
	

}
elseif ($type == "cimpo") {
	// get cost item - to check if cost item's vendor code, po num, unit cost, and quantitiy match po
	$sql = "SELECT VendorCode, PONum, POLineNum, UnitCost, Quantity FROM tblPCCostItem WHERE TermReqID = $ct_id";
	$query = mysqli_query($insightDBLink, $sql);	
	//echo"<script>alert($sql);</script>";
	if ($query) {
		$vendor_code = dbSelectColumnFromQuery($query, 0, "VendorCode");
		$po_num = dbSelectColumnFromQuery($query, 0, "PONum");
		$po_Linenum = dbSelectColumnFromQuery($query, 0, "POLineNum");
		$unit_cost = dbSelectColumnFromQuery($query, 0, "UnitCost");
		$quantity = dbSelectColumnFromQuery($query, 0, "Quantity");

		// po from epicor
		$EPI_DB_NAME = "BTN0".substr($po_num, 2, 2);
		$x = dbSqlSrvConnect($EPI_HOSTNAME, $EPI_DB_NAME, $EPI_USERNAME, $EPI_PASSWORD);
		// $x= dbSqlSrvConnect($EPI_HOSTNAME, $EPI_DB_NAME, $EPI_USERNAME, $EPI_PASSWORD) or die("Couldn't connect to SQL Server on $EPI_HOSTNAME");
		// header
		$sql = "SELECT vendor_no FROM purchase WHERE po_no = '$po_num'";
		// $query = sqlsrv_query($x, $sql); 	
		$query = sqlsrv_query($x, $sql, [], ["Scrollable" => 'static']); 	

		if ($query) { 
			
			if (sqlsrv_num_rows($query)) {
				$vendor_no = dbSqlSrvResult($query, 0, "vendor_no");	
				if ($vendor_no == $vendor_code) { 
					// detail
					$sql = "SELECT curr_cost, qty_ordered FROM pur_list WHERE po_no = '$po_num' AND line = $po_Linenum"; 
					$query = sqlsrv_query($x, $sql, [], ["Scrollable" => 'static']);					
					if ($query) {
						$pur_list_result = dbSqlSrvResultSingleRow($query, 0);
						// $curr_cost = dbSqlSrvResult($query, 0, "curr_cost");
						// $qty_ordered = dbSqlSrvResult($query, 0, "qty_ordered"); 
						$curr_cost = $pur_list_result["curr_cost"];
						$qty_ordered = $pur_list_result["qty_ordered"]; 
						if ($curr_cost == $unit_cost) {
							if ($qty_ordered == $quantity) {
								// check po is open and not yet received
								$sql = "SELECT COUNT(*) AS counter FROM pur_list 
									WHERE po_no = '$po_num' AND line = $po_Linenum AND status = 'O' AND void = 'N' AND qty_received = 0"; 
								//echo"<script>alert($sql);</script>";
								$query = sqlsrv_query($x, $sql);
								if ($query) {
									$open_not_rec = dbSqlSrvResult($query, 0, "counter"); 
									if ($open_not_rec) {
										echo 1;
									} else {
										echo -5; // po either closed or received
									}
								} else echo 0;
							} else echo -4; // quantity not match
						} else echo -3; // unit cost not match
					} else echo 0;
				} else echo -2; // vendor code not match
			} else echo -1; // po num not found
		} else echo 0;
		sqlsrv_close($x);	
	} else echo 0; 
}

function SRID($value) {
	return "SR".str_pad($value, 6, "0", STR_PAD_LEFT);
}


