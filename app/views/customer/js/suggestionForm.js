const formArea = document.querySelector(".form-area");

// TAB CLICK HANDLER
document.querySelectorAll(".g-tab").forEach(tab => {
    tab.addEventListener("click", function () {

        document.querySelectorAll(".g-tab").forEach(t => {
            t.classList.remove("active");
        });

        this.classList.add("active");

        if (this.dataset.form === "suggestions") {
            loadForm("?page=suggestionForm");
        }
    });
});

// LOAD FORM
function loadForm(file) {
    fetch(file)
        .then(res => res.text())
        .then(data => {
            formArea.innerHTML = data;
            attachFormHandlers();
        })
        .catch(err => {
            console.error("Form Load Error:", err);
            formArea.innerHTML = "<p>Error loading form</p>";
        });
}

// ATTACH EVENTS
function attachFormHandlers() {
    const suggestionForm = document.getElementById("suggestionForm");

    if (suggestionForm) {
        suggestionForm.addEventListener("submit", function (e) {
            e.preventDefault();
            saveSuggestion();
        });
    }
}

// SAVE SUGGESTION
async function saveSuggestion() {

    const suggestionInput = document.getElementById("suggestion");
    const messageBox = document.getElementById("suggestionMessage");

    if (!suggestionInput || !messageBox) return;

    const suggestionText = suggestionInput.value.trim();

    if (suggestionText === "") {
        messageBox.innerHTML = "<p style='color:red;'>Please enter suggestion</p>";
        return;
    }

    try {
        const response = await fetch("?page=saveSuggestion", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ suggestion: suggestionText })
        });

        const data = await response.json();

        if (data.status) {
            formArea.innerHTML = `
                <div class="result-box success">
                    <h3>Suggestion Submitted Successfully !</h3>
                </div>`;
        } else {
            formArea.innerHTML = `
                <div class="result-box error">
                    <h3>Submission Failed !</h3>
                </div>`;
        }

    } catch (error) {
        console.error("API Error:", error);

        formArea.innerHTML = `
            <div class="result-box error">
                <h3>Server Error</h3>
            </div>`;
    }
}