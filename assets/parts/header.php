<?php 
$toolJSON = json_decode(file_get_contents(__DIR__ . "/../../tool.json"),true);
?>
<header>
    <h4><?=$toolJSON['toolName']?></h4>
</header>