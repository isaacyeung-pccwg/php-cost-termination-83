<?php 
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
//include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($insight_phpInc_path . "/auth.inc.php");

include_once 'functions.php';
// 导入逻辑处理文件
include_once 'inc_search_costitem.php';

// XSS check start

if($_REQUEST['SignedCo'] ?? false){
  _var_check_XSS($_REQUEST['SignedCo']);
  _var_check_XSS_sleep($_REQUEST['SignedCo']);
}

// XSS check end
?>
<html>
  <head>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <title>CostItem Search Window</title>
    <style>
      body { margin: 0; padding: 0; }
      #nav {background: #DDD; border-bottom: #777 3px solid; line-height: 30px; padding: 0 5px; }
      #nav select { width: 200px; }
      #dataNum { font-size: 10px; color: #222; }
      #loading { float: right; height: 30px; margin: 1px; vertical-text: middle; line-height: 30px;}
      #maintable { width:  100%; margin: 0; padding: 0; font-size: 14px; line-height: 20px; border: 1px #000 solid; }
      #maintable thead { background: #888; color: #FFF; font-weight: bold;}
      #maintable tbody { background: #FFF; margin: 0; padding: 0 }
      #maintable tbody tr:hover { cursor: pointer; background: #446; text-decoration: underline; color: #FFF; }
      #maintable tbody td { padding: 2px; }
      .tr1 { background: #DDE }
      .tr2 { background: #FFF }
      .code { font-weight: bold; }
      .status { text-align: right; }
      .message { margin: 0 auto; padding: 240px 0; text-align: center; border: 30px solid #CCC; background: #EEEEEE; font-size: 32px; font-weight: bold;}
      .over_row td {background: #DDE }
      .out_row td {background: #FFF}
    </style>
    <script type="text/javascript" src="jquery.js" ></script>
    <script type="text/javascript" src="script_common.js" ></script>
    <script type="text/javascript" src="jqueryui/jquery-ui.js" ></script>
    <link  type="text/css" href="jqueryui/jquery-ui.css" rel="stylesheet" />
    
    <script type="text/javascript">
      /*function Selected(id) {
        var to = "<?php  echo $ParentObject; ?>";
        window.opener.document.getElementById(to).value = id;
        window.opener.LoadCostItemInfoFromID(to);
        window.close();
      }*/
	  function confirm() {
		var searchIframeObj = window.frames["SearchIframe"].document;
		/*if ($(searchIframeObj).find('#ID:checked').val() == undefined) {
			showModeDialog("<br />Please select record(s).</br>");
			return;
		}
		var val = [];
		$(searchIframeObj).find('#ID:checked').each(function(i){
		  val[i] = $(this).val();
		  alert(val[i]);
		});*/
		var val = [];
		var NotChecked = true;
		$(searchIframeObj).find("input[type=checkbox]:checked").each(function(i) { 
			val[i] = $(this).val();
			NotChecked = false;
			//alert(val[i]); 
		});
		
		if(NotChecked){
			showModeDialog("<br />Please select record(s).</br>");
			return;
		}

		var CurrentRowID = "<?php  echo $_REQUEST['CurrentRowID'];?>";
		
        window.opener.LoadCostItemInfo(val,CurrentRowID);
        window.close();
      }
      function SubmitCheck(){
        var CanSubmit = false;
        $(".FormTable INPUT[type='text']").each(function(i){
          var val = $.trim($(this).val());
          if(val!=""){
            CanSubmit = true;
          }
        });
        if(CanSubmit==false){
          showModeDialog("<br />Please input condition</br>");
          return false;
        }
        return true;
      }
	  function resetAll(){
		$(".FormTable INPUT[type='text']").each(function(i){
          $(this).val('');
        });
	  }
	  <?php  
	  if ($_REQUEST['sumbit']=="true"){ ?>
	  window.onload = function() {
		var formObj = $("#SearchForm");
		formObj.submit();		
	  }
	  <?php  } ?>
    </script>
  </head>
  <body>
    <div id="nav">
      <div id="loading" style="display: none;"><span id="dataNum"></span><img src='loading.gif' height="24px" /></div>
      <form id='SearchForm' name='SearchForm' action="search_costitem_iframe.php" method="post"
            onsubmit="return SubmitCheck()"  target="SearchIframe" >
        <input type="hidden" name="IsSearch" value="Y" />
        <input type="hidden" name="SignedCo" value="<?php  echo $_REQUEST['SignedCo'];?>" />
        <input type="hidden" name="VendorCode" value="<?php  echo $_REQUEST['VendorCode'];?>" />
		<input type="hidden" name="Currency" value="<?php  echo $_REQUEST['Currency'];?>" />
		<input type="hidden" name="DateFrom" value="<?php  echo $_REQUEST['DateFrom'];?>" />
		<input type="hidden" name="DateTo" value="<?php  echo $_REQUEST['DateTo'];?>" />
        <table class="FormTable" >
          <tr>
            <td>PO Number :</td>
            <td><input type="text" name="PONum" id="PONum" value="<?php  echo $_REQUEST['PoNumVal'];?>" /></td>
            <td>SR Number :</td>
            <td><input type="text" name="SRNum" id="SRNum" value="" /></td>
            <td>Service ID :</td>
            <td><input type="text" name="USN" id="USN" value="" /></td>
            <td>PR ID:</td>
            <td><input type="text" name="PRID" id="PRID" value="<?php  $PRID = preg_replace("/([^0-9])/", '',$_REQUEST['PRID']); echo $PRID = preg_replace("/(^0*)/",'', $PRID);?>" /></td>
            <td>
              <input type="submit" value=" Go " />&nbsp;&nbsp;
              <input type="button" value=" Reset " onclick="resetAll();"/>
            </td>
          </tr>
          <tr>
            <td>PCCWG Service ID :</td>
            <td><input type="text" name="PCCWGServiceID" id="PCCWGServiceID" value="" /></td>
            <td>Vendor Reference:</td>
            <td><input type="text" name="VendorRef" id="VendorRef" value="<?php  echo $_REQUEST['VendorRef'];?>" /></td>
            <td>Cost Item ID :</td>
            <td><input type="text" name="CostItemID" id="CostItemID" value="" /></td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td><input onclick="confirm();" type="button" value="Confirm"/> <span style='font-size:0.7em;'>(Please click confirm after you check the required records)</span></td>
          </tr>
        </table>
      </form>
    </div>
    <div >
      <iframe name="SearchIframe" id="SearchIframe" src="search_costitem_iframe.php" 
        style="width:100%; height:500px;" frameborder="0" ></iframe>
    </div>
  </body>
</html>


