<?php
    require_once __DIR__ . '/../config.php';

    //To add: key sent from the page => [real table, primary key column, page to return to]
    $tables = [
        'user' => ['table' => 'User', 'pk' => 'UserID', 'redirect' => 'userList.php']
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ISSET($_POST['type'], $_POST['id'])){
        $type = $_POST['type'];

        if(ISSET($tables[$type])){
            $cfg = $tables[$type];
            $id = (int)$_POST['id'];

            $stmt = $connection -> prepare(
                "DELETE FROM `{$cfg['table']}` WHERE `{$cfg['pk']}` = ?"
            );
            $stmt -> bind_param("i", $id);
            $stmt -> execute();
            $stmt -> close();

            header("Location: " . $cfg['redirect']);
            exit;
        }
    }

    http_response_code(400);
    echo "Invalid Request.";
?>