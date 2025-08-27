const body = document.querySelector("body"),
    sidebar = body.querySelector(".sidebar"),
    toggle = body.querySelector(".tog"),
    search_btn = body.querySelector(".search-box"),
    mode_switch = body.querySelector(".toggle-switch"),
    mode_text = body.querySelector(".mode-text");

toggle.addEventListener('click', () => {
    sidebar.classList.toggle("close");
});

// Check the stored mode on page load and apply it
if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark');
    mode_text.innerHTML = "Light Mode";
} else {
    mode_text.innerHTML = "Dark Mode";
}

// Toggle the theme and update local storage on button click
mode_switch.addEventListener('click', () => {
    body.classList.toggle('dark');

    if (body.classList.contains('dark')) {
        mode_text.innerHTML = "Light Mode";
        localStorage.setItem('theme', 'dark');
    } else {
        mode_text.innerHTML = "Dark Mode";
        localStorage.setItem('theme', 'light');
    }
});

// ---------------jQuery----------------------
$(document).ready(function() {

    // Check if there's a stored tab in local storage
    let activeTab = localStorage.getItem('activeTab');

    if (activeTab) {
        $('.active').removeClass('active');
        $('.show').removeClass('show');
        $('#' + activeTab).addClass('active');
        $('.' + activeTab).addClass('show');
    } else {
        $('#tab1').addClass('active');
        $('.tab1').addClass('show');
    }

    $('#tabs li').click(function() {
        $('.active').removeClass('active');
        $(this).addClass('active');

        let tab = $(this).attr('id');
        $('.show').removeClass('show');
        $('.' + tab).addClass('show');

        // Store the active tab in local storage
        localStorage.setItem('activeTab', tab);
    });
});

// -------------------------home-tabs------------------------------------

$(document).ready(function() {

    // Check if there's a stored home tab in local storage
    let activeHomeTab = localStorage.getItem('activeHomeTab');

    if (activeHomeTab) {
        $('.Homeactive').removeClass('Homeactive');
        $('.Homeshow').removeClass('Homeshow');
        $('#' + activeHomeTab).addClass('Homeactive');
        $('.' + activeHomeTab).addClass('Homeshow');
    } else {
        $('#home_tab1').addClass('Homeactive');
        $('.home_tab1').addClass('Homeshow');
    }

    $('#home_tabs li').click(function() {
        $('.Homeactive').removeClass('Homeactive');
        $(this).addClass('Homeactive');

        let home_tab = $(this).attr('id');
        $('.Homeshow').removeClass('Homeshow');
        $('.' + home_tab).addClass('Homeshow');

        // Store the active home tab in local storage
        localStorage.setItem('activeHomeTab', home_tab);
    });
});
