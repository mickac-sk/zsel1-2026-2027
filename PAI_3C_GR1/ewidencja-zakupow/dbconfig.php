<?php
define('SERVER', 'localhost');
define('DBUSER', 'root');
define('DBPWD', '');
define('DBNAME', 'ewidencja');

define('LOG_DIR', 'app-logs');

function add_log(string $msg, bool $success = true) : string{
    $log_line = "[".date("Y-m-d H:i:s")."]\t";
    if($success){
        $log_line .= "SUCCESS\t";
    }else{
        $log_line .= "ERROR\t";
    }
    $log_line .= $msg;

    return $log_line."\n";
}