<?php

$serial = shell_exec('wmic bios get serialnumber');

$serial = trim(
    str_replace(
        'SerialNumber',
        '',
        $serial
    )
);

echo "<h2>Hardware ID</h2>";
echo "<h3>".$serial."</h3>";