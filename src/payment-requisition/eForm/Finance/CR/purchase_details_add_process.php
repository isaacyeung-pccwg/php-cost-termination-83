<?php 
	include_once('purchase_details_common.php');
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");

$totalRecords = _request_function('totalRecords');
$ChqReqID = _request_function('ChqReqID');
$delRecords = _request_function('delRecords');
$postMethod = _request_function('postMethod');

	if ($_POST) {
		$jsCalling = new jsCalling();

		$arrayIndex = 0;
		//Initialize array
		$tmpArray['RowNum'] = [];
		$tmpArray['Roles'] = [];
		$tmpArray['Region'] = [];
		$tmpArray['Segment'] = [];
		$tmpArray['ProductID'] = [];
		for ($i=1;$i<=$totalRecords;$i++) {

			$arrayIndex++;

			//Put all result into Array
			array_push($tmpArray['RowNum'],$i);
${'role'.$i} = $_POST["role".$i] ?? "";
			array_push($tmpArray['Roles'],${'role'.$i});
${'region'.$i} = $_POST["region".$i] ?? "";
			array_push($tmpArray['Region'],${'region'.$i});
${'segment'.$i} = $_POST["segment".$i] ?? "";
			array_push($tmpArray['Segment'],${'segment'.$i});
${'productid'.$i} = $_POST["productid".$i] ?? "";
			array_push($tmpArray['ProductID'],${'productid'.$i});


		} 
		echo $ChqReqID;
	if ($postMethod == "serverSideSaving") {
	
			$preChk = ConfirmUpdateRow($tmpArray, $delRecords, $ChqReqID);
			if ($preChk) {
				$jsCalling->alert($preChk);
			}
			else {
				return; //Success
			}
		}
	}
	

