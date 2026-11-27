<?php 


include_once(getenv("INSIGHT_CONFIG"));




$SQL="SELECT InvCurrentStep from tblISInvoice where ID = '".$id."'";
$DBT1 = mysqli_query($insightDBLink,$SQL);
$DBTrow = mysqli_fetch_row( $DBT1);
$InvCurrentStep = $DBTrow[0];


//echo $CurrentStep;

if ($InvCurrentStep > 0) {
$InvCurrentStep = $InvCurrentStep + 1;
$query1 = "update tblISInvoice set InvCurrentStep = '".$InvCurrentStep."'  where ID = '".$id."'";

//echo $query1;
mysqli_query($insightDBLink,$query1);

}

 $redirect_url = "Location: payment.php?id=".$id."";
 //echo $redirect_url;
 header($redirect_url);

