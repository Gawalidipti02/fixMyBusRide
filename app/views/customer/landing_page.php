<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>BusCare | Complaint Portal</title>
            <link rel="stylesheet" href="./app/views/customer/css/landing_page.css">
            <link rel="stylesheet" href="./app/views/customer/css/complaintStatusView.css">
            <link rel="stylesheet" href="./app/views/customer/css/stationComplaint.css">
            <link rel="stylesheet" href="./app/views/customer/css/suggestionForm.css">
            <link rel="stylesheet" href="./app/views/customer/css/trainComplaint.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
            <script src="./app/views/customer/js/suggestionForm.js" defer> </script>
        </head>

        <body>
            
            <main class="container">
                <div class="overlay" onclick="toggleMenu()"></div>

                <!-- LEFT SIDEBAR -->
                <div class="cards-section">
                    <div class="logo">
                        <img src="./public/assets/images/buss.jpeg" alt="RailMate Logo">
                    </div>

                    <div class="cards">
                        <div class="card" onclick="toggleAbout()">About Us</div>
                        <div id="about-inline" class="about-inline hidden">
                            <h3>About BusCare</h3>
                            <p>BusCare helps passengers raise bus complaints easily.</p>
                        </div>

                        <div class="card" onclick="toggleGuide()">Guide</div>
                        <div id="guide-inline" class="about-inline hidden">
                            <h3>How to Use BusCare</h3>
                            <ol class="guide-steps">
                                <li><span class="step-icon">①</span>Select complaint type</li>
                                <li><span class="step-icon">②</span>Enter details</li>
                                <li><span class="step-icon">③</span>Submit complaint</li>
                                <li><span class="step-icon">④</span>Track status</li>
                                <li><span class="step-icon">⑤</span>Get resolution</li>
                            </ol>
                        </div>

                        <div class="card" onclick="toggleDescription()">Description</div>
                        <div id="description-inline" class="about-inline hidden">
                            <h3>System Description</h3>
                            <p>BusCare allows passengers to register complaints and suggestions, track issues, and receive updates from bus administrators.</p>
                        </div>
                    </div>
                </div>

                <!-- RIGHT CONTENT -->
                <section class="blank-section">
                    <div class="top-bar">
                        <button class="menu-toggle" onclick="toggleMenu()">☰</button>
                        <h2>Welcome to BusCare!</h2>
                        <a href="?page=loginView">
                        <button class="admin-btn">Admin</button>
                        </a>
                    </div>

                    <!-- NEW CONTENT AREA -->
                    <div class="content-area">              

                        <!-- TABS -->
                        <div class="grievance-tabs" >
                            <div class="g-tab active" onclick="loadTrainForm()">
                                <i class="fa-solid fa-train"></i>
                                <span>Bus Complaints</span>
                            </div>

                            <div class="g-tab" id="trainTab" onclick="loadStationForm()">
                                <i class="fa-solid fa-building"></i>
                                <span>Bus stop Complaints</span>
                            </div>

                            <div class="g-tab" id="complaintTab" onclick = "openComplaintStatusPage()">
                                <i class="fa-solid fa-magnifying-glass-chart"></i>
                                <span>Complaint Status</span>
                            </div>
                            <div class="g-tab" data-form="suggestions">
                                <i class="fa-solid fa-lightbulb"></i>
                                <span>Suggestions</span>
                            </div>                        
                        </div>

                        <!-- RIGHT EMPTY PANEL -->
                        <div class="form-area" id="formArea">

                        </div>
                    </div>
                </section>
            </main>
        <script src="./app/views/customer/js/busComplaint.js"> </script>
        <script src="./app/views/customer/js/landing_page.js"> </script>
        <script src="./app/views/customer/js/stopComplaint.js"> </script>
        <script src="./app/views/customer/js/complaintStatus.js"> </script>
    </body>
</html>
