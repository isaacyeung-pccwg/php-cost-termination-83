<?php 
$ModKey="STF";

	$GpsAuth = NULL;
	include_once(getenv("INSIGHT_CONFIG"));
	include_once($insight_phpInc_path . "/encrypt.inc.php");
	include_once($insight_phpInc_path . "/auth.inc.php");
	include_once($insight_phpInc_path . "/function.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
	
$ChqReqID = _request_function('ChqReqID');
$type = _request_function('type');

if ($type == "CheckInput"){

		$temp=0;
		$tempdate = date("Y-m-d");
		$query = mysqli_query($insightDBLink,"SELECT * from tblChqReq_Details 
			where ChqReqID=$ChqReqID and 
			(ChargeID=0 or RegionCode=0 or (ChargeID in (12, 85) and SalesID=0) or ChargeDesc='')");	
		if(!mysqli_num_rows($query)) {
			echo "";
		} else {
		$SQL="SELECT * from tblChqReq_Details where ChqReqID=$ChqReqID order by ID";
		$result=mysqli_query($insightDBLink,$SQL);
		$errorstr="Please input Purchase Details: \n";
		$i=0;
		while($row=mysqli_fetch_object($result)){
			$i++;
			if ($row->ChargeID==0) $errorstr.=$i.") Charge-Type\n";
			elseif (($row->ChargeID==12 or $row->ChargeID==85) and $row->SalesID==0) $errorstr.=$i.") Sales Record\n";
			elseif ($row->RegionCode==0) $errorstr.=$i.") RegionCode\n";
			elseif ($row->ChargeDesc=="") $errorstr.=$i.") Charge Description\n";
		}
		echo $errorstr;
		}
		//echo $SQL;
} else if ($type == "CheckSubmit"){

		$temp=0;
		$tempdate = date("Y-m-d");
		$SQL="SELECT count(*) as NumCount, sum(Amount) as SumAmount from tblChqReq_Details where ChqReqID=$ChqReqID";	
		$result=mysqli_query($insightDBLink,$SQL);
		$row=mysqli_fetch_object($result);
		$SumAmount=$row->SumAmount;
		if($row->NumCount > 0) {
			$query = mysqli_query($insightDBLink,"SELECT * from tblChqReq_Details  where ChqReqID=$ChqReqID and (RegionCode=0 or ChargeDesc='' or Amount=0)");	
			
			if(!mysqli_num_rows($query)) {
				$SQL="select InvoiceAmt from tblChqReq where ID=$ChqReqID";
				$result=mysqli_query($insightDBLink,$SQL);
				$row=mysqli_fetch_object($result);
				if ($SumAmount == $row->InvoiceAmt)
					echo "";
				else
					echo "Total amount ($SumAmount) should be the same as Invoice Amount ($row->InvoiceAmt)!";
			} else {
				$SQL="SELECT * from tblChqReq_Details where ChqReqID=$ChqReqID order by ID";
				$result=mysqli_query($insightDBLink,$SQL);
				$errorstr="Please input Purchase Details: \n";
				$i=0;
				while($row=mysqli_fetch_object($result)){
					$i++;
					if ($row->RegionCode==0) $errorstr.=$i.") RegionCode\n";
					elseif ($row->ChargeDesc=="") $errorstr.=$i.") Charge Description\n";
					elseif ($row->Amount==0) $errorstr.=$i.") Charge Amount\n";
				}
				echo $errorstr;

			} 
		} else echo "Please input Purchase Details";
}

