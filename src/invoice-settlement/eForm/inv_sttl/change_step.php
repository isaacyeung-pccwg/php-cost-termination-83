

<?php 

header("Content-type:TEXT/HTML;charset=UTF-8");

include_once(getenv("INSIGHT_CONFIG"));

include_once($insight_phpInc_path . "/encrypt.inc.php");

include_once 'functions.php';

$GpsAuth=getAppUserGroup();

include_once($insight_phpInc_path . "/auth.inc.php");

$invoice_id = $_POST['id'];







