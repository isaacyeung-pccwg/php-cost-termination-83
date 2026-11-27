<?php 

include_once(getenv("INSIGHT_CONFIG"));
include($insight_phpInc_path . "/auth.inc.php");
include_once("IS_Common.php");

$companyID = $_GET["companyID"] ?? $_POST["companyID"] ?? "";
$aType = $_GET["aType"] ?? $_POST["aType"] ?? "";
$wup = $_GET["wup"] ?? $_POST["wup"] ?? null;
$fiYear = $_GET["fiYear"] ?? $_POST["fiYear"] ?? "";
$fiMonth = $_GET["fiMonth"] ?? $_POST["fiMonth"] ?? "";
$fiDate = $_GET["fiDate"] ?? $_POST["fiDate"] ?? "";
$tiYear = $_GET["tiYear"] ?? $_POST["tiYear"] ?? "";
$tiMonth = $_GET["tiMonth"] ?? $_POST["tiMonth"] ?? "";
$tiDate = $_GET["tiDate"] ?? $_POST["tiDate"] ?? "";
$faYear = $_GET["faYear"] ?? $_POST["faYear"] ?? "";
$faMonth = $_GET["faMonth"] ?? $_POST["faMonth"] ?? "";
$faDate = $_GET["faDate"] ?? $_POST["faDate"] ?? "";
$taYear = $_GET["taYear"] ?? $_POST["taYear"] ?? "";
$taMonth = $_GET["taMonth"] ?? $_POST["taMonth"] ?? "";
$taDate = $_GET["taDate"] ?? $_POST["taDate"] ?? "";
$rpp = $_GET["rpp"] ?? $_POST["rpp"] ?? "";

// set the fields map
$fieldMap = ["type" => ["Voucher" => "v", "Debit Note" => "d", "Invoice" => "i", "Credit Note" => "c", "va" => 0, "da" => 0, "ia" => 0, "ca" => 0]];

// init variables from $_POST
$var = [
	"fiYear" => "", "fiMonth" => "", "fiDate" => "", "tiYear" => "", "tiMonth" => "", "tiDate" => "",
	"faYear" => "", "faMonth" => "", "faDate" => "", "taYear" => "", "taMonth" => "", "taDate" => "",
	"companyID" => "24", "boxID" => "", "sort" => "InvoiceDate", "order" => "ASC", "start" => 0, "rpp" => 250
];
foreach ($var as $k => $v) { ${$k} = Util::gp(($_POST[$k] ?? ""), $v); }

class Util {

	// get the Signed Company
	static function sc($d, $s = "") {
		global $insightDBLink;
		$q = mysqli_query($insightDBLink,"SELECT r.ID, r.CoName, r.Branch, e.CoCode FROM tblRegisteredCo r INNER JOIN tblCo_Entities e ON r.ID = e.SignedCo WHERE r.Active = 1 OR r.ActiveBR = 1 OR r.Active_Purchase = 1 OR r.ActivePay = 1 ORDER BY r.CoName");
		while (($r = mysqli_fetch_assoc($q)) && $r["CoName"] != "") {
			$s .= '
				<option value="'.$r["ID"].'"'.($d == $r["ID"]? ' selected="true"': "").">{$r["CoCode"]} {$r["CoName"]}".($r["Branch"]? " - {$r["Branch"]}": "")."</option>";
		}
		return "$s\r\n\t\t\t";
	}

	// Get the Type
	static function gt($d, $t = ["Voucher" => "Voucher", "Debit Note" => "Debit Note", "Invoice" => "Invoice", "Credit Note" => "Credit Note", "ALL" => "ALL"], $s = "") {
		foreach ($t as $k => $v) {
			$s .= '
				<option value="'.$k.'"'.($k == $d? ' selected="true"': "").">$v</option>";
		}
		return "$s\r\n\t\t\t";
	}

	// month Integer to Month word
	static function im($m) {
		switch ($m) {
			case "01": return "Jan";
			case "02": return "Feb";
			case "03": return "Mar";
			case "04": return "Apr";
			case "05": return "May";
			case "06": return "Jun";
			case "07": return "Jul";
			case "08": return "Aug";
			case "09": return "Sep";
			case "10": return "Oct";
			case "11": return "Nov";
			case "12": return "Dec";
			default: return "";
		}
	}
	// get the Box Name
	static function bn($d, $s = '<option value="" selected="true"></option>') {
		global $insightDBLink;
		$q = mysqli_query($insightDBLink,"SELECT * FROM tblVATBox ORDER BY BoxName");
		while (($r = mysqli_fetch_assoc($q)) && $r["BoxName"] != "") {
			$s .= '
				<option title="'.$r["Formula"].'" value="'.$r["ID"].'"'.($d == $r["ID"]? ' selected="true"': "").">{$r["BoxName"]}</option>";
		}
		return "$s\r\n\t\t\t";
	}

	// Check the record Count
	static function cc($c) {
		return (count($c) == 2 && $c[0] > $c[1]);
	}

	// Get Parameter ("$key to $_POST" => "default value")
	static function gp($p, $d = "") {
		return (isset($p) && !empty($p)? $p: $d);
	}

	// Set Order-arrow
	static function so($s, $o, $f) {
		return (isset($s) && $s == $f? ($o == "ASC"? " &#9652;": " &#9662;"): "");
	}

	// build the result table
	static function bt($sql) {
		global $insightDBLink, $fieldMap;
		$q = mysqli_query($insightDBLink,$sql);
		$t = "";
		while ($r = mysqli_fetch_assoc($q)) {
			++$fieldMap["type"][$fieldMap["type"][$r["TrxType"]]."a"];
				$t .= '
		<tr title="'.$r['TrxType'].'">
			<td class="'.$fieldMap["type"][$r["TrxType"]].'t"></td>
			<td>'.$r['TrxNum'].'</td>
			<td>'.$r['TaxCode'].'</td>
			<td>'.$r['InvoiceNum'].'</td>
			<td>'.$r['Description'].'</td>
			<td>'.$r['InvoiceDate'].'</td>
			<td>'.$r['ApplyDate'].'</td>
			<td>'.$r['Currency'].'</td>
			<td>'.round($r['Amount'], 2).'</td>
			<td>'.$r['HomeCurrency'].'</td>
			<td>'.round($r['HomeAmount'], 2).'</td>
			<td>'.round($r['TaxAmount'], 2).'</td>
			<td>'.round($r['CalculatedTaxAmount'], 2).'</td>
			<td>'.round($r['ReverseTaxAmount'], 2).'</td>
			<td>'.round($r['NonDeductTaxAmount'], 2).'</td>
			<td>&nbsp;</td>
		</tr>';
		}
		return $t;
	}

}

// Exporting class
class Export {

	// export by xls
	static function xls($exportSql, $fileProp) {
		global $insightDBLink;

		// set header as a csv file to be downloaded
		header("Content-type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename={$fileProp["filename"]}.csv");

		$file = fopen("php://output", "w");

		// write header
		fwrite($file, "Company,\"{$fileProp["companyName"]}\"\r\n");
		fwrite($file, "Apply Date,".($fileProp["applyDate"] == "All All"? "All": str_replace(" ", " to ", $fileProp["applyDate"]))."\r\n");
		fwrite($file, "Document Date,".($fileProp["docDate"] == "All All"? "All": str_replace(" ", " to ", $fileProp["docDate"]))."\r\n");

		// write content
		fwrite($file, "\r\nType,Tax Code,Tax Description,Vendor / Customer Code,Vendor / Customer,TRX #,Invoice #,Description,Invoice Date,Apply Date,Original Currency,Currency Amount,Home Currency,Home Amount,Tax Rate,Tax Amount,Calculated Tax Amount,Reverse Amount,Non-deductable Amount\r\n");

		$q = mysqli_query($insightDBLink,$exportSql);
		while ($r = mysqli_fetch_assoc($q)) {
			fwrite($file, $r['TrxType']);
			fwrite($file, ",".$r['TaxCode']);
			fwrite($file, ",".$r['TaxDescription']);
			fwrite($file, ",".$r['VendorCustomerCode']);
			fwrite($file, ",\"".$r['VendorCustomerName']);
			fwrite($file, "\",".$r['TrxNum']);
			fwrite($file, ",".$r['InvoiceNum']);
			fwrite($file, ",\"".$r['Description']."\"");
			fwrite($file, ",".$r['InvoiceDate']);
			fwrite($file, ",".$r['ApplyDate']);
			fwrite($file, ",".$r['Currency']);
			fwrite($file, ",".round($r['Amount'], 2));
			fwrite($file, ",".$r['HomeCurrency']);
			fwrite($file, ",".round($r['HomeAmount'], 2));
			fwrite($file, ",".$r['TaxRate']);
			fwrite($file, ",".round($r['TaxAmount'], 2));
			fwrite($file, ",".round($r['CalculatedTaxAmount'], 2));
			fwrite($file, ",".round($r['ReverseTaxAmount'], 2));
			fwrite($file, ",".round($r['NonDeductTaxAmount'], 2));
			fwrite($file, "\r\n");
		}

		// finish output
		fclose($file);
	}

}

// return downloadable report
if (($exportSql = (Util::gp($_POST["exportSql"] ?? "")? ($_POST["exportSql"] ?? ""): "")) && in_array((Util::gp($_GET["export"])), get_class_methods("Export"))) {
	$abc = $_GET["export"];
	exit(Export::$abc($exportSql, $_POST));
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8"/>
	<title>Tax Report</title>
	<style>/* Reset.css */
		body,h1,h2,h3,h4,h5,h6,p,blockquote,th,td,div,dl,dt,dd,ul,ol,li,pre,code,form,fieldset,legend,input,button,textarea{margin:0;padding:0}
		body,td,th{font: 100%/1 微軟正黑體, Verdana, Geneva, sans-serif}
		h1,h2,h3,h4,h5,h6{font-size:100%;font-weight:normal}
		blockquote,q{quotes:none}
		ol,ul{list-style:none outside none}
		table{border-collapse:collapse;border-spacing:0}
		caption,th{text-align:left}
		sup,sub{font-size:100%;vertical-align:baseline}
		input,button,textarea,select,optgroup,option{font-family:inherit;font-size:inherit;font-style:inherit;font-weight:inherit}
		a,ins{text-decoration:none}
		address,caption,cite,code,dfn,em,strong,th,var,optgroup{font-style:normal;font-weight:normal}
		img,fieldset{border:0}
		abbr,acronym{border:0;font-variant:normal}
		blockquote:before,blockquote:after,q:before,q:after{content:""}
		code,kbd,samp,tt{font-size:100%}
		.clearfix{float:none!important;clear:both!important}
	</style>
	<style>/* Custom css */
		table {cursor:default;}
		#fixHeader {background-color:#bdd6dd!important;}
		#fixHeader td {background-color:#bdd6dd!important;border-left:1px solid gray;}
		#fixHeader td:first-child {border:0;}
		#fixHeader input {width:50px;height:20px;font-size:70%;}
		#fixColumn tr:nth-child(odd) {background-color:#ccc;}
		#fixColumn td {font-size:90%;border-left:1px solid gray;}
		#fixColumn td:first-child {border:0;}
		#fixCorner {background-color:#a9c2c9!important;}
		#fixCorner input {width:50px;height:20px;font-size:70%;}
		
		form {width:100%;background-color:#bdd6dd;}
		form>div {height:25px;padding:2px;display:inline-block;font-family:Arial,Geneva,sans-serif;font-size:10pt;}
		form>div>span {display:inline-block;}
		form>div>span.last {margin-left:45px;}
		form>div>span.nlast {width:107px;}
		form>div select[name=companyID] {width:480px;}
		form>div select[name=aType] {width:120px;margin-left:34px;}
		form>div input[name=wup] {width:auto;height:auto;margin:auto}
		form>div>div {width:160px;display:inline-block;vertical-align:middle;}
		form>div>div>span {width:40px;display:inline-block;}
		form>div select.sy {width:55px;}
		form>div select.sm {width:52px;}
		form>div select.sd {display:none;}
		form>div select[name=boxID] {width:120px;}
		form>div>input {width:120px;height:23px;;margin-left:50px;}
		
		#resultTable {margin:10px;table-layout:fixed;}
		#resultTable th {height:25px;padding:3px 6px;background-color:#bdd6dd;}
		#resultTable th.sort {cursor:pointer;}
		#resultTable tr:nth-child(odd) {background-color:#eee;}
		#resultTable tr:hover {background-color:#ccc;}
		#resultTable td {height:25px;padding:6px;font-size:90%;border-left:1px solid gray;}
		#resultTable td:first-child {border:0;}
		#resultTable td:nth-child(7)~td {text-align:right;}
		#resultTable input {width:50px;height:20px;font-size:70%;}
		
		.marker {width:100px;text-align:center;margin:10px 5px 0;padding:2px 8px;display:inline-block;cursor:default;}
		.marker:first-child {margin-left:50px;}
		.vt {background-color:#aa99dd;}
		.dt {background-color:#ff80c0;}
		.it {background-color:#ffcc99;}
		.ct {background-color:#66ff99;}
		
		#loadMore>a:hover {color:#444!important;}
	</style>
</head>
<body>
	<form action="?" method="post" target="_self" name="searchForm" onsubmit="javascript: return searchAll();">
		<div>
			<span class="nlast">&nbsp;Company Name :</span>
			<select name="companyID"><?php  echo Util::sc($companyID); ?></select>
			<span class="last">&nbsp;Type :</span>
			<select name="aType"><?php  echo Util::gt($aType); ?></select>
			<span class="last" style="width:130px">
				including unposted
				<input type="checkbox" name="wup" value="1" title="Search with unposted invoice"<?php  echo (isset($wup)? ' checked="true"': ""); ?>/>
			</span>
			<input type="submit" name="submit" value="Laoding" disabled="true"/>
		</div><br/>
		<div style="height:42px;">
			<span class="nlast">&nbsp;Invoice Date :</span>
			<div>
				<span>From</span>
				<select name="fiYear" class="sy f i" target="i"<?php  echo ($fiYear? ' alt="'.$fiYear.'"': ""); ?>>
					<?php  echo ($fiYear? "<option selected=\"true\">{$fiYear}</option>": "")."\r\n"; ?>
				</select> 
				<select name="fiMonth" class="sm f i" target="i"<?php  echo ($fiMonth? ' alt="'.$fiMonth.'"': ""); ?>>
					<?php  echo ($fiMonth? "<option selected=\"true\">".Util::im($fiMonth)."</option>": "")."\r\n"; ?>
				</select> 
				<select name="fiDate" class="sd f i" target="i"<?php  echo ($fiDate? ' alt="'.$fiDate.'"': ""); ?>>
					<?php  echo ($fiDate? "<option selected=\"true\">".intval($fiDate)."</option>": "")."\r\n"; ?>
				</select><br/>
				<span>To</span>
				<select name="tiYear" class="sy t i" target="i"<?php  echo ($tiYear? ' alt="'.$tiYear.'"': ""); ?>>
					<?php  echo ($tiYear? "<option selected=\"true\">{$tiYear}</option>": "")."\r\n"; ?>
				</select> 
				<select name="tiMonth" class="sm t i" target="i"<?php  echo ($tiMonth? ' alt="'.$tiMonth.'"': ""); ?>>
					<?php  echo ($tiMonth? "<option selected=\"true\">".Util::im($tiMonth)."</option>": "")."\r\n"; ?>
				</select> 
				<select name="tiDate" class="sd t i" target="i"<?php  echo ($tiDate? ' alt="'.$tiDate.'"': ""); ?>>
					<?php  echo ($tiDate? "<option selected=\"true\">".intval($tiDate)."</option>": "")."\r\n"; ?>
				</select>
			</div>
			<span class="nlast" style="margin-left:50px;">&nbsp;Apply Date :</span>
			<div>
				<span>From</span>
				<select name="faYear" class="sy f a" target="a"<?php  echo ($faYear? ' alt="'.$faYear.'"': ""); ?>>
					<?php  echo ($faYear? "<option selected=\"true\">{$faYear}</option>": "")."\r\n"; ?>
				</select> 
				<select name="faMonth" class="sm f a" target="a"<?php  echo ($faMonth? ' alt="'.$faMonth.'"': ""); ?>>
					<?php  echo ($faMonth? "<option selected=\"true\">".Util::im($faMonth)."</option>": "")."\r\n"; ?>
				</select> 
				<select name="faDate" class="sd f a" target="a"<?php  echo ($faDate? ' alt="'.$faDate.'"': ""); ?>>
					<?php  echo ($faDate? "<option selected=\"true\">".intval($faDate)."</option>": "")."\r\n"; ?>
				</select><br/>
				<span>To</span>
				<select name="taYear" class="sy t a" target="a"<?php  echo ($taYear? ' alt="'.$taYear.'"': ""); ?>>
					<?php  echo ($taYear? "<option selected=\"true\">{$taYear}</option>": "")."\r\n"; ?>
				</select> 
				<select name="taMonth" class="sm t a" target="a"<?php  echo ($taMonth? ' alt="'.$taMonth.'"': ""); ?>>
					<?php  echo ($taMonth? "<option selected=\"true\">".Util::im($taMonth)."</option>": "")."\r\n"; ?>
				</select> 
				<select name="taDate" class="sd t a" target="a"<?php  echo ($taDate? ' alt="'.$taDate.'"': ""); ?>>
					<?php  echo ($taDate? "<option selected=\"true\">".intval($taDate)."</option>": "")."\r\n"; ?>
				</select>
			</div>
			<span class="last" style="visibility:hidden;">Box Name :</span>
			<select name="boxID" style="visibility:hidden;"><?php  echo Util::bn($boxID); ?></select>
			<span class="last" style="width:130px;visibility:hidden;">
				Records / Page&nbsp;
				<input type="text" name="rpp" id="rpp" value="<?php  echo $rpp; ?>" maxlength="3" style="width:25px;"/>
			</span>
			<input type="button" value="Reset" id="reset"/>
		</div>
		<input type="hidden" name="sort" value="<?php  echo $sort; ?>"/>
		<input type="hidden" name="order" value="<?php  echo $order; ?>"/>
		<input type="hidden" name="start" value="<?php  echo $start; ?>"/>
	</form>

<?php
	$tr = '';
	$count = [];
	$and = '';
	if (Util::gp($_POST["submit"] ?? "")) {
		$sql = " SELECT TrxType, TrxNum, TaxCode, InvoiceNum, Description, DATE_FORMAT(InvoiceDate,'%Y-%m-%d') InvoiceDate, DATE_FORMAT(ApplyDate,'%Y-%m-%d') ApplyDate, Currency, Amount, HomeCurrency, HomeAmount, TaxAmount, CalculatedTaxAmount, ReverseTaxAmount, NonDeductTaxAmount FROM tblISTaxReportData D LEFT OUTER JOIN tblCo_Entities E ON D.Company = E.CoCode WHERE E.SignedCo = $companyID ";
		$sqlCount = " SELECT COUNT(*) FROM tblISTaxReportData D LEFT OUTER JOIN tblCo_Entities E ON D.Company = E.CoCode WHERE E.SignedCo = $companyID ";
		if ($aType != "ALL")
			$and .= " AND TrxType = '".$aType."' ";
		if (!$wup)
			$and .= " AND Posted = 1 ";
		if ($fiYear != "") {
			$dt = $fiYear."-".$fiMonth."-01";
			$and .= " AND InvoiceDate >= '$dt' ";
		}
		if ($tiYear != "") {
			$dt = date("Y-m-t", strtotime($tiYear."-".$tiMonth."-15"));
			$and .= " AND InvoiceDate <= '$dt' ";
		}
		if ($faYear != "") {
			$dt = $faYear."-".$faMonth."-01";
			$and .= " AND ApplyDate >= '$dt' ";
		}
		if ($taYear != "") {
			$dt = date("Y-m-t", strtotime($taYear."-".$taMonth."-15"));
			$and .= " AND ApplyDate <= '$dt' ";
		}
//		$sql .= $and;
		$sql .= $and." ORDER BY $sort $order ";
		$tr = Util::bt($sql);
		$q = mysqli_query($insightDBLink,$sqlCount.$and);
		$r = mysqli_fetch_row($q);
		$count[] = $r[0];
	}
	// output with header if result is not empty
	if ($tr) {
		echo '<div style="display:inline-block;font-size:14px;margin-top:5px;">&nbsp;<label>Enable freeze columns <input type="checkbox" id="freeze" name="resultTable" alt="2"/></label></div>
	<span style="font-size:14px;margin:5px 0 0 20px;">Total '.$count[0].' records
		'.($fieldMap["type"]["va"]? '<span class="vt marker">Voucher</span>': "").'
		'.($fieldMap["type"]["da"]? '<span class="dt marker">Debit Note</span>': "").'
		'.($fieldMap["type"]["ia"]? '<span class="it marker">Invoice</span>': "").'
		'.($fieldMap["type"]["ca"]? '<span class="ct marker">Credit Note</span>': "").'
	</span>
	<table id="resultTable" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<th></th>
			<th class="sort" name="TrxNum"><div style="width:115px;">TRX #'.Util::so($sort, $order, "TrxNum").'</div></th>
			<th class="sort" name="TaxCode"><div style="width:100px;">Tax Code'.Util::so((!str_contains($sort, "TaxCode")? "": "TaxCode"), $order, "TaxCode").'</th>
			<th class="sort" name="InvoiceNum"><div style="width:100px;">Invoice #'.Util::so((!str_contains($sort, "InvoiceNum")? "": "InvoiceNum"), $order, "InvoiceNum").'</div></th>
			<th name="Description">Description</th>
			<th class="sort" name="InvoiceDate"><div style="width:100px;">Doc. Date'.Util::so($sort, $order, "InvoiceDate").'</div></th>
			<th class="sort" name="ApplyDate"><div style="width:100px;">App. Date'.Util::so($sort, $order, "ApplyDate").'</div></th>
			<th name="Currency">Currency</th>
			<th name="Amount">Amount</th>
			<th name="HomeCurrency" style="text-align:right;">Home<br/>Currency</th>
			<th name="HomeAmount" style="text-align:right;">Home<br/>Amount</th>
			<th style="text-align:right;">Tax Amount</th>
			<th style="text-align:right;">Calculated<br/>Tax Amount</th>
			<th style="text-align:right;">Reverse Tax<br/>Amount</th>
			<th style="text-align:right;">Non-deduct.<br/>Amount</th>
			<th class="noFix">
				<form action="TaxReportE11.php?export=xls" onsubmit="return setExport();" target="_blank" method="post">
					<input type="hidden" name="exportSql" value="SELECT TrxType, TrxNum, TaxCode, InvoiceNum, Description, DATE_FORMAT(InvoiceDate,\'%m-%d-%Y\') InvoiceDate, DATE_FORMAT(ApplyDate,\'%m-%d-%Y\') ApplyDate, Currency, Amount, HomeCurrency, HomeAmount, TaxAmount, CalculatedTaxAmount, ReverseTaxAmount, NonDeductTaxAmount, TaxDescription, VendorCustomerCode, VendorCustomerName, TaxRate FROM tblISTaxReportData D LEFT OUTER JOIN tblCo_Entities E ON D.Company = E.CoCode WHERE E.SignedCo = '.$companyID.' '.$and.'"/>
					<input type="hidden" name="filename" value="VAT"/>
					<input type="hidden" name="companyName"/>
					<input type="hidden" name="applyDate"/>
					<input type="hidden" name="docDate"/>
					<input type="submit" value="Export"/>
				</form>
			</th>
		</tr>'."$tr
	</table>".(Util::cc($count)? '
	<div id="loadMore" style="padding:10px;cursor:pointer;text-align:center;font-weight:bold;background-color:#ccc;">
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Load more
		<span style="display:none;margin-left:10px;font-weight:normal;font-size:70%">(<font>'.($count[0]-$rpp).'</font> records remain)</span>
		<a style="float:right;font-size:50%;margin-top:3px;color:gray">&#9650; back to top</a>
	</div>': "")."";
	}
	else {
		echo '<table id="resultTable" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<th class="sort" name="TrxNum"><div style="width:75px;">TRX #'.Util::so($sort, $order, "TrxNum").'</div></th>
			<th class="sort" name="TaxCode"><div style="width:95px;">Tax Code'.Util::so($sort, $order, "TaxCode").'</div></th>
			<th class="sort" name="InvoiceNum"><div style="width:75px;">INV #'.Util::so($sort, $order, "InvoiceNum").'</div></th>
			<th class="sort" name="InvoiceDate"><div style="width:100px;">Doc. Date'.Util::so($sort, $order, "InvoiceDate").'</div></th>
			<th class="sort" name="ApplyDate"><div style="width:100px;">App. Date'.Util::so($sort, $order, "ApplyDate").'</div></th>
			<th name="Currency"><div style="width:90px;">Currency</div></th>
			<th name="Amount"><div style="width:85px;">Amount</div></th>
			<th name="HomeCurrency"><div style="width:90px;">Home Currency</div></th>
			<th name="HomeAmount"><div style="width:85px;">Home Amount</div></th>
			<th>Tax Amount</th>
			<th>Calculated Tax Amount</th>
			<th>Reverse Tax Amount</th>
			<th>Non-deduct. Amount</th>
		</tr>
		<tr>
			'.(Util::gp($_POST["submit"] ?? "")? '<td colspan="10"><center>No data</center></td>': "").'
		</tr>
	</table>'."\r\n";
	}
?>

	<script src="<?php echo $insight_root?>/Lib/jquery/jquery-1.11.1.min.js"></script>
	<script><?php  echo ($sql? 'console.log("Init data by: '.preg_replace("/[\r\n\t]/", "", $sql).'");'."\r\n": "")."\r\n"; ?>
	// freeze the table header and columns
	var ColHeadFixer = {
		$table: null,		// the jQuery object of target table
		offset: null,		// the table original offset = {top: ?, left: ?}
		margin: [0, 0],		// the table original margin = [top, left]
		timer: null,		// timer use to resize the fixed table
		pivotIndex: 2,		// the number of freezed column
		$fixCorner: null,	// the jQuery object of fixed corner
		$fixColumn: null,	// the jQuery object of fixed column
		$fixHeader: null,	// the jQuery object of fixed header
		createFixCorner: function() {
			// display the fixed corner
			this.$table.before(
				this.$fixCorner = $('<table id="fixCorner" class="fixTable" style="background-color:'+ColHeadFixer.$fixHeader.css("background-color")+'" border="0" cellpadding="0" cellspacing="0"></table>').append(
					ColHeadFixer.$fixColumn.find("tr").first().clone().addClass("setPivot")
				)
			);
		},
		createFixColumn: function() {
			// create a new fixed column
			this.$fixColumn = $('<table id="fixColumn" class="fixTable" border="0" cellpadding="0" cellspacing="0"></table>');

			// set the width & height of each cells
			this.$table.find("tr").each(function(n, v, $tr, $td) {
				$tr = $('<tr style="height:'+$(v).height()+'px"></tr>');

				($td = $(v).children(":lt("+ColHeadFixer.pivotIndex+")")).clone().each(function(i, e) {
					ColHeadFixer.$fixColumn.append($tr.addClass($(v).attr("class")).append(!n? $(e).css({width: $($td.get(i)).width()+"px", padding: $($td.get(i)).css("padding")}): $(e).css({width: $($td.get(i)).width()+"px", padding: $($td.get(i)).css("padding")})));
				});
			});

			// display the fixed column
			this.$table.before(this.$fixColumn);
		},
		createFixHeader: function($tr, $td, $childTd, $header) {
			$tr = this.$table.find("tr").first();
			$td = $tr.children();

			// set the width & height of each cells
			($header = $tr.clone()).addClass("setPivot").children().each(function(i, v) {
				$childTd = $($td.get(i));
				$(v).css({width: $childTd.width()+"px", height: $childTd.height()+"px", padding: $childTd.css("padding")});
			});

			// display the fixed header
			this.$table.before(
				this.$fixHeader = $('<table id="fixHeader" class="fixTable" style="width:'+$tr.width()+'px" border="0" cellpadding="0" cellspacing="0"></table>').append($header)
			);
		},
		removeFixPanels: function() {
			if (this.$fixHeader) {
				this.$fixHeader.remove();
				this.$fixHeader = null;
			}

			if (this.$fixColumn) {
				this.$fixColumn.remove();
				this.$fixColumn = null;
			}

			if (this.$fixCorner) {
				this.$fixCorner.remove();
				this.$fixCorner = null;
			}
		},
		createFixPanels: function(pivotIndex) {
			if (pivotIndex) {
				if (this.$table.find("tr").first().children().length < pivotIndex) {
					console.log("Pivot position invalid");
					return;
				}

				this.pivotIndex = pivotIndex;
			}

			this.removeFixPanels();

			this.createFixHeader();

			this.createFixColumn();

			this.createFixCorner();

			$(document).scroll();
		},
		init: function(id, pivotIndex, $tr, styleString) {
			// check table
			if (!(this.$table = $("#"+id)).length) {
				this.$table = null;
				console.log("Table not found");
				return;
			}

			// check row
			if (($tr = this.$table.find("tr")).length < 2) {
				this.$table = null;
				console.log("Too few row");
				return;
			}

			// check col
			if (($tr = $tr.first()).children().length < 2) {
				this.$table = null;
				console.log("Too few col");
				return;
			}

			// set the freezed header & column offset
			this.offset = $tr.offset();

			// set the margin of the fixed tables
			this.margin = [parseInt(this.$table.css("margin-top")), parseInt(this.$table.css("margin-left"))];

			// add style
			styleString = '#fixHeader{margin:'+this.margin[0]+'px 0 0 '+this.margin[1]+'px;background-color:#fff;position:absolute;z-index:7}';
			styleString += '#fixColumn{margin:'+this.margin[0]+'px 0 0 '+this.margin[1]+'px;background-color:#ccc;position:absolute;z-index:8}';
			styleString += '#fixCorner{margin:'+this.margin[0]+'px 0 0 '+this.margin[1]+'px;position:absolute;z-index:9}';
			$("head").append($('<style id="fixedPanelsStyle"></style>').append(styleString));

			// create fixed tables
			this.createFixPanels(pivotIndex);

			// bind panels' handler
			$("body").delegate("tr.setPivot>*:not([class=noFix])", "click", function() {
				ColHeadFixer.createFixPanels($(this).index() + 1);
			});

			// bind scroll handler
			$(document).scroll(function(scrollTop, scrollLeft) {
				// update the freezed header position
				ColHeadFixer.$fixHeader && ColHeadFixer.$fixHeader.css((
					(scrollTop = $(this).scrollTop()) > ColHeadFixer.offset.top? 
						{marginTop: 0, top: scrollTop+"px"}: 
						{marginTop: ColHeadFixer.margin[0], top: "auto"}
				));

				// update the freezed corner, column position
				ColHeadFixer.$fixCorner && ColHeadFixer.$fixCorner.css({
					left: ColHeadFixer.$fixColumn.css("left", (scrollLeft = $(this).scrollLeft()) > ColHeadFixer.offset.left? (scrollLeft-ColHeadFixer.margin[1])+"px": "auto").css("left"), 
					top: (scrollTop > ColHeadFixer.offset.top? scrollTop+"px": "auto"),
					marginTop: (scrollTop > ColHeadFixer.offset.top? 0: ColHeadFixer.margin[0])
				});
			}).scroll();

			// bind resize handler
			$(window).resize(function() {
				clearTimeout(ColHeadFixer.timer);

				ColHeadFixer.timer = setTimeout(function() {
					return ColHeadFixer.$fixHeader && ColHeadFixer.createFixPanels();
				}, 200);
			});
		},
		freezableHandler: function(self) {
			return (self = $(this)).prop("checked")? 
				ColHeadFixer.$table? 
					ColHeadFixer.createFixPanels(): 
					ColHeadFixer.init(self.attr("name"), parseInt(self.attr("alt")) || 2): 
				ColHeadFixer.removeFixPanels();
		}
	}

	var monthArr = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
	var dateArr = {"Jan": 31, "Feb": 28, "Mar": 31, "Apr": 30, "May": 31, "Jun": 30, "Jul": 31, "Aug": 31, "Sep": 30, "Oct": 31, "Nov": 30, "Dec": 31};
	var i = 2000, endYear = new Date().getFullYear() + 50, yearStr, monthStr, dateStr, $yearOption = {"i": "", "a": ""}, boxOptions;
	var month = {"i": ["", ""], "a": ["", ""]}, date = {"i": [0, 0], "a": [0, 0]}, start = -<?php  echo $rpp; ?>;

	// Add Zero
	function az(n) {
		return n>9? n: "0"+n;
	}

	// month Integer to Month word
	function im(m) {
		return monthArr[parseInt(m)-1] || "";
	}

	// set the parameter before export
	function setExport() {
		console.log("Exporting by: "+$("input[name=exportSql]").val());

		$("input[name=companyName]").val($("select[name=companyID]").children("option:selected").text());
		$("input[name=applyDate]").val(($("select.sy.f.a").val()? $("select.sy.f.a").val()+"-"+$("select.sm.f.a").val()+"-"+$("select.sd.f.a").val(): "All")+" "+($("select.sy.t.a").val()? $("select.sy.t.a").val()+"-"+$("select.sm.t.a").val()+"-"+$("select.sd.t.a").val(): "All"));
		$("input[name=docDate]").val(($("select.sy.f.i").val()? $("select.sy.f.i").val()+"-"+$("select.sm.f.i").val()+"-"+$("select.sd.f.i").val(): "All")+" "+($("select.sy.t.i").val()? $("select.sy.t.i").val()+"-"+$("select.sm.t.i").val()+"-"+$("select.sd.t.i").val(): "All"));
		return true;
	}

	// prompt user if search all type
	function searchAll() {
		return ($("select[name='aType']>option:selected").text() == "ALL"? confirm('It may take a longer time for searching all types\nContinue ?'): true);
	}

	// elemente handlers
	$(function() {
		$("input[name='submit']").attr("value", "Search").removeAttr("disabled");

		// generate days of the month
		var genDate = function($date, day, oriDate) {
			// save the original date
			oriDate = $date.hasClass("t")? day: ($date.val() || "01");

			// build the date option
			for (i = 1, dateStr = ""; i <= day; dateStr += '<option value="'+az(i)+'"'+($date.hasClass("t") && i == day? " selected": "")+'>'+i+'</option>', ++i);
			$date.html(dateStr);

			// re-select the day
			$date.val(parseInt(oriDate) < day? oriDate: az(day));
		}

		// change month handler
		$("select.sm").change(function() {
			var $self = $(this), dir = ($self.hasClass("t")? 1: 0), target = $self.attr("target");

			// save the new month & date
			month[target][dir] = $self.children("option:selected").text();
			date[target][dir] = dateArr[month[target][dir]];

			// rebuild the date option
			genDate($self.next("select"), dateArr[month[target][dir]]);
		});

		// change year handler
		$("select.sy").change(function() {
			var $self = $(this), year = $self.val(), $month = $self.next("select.sm"), $date = $month.next("select.sd");
			var dir = ($self.hasClass("t")? 1: 0), target = $self.attr("target"), $nextTarget = null;

			if (year) {
				// update the number of day in Feb
				dateArr["Feb"] = (year[2] == "0" && year[3] == "0" && parseInt(year) % 400 || parseInt(year) % 4? 28: 29);

				if (!month[target][dir]) {
					// build month option
					for (i = monthArr.length - 1, monthStr = ""; i >= 0; monthStr = '<option value="'+az(i+1)+'">'+monthArr[i]+'</option>' + monthStr, --i);
					$month.html(monthStr);

					// save the selected month
					month[target][dir] = $month.children("option:selected").text();
				}

				// build the date option
				if (!month[target][dir] || month[target][dir] && date[target][dir] != dateArr[month[target][dir]]) {
					genDate($date, dateArr[month[target][dir]]);
				}

				// save the selected date
				date[target][dir] = dateArr[month[target][dir]];

				// auto select fromMonth
				if (dir) {
					$month.val($month.val() != "01"? $month.val(): ($("select.f.sm."+target).val() || "01")).change();
				}
				else {
					dir = $("select.t.sy."+target).val();
					$nextTarget = $("select.t.sy."+target);

					// update year constraint
					$nextTarget.children("option.allYear").after($yearOption[target]);
					$yearOption[target] = $nextTarget.children("option:gt(0):lt("+($self.children("option:selected").index()-1)+")").detach();

					// select the nearest year
					if (dir && dir < year) {
						$nextTarget[0].selectedIndex = 1;
						$("select.t.sm."+target).change();
					}
					else {
						$nextTarget.val(dir);
					}
				}
			}
			else {
				if (dir) {
					// clear the saved month
					month[target][1] = "";
					date[target][1] = 0;

					// remove the month & date option
					$("select.t.sm."+target).empty();
					$("select.t.sd."+target).empty();
				}
				else {
					// clear the saved month
					month[target][0] = "";
					date[target][0] = 0;

					// remove the month & date option
					$("select.f.sm."+target).empty();
					$("select.f.sd."+target).empty();

					$nextTarget = $("select.t.sy."+target);
					dir = $nextTarget.val();

					// clear year constraint
					$nextTarget.children("option.allYear").after($yearOption[target]);

					// select back year
					$nextTarget.val(dir);
				}
			}
		});

		// build the year option
		for (i, yearStr = '<option class="allYear" value=""></option>'; i < endYear; yearStr += '<option value="'+i+'">'+i+'</option>', ++i);
		$("select.sy").html(yearStr).each(function(i, v) {
			var $self = $(v), val = $self.attr("alt");

			// re-select the search filter
			if (val) {
				// set year
				$self.val(val).removeAttr("alt").change();

				// set month
				$self = $self.next("select.sm");
				$self.val($self.attr("alt")).removeAttr("alt").change();

				// set date
				$self = $self.next("select.sd");
				$self.val($self.attr("alt")).removeAttr("alt");
			}
		});

		// reset the search filter
		$("#reset").click(function() {
			// reset the month & date & rpp
			month = {"i": ["", ""], "a": ["", ""]};
			date = {"i": [0, 0], "a": [0, 0]};
			$("#rpp").val(50);

			// clear the value
			$("select.sy, select[name=boxID]").val("").change();
		});

		// sort table handler
		$("#resultTable").find("th.sort").click(function() {
			var $order = $("input[name=order]"), $sort = $("input[name=sort]");
			
			// set the sorting filter
			$order.val($(this).attr("name") == $sort.val() && $order.val() == "ASC"? "DESC": "ASC");
			$sort.val($(this).attr("name"));

			// re-send the form
			$("input[name=submit]").click();
		});
		<?php  if (Util::cc($count)) { ?>// load more handler
		$("#loadMore").click(function() {
			// check if already loading
			if (start > 0) {
				return;
			}

			// send request
			start = (start < 0? -start: start);

			<?php  if ($tName[0] == "all") { ?>
			var statement = "SELECT * <?php  echo preg_replace("/[\r\n\t]/", "", $from); ?> WHERE row > "+start+" AND row <= "+(start+<?php  echo $rpp; ?>)+" ORDER BY <?php  echo str_replace("h.", "", substr($sort, strpos($sort, ".") + 1))." ".$order; ?>";
			<?php  } else { ?>
			var statement = "SELECT '<?php  echo $fieldMap["type"][$tName[0].$tName[2]]; ?>' type, * <?php  echo $from; ?> WHERE row > "+start+" AND row <= "+(start+<?php  echo $rpp; ?>)+" ORDER BY <?php  echo str_replace("h.", "", substr($sort, strpos($sort, ".") + 1))." ".$order; ?>";
			<?php  } ?>
			console.log("Load more by: "+statement);

			// send reuqest
			$.post("?", {postSql: statement}, function(data) {
				// update the pointer
				start = -start - <?php  echo $rpp; ?>;

				// append data
				if (data) {
					$("#resultTable").find("tbody").append(data);
					$("#loadMore").find("font").html(Math.max(parseInt($("#loadMore").find("font").html()) - <?php  echo $rpp; ?>, 0));

					clearTimeout(ColHeadFixer.timer);

					ColHeadFixer.timer = setTimeout(function() {
						return ColHeadFixer.$fixHeader && ColHeadFixer.createFixPanels();
					}, 200);
				}
				else {
					$("#loadMore").remove();
				}
			}, "html");
		}).children("a").click(function(e) {
			e.stopImmediatePropagation();
			$("html, body").scrollTop(0);
		});
		<?php  } ?>

		// freeze columns
		$("#freeze").click(ColHeadFixer.freezableHandler);

		// resize the load more bar
		$("#loadMore").css("width", $("#loadMore").prev("table").width()+"px");
	});
	</script>

</body>
</html>