<?php
define("SERVER", "localhost");
define("DBUSER", "root");
define("DBPWD", "");
define("DBNAME", "ewidencja-2");

define("LOG_FILE", "logi.txt");

function getLogLine(string $msg, bool $isError = true) : string{
    // [2026-01-01 14:54:25] SUCCESS Poprawie dodano rekord do bazy danych
    $logLine = "[".date("Y-m-d H:i:s")."]\t";

    if($isError){
        $logLine .= "ERROR\t";
    }else{
        $logLine .= "SUCCESS\t";
    }

    $logLine .= $msg."\n";

    return $logLine;
}