<?php
require_once __DIR__ . "/../config.php";

$tables = [];
$result = $connection->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    $tables[] = $row[0];
}

$sqlScript = "";
foreach ($tables as $table) {
    $result = $connection->query("SHOW CREATE TABLE `$table`");
    $row = $result->fetch_row();
    $sqlScript .= "\n\n" . $row[1] . ";\n\n";

    $result = $connection->query("SELECT * FROM `$table`");
    $columnCount = $result->field_count;

    while ($row = $result->fetch_row()) {
        $sqlScript .= "INSERT INTO `$table` VALUES(";
        for ($j = 0; $j < $columnCount; $j++) {
            $row[$j] = $row[$j] ? addslashes($row[$j]) : 'NULL';
            $sqlScript .= (isset($row[$j])) ? '"' . $row[$j] . '"' : '""';
            if ($j < ($columnCount - 1)) $sqlScript .= ',';
        }
        $sqlScript .= ");\n";
    }
}

$backup_file = 'database_backup_' . date("Y-m-d_H-i-s") . '.sql';
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename=' . $backup_file);
echo $sqlScript;
exit;
?>