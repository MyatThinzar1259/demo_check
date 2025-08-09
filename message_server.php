<?php

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class MessageServer implements MessageComponentInterface
{
    protected $clients;
    public function __construct()
    {
        $this->clients = new \SplObjectStorage;
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        echo "New connection established: {$conn->resourceId}\n";
    }

    public function onMessage($from, $msg)
    {
        echo "Message recerived from: {$conn->resourceId}\n";
    }

    public function onClose(ConnectionInterface $conn) {
        //$this->clients->detach($conn);
        echo " connection closed: {$conn->resourceId}\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        $conn->close();
        echo " connection error: {$conn->resourceId}\n";
    }
}


?>