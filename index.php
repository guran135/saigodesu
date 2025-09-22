<?php require('dbconnect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="style.css">
    <title>なおやん掲示板</title>
    <script type="module">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/12.3.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.3.0/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyD9WkrTKitCVI3WD6_SwnOqm9WzW70ppm4",
    authDomain: "tosoapp-316bb.firebaseapp.com",
    databaseURL: "https://tosoapp-316bb-default-rtdb.firebaseio.com",
    projectId: "tosoapp-316bb",
    storageBucket: "tosoapp-316bb.firebasestorage.app",
    messagingSenderId: "396474744039",
    appId: "1:396474744039:web:2dd56d7490c31401833642",
    measurementId: "G-ZNGFNHDTF0"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
</script>
</head>
<body>
<header>
    <h1>なおやん掲示板</h1>
    <a class="post" href="input.html"><strong>新規投稿</strong></a>
</header>
<div class="container">
    <?php
    $messages = $db->query('SELECT * FROM posts');
    while ($message = $messages->fetch()): ?>
        <?php print($message['message']); ?> 
        <br>
        <?php print('投稿ID:' . $message['id']); ?>
        <?php print('投稿日時：' . $message['modified']); ?> 
        <a href="delete.php?id=<?php print($message['id']); ?>">削除</a>
        <br>
        <hr>
    <?php endwhile; ?>
</div>
</body>
</html>