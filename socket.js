const express = require('express');
const http = require('http'); // HTTPS yerine HTTP - Render SSL sağlar
const fs = require('fs');
const socketIO = require('socket.io');
const axios = require('axios');

// RENDER İÇİN ENVIRONMENT VARIABLES
const PORT = process.env.PORT || 10000; // Render otomatik port atar
const SecretKey = process.env.SECRET_KEY || "CHANGE_THIS_SECRET_KEY_NOW"; // .env'den gelecek
const APP_URL = process.env.APP_URL || "http://localhost:10000";
const logFilePath = './websocket.log';

// Function to log messages to file
function writeToLog(message) {
    const timestamp = new Date().toISOString();
    const logMessage = `[${timestamp}] ${message}\n`;

    fs.appendFile(logFilePath, logMessage, (err) => {
        if (err) {
            console.error(`Error writing to log file: ${err.message}`);
        }
    });
}

const app = express();

// RENDER İÇİN: HTTP server kullan (Render SSL ekler)
// SSL sertifikalarına gerek yok - Render otomatik halleder!
const server = http.createServer(app);

const io = socketIO(server, {
    cors: {
        origin: "*", // Render için CORS ayarı
        methods: ["GET", "POST"]
    }
});

var connectedUsers = 0;
var messages = [];
var connections = {};
var muted = [];

function removeA(arr) {
    var what, a = arguments, L = a.length, ax;
    while (L > 1 && arr.length) {
        what = a[--L];
        while ((ax = arr.indexOf(what)) !== -1) {
            arr.splice(ax, 1);
        }
    }
    return arr;
}

function sendServerMessage(socket, message) {
    socket.emit('chat message', {
        displayname: "SERVER",
        message: message,
        rank: 3,
        thumbnail: "https://tr.rbxcdn.com/c4265017c98559993061733b1125a23c/420/420/AvatarHeadshot/Png"
    });
}

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.get('/', function (req, res) {
    res.send('🚀 PSXGems WebSocket Server is running!<br>📡 App URL: ' + APP_URL + '<br>🔐 Secret Key: ' + SecretKey.substring(0, 10) + '...<br><br>✅ Server is ready for deployment!');
});

app.get('/ip', function (req, res) {
    axios.get('http://ip-api.com/json')
        .then(reb => {
            res.send(reb.data);
        })
        .catch(error => {
            const errorMessage = `Error fetching IP data: ${error.message}`;
            console.error(errorMessage);
            writeToLog(errorMessage);
            res.status(500).send({ error: 'Internal Server Error' });
        });
});

app.post('/send/:userid', function (req, res) {
    const event = req.body.event;
    const data = req.body.data;
    const InSecretKey = req.get("SecretKey");

    try {
        if (InSecretKey !== SecretKey) {
            throw new Error("401 Unauthorized");
        }

        if (typeof event === 'undefined' || typeof data === 'undefined') {
            throw new Error("400 Bad Request");
        }

        if (req.params.userid === "all") {
            console.log('Data:', data);
            io.emit(event, data);
            res.send({ success: true });
        } else {
            var userid = req.params.userid;
            userid = parseInt(userid, 10).toString();

            if (connections[userid]) {
                connections[userid].forEach(function (connection) {
                    connection.emit(event, data);
                });
                res.send({ success: true });
            } else {
                res.status(404).send({ success: false, error: "User Not Found" });
            }
        }
    } catch (error) {
        console.error(`Error in /send/:userid endpoint: ${error.message}`);
        writeToLog(`Error in /send/:userid endpoint: ${error.message}`);
        res.status(500).send({ error: 'Internal Server Error' });
    }
});

io.on('connection', function (socket) {
    socket.on('authenticate', function (key) {
        // DİNAMİK URL - Render domain'ini kullan
        const authUrl = `${APP_URL}/php/getdata`;
        
        axios.post(authUrl, {
            SecretKey: SecretKey,
            UserKey: key
        })
        .then(res => {
            if (res.status === 200) {
                var displayname, userid, rank, thumbnail;
                var data = res.data;
                var displayname = data.displayname;
                var userid = data.userid;
                var rank = data.rank;
                var thumbnail = data.thumbnail;


                if (!connections[userid]) {
                    connections[userid] = [];
                    connectedUsers++;
                }

                if (muted.includes(userid.toString())) {
                    sendServerMessage(socket, "You are muted and cannot chat.");
                }

                io.emit('count users', connectedUsers);

                socket.on('chat message', function (msg) {
                    if (msg.toLowerCase().startsWith("!mute")) {
                        if (rank > 0 && rank <= 3) {
                            muteid = msg.trim().substring(6)
                            parsed = parseInt(muteid);
                            if (isNaN(parsed)) { sendServerMessage(socket, "Proper usage is !mute <userId>"); } else {
                                if (muted.includes(muteid.toString())) {
                                    sendServerMessage(socket, "User is already Muted");
                                } else {
                                    muted.push(muteid.toString());
                                    sendServerMessage(socket, "User has been Muted");
                                    if (connections[muteid]) {
                                        connections[muteid].forEach(function (connection) {
                                            sendServerMessage(connection, "You have been Muted.")
                                        })
                                    }
                                }
                            }
                        } else {
                            sendServerMessage(socket, "You can not execute this command!");
                        }

                    } else if (msg.toLowerCase().startsWith("!restart")){
                        if (rank > 0 && rank <= 4663) {
                            pm2// Execute the restart script
                            exec('./restart.sh', (err, stdout, stderr) => {
                                if (err) {
                                    console.error(err);
                                    process.exit(1);
                                }

                                console.log(stdout);
                                console.error(stderr);
                            });
                    }
                    } else if (msg.toLowerCase().startsWith("!unmute")) {
                        if (rank > 0 && rank <= 3) {
                            muteid = msg.trim().substring(8)
                            parsed = parseInt(muteid);
                            if (isNaN(parsed)) { sendServerMessage(socket, "Proper usage is !unmute <userId>"); } else {
                                if (!muted.includes(muteid.toString())) {
                                    sendServerMessage(socket, "User is not muted");
                                } else {
                                    removeA(muted, muteid.toString());
                                    sendServerMessage(socket, "User has been Unmuted");
                                    if (connections[muteid.toString()]) {
                                        connections[muteid.toString()].forEach(function (connection) {
                                            sendServerMessage(connection, "You have been Unmuted.")
                                        })
                                    }
                                }
                            }
                        } else {
                            sendServerMessage(socket, "You can not execute this command!");
                        }
                    } else if (muted.includes(userid.toString())) {
                        sendServerMessage(socket, "You can not chat, you are muted.");
                    } else {
                        io.emit('chat message', { displayname: displayname, message: msg, userid: userid, rank: rank, thumbnail: thumbnail });
                        if (messages.length >= 20) {
                            messages.shift()
                        }
                        messages.push({ displayname: displayname, message: msg, userid: userid, rank: rank, thumbnail: thumbnail })
                    }
                });

              socket.on('disconnect', function () {
                  if (connections[userid.toString()]) {
                      var index = connections[userid.toString()].indexOf(socket);
                      if (index !== -1) {
                          connections[userid.toString()].splice(index, 1);
                          if (connections[userid.toString()].length === 0) {
                              delete connections[userid.toString()];
                              connectedUsers--;
                          }
                      }
                  }
                  io.emit('count users', connectedUsers);
                  console.log('A user disconnected');
              });

            } else {
                socket.emit('chat message', {
                    displayname: "SERVER",
                    message: "An Error Occured While Connecting you to Chat, Reload page to try again",
                    rank: 3,
                    thumbnail: "https://tr.rbxcdn.com/c4265017c98559993061733b1125a23c/420/420/AvatarHeadshot/Png"
                })
                console.log(res)
            }
        })
        .catch(error => {
            console.error(`Error authenticating user: ${error.message}`);
            console.error("An error occurred while connecting to the chat server:", error);
            writeToLog(`Error authenticating user: ${error.message}`);
            socket.emit('chat message', {
                displayname: "SERVER",
                message: "An error occurred while connecting to chat.",
                rank: 3,
                thumbnail: "https://tr.rbxcdn.com/c4265017c98559993061733b1125a23c/420/420/AvatarHeadshot/Png"
            });
        });
    });


    // Send stored messages to new connection
    messages.forEach(function (msg) {
        socket.emit("chat message", msg);
    });

    socket.on('count users', function () {
        io.emit('count users', connectedUsers);
    });

    socket.on('new game', function (gameData) {
        console.log('New game started: ', gameData);
        writeToLog(`New game started: ${JSON.stringify(gameData)}`);
        io.emit('new game', gameData);
    });

    socket.on('new giveaway', function (giveawayData) {
        console.log('New giveaway started: ', giveawayData);
        writeToLog(`New giveaway started: ${JSON.stringify(giveawayData)}`);
        io.emit('new giveaway', giveawayData);
    });
});

server.listen(PORT, '0.0.0.0', () => {
    console.log(`🚀 Server is running on port ${PORT}`);
    console.log(`📡 App URL: ${APP_URL}`);
    console.log(`🔐 Secret Key: ${SecretKey.substring(0, 10)}...`);
    writeToLog(`Server is running on port ${PORT}`);
    writeToLog(`App URL: ${APP_URL}`);
});
