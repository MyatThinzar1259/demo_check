<?php

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class ChatServer implements MessageComponentInterface
{
    protected $clients;
    protected $users; // conn -> userId
    protected $usernames; // userId -> username


    public function __construct()
    {
        $this->clients = new \SplObjectStorage;
        $this->users = [];
        $this->usernames = [];

        $data = json_decode(file_get_contents(__DIR__ . "/../users.json"), true);

        foreach ($data as $user) {
            $this->usernames[$user['id']] = $user['username'];
        }
        file_put_contents(__DIR__ . "/new_users.json", json_encode($this->usernames));
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        echo "New connection established: {$conn->resourceId}\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        $data = json_decode($msg, true);
        error_log("Received message: " . print_r($data, true));

        switch ($data['type']) {
            case 'login':
                $this->users[$from->resourceId] = $data['userId'];
                error_log("array".print_r($this->users));

                $from->send(json_encode([
                    'type' => 'login',
                    'message' => "Welcome {$this->usernames[$data['userId']]}!"
                ]));
                break;

            case 'group':
                foreach ($this->clients as $client){
                    $client->send(json_encode([
                    'type' => 'group',
                    'from' => $this->usernames[$this->users[$from->resourceId]],
                    'message' => $data['message']."  ". "[from group]"
                ]));
                }
                break;

            case 'private':
                $private_id = $data['to'];
                foreach ($this->clients as $client){
                    if (isset($this->users[$client->resourceId]) && $this->users[$client->resourceId] == $private_id || $this->users[$client->resourceId] == $this->users[$from->resourceId]){
                        $client->send(json_encode([
                        'type' => 'private',
                        'from' => $this->usernames[$this->users[$from->resourceId]],
                        'message' => $data['message']."  ". "[from private]"
                ]));
            }
        }
                
        }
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