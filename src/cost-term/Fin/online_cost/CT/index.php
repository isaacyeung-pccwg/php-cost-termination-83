<?php 
// $GpsAuth = "'TMA', 'TMB', 'TMC'";
// kriz 22315: merge group ID to PCA, PCB, PCC respectively
$GpsAuth = "'PCA', 'PCB', 'PCC'";

// include_once ('../../../../phpInc/config.inc.php');
// include ('../../../Lib/common.inc.php');

// include ('../../../../phpInc/encrypt.inc.php');
// include_once ('../../../../phpInc/auth.inc.php');
// include ('../../../../phpInc/function.inc.php');
include ('functions_ct.php');

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
#ITR44144 add permission for Verifier
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/auth.php");
include_once("common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/pct_common_helpers.php");
include_once($insight_helper_path . "/db_helpers.php");

/* Searching Setting */
global $s;
global $QPerTime;
global $insightDBLink;
global $PHP_AUTH_USER;
$s = _request_if_not_set($s, 's', 0);
$QPerTime = min(1 + $s, 100);
$debugmode = 0;
/* End */

foreach ( $_POST as $key => $value ) {
	${$key} = $value;
}

$pge_popselect = "PopSelect.php";
$query = mysqli_query ( $insightDBLink, "SELECT CodeValue AS value, Description as name FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND ActiveFlag = 1 ORDER BY Sequence" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$status_list [] = $value;
}

$query = mysqli_query ( $insightDBLink, "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'CostType' AND ActiveFlag = 1 ORDER BY Sequence" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$cost_type_list [] = $value;
}

$query = mysqli_query ( $insightDBLink, "SELECT ID as value, CASE WHEN Branch IS NULL THEN CoName ELSE concat(CoName, ' - ', Branch) END as name FROM tblRegisteredCo order by CoName" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$signed_co_list [] = $value;
}

$query = mysqli_query ( $insightDBLink, "Select ID as value, ID as name from tblSale where SaleStatusID in ('CL','IM','OP','PD','PR')" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$sr_no_list [] = $value;
}

$query = mysqli_query ( $insightDBLink, "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' AND ActiveFlag = 1 ORDER BY Sequence" );
while ( $value = mysqli_fetch_array ( $query, MYSQLI_ASSOC ) ) {
	$vendor_type_list [] = $value;
}

$role_type = ["requester", "buyer", "approver", "confirm", "view"];

global $nameList;
$nameList = getCTProcessorBuyerApproverList();

$requesterList = $nameList['PCC'];
$buyerList = $nameList['PCB'];
$approverList = $nameList['PCA'];

?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Termination Request Searching Page</title>
<script type="text/javascript" src="../../../MochiKit.js"></script>
<script type="text/javascript" src="../../../common.js"></script>
<!-- <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css"> -->
<link rel="stylesheet" type="text/css" href="mainStyle.css">
<script>
var cur_role = 0;
var role_type = ['<?php echo implode("','", $role_type) ?>'];

function ShowSel(file, width){
	width = width ? width: 800;
	var height = 600;
	var status = 0;
	var scroll = 1;
	window.open(file,'',"toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0");
}

function role_lighting(n) { 
	for(var i=0, o; o=role_type[i]; i++) { 
	  if($(o + '_1')) {
		$(o + '_1').style.display = n == i || cur_role == i ? "" : "none";
		$(o + '_2').style.display = n == i || cur_role == i ? "none" : "";
	  }
	}
}

function restore(){
	for(var i=0, o; o=role_type[i]; i++) {
		if($(o) && cur_role == i)	$(o).value = '<?php echo $PHP_AUTH_USER ?>';
	}
	if (cur_role == 3) {
		$('requester').value = '<?php echo $PHP_AUTH_USER?>';
	}
}

function vendorList(k) {
	$('vendor_name').length = 0;
	$('vendor_name').options[0] = new Option('ALL', '');
	var d = loadJSONDoc('<?php echo $insight_lib_url ?>/respone.php?p=indexvendor&type='+k);
	var readdata = function (data) {
		var i = 1;
		forEach(data.data, function (data) {
			$('vendor_name').options[i++] = new Option(data.name, data.value);
		});
	};
	d.addCallback(readdata);
}

function renewVendorList(k) {
	var d = loadJSONDoc('<?php echo $insight_lib_url ?>/respone.php?p=indexvendor&type='+k);
	d.addCallback(function (data) {
		var i = 1;
		var temp = '<select class="fat" name="vendor_name" id="vendor_name"><option value="">ALL</option>';
		forEach(data.data, function (data) {
			temp += '<option value="' + data.value + '">' + data.name + '</option>';
		});
		$("VendorList").innerHTML = temp + '</select>';
		return data;
	});
	return d;	
}

function showVendorSearch(val) {
	$('vendor_name').value = '';
	$('VendorName').value = '';
	if (val) {
		$('VendorSearch').style.display = '';
	} else {
		$('VendorSearch').style.display = 'none';
	}
}

function setVendor(data) {
	$('vendor_type').value = data['vendor_type'];
	$('vendor_name').value = data['EpicorCode'];
	$('VendorName').value = data['CoName'];
}

function my_action() {

this.document.Input.myaction.value = "1";
	switch(cur_role) {
		case 0:
			$('current_step').value = "1,7";
			break;
		case 1:
			$('current_step').value = "2,4,8,10";
			break;
		case 2:
			$('current_step').value = "3,9";
			break;			
		case 3:
			$('current_step').value = "5";
			break;				
	}
	if($(role_type[cur_role])) $(role_type[cur_role]).value =  '<?php echo $PHP_AUTH_USER ?>';
	searchResult(0);
}

var loadingqry;
var timer;
var rNum = 1;
function role_selection(n) { 
	if($(role_type[cur_role])) $(role_type[cur_role]).value = "";
	if (cur_role == 3) $('requester').value = '';
	cur_role = n; 
	$('cur_role').value = n;
	for(var i=0, o; o=role_type[i]; i++) {
		// if($(o + "_title")) $(o + "_title").style.visibility = cur_role == i ? "hidden" : "";
		// if($(o + "_data")) 	$(o + "_data").style.visibility = cur_role == i ? "hidden" : "";
		if($(o) && cur_role == i)			$(o).value = '<?php echo $PHP_AUTH_USER ?>';
		
	} 
	if (cur_role == 3) {
		// $('requester_title').style.visibility = 'hidden';
		// $('requester_data').style.visibility = 'hidden';
		$('requester').value = '<?php echo $PHP_AUTH_USER ?>';
	}
	$('myAction').disabled = (cur_role == 4 || loadingqry);
	role_lighting(cur_role);
	stopSearch();
	$('resultShow').innerHTML = "";
	document.Input.newrequest.style.display = cur_role > 0 ? "none" : ""; 
	document.Input.myAction.style.display = cur_role == 4 ? "none" : ""; 
}

function stopSearch() {
	$('loading').style.display = "none";
	$('searchStop').disabled = true;
	$('searchStart').disabled = false;
	$('myAction').disabled = (cur_role == 4);
	$('current_step').value = "";
	loadingqry = null;
	if(timer) clearTimeout(timer);
	
	return false;
}
function containnum(q) {
	q = q.replace(/\D/g,'');
	if (q == '') {
		return false;
	}else {
		return true;
	}
}
function checkSubmit() {
	this.document.Input.myaction.value = '0';

	var flag = false;
	var m = [$('cost_type'),$('signed_co'),$('vendor_type'),$('vendor_name'),$('sr_no'),$('project_no'),$('cost_item_id'),$('ct_id'),$('po_no'),
			$('status'),$('buyer'),$('approver'),$('requester'),$('usn')]; 
	for(var i=0,o;o=m[i];i++) {
		// if (cur_role == 0) {
		if(o.value ) flag = true; 
		// } else {
			// if(o.value && o != $(role_type[cur_role])) flag = true; 
		// }
	}
	var checknumcandidate = [$('sr_no'),$('project_no'),$('cost_item_id'),$('ct_id'),$('po_no')]; 
	var checknummessage = ['SR Num','Project No','Cost Item ID','CT ID','PO Number']; 
	for(var i=0,o;o=checknumcandidate[i];i++) {
		if(o.value ) {
			if (!containnum(o.value)) {
				alert(checknummessage[i]+" contains no digit.");
				stopSearch();
				return false;
			}
		}
	}
	if(!flag) {
		alert("Please specify at least one searching condition.");
		stopSearch();
		return false;
	} else return searchResult(0);
}

function flush(data) {
	var newdesc = TD(null);
	newdesc.innerHTML = data.desc;
	var row = 
		TR(rNum%2 ? {'class':'TEven'} : {}, 
			TD(null, A({'href':'#', 'style':'cursor: pointer', 'onclick':'openWindowWithPost("CostRequest.php", "'+data.ID+'", ["ID","viewmode"], ['+data.ID+', '+(data.cur_role == 4? '1' : '0') + '])'}, data.CTID)), 
			TD(null, data.requester), 
			TD(null, data.cost_type), 
			//TD(null, data.vendor_type), 
			TD(null, data.vendor_name), 
			newdesc, 
			TD(null, data.po_no), 
			TD(null, data.currency), 
			TD(null, data.total_amt), 
			TD(null, data.total_amt_usd), 
			TD(null, data.approver), 
			TD(null, data.processor), 
			TD(null, data.status)
		);
	$('resultTbody').appendChild(row);
	rNum++;
}
			
function searchResult(s) {
	
	if(!s)	{
		$('loading').style.display = "";
		loadingqry = queryString({
							'cost_type':$('cost_type').value,
							'vendor_type':$('vendor_type').value,
							'po_no':$('po_no').value,
							'sr_no':$('sr_no').value,
							'usn':$('usn').value,
							'vendor_name':$('vendor_name').value,
							'status':$('status').value,
							'ct_id':$('ct_id').value,
							'project_no':$('project_no').value,
							'requester':$('requester').value,
							'buyer':$('buyer').value,
							'approver':$('approver').value,
							'cost_item_id':$('cost_item_id').value,
							'signed_co':$('signed_co').value,
							'current_step':$('current_step').value,
							'myaction':$('myaction').value,
							'cur_role':cur_role
						});
		$('resultShow').innerHTML = "";
		var resultTable = TABLE({'id':'resultTable'}, 
								THEAD(null,
									TR({'class':'THeader'}, 
										TD({'width':'100px'}, 'CT ID'), 
										TD(null, 'Requester'), 
										TD(null, 'Cost Type'), 
										//TD(null, 'Vendor Type'), 
										TD(null, 'Vendor Name'), 
										TD(null, 'CI Desc'), 
										TD(null, 'Po Num'), 
										TD(null, 'Curr'), 
										TD(null, 'Total Amt'), 
										TD(null, 'Total Amt (USD)'), 
										TD(null, 'Approver'), 
										TD(null, 'Processor'), 
										TD(null, 'Status')
								)
								), TBODY({'id':'resultTbody'})
							);
		$('resultShow').appendChild(resultTable);
		$('searchStop').disabled = false;
		$('searchStart').disabled = true;
		$('myAction').disabled = true;
		rNum = 0;
	}
	
	if(!loadingqry) return stopSearch();  //alert('index.php?action=search&s='+s+'&' + loadingqry);
	//var d = loadJSONDoc('index.php?action=search&s='+s+'&' + loadingqry);
	var d = loadJSONDoc('inc_search.php?action=search&s='+s+'&' + loadingqry); 
	d.addCallback(function (data) { 
		$('sql').innerHTML = data.sql;
		
		// var needagain = data.data.length ? true : false;
		if(!data.data.length && !s)  {
			$('resultTbody').appendChild(TR(null, TD({'colspan':12, 'style':'text-align:center'}, "No record avaliable!")));
		} else {
			forEach(data.data, flush);	
		}
		// if(needagain) timer = setTimeout("searchResult("+rNum+");", 10);
		// else stopSearch();
		stopSearch();
    });
	
	d.addErrback(function (data) { 
		<?php if($debugmode) { ?>alert(data); <?php } ?>
	});
	return false;
}


</script>
<style>
*{word-wrap:break-word;}
input,textarea,select,button{color:#000; }
input,select,button{ padding:0; }
body,ul,li,dl,dd,p,h1,h2,h3,h4,h5,h6,form,fieldset{margin:0;padding:0;}
h1,h2,h3,h4,h5,h6{font-size:1em;}
ul li{list-style:none;}
a{text-decoration:none;color:#00204E;}
a:hover{text-decoration:underline;}
a img{border:none;}
em,cite,strong,th{text-align:left;font-style:normal;}
table{empty-cells:show;border-collapse:collapse; }
th{font-weight:400;}


#wrap { width: 100%; }


#role_nav { margin: 20px auto; width: 650px; clear: both; height: 20px; text-align: center; padding: 0; }
#role_nav li { float: left; cursor: pointer; margin: 0; padding: 0;}


#searchbox { background: #BDD6DD; clear: both; height: 135px; width: 1000px; border: 1px solid #99F; }
#searchoptions dt, #searchbox dd { float: left; margin: 2px; padding: 0;  height: 21px; border: 1px solid #BDD6DD;  overflow: hidden;}
#searchoptions dt { width: 95px; text-align: left;}


#searchoptions select.col1 { width: 165px; }
#searchoptions dd.col1 { width: 170px; }
#searchoptions input.col1 { width: 140px; }

#searchoptions select.fat { width: 350px; }
#searchoptions dd.fat { width: 350px; }

#searchoptions select.people { width: 150px; }
#searchoptions dd.people { width: 150px; }

#searchoptions dd.col2 { width: 100px; }
#searchoptions input.col2 { width: 90px; }

#searchoptions dd.col3 { width: 141px; }
#searchoptions select.col3 { width: 141px; }
#searchoptions input.col3 { width: 135px; }

#searchBTN {float: right; width: 250px; margin: 5px 0; }
#searchBTN input { font-size: 8px; }

#resultShow #resultTable { margin: 20px 0; background: #FFF; clear: both; height: 110px; width: 1000px; border: 1px solid #99F; }
#resultTable tr { height: 24px; }
#resultTable td { border: 1px solid #FFF; }

#loading { color: #888; }
#loading img { vertical-align: middle }

#sql { position: absolute; top: 0; right: 0; border: 1px solid #000; width: 400px; background: #FFF; }
#sql { position: absolute; top: 0; right: 0; border: 1px solid #000; width: 400px; background: #FFF; }
</style>

</head>
<body>
	<center>
		<div id="wrap">

			<div id="role_nav">
				<ul onmouseout="role_lighting(-1)">
<?php
global $role_type;
foreach($role_type as $key => $value): { ?>
<?php if ($value != "approver") { ?>
<li id="<?php echo $value?>_1" <?php echo ($key ? 'style="display: none"' : '') ?>
						onmouseover="role_lighting(<?php echo $key ?>)"
						onclick="role_selection(<?php echo $key ?>)"><img src="<?php echo $value?>.gif" />
					</li>
					<li id="<?php echo $value?>_2" <?php echo (!$key ? 'style="display: none"' : '')?>
						onmouseover="role_lighting(<?php echo $key ?>)"
						onclick="role_selection(<?php echo $key ?>)"><img src="<?php echo $value ?>_off.gif" />
					</li>
<?php } ?>
<?php }endforeach; ?>
</ul>
			</div>
			<div id="searchbox">
				<div id="searchoptions">
					<form name="Input" id="Input" onsubmit="return checkSubmit();">
						<input type="hidden" name="myaction" value="" id="myaction"> <input
							name="current_step" id="current_step" type="hidden" value=""> <input
							name="cur_role" id="cur_role" type="hidden" value="0">
						<dt>Cost Type</dt>
						<dd class="col1">
							<select class="col1" name="cost_type" id="cost_type" />
							<option value="">ALL</option>
	<?php
	global $cost_type_list;
	foreach($cost_type_list as $value): { ?>
	<option value="<?php echo $value['value']?>"><?php echo $value['name'] ?></option>
	<?php } endforeach; ?> 
	</select>
						</dd>
						<dt>Signed Co</dt>
						<dd class="fat">
							<select class="fat" name="signed_co" id="signed_co">
								<option value="">ALL</option>
			<?php
			global $signed_co_list;
			 foreach($signed_co_list as $value): { ?>
				<option value="<?php echo $value["value"] ?>"><?php echo $value["name"] ?></option>
			<?php } endforeach; ?> 
		</select>
						</dd>
						<dt id="requester_title" >Requester</dt>
						<dd id="requester_data"  class="people">
							<select name="requester" id="requester"
								value="<?php echo $PHP_AUTH_USER?>" class="people" />
							<option value="" selected="selected">ALL</option>
	<?php //foreach($name_list['PCC'] as $value) { 
		global $requesterList;
		foreach($requesterList as $value): { ?>
	<option value="<?php echo $value['value']?>"
								<?php echo ($value['value'] == $PHP_AUTH_USER ? "selected=\"selected\"" : "") ?>><?php echo $value['name'] ?></option>
	<?php } endforeach; ?> 
	</select>
						</dd>
						<dt>Vendor Type</dt>
						<dd class="col1">
							<select class="col1" name="vendor_type" id="vendor_type"
								onchange="showVendorSearch(this.value)">
								<option value="">ALL</option>
		<?php 
		global $vendor_type_list;
		foreach($vendor_type_list as $value): { ?>
			<option value="<?php echo $value['value']?>"><?php echo $value['name']?></option>
		<?php } endforeach; ?> 
	</select>
						</dd>
						<dt>Vendor Name</dt>
						<dd class="fat">
							<div id="VendorList" name="VendorList" style="text-align: left">
								<input type="hidden" name="vendor_name" id="vendor_name"> <input
									type="text" name="VendorName" id="VendorName"
									style="width: 320px" disabled="disabled"> <a
									href="javascript:ShowSel('<?php echo $insight_root; ?>/pctCommon/<?php echo $pge_popselect?>?p=vendor&type='+document.Input.vendor_type.value)"
									id="VendorSearch" style="display: none;"><img
									src="<?=$insight_lib_url?>/search.gif" border="0" align="absmiddle" alt="Search"></a>
							</div>
						</dd>
						<dt id="buyer_title">Buyer</dt>
						<dd id="buyer_data" class="people">
							<select class="people" name="buyer" id="buyer" />
							<option value="">ALL</option>
	<?php //foreach($name_list['PCB'] as $value) { 
		global $buyerList;
								foreach($buyerList as $value): {?>
	<option value="<?php echo $value['value'] ?>"><?php echo $value['name'] ?></option>
	<?php } endforeach; ?> 
	</select>
						</dd>

						<dt>SR No</dt>
						<dd class="col1">
							<input type="text" name="sr_no" id="sr_no" class="col1"> <a
								href="javascript:ShowSel('<?php echo $insight_root ?>/pctCommon/<?php echo $pge_popselect?>?p=sr&f=sr_no')">
								<img src='<?=$insight_lib_url?>/search.gif' border="0" align='absmiddle'
								alt='Search'>
							</a>
						</dd>
						<dt>Project No</dt>
						<dd class="col2">
							<input class="col2" type="text" name="project_no" id="project_no" />
						</dd>
						<dt>Cost Item ID</dt>
						<dd class="col3">
							<input class="col3" type="text" name="cost_item_id"
								id="cost_item_id" />
						</dd>
						<dt id="approver_title">&nbsp;Approver</dt>
						<dd id="approver_data" class="people">
							<select name="approver" id="approver" class="people" />
							<option value="">ALL</option>
	<?php //foreach($name_list['PCA'] as $value) { 
		global $approverList;
		foreach($approverList as $value): {?>
	<option value="<?php echo $value['value']?>"><?php echo $value['name']?></option>
	<?php } endforeach; ?> 
	</select>
						</dd>
						<dt>PO Num</dt>
						<dd class="col1">
							<input class="col1" style="width: 162px" type="text" name="po_no"
								id="po_no" />
						</dd>
						<dt>CT ID</dt>
						<dd class="col2">
							<input class="col2" type="text" name="ct_id" id="ct_id" />
						</dd>
						<dt>Status</dt>
						<dd class="col3">
							<select class="col3" name="status" id="status" />
							<option value="">ALL</option>
	<?php
	global $status_list;
	foreach($status_list as $value): { ?>
	<option value="<?php echo $value['value'] ?>"><?php echo $value['name'] ?></option>
	<?php } endforeach; ?> 
	</select>
						</dd>
						<dt id="approver_title">&nbsp;Service ID</dt>
						<dd class="people"><input type="text" name="usn" id="usn" /></dd>
				
				</div>

				<div id="searchBTN">
					<input type="submit" class="buttonflex" id="searchStart" value="Go">
					<input type="button" class="buttonflex" id="searchStop"
						value="Stop" onclick="stopSearch();" disabled="disabled">
					<script>document.Input.searchStop.style.display = "none"</script>
					<input type="button" class="buttonflex" value="Reset"
						onclick="document.Input.reset();restore();"> <input type='button'
						id="newrequest" value='New Request'
						onClick='javascript:ShowSel("CostRequest.php", 1000);'
						class="buttonflex"> <input type='button' id="myAction"
						value='My Action' onClick='javascript:my_action();'
						class="buttonflex"> <span id="loading" style="display: none"><img
						src='loading.gif' height="16px" /></span>
				</div>
				</form>
			</div>
			<div id="sql" onclick="this.innerHTML=''"
				<?php echo (!$debugmode ? 'style="display: none"': '')?>></div>
			<div id="resultShow"></div>
		</div>
	</center>
</body>
</html>