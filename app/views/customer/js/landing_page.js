function toggleAbout(){
document.getElementById("about-inline").classList.toggle("hidden");
}

function toggleGuide(){
document.getElementById("guide-inline").classList.toggle("hidden");
}

function toggleDescription(){
document.getElementById("description-inline").classList.toggle("hidden");
}

function toggleMenu(){
document.querySelector(".cards-section").classList.toggle("show-sidebar");
document.querySelector(".overlay").classList.toggle("show-overlay");
document.getElementById("about-inline").classList.toggle("hidden");
}

document.addEventListener("DOMContentLoaded", function () {
/* NEW TAB ACTIVE SWITCH */
document.querySelectorAll(".g-tab").forEach(tab=>{
tab.addEventListener("click",function(){

// remove active from all tabs
document.querySelectorAll(".g-tab").forEach(t=>{
t.classList.remove("active");
});

// add active to clicked tab
this.classList.add("active");

});
});
        if (this.id !== "complaintTab") {
            document.getElementById("formArea").innerHTML = "";
        }

    });