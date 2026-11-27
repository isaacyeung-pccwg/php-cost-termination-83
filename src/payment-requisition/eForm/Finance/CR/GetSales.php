<?php 

  $GpsAuth = NULL;
  include_once(getenv("INSIGHT_CONFIG"));
  include_once($insight_phpInc_path . "/encrypt.inc.php");
  include_once($insight_phpInc_path . "/auth.inc.php");
  include_once($insight_phpInc_path . "/function.inc.php");
  include_once("CR_Common.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
 
$FormName = _request_function('FormName');
$FieldName = _request_function('FieldName');
$ID = _request_function('ID');
$CoEntities = _request_function('CoEntities');
$search_all = _request_function('search_all');
$CustName_str = _request_function('CustName_str');
$CustName = _request_function('CustName');
  
  //echo "<br>Type=".$Type;
  
  //modified by karen 2005-05-25
  
  //Get active SignedCO
  $SQL="SELECT SignedCo, CoName FROM tblCo_Entities WHERE CoCode='$CoEntities'";
 // echo $SQL;
  $sco_res=mysqli_query($insightDBLink,$SQL);
  $sco_row=mysqli_fetch_object($sco_res);
  $SignedCo=$sco_row->SignedCo;
  $CoName=$sco_row->CoName;
  
//  echo "<BR>signedco=".$SignedCo;
  
  $Six_Months_Ago=date("Y-m-d",mktime(0,0,0,date("m")-6,date("d"),date("Y")));
 // echo "<BR>".$Six_Months_Ago;
  
  if($SignedCo && ($CustName_str || $search_all=='1')){
  	
  	//Create array for customer
  	$SQL="SELECT ID, CustomerName, CoAddress,
  		ContactPerson, ContactNo 
  		FROM tblCustomer 
  		ORDER By ID
  		";
  	$res=mysqli_query($insightDBLink,$SQL);
  	while($row=mysqli_fetch_object($res)){
  		$CustID=$row->ID;
  		$Cust[$CustID]['CustomerName']=$row->CustomerName;
  		$Cust[$CustID]['CoAddress']=$row->CoAddress;
  		$Cust[$CustID]['ContactPerson']=$row->ContactPerson;
  		$Cust[$CustID]['ContactNo']=$row->ContactNo;
  	}
  	
  	//modified by karen 2008-10-29 - do partial customer search
  	 if($CustName_str) {
        	$CustName_str=trim($CustName_str);
        	$where_cust_sql=" and CustomerName like '%$CustName_str%'";  
        }else{
        	$where_cust_sql="";
        }//end if-else
        
  	//modified by karen 2008-09-17 show terminated SR for passed 6 months also.
  	//modified by karen 2008-10-29 - add where condition on customername
  	$SQL="SELECT  
     		tblSale.ID,
     		tblSale.CircuitPrefix,
     		tblSale.CircuitID,
     		tblSale.ProductID,
     		tblSale.CustomerID,
     		tblSale.siteserial,
     		tblSale.serviceid,
     		tblSale.serviceserial,
     		tblSale.SignedBDM,
     		tblCustomer.CustomerName,
     		tblSaleStatus.StatusName
     		FROM tblSale, tblSaleStatus, tblCustomer
     		WHERE 
     		(tblSale.SaleStatusID!='LD' && tblSale.SaleStatusID!='PP' && tblSale.SaleStatusID!='HP' && 
     		tblSale.SaleStatusID!='CA' && tblSale.SaleStatusID!='DR' && (tblSale.TermD='0000-00-00' || tblSale.TermD>='$Six_Months_Ago')) AND
     		tblSaleStatus.ID=tblSale.SaleStatusID AND
     		tblCustomer.ID=tblSale.CustomerID 
     		$where_cust_sql
     		ORDER BY CustomerName ASC, CircuitID DESC";
 
 	//echo $SQL;
    
   	$result=mysqli_query($insightDBLink,$SQL);
   
 }
  
?>


<HTML>
<meta http-equiv='content-type' content='text/html;charset=BIG5'>
<LINK REL="STYLESHEET" TYPE="text/css" HREF="/mainStyle.css">
<HEAD><TITLE>Sales Record Selection</TITLE></HEAD>
<BODY BGCOLOR=#ffffff TOPMARGIN=0 LEFTMARGIN=0 MARGINWIDTH=0 MARGINHEIGHT=0>
<?php  //start - modified by karen 2008-10-29 - do partial search ?>
<script language="JavaScript" type="text/javascript">
<!--
String.prototype.trim = function () {
    return this.replace(/^\s*/, "").replace(/\s*$/, "");
}
</script>
<?php  //end - modified by karen 2008-10-29 - do partial search ?>

<script>

function setword(salesref, salesid){
  opener.document.<?php  echo $FormName ?>.<?php echo $FieldName?>.value = salesref;
  opener.document.<?php  echo $FormName ?>.<?php echo $ID?>.value = salesid;
  
  window.close();
}

<?php  //start - modified by karen 2008-10-29 - do partial search ?>
function go(){
	tmpCustName=SelectForm.CustName_str.value;
	tmpCustName=tmpCustName.trim();
	
	if(tmpCustName==''){
		alert("Please input customer name!");
	}else{
		this.SelectForm.submit();
	}
	
}

function SearchAll(){
	if(window.confirm('Are you sure to load all customers? It will take you longer time to get the list.')){
  		SelectForm.CustName_str.value='';
  		SelectForm.search_all.value='1';
  		this.SelectForm.submit();
      	}
}
<?php  //end - modified by karen 2008-10-29 - do partial search ?>


</script>

<form name="SelectForm">

<?php   if($SignedCo){ ?>

<?php  //start - modified by karen 2008-10-29 - do partial search ?>
	<input type='hidden' name='search_all' value='<?php  echo $search_all; ?>'>
	<input type='hidden' name='FormName' value='<?php  echo $FormName; ?>'>
	<input type='hidden' name='FieldName' value='<?php  echo $FieldName; ?>'>
	<input type='hidden' name='ID' value='<?php  echo $ID; ?>'>
	<input type='hidden' name='CoEntities' value='<?php  echo $CoEntities; ?>'>
	
	<table border=0 width=650 cellpadding=0 cellspacing=0 align="center">
	<tr><td>&nbsp</td><td></td><td></td></tr>
	<tr>
	<td width='200'><font size='1'><b>Customer name:</b></font></td>
	<td width='300'>
		<input type='text' class='W200' name='CustName_str' size='10' value='<?php echo $CustName_str?>'>
		<input type='button' value='Go' onClick='javascript:go();' class='W50'>
	</td>
	<td width='150'>
		<input type='button' value='All Customers' onClick='javascript:SearchAll();' class='W100'>
	</td>
	</tr>
	<tr>
	<td colspan='3'>
		<font size='1'>
		Note: Enter all or part of the customer name. A few letters will display all SRs with those letters in customers names. "All Customers" button will take much longer to load on the page.
		</font>
	</td>
	</tr>
	</table>
<?php  //end - modified by karen 2008-10-29 - do partial search ?>

  <?php  if($CustName_str || $search_all=='1'){ ?>
  <table border=0 width=600 cellpadding=0 cellspacing=0 align="center">
  <tr>
  <td>
  	<?php  href_index(); ?>
  </td>
  </tr>
  </table>
  <table border=0 width=600 cellpadding=0 cellspacing=0 align="center">
  <tr> 
      	<td class="THeader" width="200"  align="left"><font size=1>Customer</font></td>
      	<td class="THeader" width="100" align="left"><font size=1>Circuit</font></td>
      	<td class="THeader" width="50" align="left"><font size=1>Sales Record</font></td>
      	
      	<td class="THeader" width="50" align="left"><font size=1>Status</font></td>
  </tr>

  <?php 
 
//  $length=sizeof($CustName);
  
$i = 0;
  while($row=mysqli_fetch_object($result)){ 
  
  //for($i=0;$i<sizeof($CustName);$i++){
  	
  	$custID=$row->CustomerID;
    
     $Prev_CustName = $CustName;
     $tmp_cust = $Cust[$custID]['CustomerName'];
     $tmp_cust = str_replace("'","\'",$tmp_cust);
     $tmp_cust = str_replace('"',"\'",$tmp_cust);
     $CustName = $tmp_cust;
     
     $tmp_add = $Cust[$custID]['CoAddress'];
     $tmp_add = str_replace("'","\'",$tmp_add);
     $tmp_add = str_replace('"',"\'",$tmp_add);
     $tmp_add = str_replace("\r\n","\\n",$tmp_add);
     $CustAddress = $tmp_add;
     $CustContact = $Cust[$custID]['ContactPerson'];
     $CustTel = $Cust[$custID]['ContactNo'];
    
     $SignedBDM=$row->SignedBDM;
     
     //modified by karen 2007-09-04 7 region
     $SQL="SELECT StaffRegionID FROM tblReportingLevel where LoginName='$SignedBDM'";
     $bdm_res=mysqli_query($insightDBLink,$SQL);
     $bdm_row=mysqli_fetch_object($bdm_res);
     
     //modified by karen 2007-09-04 7 region
     $MainRegion=Find_StaffMainRegion($bdm_row->StaffRegionID); //file in /phpInc/function.inc.php
						
     if($row->CircuitID<0) $Circuit="to be assigned";
     else{
     		if($MainRegion!='CA' && $row->siteserial && $row->serviceid && $row->serviceserial) $FormatCircuit=formServiceID($row->CustomerID,$row->siteserial,$row->serviceid,$row->serviceserial);
		else $FormatCircuit=$row->CustomerID."-".$row->CircuitID."-".$row->CircuitPrefix;
     
    		$Circuit = $FormatCircuit;
     }
     
  	$SalesID=$row->ID;
     $SalesRef = "SR".sprintf("%06d",$SalesID);
     
     $pre_chr = strtoupper(substr($Prev_CustName, 0, 1));
  	$chr = strtoupper(substr($CustName, 0, 1));
  	
    if(($i%2)==0){
      echo "<TR bgcolor=#FFFFCC>";
    }
    else{
     echo "<TR bgcolor=#FFFFAA>";
    }
    
    echo "<TD height=20 width=200>";
    if ($pre_chr!=$chr) {
  		//echo "</table>";
  		echo "<A NAME='".$chr."'>";
  		//echo "<table border=1 width=600 cellpadding=0 cellspacing=0 align='center'>";
    }
    $tmp_cust = $CustName;
    $tmp_cust = str_replace("\'","'",$tmp_cust);
    
    $tmp_custcontact = $CustContact;
    $tmp_custcontact = str_replace("'","\'",$tmp_custcontact);
    
    echo "<font size=1>$tmp_cust</font></TD>
    <TD width=100 align='left'><font size=1>$Circuit</font></TD>
    <TD width=50 align='left'><font size=1>
    <a href=\"javascript:setword('$SalesRef','$SalesID')\">
    $SalesRef
    </A>
    </font></TD>
    
    <TD width=50 align='left'><font size=1>$row->StatusName</font></TD>
    ";
    echo "</TR>";
$i++;
  }//end while
  ?>
  </table>
  <?php  }//end if ?>
<?php  }else{ ?>
  <center><br><br><font size='2'>No SR listed under Company <b><?php echo $CoName?></b>!!</font>
<?php }//end if ($SignedCo)   ?>
</form>

</BODY></HTML>
