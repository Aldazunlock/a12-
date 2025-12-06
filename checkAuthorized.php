<?php
header('Content-Type: application/json');
// TODO check in DB for serial Authorized
$registered_serial="YOURSNHERE";
$serial = $_REQUEST['serial'] ?? null;

if ($serial === null || $serial==='') {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Missing parameter: serial"
    ]);
    exit;
}

try {
    if ($registered_serial===$serial) {
        http_response_code(200);
        echo json_encode([
            "status" => "Authorized",
            "message" => "Serial is Authorized"
        ]);
        exit;
    } else {
        http_response_code(401);
        echo json_encode([
            "status" => "Not Authorized",
            "message" => "Serial not Authorized"
        ]);
        exit;
    }
}
catch(e) {
     http_response_code(500);
        echo json_encode([
            "status" => "Error",
            "message" => "Unknown error"
        ]);
        exit;
}