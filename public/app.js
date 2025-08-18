let conn;
let myUserId;
let send_type;

const chatType = document.getElementById("chatType");
const privateId = document.getElementById("PrivateId");

// Handle dropdown change (show/hide)
chatType.addEventListener("change", function () {
    if (this.value === "private") {
      privateId.style.display = "block";
    } else {
      privateId.style.display = "none";
    }
  });

function login(){
    myUserId = document.getElementById("userId").value;
    console.log(myUserId);
    conn = new WebSocket('ws://localhost:9001');
    console.log("WebSocket server started on ws://localhost:9001");
    conn.onopen = () => {
        conn.send(JSON.stringify({ type: 'login', userId: myUserId }));
    };
    conn.onmessage = (e) => {
        let data = JSON.parse(e.data);
        console.log(data);
        if (data.type == "login"){
            document.getElementById("welcome").innerHTML = `<div><b> ${data.message}</b></div>`;
        }
        if (data.type == "group" || data.type == "private"){
            console.log(data.type);
            document.getElementById("messages").innerHTML += `<div><b>${data.from}:</b> ${data.message}</div>`;
        } 
    }
    
}

function sendMessage(){
    send_type = chatType.value;
    let msg = document.getElementById("messageInput").value;

    if (send_type == "group"){
        send_msg = JSON.stringify({type : 'group', message : msg });
    }
    if (send_type == "private"){
        to = document.getElementById("PrivateId").value;
        send_msg = JSON.stringify({type : 'private', message : msg , to : to});
    }
    console.log(send_type,send_msg);
    conn.send(send_msg);
}