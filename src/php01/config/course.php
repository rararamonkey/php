<?php
$animal = htmlspecialchars($_POST['animal'], ENT_QUOTES);
print "どうぶつは" . $animal . "ですね";
