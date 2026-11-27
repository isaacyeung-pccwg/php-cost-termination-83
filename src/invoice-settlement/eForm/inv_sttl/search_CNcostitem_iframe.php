<?php 
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
//include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($insight_phpInc_path . "/auth.inc.php");

include_once 'functions.php';
// 导入逻辑处理文件
include_once 'inc_search_CNcostitem.php';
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
    <script type="text/javascript">
      function Selected(id) {
        window.parent.Selected(id);
      }

      // MouseOver(this)\" onmouseout=\"MouseOut(this)
      function MouseOver(obj) {
        obj.className="over_row";
      }
      function MouseOut(obj) {
        obj.className="out_row";
      }

    </script>

  </head>
  <body>
    <table id="maintable" cellpadding = "0" cellspacing = "0">
      <thead>
        <tr>
		  <th class="code"></th>		  
          <th>Original IS</th>
		  <th>Original Line</th>
		  <th>Vendor Reference</th>
          <th>Invoice Number</th>
		  <th>Cost Item ID</th>
		  <th>Currency</th>
		  <th>Unit Price</th>
          <th>Charge to Company</th>
          <th>Vendor</th>
          <th>SR Number</th>
          <th>Service ID</th>
          <th>PO Number</th>
          <th>PR ID</th>
          <th>PCCWG Service ID</th>
          <th>Status</th>
          <th>Requester</th>
        </tr>
      </thead>
      <tbody id="tablebody">
        <?php 
        foreach($SearchData as $row) {
		  if (($row['ID'] ?? "")!=""){
			$Val = $row['InvoiceID']."-".$row['ID'];
		  } else {			
			$Val = $row['InvoiceID'].":".$row['InvoiceLnID'];
		  }
		  
          echo "<tr onmouseover=\"MouseOver(this)\" onmouseout=\"MouseOut(this)\" >";
		  echo "<td><input type=\"checkbox\" id=\"ID\" name=\"ID\" value=".$Val." /></td>";
          echo "<td>".($row['InvoiceID'] ?? "")."</td>";
		  echo "<td>".($row['InvoiceLine'] ?? "")."</td>";
		  echo "<td>".($row['VendorRef'] ?? "")."</td>";
		  echo "<td>".($row['InvoiceNum'] ?? "")."</td>";
		  echo "<td>".($row['ID'] ?? "")."</td>";
		  echo "<td>".($row['Currency'] ?? "")."</td>";
		  echo "<td>".($row['UnitPrice'] ?? "")."</td>";
          echo "<td>".($row['SignedCo'] ?? "")."</td>";
          echo "<td>".($row['VendorCode'] ?? "")."</td>";
          echo "<td>".($row['SRNum'] ?? "")."</td>";
          echo "<td>".($row['UniversalServiceNumber'] ?? "")."</td>";
          echo "<td>".($row['PONum'] ?? "")."</td>";
          echo "<td>".($row['PopID'] ?? "")."</td>";
          echo "<td>".($row['PCCWGServiceID'] ?? "")."</td>";
          echo "<td>".($row['ItemStatus'] ?? "")."</td>";
          echo "<td>".($row['RequestUser'] ?? "")."</td>";
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </body>
</html>


