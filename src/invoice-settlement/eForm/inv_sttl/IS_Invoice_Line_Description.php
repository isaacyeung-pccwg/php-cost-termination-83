<?php

header("Content-type:TEXT/HTML;charset=UTF-8");
include_once 'functions.php';

$Description = "";
$ILID = $_REQUEST['ILID'] ?? $_POST['invLineId'] ?? "";
global $insightDBLink;

$message = "";
// Check if form was submitted via POST to perform DB update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newDescription']) && !empty($ILID)) {
	$newDesc = $_POST['newDescription'];
	// Prepared statement to safely update the database
	$updateSql = "UPDATE tblISInvLine SET Description = ? WHERE ID = ?";
	if ($stmt = mysqli_prepare($insightDBLink, $updateSql)) {
		mysqli_stmt_bind_param($stmt, "si", $newDesc, $ILID);
		if (mysqli_stmt_execute($stmt))
			$message = "<p style='color:green;'>Line description updated successfully!</p>";
		else
			$message = "<p style='color:red;'>Error updating record: " . mysqli_error($insightDBLink) . "</p>";
		mysqli_stmt_close($stmt);
	}
}

// Fetch the current description from the DB
if (!empty($ILID)) {
	$sql = "SELECT Description FROM tblISInvLine WHERE ID = ?";
	if ($stmt = mysqli_prepare($insightDBLink, $sql)) {
		mysqli_stmt_bind_param($stmt, "i", $ILID);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		if ($row = mysqli_fetch_array($result)) {
			$Description = $row["Description"];
		}
		mysqli_stmt_close($stmt);
	}
}

?>

<html>
<body>
<?php 
if (!empty($message)) {
	echo $message; 
}
?>
<form id="SupportForm" name="SupportForm" action="" method="post" enctype="multipart/form-data" >
<label for="invLineId">Invoice Line ID:</label><br>
<input type="text" id="invLineId" name="invLineId" readonly value="<?php echo $ILID; ?>">
<p>
<label for="oldDescription">Current Description:</label><br>
<textarea rows="10" cols="150" id="oldDescription" name="oldDescription" readonly><?php echo $Description; ?></textarea>
<p>
<label for="newDescription">New Description:</label><br>
<textarea rows="10" cols="150" id="newDescription" name="newDescription"></textarea>
<p>
<input type="button" value="Update Description" onClick="updateInvoiceLineDescription()">
<script>
function updateInvoiceLineDescription() {
	var newDesc = document.getElementById("newDescription").value.trim();
	if (newDesc === "") {
		alert("Please enter a new description before updating.");
		return;
	}
	// Submit the form back to the PHP script
	document.getElementById("SupportForm").submit();
}
</script>
</body>
</html>
