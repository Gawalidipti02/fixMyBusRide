<div class="trainComplaintWrapper">

    <h2 class="formTitle">Bus Complaint Form</h2>

   <form class="complaintForm" method="POST" enctype="multipart/form-data">

        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" name="name" class="formInput" placeholder="Enter full name" required>

        <label for="contactNumber">Contact Number</label>
        <input type="tel" id="contactNumber" name="mobile" class="formInput" placeholder="Enter contact number" >

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="formInput" placeholder="Enter email address" required>

        <label>Journey Details</label>

        <label for="pnrNo">PNR No</label>
        <input type="text" id="pnrNo" name="pnr" class="formInput" placeholder="Enter PNR No">

        <label for="startStation">Route Start Station</label>
        <input type="text" id="startStation" name="start_station" class="formInput" placeholder="Enter start station">

        <label for="endStation">Route End Station</label>
        <input type="text" id="endStation" name="end_station" class="formInput" placeholder="Enter destination station">

        <label for="incidentTime">Incident Date & Time</label>
        <input type="datetime-local" id="incidentTime" name="incident_time" class="formInput" required>

        <label for="complaintDesc">Complaint Description</label>
        <textarea id="complaintDesc" name="description" class="formTextarea" placeholder="Describe your issue"></textarea>

        <label for="uploadFile">Upload File (optional)</label>
        <input type="file" id="uploadFile" name="media" class="formInput">

        <button type="submit" class="submitBtn">Submit Complaint</button>

    </form>

</div>
