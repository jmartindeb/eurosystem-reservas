<?php

header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment;Filename=".$titulo);

echo $molde;
?>