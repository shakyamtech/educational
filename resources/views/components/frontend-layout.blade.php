
<!doctype html>
<html lang="en">
<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--====== Title ======-->
    <title>MSoft - Microsoft Silverlight Institute</title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="/template/images/favicon.png" type="image/png">

    <!--====== Slick css ======-->
    <link rel="stylesheet" href="/template/css/slick.css">

    <!--====== Animate css ======-->
    <link rel="stylesheet" href="/template/css/animate.css">

    <!--====== Nice Select css ======-->
    <link rel="stylesheet" href="/template/css/nice-select.css">

    <!--====== Nice Number css ======-->
    <link rel="stylesheet" href="/template/css/jquery.nice-number.min.css">

    <!--====== Magnific Popup css ======-->
    <link rel="stylesheet" href="/template/css/magnific-popup.css">

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="/template/css/bootstrap.min.css">

    <!--====== Fontawesome css ======-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!--====== Default css ======-->
    <link rel="stylesheet" href="/template/css/default.css">

    <!--====== Style css ======-->
    <link rel="stylesheet" href="/template/css/style.css">

    <!--====== Responsive css ======-->
    <link rel="stylesheet" href="/template/css/responsive.css">



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <!--====== PRELOADER PART START ======-->

    <div class="preloader">
        <div class="loader rubix-cube">
            <div class="layer layer-1"></div>
            <div class="layer layer-2"></div>
            <div class="layer layer-3 color-1"></div>
            <div class="layer layer-4"></div>
            <div class="layer layer-5"></div>
            <div class="layer layer-6"></div>
            <div class="layer layer-7"></div>
            <div class="layer layer-8"></div>
        </div>
    </div>

    <!--====== PRELOADER PART START ======-->

    <!--====== HEADER PART START ======-->
    <x-frontend-header/>
    <!--====== HEADER PART ENDS ======-->

    <!--====== SEARCH BOX PART START ======-->

    <div class="search-box">
        <div class="serach-form">
            <div class="closebtn">
                <span></span>
                <span></span>
            </div>
                <form action="{{ url('/search') }}" method="GET" class="w-full max-w-2xl mx-auto">
                    <div class="relative">
                        <input
                            type="text"
                            name="query"
                            placeholder="Search courses..."
                            value="{{ request('query') }}"
                            class="w-full rounded-full py-4 px-6 text-gray-700 leading-tight focus:outline-none focus:shadow-outline shadow-lg border-none"
                        >
                        <button type="submit" class="absolute right-4 top-1/2 transform -translate-y-1/2">
                            <svg class="h-6 w-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
        </div> <!-- serach form -->
    </div>

    <!--====== SEARCH BOX PART ENDS ======-->

    {{$slot}}

    <!--====== FOOTER PART START ======-->

    <x-frontend-footer/>

    <!--====== FOOTER PART ENDS ======-->

    <!--====== BACK TO TP PART START ======-->

    <a href="#" class="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!--====== BACK TO TP PART ENDS ======-->


    <!--====== jquery js ======-->
    <script src="/template/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="/template/js/vendor/jquery-1.12.4.min.js"></script>

    <!--====== Bootstrap js ======-->
    <script src="/template/js/bootstrap.min.js"></script>

    <!--====== Slick js ======-->
    <script src="/template/js/slick.min.js"></script>

    <!--====== Magnific Popup js ======-->
    <script src="/template/js/jquery.magnific-popup.min.js"></script>

    <!--====== Counter Up js ======-->
    <script src="/template/js/waypoints.min.js"></script>
    <script src="/template/js/jquery.counterup.min.js"></script>

    <!--====== Nice Select js ======-->
    <script src="/template/js/jquery.nice-select.min.js"></script>

    <!--====== Nice Number js ======-->
    <script src="/template/js/jquery.nice-number.min.js"></script>

    <!--====== Count Down js ======-->
    <script src="/template/js/jquery.countdown.min.js"></script>

    <!--====== Validator js ======-->
    <script src="/template/js/validator.min.js"></script>

    <!--====== Ajax Contact js ======-->
    <script src="/template/js/ajax-contact.js"></script>

    <!--====== Main js ======-->
    <script src="/template/js/main.js"></script>

    <!--====== Map js ======-->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDC3Ip9iVC0nIxC6V14CKLQ1HZNF_65qEQ" async defer></script>
    <script src="/template/js/map-script.js"></script>


    {{-- what'sapp --}}
    <a href="https://wa.me/9779851180556?text=Hello!%20I%20have%20a%20question%20about%20the%20courses."
   target="_blank"
   class="whatsapp-official-btn">

    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 448 512" fill="white">
        <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.1 0-65.6-8.9-93.9-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-5.5-2.8-23.2-8.5-44.2-27.1-16.4-14.6-27.4-32.7-30.6-38.2-3.2-5.6-.3-8.6 2.5-11.3 2.5-2.5 5.5-6.5 8.3-9.7 2.8-3.3 3.7-5.6 5.6-9.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 13.2 5.7 23.5 9.2 31.6 11.8 13.3 4.2 25.4 3.6 35 2.2 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
    </svg>

    <span class="whatsapp-btn-text">Need any help?</span>
</a>

<style>

    .whatsapp-official-btn {
        position: fixed;
        /* Increased bottom value so it doesn't hide your yellow button */
        bottom: 70px;
        right: 10px;
        background-color: #25D366;
        color: white;
        padding: 10px 22px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        /* High Z-index ensures it stays above the hero image */
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        transition: all 0.3s ease;
    }

    .whatsapp-btn-text {
        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        font-weight: 600;
        font-size: 15px;
        white-space: nowrap;
        color: white;
    }

    .whatsapp-official-btn:hover {
        background-color: #128C7E;
        transform: scale(1.08);
        color: white;
    }
    @media (max-width: 768px) {
    .whatsapp-official-btn {
        bottom: 70px;
        right: 10px;
        padding: 8px 14px;
    }

    .whatsapp-btn-text {
        display: none; /* only icon on mobile */
    }

}


/* for form modal */
/* Send Inquiry Button Hover & Press */
.btn-send-inquiry {
    transition: all 0.3s ease;
}
.btn-send-inquiry:hover {
    background-color: #ffdb4d !important; /* Lighter yellow */
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(255, 193, 7, 0.4);
}
.btn-send-inquiry:active {
    transform: translateY(1px);
    background-color: #e6ac00 !important; /* Darker yellow when pressed */
}

/* Close (X) Button Hover & Press */
.btn-close-x {
    transition: all 0.2s ease;
}
.btn-close-x:hover {
    color: #ffc107 !important; /* Turns brand yellow */
    background: rgba(255, 255, 255, 0.1);
    transform: rotate(90deg);
}
.btn-close-x:active {
    transform: scale(0.9);
}
.teacher-avatar {
    width: 60px;        /* Adjust size as needed */
    height: 60px;
    border-radius: 50%; /* Keeps it circular */
    object-fit: cover;  /* Prevents stretching */
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.teacher-card {
    position: relative;
    margin-top: 20px;
}

.teacher-info {
    position: relative; /* remove absolute */
    bottom: auto;
    left: auto;
    transform: none;
    width: 100%;
    margin-top: -30px;
}

@media (max-width: 768px) {
    .teacher-info {
        margin-top: -20px;
        padding: 10px;
        font-size: 14px;
    }

    .teacher-avatar {
        width: 20;
        height: 20;
    }
}
#admissionModal {
    overflow: auto !important;
}

#admissionModal .modal-content,
#admissionModal .modal-body {
    overflow: visible !important;
}
@media (max-width: 768px) {
    .singel-teachers .cont {
        margin-top: 10px !important;
    }

}


/* This forces the icons to stay in one row on mobile */
.header-icons-container {
    display: flex;
    align-items: center;
    gap: 15px; /* Adjust spacing between icons */
    flex-wrap: nowrap !important;
}

/* Make icons slightly smaller on very small screens if needed */
@media (max-width: 480px) {
    .header-icons-container i {
        font-size: 18px !important;
    }
    .header-icons-container span {
        width: 15px !important;
        height: 15px !important;
        font-size: 8px !important;
    }
}
</style>


<script>
    function comingSoon() {
        Swal.fire({
            title: 'Coming Soon!',
            text: 'The Student Login feature for Microsoft Silverlight Institute is under development.',
            icon: 'info',
            confirmButtonText: 'Got it',
            confirmButtonColor: '#ffc107' // Matches your yellow theme
        });
    }

// --- Add this inside your existing <script> tag ---

function openModal() {
    const modal = document.getElementById('admissionModal');
    if (modal) {
        // We use style.display to force it to show regardless of Tailwind classes
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        console.log("Modal opened successfully");
    } else {
        console.log("Modal HTML element not found!");
    }
}

function closeModal() {
    const modal = document.getElementById('admissionModal');
    if (modal) {
        modal.style.display = 'none'; // Hides the popup

        // THIS IS THE FIX: This turns your scrolling back ON
        document.body.style.overflow = 'auto';

        console.log("Scroll unlocked!");
    }
}


// Auto-trigger after 3 seconds
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(openModal, 3000);

});

</script>
</body>
</html>
