document.addEventListener("DOMContentLoaded", function () {
    loadTrainForm();
});

function loadTrainForm() {
    fetch("./app/views/customer/busComplaint.php")
        .then(response => response.text())
        .then(data => {
            document.getElementById("formArea").innerHTML = data;

            setTrainDateTime();      
            attachComplaintSubmit(); 
        })
        .catch(err => {
            console.error("Form load error:", err);
        });

    document.querySelectorAll(".g-tab").forEach(tab => {
        tab.classList.remove("active");
    });

    document.querySelector(".g-tab").classList.add("active");
}

function setTrainDateTime() {
    const now = new Date();

    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const day = String(now.getDate()).padStart(2, '0');
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');

    const currentDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;

    const dateInput = document.getElementById("incidentTime");
    if (dateInput) {
        dateInput.value = currentDateTime;
    }
}

function attachComplaintSubmit() {
    const form = document.querySelector(".complaintForm");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const formArea = document.getElementById("formArea");

        fetch("index.php?page=submit", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {

            if (data.success) {
                formArea.innerHTML = `
                    <div class="result-box success">
                        <h3>Complaint Registered Successfully!</h3>
                    </div>`;
            } else {
                formArea.innerHTML = `
                    <div class="result-box error">
                        <h3>Submission Failed!</h3>
                    </div>`;
            }

        })
        .catch(err => {
            console.error("Submit error:", err);

            formArea.innerHTML = `
                <div class="result-box error">
                    <h3>Server Error! Please try again.</h3>
                </div>`;
        });
    });
}
