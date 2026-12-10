let currentPage = 1;
const limit = 5; // must match controller limit


// LOAD SUGGESTION UI
async function loadSuggestions()
{
    const rightContent = document.getElementById("rightContent");

    try {
        const res = await fetch("?page=adminSuggestionList");
        const data = await res.text();

        rightContent.innerHTML = data;
        setActiveMenu("suggestionTab");

        // load first page
        fetchSuggestionData(1);

    } catch(err){
        console.error("Load Error:", err);
    }
}

// FETCH PAGINATED DATA
async function fetchSuggestionData(page = 1)
{
    currentPage = page;

    try {
        const response = await fetch(`?page=getSuggestions&pageNo=${page}`);
        const res = await response.json();

        const tbody = document.querySelector(".suggestion-table tbody");
        if(!tbody) return;

        tbody.innerHTML = "";

        res.data.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td>${item.id}</td>
                    <td>${item.suggestion}</td>
                </tr>
            `;
        });

        updatePagination(res.total);

        // show pagination again after normal load
        const pagination = document.querySelector(".pagination-container");
        if(pagination) pagination.style.display = "flex";

    } catch(err){
        console.error("API Error:", err);
    }
}


// BUILD PAGE BUTTONS
function updatePagination(total)
{
    const totalPages = Math.ceil(total / limit);
    const container = document.querySelector(".page-numbers");

    if(!container) return;

    container.innerHTML = "";

    for(let i = 1; i <= totalPages; i++)
    {
        container.innerHTML += `
            <button class="page-btn ${i===currentPage?'active':''}"
                onclick="fetchSuggestionData(${i})">
                ${i}
            </button>
        `;
    }

    const prevBtn = document.querySelector(".prev-btn");
    const nextBtn = document.querySelector(".next-btn");

    if(prevBtn){
        prevBtn.onclick = () => {
            if(currentPage > 1)
                fetchSuggestionData(currentPage - 1);
        };
    }

    if(nextBtn){
        nextBtn.onclick = () => {
            if(currentPage < totalPages)
                fetchSuggestionData(currentPage + 1);
        };
    }
}


// ACTIVE MENU
function setActiveMenu(id)
{
    document.querySelectorAll(".menuItem")
        .forEach(item => item.classList.remove("active"));

    const activeItem = document.getElementById(id);
    if (activeItem)
        activeItem.classList.add("active");
}


// SEARCH BY ID
async function searchSuggestionById()
{
    const idInput = document.getElementById("searchSuggestionId");

    if(!idInput){
        console.error("Search input missing");
        return;
    }

    const id = idInput.value.trim();

    // empty search → reload paginated list
    if(!id){
        fetchSuggestionData(1);
        return;
    }

    try {
        const response = await fetch(`?page=searchSuggestion&id=${id}`);
        const data = await response.json();

        const tbody = document.querySelector(".suggestion-table tbody");
        if(!tbody) return;

        tbody.innerHTML = "";

        // hide pagination during search
        const pagination = document.querySelector(".pagination-container");
        if(pagination) pagination.style.display = "none";

        if(!data || data.length === 0){
            tbody.innerHTML = "<tr><td colspan='2'>No data found</td></tr>";
            return;
        }

        data.forEach(item => {
            tbody.innerHTML += `
                <tr>
                    <td>${item.id}</td>
                    <td>${item.suggestion}</td>
                </tr>
            `;
        });

    } catch(err){
        console.error("Search Error:", err);
    }
}