<?php  // Author: Kavis Yiu kkwyiu@pccwglobal.com
$GpsAuth = NULL;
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
$fromYear = $_GET["fromYear"] ?? $_POST["fromYear"] ?? "";
$fromMonth = $_GET["fromMonth"] ?? $_POST["fromMonth"] ?? "";

// set the fields map
$fieldMap = ["currency" => ["artrx" => "h.nat_cur_code", "apinpchg" => "h.nat_cur_code", "arinpchg" => "h.nat_cur_code", "apvohdr" => "h.currency_code", "apdmhdr" => "h.currency_code", "h.nat_cur_code" => "curCode", "h.currency_code" => "curCode"], "amount" => ["artrxcdt" => "d.extended_price", "apinpcdt" => "d.amt_extended", "arinpcdt" => "d.extended_price", "apvodet" => "d.amt_extended", "apdmdet" => "d.amt_extended", "d.extended_price" => "amt", "d.amt_extended" => "amt"], "vendor" => ["artrx" => "h.customer_code", "apinpchg" => "h.vendor_code", "arinpchg" => "h.customer_code", "apvohdr" => "h.vendor_code", "apdmhdr" => "h.vendor_code", "h.customer_code" => "vendorCode", "h.vendor_code" => "vendorCode"], "type" => ["apvohdr4091" => "v", "apdmhdr4092" => "d", "artrx2031" => "i", "artrx2032" => "c", "v" => "Voucher", "d" => "Debit Note", "i" => "Invoice", "c" => "Credit Note", "va" => 0, "da" => 0, "ia" => 0, "ca" => 0], "Signedco" => ["24" => "051", "25" => "052", "26" => "053", "27" => "054", "28" => "056", "29" => "055", "7" => "028", "4" => "012", "15" => "034", "13" => "032", "12" => "031", "34" => "ZZZ", "32" => "042"]];

// set tax rate map
$vatMap = [];
$q = mysqli_query($insightDBLink,"SELECT * FROM tblRefVATCode");
while ($r = mysqli_fetch_assoc($q)) {
	$vatMap[$r["TaxCode"].$r["Category"].$fieldMap["Signedco"][strval($r["SignedCo"])]] = $r;
	if (strtoupper($r["Category"]) == "ALL") {
		$vatMap[$r["TaxCode"]."AR".$fieldMap["Signedco"][strval($r["SignedCo"])]] = $r;
		$vatMap[$r["TaxCode"]."AP".$fieldMap["Signedco"][strval($r["SignedCo"])]] = $r;
		$vatMap[$r["TaxCode"]."GL".$fieldMap["Signedco"][strval($r["SignedCo"])]] = $r;
	}
}

// init variables from $_POST
$var = [
	"fiYear" => "", "fiMonth" => "", "fiDate" => "", "tiYear" => "", "tiMonth" => "", "tiDate" => "",
	"faYear" => "", "faMonth" => "", "faDate" => "", "taYear" => "", "taMonth" => "", "taDate" => "",
	"companyID" => "24", "boxID" => "", "sort" => "h.date_doc", "order" => "ASC", "start" => 0, "rpp" => 250
];
foreach ($var as $k => $v) { ${$k} = Util::gp(($_POST[$k] ?? ""), $v); }

// Utilities class
class Util {
	// Add leading Zero
	function az($n) {
		return ($n > 9? $n: "0$n");
	}

	// month Integer to Month word
	function im($m) {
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

	// Get Parameter ("$key to $_POST" => "default value")
	function gp($p, $d = "") {
		return (isset($p) && !empty($p)? $p: $d);
	}

	// Set Order-arrow
	function so($s, $o, $f) {
		return (isset($s) && $s == $f? ($o == "ASC"? " &#9652;": " &#9662;"): "");
	}

	// get the Signed Company
	function sc($d, $s = "") {
global $insightDBLink;
		$q = mysqli_query($insightDBLink,"SELECT r.ID, r.CoName, r.Branch, e.CoCode FROM tblRegisteredCo r INNER JOIN tblCo_Entities e ON r.ID = e.SignedCo WHERE r.Active = 1 OR r.ActiveBR = 1 OR r.Active_Purchase = 1 OR r.ActivePay = 1 ORDER BY r.CoName");
		while (($r = mysqli_fetch_assoc($q)) && $r["CoName"] != "") {
			$s .= '
				<option value="'.$r["ID"].'"'.($d == $r["ID"]? ' selected="true"': "").">{$r["CoCode"]} {$r["CoName"]}".($r["Branch"]? " - {$r["Branch"]}": "")."</option>";
		}

		return "$s\r\n\t\t\t";
	}

	// Get the Type
	function gt($d, $t = ["apvohdr,apvodet,4091" => "Voucher", "apdmhdr,apdmdet,4092" => "Debit Note", "artrx,artrxcdt,2031" => "Invoice", "artrx,artrxcdt,2032" => "Credit Note", "ALL" => "ALL"], $s = "") {
		foreach ($t as $k => $v) {
			$s .= '
				<option value="'.$k.'"'.($k == $d? ' selected="true"': "").">$v</option>";
		}

		return "$s\r\n\t\t\t";
	}

	// get the Box Name
	function bn($d, $s = '<option value="" selected="true"></option>') {
global $insightDBLink;
		$q = mysqli_query($insightDBLink,"SELECT * FROM tblVATBox ORDER BY BoxName");
		while (($r = mysqli_fetch_assoc($q)) && $r["BoxName"] != "") {
			$s .= '
				<option title="'.$r["Formula"].'" value="'.$r["ID"].'"'.($d == $r["ID"]? ' selected="true"': "").">{$r["BoxName"]}</option>";
		}

		return "$s\r\n\t\t\t";
	}

	// Check the record Count
	function cc($c) {
		return (count($c) == 2 && $c[0] > $c[1]);
	}

	// Epicor Connection
	function ec($c = false) {
//		global $EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD;
global $companyID;

		// check connection
//		if (!($c = mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD))) {
		if (!($c = connectEpicor($companyID))) {
			echo "Error: Cannot establish connect to EPICOR<br/>Last msg: ".sqlsrv_errors()."<br/>";
		}

		return $c;
	}

	// build the result table
	function bt($con, $q, $s = "", $t = "", $b = []) {
		global $vatMap, $fieldMap;

		// find the home currency
		$h = sqlsrv_query($con, "SELECT * FROM btn$s..glco");
		$r = sqlsrv_fetch_array($h);
		$homeCur = $r["home_currency"];

		$row = [];
		$taxValue = [];
		$onlyTaxValue = [];
		while ($r = sqlsrv_fetch_array($q)) {
			if (strtoupper(substr($r["tax_code"], -2)) == "_T") {
				$taxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r["sum"];
				$onlyTaxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r;
				continue;
			}
			$row[] = $r;
		}
		while ($r = sqlsrv_fetch_array($q)) {
			if (strtoupper(substr($r["tax_code"], -2)) == "_T") {
				$taxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r["sum"];
				$onlyTaxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r;
				continue;
			}
			$row[] = $r;
		}

		foreach ($row as $r) {
			unset($onlyTaxValue[$r["doc_ctrl_num"]."-".$r["tax_code"]]);
		}

		$aloneTax = [];
		foreach ($onlyTaxValue as $k => $r) {
			$aloneTax[substr($k, 0, strrpos($k, "-"))] = $r;
		}

		foreach ($row as $r) {
			if (strtolower($r["tax_code"]) == "na") {
				continue;
			}

			$key = ($r["type"] == "i" || $r["type"] == "c"? "AR": "AP").$s;
			$nega = ($r["type"] == "c" || $r["type"] == "d"? -1: 1);

			if ($aloneTax[$r["doc_ctrl_num"]] ?? "") {
				$t .= '
		<tr title="'.$fieldMap["type"][$r["type"]].'">
			<td class="'.$aloneTax[$r["doc_ctrl_num"]]["type"].'t"></td>
			<td>'.$aloneTax[$r["doc_ctrl_num"]]["trx_ctrl_num"].'</td>
			<td>'.substr($aloneTax[$r["doc_ctrl_num"]]["tax_code"], 0, strrpos($aloneTax[$r["doc_ctrl_num"]]["tax_code"], "_")).'</td>
			<td>'.$aloneTax[$r["doc_ctrl_num"]]["doc_ctrl_num"].'</td>
			<td>'.(trim($aloneTax[$r["doc_ctrl_num"]]["doc_desc"]) ?: "&nbsp;").'</td>
			<td>'.$aloneTax[$r["doc_ctrl_num"]]["iyear"]."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["imonth"])."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["iday"]).'</td>
			<td>'.$aloneTax[$r["doc_ctrl_num"]]["ayear"]."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["amonth"])."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["aday"]).'</td>
			<td>'.$aloneTax[$r["doc_ctrl_num"]][8].'</td>
			<td>0</td>
			<td>'.$homeCur.'</td>
			<td>0</td>
			<td>'.round($aloneTax[$r["doc_ctrl_num"]]["sum"], 2).'</td>
			<td>'.round($aloneTax[$r["doc_ctrl_num"]]["sum"], 2).'</td>
			<td>0</td>
			<td>0</td>
			<td>&nbsp;</td>
		</tr>';
				unset($aloneTax[$r["doc_ctrl_num"]]);
			}

			$rate = (array_key_exists($r["doc_ctrl_num"]."-".$r["tax_code"], $taxValue)? $taxValue[$r["doc_ctrl_num"]."-".$r["tax_code"]]: 0);
			$t_rate = $r["sum"] * intval($vatMap[$r["tax_code"].$key]["Rate"] ?? 0) / 100;
			$r_rate = $t_rate * intval($vatMap[$r["tax_code"].$key]["ReverseRate"] ?? 0) / 100;
			$n_rate = $t_rate * intval($vatMap[$r["tax_code"].$key]["NonDeductRate"] ?? 0) / 100;
			++$fieldMap["type"][$r["type"]."a"];

			$t .= '
		<tr title="'.$fieldMap["type"][$r["type"]].'">
			<td class="'.$r["type"].'t"></td>
			<td>'.$r["trx_ctrl_num"].'</td>
			<td>'.(($vatMap[$r["tax_code"].$key] ?? "")? ($r["tax_code"] ?? ""): "N/A").'</td>
			<td>'.$r["doc_ctrl_num"].'</td>
			<td>'.(trim($r["doc_desc"]) ?: "&nbsp;").'</td>
			<td>'.$r["iyear"]."-".Util::az($r["imonth"])."-".Util::az($r["iday"]).'</td>
			<td>'.$r["ayear"]."-".Util::az($r["amonth"])."-".Util::az($r["aday"]).'</td>
			<td>'.$r[8].'</td>
			<td>'.round($nega*$r["sum"], 2).'</td>
			<td>'.$homeCur.'</td>
			<td>'.round($nega*$r["sumHome"], 2).'</td>
			<td>'.round($nega*$rate*$r["rate_home"], 2).'</td>
			<td>'.round($nega*$t_rate*$r["rate_home"], 2).'</td>
			<td>'.round($nega*$r_rate*$r["rate_home"], 2).'</td>
			<td>'.round($nega*$n_rate*$r["rate_home"], 2).'</td>
			<td>&nbsp;</td>
		</tr>';
		}

		return $t;
	}
}

// Ajax data class
class Ajax {
	// return more row by $postSql
	function moreRow($postSql, $tr = "") {
		if ($conn = Util::ec()) {
			// find the next batch of record
			$q = sqlsrv_query($conn, str_replace("\'", "'", $postSql));
//			sqlsrv_close($conn);

			// build the table content
			$tr = Util::bt($conn, $q, substr($postSql, strpos($postSql, "INNER JOIN") + 14, 3));

			// clear resource
			sqlsrv_free_stmt($q);
			sqlsrv_close($conn);
		}

		// set the header to HTML to output directly
		header("Content-Type: text/html; charset=utf-8");

		return $tr;
	}
}

// Exporting class
class Export {
	// export by pdf
	function pdf($exportSql, $filename = "VAT") {
		include("classes/fpdf.php");

		$pdf = new FPDF();

		$pdf->Open();
		$pdf->AddPage();

		$pdf->SetFont("courier", "B", 16);
		$pdf->Cell(40, 10, "Currently not support!");

		$pdf->Output($filename.".pdf", true);
	}

	// export by xls
	function xls($exportSql, $fileProp) {
		global $vatMap, $fieldMap;

		if (!$exportSql) {
			header("HTTP/1.1 400 Bad Request");
			exit;
		}

		// check EPICOR connection
$conn = null;
		if (!($conn = Util::ec())) {
			header("HTTP/1.1 503 Service Unavailable");
			exit;
		}

		// retrieve customer data
		preg_match("/FROM btn(\d+)\.\./i", $exportSql, $m);
		preg_match("/FROM btn\d\d\d\.\.a([pr])/i", $exportSql, $c);
		$vendorMap = [];
		
		// find the home currency
		$q = sqlsrv_query($conn, "SELECT * FROM btn{$m[1]}..glco");
		$r = sqlsrv_fetch_array($q);
		$homeCur = $r["home_currency"];

		// retrieve export data
		$q = sqlsrv_query($conn, str_replace("\'", "'", $exportSql));

		$row = [];
		$taxValue = [];
		$onlyTaxValue = [];
		$vendorList = [];
		while ($r = sqlsrv_fetch_array($q)) {
			$vendorList[] = $r[10];
			if (strtoupper(substr($r["tax_code"], -2)) == "_T") {
				$taxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r["sum"];
				$onlyTaxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r;
				continue;
			}
			$row[] = $r;
		}
		while ($r = sqlsrv_fetch_array($q)) {
			$vendorList[] = $r[10];
			if (strtoupper(substr($r["tax_code"], -2)) == "_T") {
				$taxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r["sum"];
				$onlyTaxValue[$r["doc_ctrl_num"]."-".substr($r["tax_code"], 0, strlen($r["tax_code"])-2)] = $r;
				continue;
			}
			$row[] = $r;
		}

		$q = sqlsrv_query($conn, "SELECT vendor_code, address_name FROM btn{$m[1]}..apmaster WHERE vendor_code IN ('".implode("','", $vendorList)."')");
		while ($r = sqlsrv_fetch_array($q)) {
			$vendorMap[$r["vendor_code"]] = $r["address_name"];
		}
		$q = sqlsrv_query($conn, "SELECT customer_code, address_name FROM btn{$m[1]}..armaster WHERE customer_code IN ('".implode("','", $vendorList)."')");
		while ($r = sqlsrv_fetch_array($q)) {
			$vendorMap[$r["customer_code"]] = $r["address_name"];
		}
		sqlsrv_close($conn);

		// clean up the tax with revenue
		foreach ($row as $r) {
			unset($onlyTaxValue[$r["doc_ctrl_num"]."-".$r["tax_code"]]);
		}

		$aloneTax = [];
		foreach ($onlyTaxValue as $k => $r) {
			$aloneTax[substr($k, 0, strrpos($k, "-"))] = $r;
		}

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

		$s = substr($exportSql, strpos($exportSql, "INNER JOIN") + 14, 3);
		foreach ($row as $r) {
			if (strtolower($r["tax_code"]) == "na") {
				continue;
			}

			$key = ($r["type"] == "i" || $r["type"] == "c"? "AR": "AP").$s;
			$nega = ($r["type"] == "c" || $r["type"] == "d"? -1: 1);

			if ($aloneTax[$r["doc_ctrl_num"]]) {
				switch ($aloneTax[$r["doc_ctrl_num"]]["type"]) {
					case "v": fwrite($file, "Voucher,"); break;
					case "d": fwrite($file, "DB Note,"); break;
					case "i": fwrite($file, "Invoice,"); break;
					case "c": fwrite($file, "CD Note,"); break;
					default: fwrite($file, "Unknown,"); break;
				}

				fwrite($file, substr($aloneTax[$r["doc_ctrl_num"]]["tax_code"], 0, strrpos($aloneTax[$r["doc_ctrl_num"]]["tax_code"], "_")).",");
				fwrite($file, ($vatMap[$aloneTax[$r["doc_ctrl_num"]]["tax_code"].$key]? $vatMap[$aloneTax[$r["doc_ctrl_num"]]["tax_code"].$key]["EnglishName"]: "").",");
				fwrite($file, '"'.($aloneTax[$r["doc_ctrl_num"]]["vendor_code"] ?: ($aloneTax[$r["doc_ctrl_num"]]["vendorCode"] ?: "")).'",');
				fwrite($file, '"'.($vendorMap[$aloneTax[$r["doc_ctrl_num"]]["vendor_code"]] ?: ($vendorMap[$aloneTax[$r["doc_ctrl_num"]]["vendorCode"]] ?: "")).'",');
				fwrite($file, "{$aloneTax[$r["doc_ctrl_num"]]["trx_ctrl_num"]},");
				fwrite($file, $aloneTax[$r["doc_ctrl_num"]]["doc_ctrl_num"].",");
				fwrite($file, (trim($aloneTax[$r["doc_ctrl_num"]]["doc_desc"]) ?: "").",");
				fwrite($file, $aloneTax[$r["doc_ctrl_num"]]["iyear"]."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["imonth"])."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["iday"]).",");
				fwrite($file, $aloneTax[$r["doc_ctrl_num"]]["ayear"]."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["amonth"])."-".Util::az($aloneTax[$r["doc_ctrl_num"]]["aday"]).",");
				fwrite($file, "{$aloneTax[$r["doc_ctrl_num"]][8]},");
				fwrite($file, "0,");
				fwrite($file, "$homeCur,");
				fwrite($file, "0,");
				fwrite($file, ($vatMap[$aloneTax[$r["doc_ctrl_num"]]["tax_code"].$key]? floatval($vatMap[$aloneTax[$r["doc_ctrl_num"]]["tax_code"].$key]["Rate"]): "0")."%,");
				fwrite($file, round($aloneTax[$r["doc_ctrl_num"]]["sum"], 2).",");
				fwrite($file, round($aloneTax[$r["doc_ctrl_num"]]["sum"], 2).",");
				fwrite($file, "0,");
				fwrite($file, "0\r\n");
				unset($aloneTax[$r["doc_ctrl_num"]]);
			}

			$rate = (array_key_exists($r["doc_ctrl_num"]."-".$r["tax_code"], $taxValue)? $taxValue[$r["doc_ctrl_num"]."-".$r["tax_code"]]: 0);
			$t_rate = $r["sum"] * intval($vatMap[$r["tax_code"].$key]["Rate"]) / 100;
			$r_rate = $t_rate * intval($vatMap[$r["tax_code"].$key]["ReverseRate"]) / 100;
			$n_rate = $t_rate * intval($vatMap[$r["tax_code"].$key]["NonDeductRate"]) / 100;
			
			switch ($r["type"]) {
				case "v": fwrite($file, "Voucher,"); break;
				case "d": fwrite($file, "DB Note,"); break;
				case "i": fwrite($file, "Invoice,"); break;
				case "c": fwrite($file, "CD Note,"); break;
				default: fwrite($file, "Unknown,"); break;
			}

			fwrite($file, '"'.($vatMap[$r["tax_code"].$key]? $r["tax_code"]: "N/A").'",');
			fwrite($file, '"'.($vatMap[$r["tax_code"].$key]? $vatMap[$r["tax_code"].$key]["EnglishName"]: "").'",');
			fwrite($file, '"'.($r["vendor_code"] ?: ($r["vendorCode"] ?: ($r["customer_code"] ?: ""))).'",');
			fwrite($file, '"'.($vendorMap[$r["vendor_code"]] ?: ($vendorMap[$r["vendorCode"]] ?: ($vendorMap[$r["customer_code"]] ?: ""))).'",');
			fwrite($file, "{$r["trx_ctrl_num"]},");
			fwrite($file, $r["doc_ctrl_num"].",");
			fwrite($file, (trim($r["doc_desc"]) ?: "").",");
			fwrite($file, $r["iyear"]."-".Util::az($r["imonth"])."-".Util::az($r["iday"]).",");
			fwrite($file, $r["ayear"]."-".Util::az($r["amonth"])."-".Util::az($r["aday"]).",");
			fwrite($file, "{$r[8]},");
			fwrite($file, round($nega*$r["sum"], 2).",");
			fwrite($file, "$homeCur,");
			fwrite($file, round($nega*$r["sumHome"], 2).",");
			fwrite($file, ($vatMap[$r["tax_code"].$key]? floatval($vatMap[$r["tax_code"].$key]["Rate"]): "0")."%,");
			fwrite($file, round($nega*$rate*$r["rate_home"], 2).",");
			fwrite($file, round($nega*$t_rate*$r["rate_home"], 2).",");
			fwrite($file, round($nega*$r_rate*$r["rate_home"], 2).",");
			fwrite($file, round($nega*$n_rate*$r["rate_home"], 2)."\r\n");
		}

		// finish output
		fclose($file);
	}
}

// return more record by AJAX
if ($postSql = (Util::gp($_POST["postSql"] ?? "")? ($_POST["postSql"] ?? ""): "")) {
	exit(Ajax::moreRow($postSql));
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
	<?php  $tr = ''; $count = [];
$currency = "";
$amount = "";
$sql = "";
	if (Util::gp($_POST["submit"] ?? "")) {
		// get MS SQL table name BTN[CoCode] by companyID
		$q = mysqli_query($insightDBLink,"SELECT CoCode FROM tblRegisteredCo r INNER JOIN tblCo_Entities e ON r.ID = e.SignedCo WHERE r.ID = ".(preg_match("/^\d+$/", $companyID)? $companyID: 0)." AND (r.Active = 1 OR r.ActiveBR = 1 OR r.Active_Purchase = 1 OR r.ActivePay = 1)");
		$r = mysqli_fetch_assoc($q);

		// clear resource
		mysqli_free_result($q);

$conn = null;
		// check the if the MS SQL database is found
		if ($r["CoCode"] && ($conn = Util::ec())) {
			$filter = [];

			// set from invoice year filter
			if ($fiYear && (preg_match("/^20\d\d$/", $fiYear)? $fiYear: 0)) {
				$filter[] = "DATEPART(YEAR, h.date_doc-693596) >= {$fiYear}";

				// set month filter
				if ($fiMonth && (preg_match("/^\d+$/", $fiMonth)? $fiMonth: 0)) {
					$filter[] = "DATEPART(MONTH, h.date_doc-693596) >= {$fiMonth}";
					$filter[] = "DATEPART(DAY, h.date_doc-693596) >= ".(preg_match("/^\d+$/", $fiDate)? $fiDate: 1);
				}
			}

			// set from invoice year filter
			if ($tiYear && (preg_match("/^20\d\d$/", $tiYear)? $tiYear: 0)) {
				$filter[] = "DATEPART(YEAR, h.date_doc-693596) <= {$tiYear}";

				if ($tiMonth && (preg_match("/^\d+$/", $tiMonth)? $tiMonth: 0)) {
					$filter[] = "DATEPART(MONTH, h.date_doc-693596) <= {$tiMonth}";
					$filter[] = "DATEPART(DAY, h.date_doc-693596) <= ".(preg_match("/^\d+$/", $tiDate)? $tiDate: 31);
				}
			}

			// set from apply year filter
			if ($faYear && (preg_match("/^20\d\d$/", $faYear)? $faYear: 0)) {
				$filter[] = "DATEPART(YEAR, h.date_applied-693596) >= {$faYear}";

				// set month filter
				if ($faMonth && (preg_match("/^\d+$/", $faMonth)? $faMonth: 0)) {
					$filter[] = "DATEPART(MONTH, h.date_applied-693596) >= {$faMonth}";
					$filter[] = "DATEPART(DAY, h.date_applied-693596) >= ".(preg_match("/^\d+$/", $faDate)? $faDate: 1);
				}
			}

			// set from apply year filter
			if ($taYear && (preg_match("/^20\d\d$/", $taYear)? $taYear: 0)) {
				$filter[] = "DATEPART(YEAR, h.date_applied-693596) <= {$taYear}";

				if ($taMonth && (preg_match("/^\d+$/", $taMonth)? $taMonth: 0)) {
					$filter[] = "DATEPART(MONTH, h.date_applied-693596) <= {$taMonth}";
					$filter[] = "DATEPART(DAY, h.date_applied-693596) <= ".(preg_match("/^\d+$/", $taDate)? $taDate: 31);
				}
			}

			// set box filter
			if ($boxID && (preg_match("/^\d+$/", $boxID)? $boxID: 0)) {
				// find the tax code in that box
				$q = mysqli_query($insightDBLink,"SELECT * FROM tblVATBox WHERE ID = {$boxID}");
				$box = mysqli_fetch_assoc($q);

				// clear resource
				mysqli_free_result($q);

				// retrieve the tax code
				$filter[] = "d.tax_code IN ('".preg_replace("/\s*\+\s*/i", "', '", $box["Formula"])."')";
			}

			// determine table
			$tName = explode(",", strtolower($aType));

			// determine whether search all table
			if ($tName[0] == "all") {
				// unify the field name
				$currency = "curCode";
				$amount = "amt";
				$vendor = "vendorCode";
				$upTable = [substr($tName[0], 0, 2)."inpchg", substr($tName[0], 0, 2)."inpcdt"];

				// calibrate sort by
				switch ($sort) {
					case "h.nat_cur_code":
					case "h.currency_code":
						$sort = $currency; break;
					case "d.extended_price":
					case "d.amt_extended":
						$sort = $amount; break;
					case "d.tax_code":
						$sort = "d.tax_code $order, h.doc_ctrl_num"; break;
					case "h.doc_ctrl_num":
						$sort = "h.doc_ctrl_num $order, d.tax_code"; break;
					default: break;
				}

				// prepare sql statement
				$from = "FROM (
					SELECT 'v' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["apvohdr"]: ($sort == $amount? $fieldMap["amount"]["apvodet"]: $sort))." $order) row,
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["apvohdr"]} {$fieldMap["currency"][$fieldMap["currency"]["apvohdr"]]}, h.rate_home, 
						{$fieldMap["vendor"]["apvohdr"]} {$fieldMap["vendor"][$fieldMap["vendor"]["apvohdr"]]}, 
						SUM({$fieldMap["amount"]["apvodet"]}) sum, SUM({$fieldMap["amount"]["apvodet"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..apvohdr h INNER JOIN btn{$r["CoCode"]}..apvodet d ON h.trx_ctrl_num = d.trx_ctrl_num ".(count($filter)? "WHERE ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["apvohdr"]}, h.rate_home, {$fieldMap["vendor"]["apvohdr"]} 
					".($wup? "UNION ALL 
					SELECT 'v' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["apinpchg"]: ($sort == $amount? $fieldMap["amount"]["apinpcdt"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["apinpchg"]} {$fieldMap["currency"][$fieldMap["currency"]["apinpchg"]]}, h.rate_home, 
						{$fieldMap["vendor"]["apinpchg"]} {$fieldMap["vendor"][$fieldMap["vendor"]["apinpchg"]]}, 
						SUM({$fieldMap["amount"]["apinpcdt"]}) sum, SUM({$fieldMap["amount"]["apinpcdt"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..apinpchg h INNER JOIN btn{$r["CoCode"]}..apinpcdt d ON h.trx_ctrl_num = d.trx_ctrl_num 
					WHERE h.trx_type = 4091 ".(count($filter)? "AND ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["apinpchg"]}, h.rate_home, {$fieldMap["vendor"]["apinpchg"]} 
					": "")."UNION ALL 
					SELECT 'd' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["apdmhdr"]: ($sort == $amount? $fieldMap["amount"]["apdmdet"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["apdmhdr"]} {$fieldMap["currency"][$fieldMap["currency"]["apdmhdr"]]}, h.rate_home, 
						{$fieldMap["vendor"]["apdmhdr"]} {$fieldMap["vendor"][$fieldMap["vendor"]["apdmhdr"]]}, 
						SUM({$fieldMap["amount"]["apdmdet"]}) sum, SUM({$fieldMap["amount"]["apdmdet"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..apdmhdr h INNER JOIN btn{$r["CoCode"]}..apdmdet d ON h.trx_ctrl_num = d.trx_ctrl_num ".(count($filter)? "WHERE ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["apdmhdr"]}, h.rate_home, {$fieldMap["vendor"]["apdmhdr"]} 
					".($wup? "UNION ALL 
					SELECT 'd' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["apinpchg"]: ($sort == $amount? $fieldMap["amount"]["apinpcdt"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["apinpchg"]} {$fieldMap["currency"][$fieldMap["currency"]["apinpchg"]]}, h.rate_home, 
						{$fieldMap["vendor"]["apinpchg"]} {$fieldMap["vendor"][$fieldMap["vendor"]["apinpchg"]]}, 
						SUM({$fieldMap["amount"]["apinpcdt"]}) sum, SUM({$fieldMap["amount"]["apinpcdt"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..apinpchg h INNER JOIN btn{$r["CoCode"]}..apinpcdt d ON h.trx_ctrl_num = d.trx_ctrl_num 
					WHERE h.trx_type = 4092 ".(count($filter)? "AND ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["apinpchg"]}, h.rate_home, {$fieldMap["vendor"]["apinpchg"]} 
					": "")."UNION ALL 
					SELECT 'i' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["artrx"]: ($sort == $amount? $fieldMap["amount"]["artrxcdt"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["artrx"]} {$fieldMap["currency"][$fieldMap["currency"]["artrx"]]}, h.rate_home, 
						{$fieldMap["vendor"]["artrx"]} {$fieldMap["vendor"][$fieldMap["vendor"]["artrx"]]}, 
						SUM({$fieldMap["amount"]["artrxcdt"]}) sum, SUM({$fieldMap["amount"]["artrxcdt"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..artrx h INNER JOIN btn{$r["CoCode"]}..artrxcdt d ON h.trx_ctrl_num = d.trx_ctrl_num 
					WHERE h.trx_type = 2031 ".(count($filter)? "AND ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["artrx"]}, h.rate_home, {$fieldMap["vendor"]["artrx"]} 
					".($wup? "UNION ALL 
					SELECT 'i' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["arinpchg"]: ($sort == $amount? $fieldMap["amount"]["arinpcdt"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["arinpchg"]} {$fieldMap["currency"][$fieldMap["currency"]["arinpchg"]]}, h.rate_home, 
						{$fieldMap["vendor"]["arinpchg"]} {$fieldMap["vendor"][$fieldMap["vendor"]["arinpchg"]]}, 
						SUM({$fieldMap["amount"]["arinpcdt"]}) sum, SUM({$fieldMap["amount"]["arinpcdt"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..arinpchg h INNER JOIN btn{$r["CoCode"]}..arinpcdt d ON h.trx_ctrl_num = d.trx_ctrl_num 
					WHERE h.trx_type = 2031 ".(count($filter)? "AND ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["arinpchg"]}, h.rate_home, {$fieldMap["vendor"]["arinpchg"]} 
					": "")."UNION ALL 
					SELECT 'c' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["artrx"]: ($sort == $amount? $fieldMap["amount"]["artrxcdt"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["artrx"]} {$fieldMap["currency"][$fieldMap["currency"]["artrx"]]}, h.rate_home, 
						{$fieldMap["vendor"]["artrx"]} {$fieldMap["vendor"][$fieldMap["vendor"]["artrx"]]}, 
						SUM({$fieldMap["amount"]["artrxcdt"]}) sum, SUM({$fieldMap["amount"]["artrxcdt"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..artrx h INNER JOIN btn{$r["CoCode"]}..artrxcdt d ON h.trx_ctrl_num = d.trx_ctrl_num 
					WHERE h.trx_type = 2032 ".(count($filter)? "AND ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["artrx"]}, h.rate_home, {$fieldMap["vendor"]["artrx"]} 
					".($wup? "UNION ALL 
					SELECT 'c' type, ROW_NUMBER() OVER (ORDER BY ".($sort == $currency? $fieldMap["currency"]["arinpchg"]: ($sort == $amount? $fieldMap["amount"]["arinpcdt"]: $sort))." $order) row, 
						d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, 
						h.date_applied, {$fieldMap["currency"]["arinpchg"]} {$fieldMap["currency"][$fieldMap["currency"]["arinpchg"]]}, h.rate_home, 
						{$fieldMap["vendor"]["arinpchg"]} {$fieldMap["vendor"][$fieldMap["vendor"]["arinpchg"]]}, 
						SUM({$fieldMap["amount"]["arinpcdt"]}) sum, SUM({$fieldMap["amount"]["arinpcdt"]} * h.rate_home) sumHome, 
						DATEPART(YEAR, h.date_doc-693596) iyear, DATEPART(MONTH, h.date_doc-693596) imonth, DATEPART(DAY, h.date_doc-693596) iday, 
						DATEPART(YEAR, h.date_applied-693596) ayear, DATEPART(MONTH, h.date_applied-693596) amonth, DATEPART(DAY, h.date_applied-693596) aday 
					FROM btn{$r["CoCode"]}..arinpchg h INNER JOIN btn{$r["CoCode"]}..arinpcdt d ON h.trx_ctrl_num = d.trx_ctrl_num 
					WHERE h.trx_type = 2032 ".(count($filter)? "AND ".implode(" AND ", $filter): "")."
					GROUP BY d.tax_code, h.doc_ctrl_num, h.trx_ctrl_num, h.doc_desc, h.date_doc, h.date_applied, {$fieldMap["currency"]["artrx"]}, h.rate_home, {$fieldMap["vendor"]["artrx"]} 
				": "").") t";

				// find the total number of record
				$q = sqlsrv_query($conn, "SELECT COUNT(*) count $from WHERE tax_code NOT LIKE '%_T%'");
				$c = sqlsrv_fetch_array($q);
				$count[] = $c["count"];

				// clear resource
				sqlsrv_free_stmt($q);

				// find the number of record
				$q = sqlsrv_query($conn, "SELECT * $from WHERE tax_code NOT LIKE '%_T%' AND row > {$start} AND row <= ".(intval($start)+$rpp), [], ["Scrollable" => 'static']);
				$count[] = sqlsrv_num_rows($q);

				// clear resource
				sqlsrv_free_stmt($q);

				// find the record
				$sql = "SELECT * $from WHERE row > {$start} AND row <= ".(intval($start)+$rpp)." ORDER BY ".preg_replace("/[dh]\./i", "", $sort)." $order";
				$q = sqlsrv_query($conn, $sql);

				// close Epicor MS SQL connection
//				sqlsrv_close($conn);

				// build the table content
				$tr = Util::bt($conn, $q, $r["CoCode"]);

				// clear resource
				sqlsrv_free_stmt($q);
				sqlsrv_close($conn);
			}
			else {
				// set invoice type: invoice / credit note
				$tType = [($tName[0] == "artrx"? $tName[2]: 0), $tName[2]];

				// unify the field name
				$currency = $fieldMap["currency"][$tName[0]];
				$amount = $fieldMap["amount"][$tName[1]];
				$vendor = $fieldMap["vendor"][$tName[0]];
				$upTable = [substr($tName[0], 0, 2)."inpchg", substr($tName[0], 0, 2)."inpcdt"];

				// calibrate sort by
				switch ($sort) {
					case "h.nat_cur_code":
					case "h.currency_code":
						$sort = $currency; break;
					case "d.extended_price":
					case "d.amt_extended":
						$sort = $amount; break;
					case "d.tax_code":
						$sort = "d.tax_code $order, h.doc_ctrl_num"; break;
					case "h.doc_ctrl_num":
						$sort = "h.doc_ctrl_num $order, d.tax_code"; break;
					default: break;
				}

				// set select param
				$param = ["ROW_NUMBER() OVER (ORDER BY $sort $order) row", "d.tax_code", "h.doc_ctrl_num", "h.trx_ctrl_num", "h.doc_desc", "h.date_doc", "h.date_applied", $currency, "h.rate_home", $vendor, "SUM({$amount}) sum", "SUM({$amount} * h.rate_home) sumHome", "DATEPART(YEAR, h.date_doc-693596) iyear", "DATEPART(MONTH, h.date_doc-693596) imonth", "DATEPART(DAY, h.date_doc-693596) iday", "DATEPART(YEAR, h.date_applied-693596) ayear", "DATEPART(MONTH, h.date_applied-693596) amonth", "DATEPART(DAY, h.date_applied-693596) aday"];
				$unpostParam = ["ROW_NUMBER() OVER (ORDER BY $sort $order) row", "d.tax_code", "h.doc_ctrl_num", "h.trx_ctrl_num", "h.doc_desc", "h.date_doc", "h.date_applied", $fieldMap["currency"][$upTable[0]], "h.rate_home", $fieldMap["vendor"][$upTable[0]], "SUM({$fieldMap["amount"][$upTable[1]]}) sum", "SUM({$fieldMap["amount"][$upTable[1]]} * h.rate_home) sumHome", "DATEPART(YEAR, h.date_doc-693596) iyear", "DATEPART(MONTH, h.date_doc-693596) imonth", "DATEPART(DAY, h.date_doc-693596) iday", "DATEPART(YEAR, h.date_applied-693596) ayear", "DATEPART(MONTH, h.date_applied-693596) amonth", "DATEPART(DAY, h.date_applied-693596) aday"];

				$table = "btn{$r["CoCode"]}..{$tName[0]} h INNER JOIN btn{$r["CoCode"]}..{$tName[1]} d ON h.trx_ctrl_num = d.trx_ctrl_num";

				// create sql query
				$unionAll = " UNION ALL SELECT ".implode(", ", $unpostParam)." FROM btn{$r["CoCode"]}..{$upTable[0]} h INNER JOIN btn{$r["CoCode"]}..{$upTable[1]} d ON h.trx_ctrl_num = d.trx_ctrl_num WHERE h.trx_type = {$tType[1]}".(count($filter)? " AND ".implode(" AND ", $filter): "")." GROUP BY ".implode(", ", array_slice($unpostParam, 1, 9));
				$exportFrom = " FROM $table".($tType[0]? " WHERE h.trx_type = {$tType[0]}": "").(count($filter)? ($tType[0]? " AND ": " WHERE ").implode(" AND ", $filter): "")." GROUP BY ".implode(", ", array_slice($param, 1, 9)).($wup? $unionAll: "").") t";
				$from = "FROM (SELECT ".implode(", ", $param).$exportFrom;

				// find the total number of record
				$q = sqlsrv_query($conn, "SELECT COUNT(*) count $from WHERE tax_code NOT LIKE '%_T%'");
				$c = sqlsrv_fetch_array($q);
				$count[] = $c["count"];

				// clear resource
				sqlsrv_free_stmt($q);

				// find the number of record
				$q = sqlsrv_query($conn, "SELECT * $from WHERE tax_code NOT LIKE '%_T%' AND row > {$start} AND row <= ".(intval($start)+$rpp), [], ["Scrollable" => 'static']);
				$count[] = sqlsrv_num_rows($q);

				// clear resource
				sqlsrv_free_stmt($q);

				// find the record
				$sql = "SELECT '{$fieldMap["type"][$tName[0].$tName[2]]}' type, * ".$from." WHERE row > {$start} AND row <= ".(intval($start)+$rpp)." ORDER BY ".preg_replace("/[dh]\./i", "", $sort)." ".$order;
				$q = sqlsrv_query($conn, $sql);

				// close Epicor MS SQL connection
//				sqlsrv_close($conn);

				// build the table content
				$tr = Util::bt($conn, $q, $r["CoCode"]);

				// clear resource
				sqlsrv_free_stmt($q);
				sqlsrv_close($conn);
			}
		}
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
			<th class="sort" name="h.trx_ctrl_num"><div style="width:115px;">TRX #'.Util::so($sort, $order, "h.trx_ctrl_num").'</div></th>
			<th class="sort" name="d.tax_code"><div style="width:100px;">Tax Code'.Util::so((!str_contains($sort, "d.tax_code")? "": "d.tax_code"), $order, "d.tax_code").'</th>
			<th class="sort" name="h.doc_ctrl_num"><div style="width:100px;">Invoice #'.Util::so((!str_contains($sort, "h.doc_ctrl_num")? "": "h.doc_ctrl_num"), $order, "h.doc_ctrl_num").'</div></th>
			<th name="h.doc_desc">Description</th>
			<th class="sort" name="h.date_doc"><div style="width:100px;">Doc. Date'.Util::so($sort, $order, "h.date_doc").'</div></th>
			<th class="sort" name="h.date_applied"><div style="width:100px;">App. Date'.Util::so($sort, $order, "h.date_applied").'</div></th>
			<th name="'.$currency.'">Currency'.Util::so($sort, $order, $currency).'</th>
			<th name="'.$amount.'">Amount'.Util::so($sort, $order, $amount).'</th>
			<th name="'.$currency.'" style="text-align:right;">Home<br/>Currency'.Util::so($sort, $order, $currency).'</th>
			<th name="'.$amount.'" style="text-align:right;">Home<br/>Amount'.Util::so($sort, $order, $amount).'</th>
			<th style="text-align:right;">Tax Amount</th>
			<th style="text-align:right;">Calculated<br/>Tax Amount</th>
			<th style="text-align:right;">Reverse Tax<br/>Amount</th>
			<th style="text-align:right;">Non-deduct.<br/>Amount</th>
			<th class="noFix">
				<form action="TaxReport.php?export=xls" onsubmit="return setExport();" target="_blank" method="post">
					<input type="hidden" name="exportSql" value="'.($tName[0] == "all"? "SELECT * ".preg_replace("/[\r\n\t]/", "", $from)." ORDER BY ".preg_replace("/[dh]\./i", "", $sort)." $order": "SELECT '".$fieldMap["type"][$tName[0].$tName[2]]."' type, * FROM (SELECT ".implode(", ", $param).$exportFrom." ORDER BY ".preg_replace("/[dh]\./i", "", $sort)." ".$order).'"/>
					<input type="hidden" name="filename" value="VAT'.($fromYear? " ".$fromYear." ".Util::im($fromMonth): "").($boxID? " ".$boxID:"").'"/>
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
			<th class="sort" name="h.trx_ctrl_num"><div style="width:75px;">TRX #'.Util::so($sort, $order, "h.trx_ctrl_num").'</div></th>
			<th class="sort" name="d.tax_code"><div style="width:95px;">Tax Code'.Util::so($sort, $order, "d.tax_code").'</div></th>
			<th class="sort" name="h.doc_ctrl_num"><div style="width:75px;">INV #'.Util::so($sort, $order, "h.doc_ctrl_num").'</div></th>
			<th class="sort" name="h.date_doc"><div style="width:100px;">Doc. Date'.Util::so($sort, $order, "h.date_doc").'</div></th>
			<th class="sort" name="h.date_applied"><div style="width:100px;">App. Date'.Util::so($sort, $order, "h.date_applied").'</div></th>
			<th name="'.$currency.'"><div style="width:90px;">Currency'.Util::so($sort, $order, $currency).'</div></th>
			<th name="'.$amount.'"><div style="width:85px;">Amount'.Util::so($sort, $order, $amount).'</div></th>
			<th name="'.$currency.'"><div style="width:90px;">Home Currency'.Util::so($sort, $order, $currency).'</div></th>
			<th name="'.$amount.'"><div style="width:85px;">Home Amount'.Util::so($sort, $order, $amount).'</div></th>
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