<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>WebSocket Chat Demo</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #ffeef5;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .chat-container {
      width: 420px;
      background: #fff0f6;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
      border: 2px solid #ffb6c1;
    }
    h3 {
      text-align: center;
      color: #d63384;
    }
    #welcome{
      height : 30px;
      border: 1px solid #f8a1c4;
      margin: 10px 0;
      padding: 10px;
      overflow-y: auto;
      background: #fff;
      color: #d63384;
      border-radius: 8px;
    }
    #messages {
      height: 250px;
      border: 1px solid #f8a1c4;
      margin: 10px 0;
      padding: 10px;
      overflow-y: auto;
      background: #fff;
      color: #d63384;
      border-radius: 8px;
    }
    input, select, button {
      display: block;
      padding: 8px;
      margin: 5px 0;
      border: 1px solid #f8a1c4;
      border-radius: 6px;
      box-sizing: border-box;
    }
    input, select {
      width: 100%;
    }
    .row {
      display: flex;
      gap: 5px;
    }
    .row input {
      flex: 1;
    }
    button {
      background: #ff69b4;
      color: white;
      cursor: pointer;
      transition: background 0.2s;
    }
    button:hover {
      background: #e75480;
    }
  </style>
</head>
<body>

<div class="chat-container">
  <h3>💬 Pinky Chat</h3>

  <!-- Login -->
  <div class="row">
    <!-- <input type="text" id="username" placeholder="Enter username">-->
    <select id="userId">
        <option value="1">Aeri</option>
        <option value="2">Berry</option>
        <option value="3">Cherry</option>
        <option value="4">Hnin</option>
        <option value="5">Myat Thinzar</option>
    </select>
    <button onclick="login()">Login</button>
  </div>

  <div id="welcome"></div>

  <!-- Messages -->
  <div id="messages"></div>

  <!-- Chat type -->
  <select id="chatType">
    <option value="group" >Group</option>
    <option value="private" >Private</option>
  </select>

  <!-- Private chat target -->
  <!-- <input type="text" id="targetUser" placeholder="To username (for private)">-->
  <select id="PrivateId" style="display:none;">
        <option value="1">Aeri</option>
        <option value="2">Berry</option>
        <option value="3">Cherry</option>
        <option value="4">Hnin</option>
        <option value="5">Myat Thinzar</option>
    </select>

  <!-- Message input -->
  <div class="row">
    <input type="text" id="messageInput" placeholder="Type a message">
    <button onclick="sendMessage()">Send</button>
  </div>
  
</div>

<script src="app.js"></script>

</body>
</html>
