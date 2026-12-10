// File: app/views/customer/js/complaintStatus.js

function openComplaintStatusPage() {
    fetch("./app/views/customer/complaintStatusView.php")
        .then(res => res.text())
        .then(data => {
            document.getElementById("formArea").innerHTML = data;
        })
        .catch(err => console.log("Complaint Status Load Error:", err));

    // Handle active tab styling
    document.querySelectorAll(".g-tab").forEach(tab => tab.classList.remove("active"));
    document.querySelectorAll(".g-tab")[2].classList.add("active"); 
}

async function getComplaintStatus()
    {
        const emailInput = document.getElementById("forEmail");
        const resultDiv = document.getElementById("result");
        const registered = document.getElementById("registered");
        const inprocess = document.getElementById("inprocess");
        const completed = document.getElementById("completed");

        // ✅ Clear previous message
        resultDiv.textContent = "";

        const email = emailInput.value.trim();

        // ✅ Validation for empty email
        if (!email) {
            emailInput.value = "";
            emailInput.placeholder = "Please enter an email!";
            emailInput.classList.add("input-error");
            emailInput.focus();
            return;
        } else {
            emailInput.classList.remove("input-error");
        }

        // ✅ Reset steps
        const steps = [registered, inprocess, completed];
        steps.forEach(step => step.classList.remove("active"));

        try {

            const response = await fetch("?page=getComplaintStatusByEmail", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ email: email })
            });

            const data = await response.json();

            if (data.status) {

                const status = data.complaint_status;

                if (status === "Registered") {
                    registered.classList.add("active");
                }
                else if (status === "In Progress") {
                    registered.classList.add("active");
                    inprocess.classList.add("active");
                }
                else if (status === "Resolved") {
                    registered.classList.add("active");
                    inprocess.classList.add("active");
                    completed.classList.add("active");
                }

            } else {
                resultDiv.textContent = data.message;
            }

        } catch (err) {
            resultDiv.textContent = "Request failed!";
            console.error(err);
        }
    }
