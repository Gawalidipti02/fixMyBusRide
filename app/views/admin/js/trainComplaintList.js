window.showComplaints = function (event, type = 'bus') {

    fetch(`?page=getAllComplaints&type=${type}`)
        .then(res => res.json())
        .then(data => {

            const container = document.getElementById("rightContent");
            if (!container) return;

            container.innerHTML = '';

            const listContainer = document.createElement("div");
            listContainer.classList.add("trainListContainer");

            listContainer.innerHTML = `
                <h3 class="trainListTitle">
                    ${type === 'bus' ? 'Bus Complaints' : 'Bus Stop Complaints'}
                </h3>
            `;

            const accordion = document.createElement("div");
            accordion.classList.add("complaintAccordion");
            listContainer.appendChild(accordion);

            if (data.status && data.complaints.length > 0) {

                data.complaints.forEach((c, index) => {

                    const box = document.createElement("div");
                    box.classList.add("complaintBox");

                    box.innerHTML = `
                        <div class="complaintHeader">
                            Complaint ${index + 1}
                        </div>
                        <div class="complaintBody"></div>
                    `;

                    box.dataset.id = c.id;
                    box.dataset.name = c.name || '-';
                    box.dataset.email = c.email || '-';
                    box.dataset.contact = c.mobile || '-';
                    box.dataset.description = c.description || '-';
                    box.dataset.date = c.created_at || '-';
                    box.dataset.status = c.status || 'Pending';

                  if (type === 'bus') {
                        box.dataset.pnr = c.pnr || '-';
                        box.dataset.bus_no = c.bus_no || '-';
                    } else {
                        box.dataset.stop_name = c.stop_name || '-';
                    }

                    accordion.appendChild(box);
                });

            } else {
                accordion.innerHTML = `<p>No complaints found.</p>`;
            }

            container.appendChild(listContainer);
        });
};


document.addEventListener("click", function (e) {

    const header = e.target.closest(".complaintHeader");
    if (!header) return;

    const box = header.parentElement;
    const body = header.nextElementSibling;

    document.querySelectorAll(".complaintBody").forEach(b => {
        if (b !== body) b.classList.remove("show");
    });

    document.querySelectorAll(".complaintHeader").forEach(h => {
        if (h !== header) h.classList.remove("active");
    });

    if (!body.innerHTML.trim()) {

        let innerHTML = `
            <p><b>Name:</b> ${box.dataset.name}</p>
            <p><b>Email:</b> ${box.dataset.email}</p>
            <p><b>Contact:</b> ${box.dataset.contact}</p>
            <p><b>Date:</b> ${box.dataset.date}</p>
        `;

        if (box.dataset.pnr !== undefined) {

            innerHTML += `
                <p><b>PNR:</b> ${box.dataset.pnr}</p>
                <p><b>Bus No:</b> ${box.dataset.bus_no}</p>
                <p><b>Status:</b> ${box.dataset.status}</p>
                <p><b>Description:</b> ${box.dataset.description}</p>
            `;

        } else {

            innerHTML += `
                <p><b>Stop:</b> ${box.dataset.stop_name}</p>
                <p><b>Status:</b> ${box.dataset.status}</p>
                <p><b>Description:</b> ${box.dataset.description}</p>
            `;
        }

        // Button Logic
        if (box.dataset.status === "Resolved") {

        } else if (box.dataset.status === "In Progress") {

            // ❌ Revert button NOT shown
            innerHTML += `
                <button class="complaintSolve">
                    Complaint Solve
                </button>
            `;

        }   else {
            innerHTML += `
                <button class="revertEmail">
                    Revert Email <i class="fa-solid fa-envelope"></i>
                </button>
                <button class="complaintSolve">
                    Complaint Solve
                </button>
            `;
        }

        body.innerHTML = innerHTML;
    }

    body.classList.toggle("show");
    header.classList.toggle("active");
});


document.addEventListener("click", function (e) {

    const solveBtn = e.target.closest(".complaintSolve");
    if (!solveBtn) return;

    const box = solveBtn.closest(".complaintBox");
    const id = box.dataset.id;

    fetch("?page=updateComplaintStatus", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            status: "Resolved"
        })
    })
    .then(res => res.json())
    .then(response => {

        if (response.success) {

            const body = box.querySelector(".complaintBody");
            const header = box.querySelector(".complaintHeader");

            // Update status locally
            box.dataset.status = "Resolved";

            // Show success message FIRST
            body.innerHTML = `
                <div class="completedMessage">
                    Complaint successfully resolved ✅
                </div>
            `;

            body.classList.add("show");
            header.classList.add("active");

            // After 3 seconds collapse completely
            setTimeout(() => {

                body.innerHTML = "";
                body.classList.remove("show");
                header.classList.remove("active");

            }, 3000);
        }

    });
});
let currentComplaintId = null;

document.addEventListener("click", function (e) {

    const revertBtn = e.target.closest(".revertEmail");
    if (!revertBtn) return;

    const box = revertBtn.closest(".complaintBox");
    const id = box.dataset.id;
    const userEmail = box.dataset.email;

    console.log("Updating ID:", id);

    fetch("?page=updateComplaintStatus", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            status: "In Progress"
        })
    })
    .then(res => res.json())
    .then(response => {

        if (response.success) {

            box.dataset.status = "In Progress";
            currentComplaintId = id;

            const modal = document.getElementById("mailModal");
            const mailTo = document.getElementById("mailTo");
            const mailSubject = document.getElementById("mailSubject");
            const mailMessage = document.getElementById("mailMessage");

            if (!modal || !mailTo || !mailSubject || !mailMessage) {
                console.error("Mail modal elements not loaded yet");
                return;
            }

            mailTo.value = userEmail;
            mailSubject.value = "Your Complaint is In Progress";
            mailMessage.value =
`Hello,

Your complaint is now In Progress.

Regards,
RailMate Support`;

            modal.classList.add("show");
        } 
        else {
            console.error("Status update failed:", response.message);
        }

    })
    .catch(err => {
        console.error("Status update error:", err);
    });

});
// ===== MAIL MODAL CLOSE HANDLER =====
document.addEventListener("click", function (e) {

    // Close button click
    if (e.target && e.target.id === "closeMailModal") {
        closeMailModal();
    }

    // Background overlay click
    if (e.target && e.target.id === "mailModal") {
        closeMailModal();
    }

});

function closeMailModal() {
    const modal = document.getElementById("mailModal");
    if (modal) {
        modal.classList.remove("show");
    }
}
document.addEventListener("click", function (e) {

    const sendBtn = e.target.closest("#sendMailBtn");
    if (!sendBtn) return;

    const mailTo = document.getElementById("mailTo").value.trim();
    const mailSubject = document.getElementById("mailSubject").value.trim();
    const mailMessage = document.getElementById("mailMessage").value.trim();

    if (!mailTo || !mailSubject || !mailMessage) {
        alert("Please fill all fields!");
        return;
    }

    fetch("?page=sendComplaintMail", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            to: mailTo,
            subject: mailSubject,
            message: mailMessage
        })
    })
    .then(res => res.json())
    .then(response => {

        if (response.success) {
            alert("Mail sent successfully ✅");
            closeMailModal();
        } else {
            alert("Mail sending failed ❌");
            console.log(response);
        }

    })
    .catch(err => console.error("Mail API Error:", err));
});