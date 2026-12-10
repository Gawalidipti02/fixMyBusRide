<div class="stationComplaintWrapper">

    <h2 class="formTitle">Bus Stop Complaint Form</h2>

    <form id="stationComplaintForm" class="complaintForm" method="POST" enctype="multipart/form-data">

        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" name="name" class="formInput" placeholder="Enter full name" required>

        <label for="contactNumber">Contact Number</label>
        <input type="tel" id="contactNumber" name="mobile" class="formInput" placeholder="Enter contact number" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="formInput" placeholder="Enter email address" required>

        <label for="stateName">Select State</label>
        <select id="stateName" name="state_name" class="formInput" required>
            <option value="">-- Select State --</option>
            <option>Andhra Pradesh</option>
            <option>Arunachal Pradesh</option>
            <option>Assam</option>
            <option>Bihar</option>
            <option>Chhattisgarh</option>
            <option>Goa</option>
            <option>Gujarat</option>
            <option>Haryana</option>
            <option>Himachal Pradesh</option>
            <option>Jharkhand</option>
            <option>Karnataka</option>
            <option>Kerala</option>
            <option>Madhya Pradesh</option>
            <option>Maharashtra</option>
            <option>Manipur</option>
            <option>Meghalaya</option>
            <option>Mizoram</option>
            <option>Nagaland</option>
            <option>Odisha</option>
            <option>Punjab</option>
            <option>Rajasthan</option>
            <option>Sikkim</option>
            <option>Tamil Nadu</option>
            <option>Telangana</option>
            <option>Tripura</option>
            <option>Uttar Pradesh</option>
            <option>Uttarakhand</option>
            <option>West Bengal</option>
            <option>Delhi</option>
            <option>Jammu & Kashmir</option>
            <option>Ladakh</option>
            <option>Puducherry</option>
        </select>

        <label for="stationName">Select Station</label>
        <select id="stationName" name="station_name" class="formInput" required>
            <option value="">-- Select Station --</option>
            <option>Mumbai Central</option>
            <option>New Delhi</option>
            <option>Howrah Junction</option>
            <option>Chennai Central</option>
            <option>Bengaluru City</option>
            <option>Pune Junction</option>
            <option>Ahmedabad Junction</option>
            <option>Secunderabad</option>
            <option>Patna Junction</option>
            <option>Kanpur Central</option>
        </select>

        <label for="stationIncidentTime">Incident Date & Time</label>
        <input type="datetime-local" id="stationIncidentTime" name="incident_time" class="formInput" required>

        <label for="complaintDesc">Complaint Description</label>
        <textarea id="complaintDesc" name="description" class="formTextarea" placeholder="Describe your complaint"></textarea>

        <label for="uploadFile">Upload File (optional)</label>
        <input type="file" id="uploadFile" name="media" class="formInput">

        <button type="submit" class="submitBtn">Submit Station Complaint</button>

    </form>

</div>
