<?php
include('./config.php');
session_start();
$_SESSION['name'] == "";
$_SESSION['id'] == "";
session_unset();
?>
<script language="javascript">
    document.location = "../index.php";
</script>
?>