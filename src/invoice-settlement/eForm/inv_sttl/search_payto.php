<?php 
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once(getenv("INSIGHT_CONFIG"));
//include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($insight_phpInc_path . "/auth.inc.php");
include_once 'functions.php';
// 导入逻辑处理文件

$SearchData = getPayToCode();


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
        window.opener.document.getElementById("PaytoCode").value = id;
        window.close();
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
          <th class="code" >Item</th>
          <th align="left" >Pay To Code</th>
        </tr>
      </thead>
      <tbody id="tablebody">
      <?php 
        if(is_array($SearchData) && count($SearchData)>0 ) {
          $ItemNum = 1;
          foreach($SearchData as $row) {
            echo "<tr onclick=\"Selected('".$row['PayToCode']."')\" style=\"cursor:pointer; \" onmouseover=\"MouseOver(this)\" onmouseout=\"MouseOut(this)\" >";
            echo "<td width='10%' align='center' ><b>".$ItemNum++."</b></td>";
            echo "<td width='90%' >".$row['PayToCode']."</td>";
            echo "</tr>";
          }
        } else {
         echo "<tr><td colspan='2' >No data </td></tr>";
        }
      ?>
      </tbody>
    </table>
  </body>
</html>


