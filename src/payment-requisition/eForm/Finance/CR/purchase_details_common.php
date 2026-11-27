<?php 
	include_once(getenv("INSIGHT_CONFIG"));
	include($_SERVER["DOCUMENT_ROOT"]."/pctCommon/pct_common.inc.php");
	include_once($insight_phpInc_path . "/auth.inc.php");
global $insightDBLink;

function getRegionCode() {
global $insightDBLink;

	$tempRes["value"] = [];
	$tempRes["name"] = [];

	$SQL="SELECT RegionCode FROM tblRegionCode WHERE Active='1' ORDER by RegionCode ASC";
    $result=mysqli_query($insightDBLink,$SQL);
	while($row=mysqli_fetch_object($result)){
		array_push($tempRes["value"], $row->RegionCode);
		array_push($tempRes["name"], $row->RegionCode);			
	}
	
	return genOptionHTML($tempRes,false,false);
}

function genOptionHTML($optionArr,$all,$allSelected) {
	$finalRes .= '<option value=""> -- Please Select --</option>';
	if ($all) {
		$finalRes .= '<option '.($allSelected ? "selected=selected " : "").'value="ALL">-- ALL --</option>';
	}
	for ($i=0;$i<count($optionArr["name"]);$i++) {
		$finalRes .= '<option '.($optionArr["selected"][$i] ? "selected=selected " : "").'value="'.$optionArr["value"][$i].'">'.$optionArr["name"][$i].'</option>';
	}
	return $finalRes;
}

class jsCalling {
	function alert($alertMsg) {
		echo "<script>alert('".$alertMsg."')</script>";
	}
	function custom($function) {
		echo "<script>".$function."</script>";
	}
}

function ConfirmUpdateRow($tmpArray, $delRecords, $ChqReqID)
{
global $insightDBLink;
//print_r($tmpArray);
	//echo "Iris".$tmpArray['RowNum'];
	if ($delRecords !="")
	{
		$SQL="delete from tblChqReq_Details where ChqReqID = '$ChqReqID' and ID in ($delRecords)";
		echo $SQL;
		if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>Insert tblChqReq_Details error on row $row. SQL : ".$SQL."<br>";
	}
	for($i=0;$i<count($tmpArray['RowNum']);$i++)
	{
		if ($tmpArray['Region'][$i]=="" && $tmpArray['Segment'][$i]=="" && $tmpArray['Roles'][$i]=="")
			echo "<br>Delete Row";
		else
		{
			echo "<br>[".$tmpArray['Region'][$i]."][".$tmpArray['ProductID'][$i]."]";
			if ($tmpArray['ProductID'][$i] =="")
			{			
					$SQL="INSERT INTO tblChqReq_Details 
							SET ChqReqID='$ChqReqID',
							ChargeDesc=\"".$tmpArray['Segment'][$i]."\",
							Amount='".$tmpArray['Roles'][$i]."',
							RegionCode='".$tmpArray['Region'][$i]."'";	
					echo "<br>".$SQL."<br>";
					if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>Insert tblChqReq_Details error on row $row. SQL : ".$SQL."<br>";
			} else {
					$SQL="update tblChqReq_Details
							set ChargeDesc=\"".$tmpArray['Segment'][$i]."\",
							Amount='".$tmpArray['Roles'][$i]."',
							RegionCode='".$tmpArray['Region'][$i]."' where ChqReqID='$ChqReqID' and ID=".$tmpArray['ProductID'][$i];	
					echo "<br>".$SQL."<br>";
					if(!mysqli_query($insightDBLink,$SQL)) echo "<BR>Insert tblChqReq_Details error on row $row. SQL : ".$SQL."<br>";
			}
		}
	}

}
