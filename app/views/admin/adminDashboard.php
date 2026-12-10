<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check if admin is logged in
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        // Redirect to login page if not logged in
        header("Location: ?page=loginView");
        exit;
    }
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./app/views/admin/css/adminDashboard.css">
    <link rel="stylesheet" href="./app/views/admin/css/trainComplaintList.css">
    <link rel="stylesheet" href="./app/views/admin/css/suggestionList.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="./app/views/admin/js/trainComplaintList.js"></script>
    <script src="./app/views/admin/js/suggestionList.js"></script>
</head>

<body>
    <div id = "mainContainer">
        <div id = "headers">
            
            <h2>Welcome BusCare Admin 👋</h2>
            
            <button id="logoutBtn">🚪 Logout</button>
        </div>

        <div class="content-area">
             <div id = "leftMenubar">
                <div class = "menuItem active" onclick="showComplaints(event,'bus')">
                    <i class="fa-solid fa-train"></i>
                    <span>Bus Complaints</span>
                </div>

                <div class = "menuItem" onclick="showComplaints(event,'stop')">
                    <i class="fa-solid fa-building"></i>
                    <span>Bus Stop Complaints</span>
                </div>

                <div class = "menuItem" id="suggestionTab" onclick="loadSuggestions()">
                    <i class="fa-solid fa-lightbulb"></i>
                    <span>Suggestions</span>    
                </div>
            </div>

            <!-- For right side  -->
            <div id="rightContent">
            
            </div>
        </div>        
    </div>
    <div class="mailModal" id="mailModal">
  <div class="mailBox">

    <div class="mailHeader">
      <h3>Compose Mail</h3>
      <button id="closeMailModal">✖</button>
    </div>

    <input type="email" id="mailTo" placeholder="To">

    <input type="text" id="mailSubject" placeholder="Subject">

    <textarea id="mailMessage" rows="6" placeholder="Type message..."></textarea>

    <button id="sendMailBtn">Send Mail</button>

  </div>
</div>

</body>

<script>
document.getElementById("logoutBtn").addEventListener("click", function() {
    // Redirect to dynamic logout page
    window.location.href = "?page=logout";
});

document.querySelectorAll("#leftMenubar .menuItem").forEach(item => {
    item.addEventListener("click", function () {

        // remove active from all
        document.querySelectorAll("#leftMenubar .menuItem")
            .forEach(el => el.classList.remove("active"));

        // add active to clicked
        this.classList.add("active");
    });
});

</script>
