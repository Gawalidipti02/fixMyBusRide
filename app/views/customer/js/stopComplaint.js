function loadStationForm() {
    fetch("./app/views/customer/stopComplaint.php")
        .then(res => res.text())
        .then(data => {
            document.getElementById("formArea").innerHTML = data;

            setStationDateTime();     
            attachComplaintSubmit();  
        })
        .catch(err => console.log("Station Form Load Error:", err));

    document.querySelectorAll(".g-tab").forEach(tab => {
        tab.classList.remove("active");
    });

    document.querySelectorAll(".g-tab")[1].classList.add("active");
}

function setStationDateTime() {
    const now = new Date();
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    const h = String(now.getHours()).padStart(2, '0');
    const min = String(now.getMinutes()).padStart(2, '0');

    const dt = `${y}-${m}-${d}T${h}:${min}`;

    const input = document.getElementById("stationIncidentTime");
    if (input) input.value = dt;
}
