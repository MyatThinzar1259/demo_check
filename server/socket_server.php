<?php
require_once __DIR__ .'/../vendor/autoload.php';

require_once 'ChatServer.php';

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new ChatServer()
        )
    ),
    9001
);


echo "WebSocket server started on ws://localhost:9001\n";
$server->run();