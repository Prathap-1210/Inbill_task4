/* ==========================================================
   InBill Dashboard
   dashboard.js
   Version : 1.0
==========================================================*/

"use strict";

/* ==========================================================
   DOM Elements
==========================================================*/

const dashboard = document.querySelector(".ib-dashboard");

const statCards = document.querySelectorAll(".ib-stat-card");

const quickButtons = document.querySelectorAll(".ib-actions button");

const tableButtons = document.querySelectorAll(".ib-table-btn");

const notificationPanel = document.querySelector(".ib-notification-panel");

const notificationBtn = document.querySelector(".ib-notification-btn");



notificationBtn.addEventListener("click",()=>{

notificationPanel.classList.toggle("show");

});

document.addEventListener("click",(e)=>{

if(

!notificationPanel.contains(e.target)

&&

!notificationBtn.contains(e.target)

){

notificationPanel.classList.remove("show");

}

});


const themeBtn = document.querySelector(".ib-theme-btn");


const salesChartCanvas = document.getElementById("salesChart");


/* ==========================================================
   Dashboard Initialization
==========================================================*/

document.addEventListener("DOMContentLoaded", () => {

    initializeDashboard();

});


function initializeDashboard(){

    animateStatistics();

    initializeChart();

}

/* ==========================================================
   Statistics Counter Animation
==========================================================*/

function animateStatistics() {

    statCards.forEach((card) => {

        const heading = card.querySelector("h3");

        if (!heading) return;

        let value = heading.textContent;

        const isCurrency = value.includes("₹");

        value = value.replace(/[₹,]/g, "");

        value = parseFloat(value);

        if (isNaN(value)) return;

        animateCounter(
            heading,
            value,
            1000,
            isCurrency
        );

    });

}


function animateCounter(element,target,duration,isCurrency=false){

    let start = 0;

    const increment = target / (duration / 16);

    const timer = setInterval(()=>{

        start += increment;

        if(start >= target){

            start = target;

            clearInterval(timer);

        }

        if(isCurrency){

            element.textContent =
                "₹" + Math.floor(start).toLocaleString("en-IN");

        }else{

            element.textContent =
                Math.floor(start).toLocaleString("en-IN");

        }

    },16);

}

/* ==========================================================
   Sales Chart
==========================================================*/

function initializeChart(){

    if(!salesChartCanvas) return;

    new Chart(salesChartCanvas,{

        type:"line",

        data:{

            labels:[

                "Jan",

                "Feb",

                "Mar",

                "Apr",

                "May",

                "Jun",

                "Jul",

                "Aug",

                "Sep",

                "Oct",

                "Nov",

                "Dec"

            ],

            datasets:[{

                label:"Sales",

                data: monthlySales,

                borderColor:"#2563eb",

                backgroundColor:"rgba(37,99,235,.15)",

                fill:true,

                borderWidth:4,

                tension:.4,

                pointRadius:5,

                pointHoverRadius:7,

                pointBackgroundColor:"#2563eb"

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            animation:{

                duration:1500,

                easing:"easeOutQuart"

            },

            plugins:{

                legend:{

                    display:false

                }

            },

            scales:{

                y:{

                    beginAtZero:true,

                    ticks:{

                        callback:(value)=>{

                            return "₹" + value.toLocaleString("en-IN");

                        }

                    }

                }

            }

        }

    });

}

/* ==========================================================
   Theme Manager
==========================================================*/

const THEME_KEY = "inbill-theme";

/* ==========================================================
   Load Saved Theme
==========================================================*/

function loadTheme() {

    if (!themeBtn) return;

    const savedTheme = localStorage.getItem(THEME_KEY);

    if (savedTheme === "dark") {

        document.body.classList.add("dark-mode");
        themeBtn.textContent = "light_mode";

    } else {

        document.body.classList.remove("dark-mode");
        themeBtn.textContent = "dark_mode";

    }

}

/* ==========================================================
   Toggle Theme
==========================================================*/

function toggleTheme() {

    if (!themeBtn) return;

    const darkMode = document.body.classList.toggle("dark-mode");

    if (darkMode) {

        localStorage.setItem(THEME_KEY, "dark");
        themeBtn.textContent = "light_mode";

    } else {

        localStorage.setItem(THEME_KEY, "light");
        themeBtn.textContent = "dark_mode";

    }

}

/* ==========================================================
   Initialize Theme
==========================================================*/

loadTheme();

if (themeBtn) {

    themeBtn.addEventListener("click", toggleTheme);

}


/* ==========================================================
   Notification System
==========================================================*/

function showNotification() {

    // Remove existing toast
    const oldToast = document.querySelector(".ib-toast");

    if (oldToast) {
        oldToast.remove();
    }

    // Create toast
    const toast = document.createElement("div");

    toast.className = "ib-toast";

    toast.innerHTML = `
        <span class="material-icons ib-toast-icon">
            notifications
        </span>

        <div class="ib-toast-content">
            <strong>Notifications</strong>
            <p>No new notifications available.</p>
        </div>
    `;

    document.body.appendChild(toast);

    // Show animation
    requestAnimationFrame(() => {
        toast.classList.add("show");
    });

    // Hide automatically
    setTimeout(() => {

        toast.classList.remove("show");

        setTimeout(() => {

            toast.remove();

        }, 300);

    }, 3000);

}

/* ==========================================================
   Notification Button
==========================================================*/

if (notificationBtn) {

    notificationBtn.addEventListener("click", showNotification);

}

/* ==========================================================
   Dashboard Card Animation
==========================================================*/

statCards.forEach(card => {

    card.addEventListener("mouseenter", () => {

        card.style.transform = "translateY(-8px)";

    });

    card.addEventListener("mouseleave", () => {

        card.style.transform = "translateY(0px)";

    });

});

/* ==========================================================
   Fade Animation
==========================================================*/

window.addEventListener("load", () => {

    document.body.classList.add("loaded");

});

/* ==========================================================
   Resize Handler
==========================================================*/

window.addEventListener("resize", () => {

    if (window.innerWidth < 992) {

        console.log("Tablet Layout");

    }

});

/* ==========================================================
   InBill Dashboard
   Part 3
   Quick Actions
   Table Actions
   Ripple Effect
   Utility Functions
==========================================================*/


/* ==========================================================
   Quick Action Buttons
==========================================================*/

const quickActionRoutes = {

    "Add Product":"../../manager/products/products.html",

    "Create Bill":"../../manager/billing/billing.html",

    "Add Customer":"../../manager/customers/customers.html",

    "View Reports":"../../manager/reports/reports.html"

};


quickButtons.forEach(button=>{

    button.addEventListener("click",()=>{

        const page = button.textContent.trim();

        if(quickActionRoutes[page]){

            /*
               Enable this after
               all pages are created
            */

            // window.location.href = quickActionRoutes[page];

            showToast(

                page,

                "This module is under development."

            );

        }

    });

});


/* ==========================================================
   Table Buttons
==========================================================*/

tableButtons.forEach(button=>{

    button.addEventListener("click",()=>{

        const row = button.closest("tr");

        const invoice = row.cells[0].textContent;

        showToast(

            "Invoice",

            invoice + " opened."

        );

    });

});


/* ==========================================================
   Generic Toast
==========================================================*/

function showToast(title,message){

    const oldToast=document.querySelector(".ib-toast");

    if(oldToast){

        oldToast.remove();

    }

    const toast=document.createElement("div");

    toast.className="ib-toast";

    toast.innerHTML=`

        <div class="ib-toast-title">

            ${title}

        </div>

        <div class="ib-toast-message">

            ${message}

        </div>

    `;

    document.body.appendChild(toast);

    requestAnimationFrame(()=>{

        toast.classList.add("show");

    });

    setTimeout(()=>{

        toast.classList.remove("show");

        setTimeout(()=>{

            toast.remove();

        },300);

    },2500);

}


/* ==========================================================
   Ripple Effect
==========================================================*/

const rippleButtons=document.querySelectorAll(

    "button"

);


rippleButtons.forEach(button=>{

    button.addEventListener("click",(event)=>{

        const ripple=document.createElement("span");

        ripple.className="ib-ripple";

        const rect=button.getBoundingClientRect();

        const size=Math.max(

            rect.width,

            rect.height

        );

        ripple.style.width=size+"px";

        ripple.style.height=size+"px";

        ripple.style.left=

            event.clientX-

            rect.left-

            size/2+

            "px";

        ripple.style.top=

            event.clientY-

            rect.top-

            size/2+

            "px";

        button.appendChild(ripple);

        ripple.addEventListener("animationend",()=>{

            ripple.remove();

        });

    });

});


/* ==========================================================
   Keyboard Shortcuts
==========================================================*/

document.addEventListener(

    "keydown",

    function(event){

        /*
           CTRL + K
        */

        if(event.ctrlKey && event.key==="k"){

            event.preventDefault();

            showToast(

                "Shortcut",

                "Global Search (Coming Soon)"

            );

        }

        /*
           ESC
        */

        if(event.key==="Escape"){

            const toast=document.querySelector(".ib-toast");

            if(toast){

                toast.remove();

            }

        }

    }

);


/* ==========================================================
   Utility Functions
==========================================================*/

function formatCurrency(value){

    return "₹"+

    Number(value)

    .toLocaleString(

        "en-IN"

    );

}


function currentDate(){

    return new Date()

    .toLocaleDateString(

        "en-IN"

    );

}


function currentTime(){

    return new Date()

    .toLocaleTimeString(

        "en-IN"

    );

}

/* ==========================================================
   InBill Dashboard
   Part 4
   Logout
   User Profile
   Live Clock
   Online Status
   Final Initialization
==========================================================*/


/* ==========================================================
   Live Date & Time
==========================================================*/

function updateDateTime(){

    const now = new Date();

    console.log(

        "Dashboard Loaded :",

        now.toLocaleString("en-IN")

    );

}

updateDateTime();

setInterval(updateDateTime,60000);


/* ==========================================================
   Online / Offline Status
==========================================================*/

window.addEventListener("online",()=>{

    showToast(

        "Internet",

        "Connection Restored"

    );

});

window.addEventListener("offline",()=>{

    showToast(

        "Internet",

        "You are Offline"

    );

});


/* ==========================================================
   User Profile
==========================================================*/

const userCard = document.querySelector(".ib-sidebar-user");

if(userCard){

    userCard.addEventListener("click",()=>{

        showToast(

            "Administrator",

            "Profile module will be available soon."

        );

    });

}


/* ==========================================================
   Logout
==========================================================*/

function logout(){

    const confirmLogout = confirm(

        "Are you sure you want to logout?"

    );

    if(!confirmLogout){

        return;

    }

    localStorage.removeItem("inbill-theme");

    showToast(

        "Logout",

        "Redirecting to Login..."

    );

    setTimeout(()=>{

        window.location.href ="../../backend/auth/logout.php";

    },1000);

}


/* ==========================================================
   Future Logout Button
==========================================================*/

const logoutButton = document.querySelector(

    ".ib-logout"

);

if(logoutButton){

    logoutButton.addEventListener(

        "click",

        logout

    );

}


/* ==========================================================
   Dashboard Auto Refresh
==========================================================*/

setInterval(()=>{

    console.log(

        "Refreshing Dashboard Data..."

    );

},300000);


/* ==========================================================
   Prevent Double Click
==========================================================*/

document.querySelectorAll("button")

.forEach(button=>{

    button.addEventListener(

        "dblclick",

        event=>{

            event.preventDefault();

        }

    );

});


/* ==========================================================
   Welcome Message
==========================================================*/

setTimeout(()=>{

    showToast(

        "Welcome",

        "Welcome back, Administrator."

    );

},600);


/* ==========================================================
   Application Ready
==========================================================*/

console.log(

    "===================================="

);

console.log(

    " InBill Dashboard Loaded Successfully "

);

console.log(

    " Version : 1.0 "

);

console.log(

    "===================================="
);