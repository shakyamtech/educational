<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Verification - MS Silverlight</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ time() }}">
</head>
<body class="bg-gray-100 flex flex-col min-h-screen items-center p-4">

    <div class="mb-8 mt-4">
        <img src="{{ asset('images/logo.png') }}" alt="MS Silverlight Logo" class="h-16">
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden w-full max-w-sm border-t-8 border-blue-600">
        <div class="bg-green-50 p-4 flex flex-col items-center border-b border-green-100">
            <div class="bg-green-500 text-white rounded-full p-2 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-green-700 font-bold text-xl uppercase tracking-wider">Verified Student</h1>
        </div>

        <div class="p-6 flex flex-col items-center">
            <div class="w-32 h-32 rounded-full border-4 border-gray-200 overflow-hidden mb-4 shadow-sm">
                <img src="{{ asset('storage/' . $student->photo) }}" alt="Student Photo" class="w-full h-full object-cover">
            </div>

            <h2 class="text-2xl font-bold text-gray-800 text-center">{{ $student->name }}</h2>
            <p class="text-blue-600 font-semibold mb-6 italic">{{ $student->course->name ?? 'Graphic Design' }}</p>

            <div class="w-full space-y-3">
                <div class="flex justify-between text-sm border-b pb-2">
                    <span class="text-gray-500">Registration No:</span>
                    <span class="font-bold text-gray-700">{{ $student->reg_no }}</span>
                </div>
                <div class="flex justify-between text-sm border-b pb-2">
                    <span class="text-gray-500">Roll Number:</span>
                    <span class="font-bold text-gray-700">{{ $student->roll_no }}</span>
                </div>
                <div class="flex justify-between text-sm border-b pb-2">
                    <span class="text-gray-500">Enrollment Date:</span>
                    <span class="font-bold text-gray-700">{{ $student->admitted_date ?? 'N/A' }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Status:</span>
                    <span class="text-green-600 font-bold">Active</span>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 p-4 text-center">
            <p class="text-xs text-gray-400 uppercase font-medium">Official Digital Record</p>
            <p class="text-xs text-gray-400">Microsoft Silverlight Institute, Lagankhel</p>
        </div>
    </div>

    {{-- attendance table --}}
    <div style="margin-top: 30px; border-top: 2px solid #eee; padding: 20px; text-align: center; background: #fdfdfd; width: 100%; max-w: 384px; border-radius: 16px;">
        <h3 style="color: #333; font-weight: bold;">Class Check-in</h3>
        <p style="font-size: 0.9em; color: #666; margin-bottom: 15px;">Make sure your GPS/Location is turned on.</p>

        @if(session('error'))
            <div style="color: red; padding: 10px; font-weight: bold; margin-bottom: 10px;">{{ session('error') }}</div>
        @endif

        <form id="attendanceForm" action="{{ route('attendance.mark', $student->id) }}" method="POST">
            @csrf
            <input type="hidden" name="lat" id="lat">
            <input type="hidden" name="lng" id="lng">

            <button type="button" onclick="getLocationAndSubmit()" id="attendanceBtn" style="background: #004a99; color: white; padding: 15px 30px; border: none; border-radius: 8px; font-size: 1.1em; cursor: pointer; width: 100%; transition: 0.3s; font-weight: bold;">
                ✅ Confirm Attendance
            </button>
        </form>
    </div>

    <script>
    // 2. Trigger the Animation if Success session exists
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Attendance Done!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 4000, // Stays for 4 seconds so they definitely see it
            timerProgressBar: true,
            background: '#ffffff',
            iconColor: '#22c55e',
            customClass: {
                title: 'text-2xl font-bold text-green-600',
                popup: 'rounded-2xl shadow-2xl border-t-8 border-green-500'
            }
        });
    @endif

    function getLocationAndSubmit() {
        const btn = document.getElementById('attendanceBtn');
        btn.innerHTML = "📍 Checking Location...";
        btn.disabled = true;
        btn.style.opacity = "0.7";

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    document.getElementById('lat').value = position.coords.latitude;
                    document.getElementById('lng').value = position.coords.longitude;
                    document.getElementById('attendanceForm').submit();
                },
                function(error) {
                    btn.innerHTML = "✅ Confirm Attendance";
                    btn.disabled = false;
                    btn.style.opacity = "1";
                    Swal.fire({
                        icon: 'error',
                        title: 'Location Required',
                        text: 'Please allow location access to mark your attendance.'
                    });
                },
                { enableHighAccuracy: true }
            );
        } else {
            alert("Your browser does not support GPS location.");
            btn.disabled = false;
        }
    }
    </script>

    <div class="mt-6 w-full max-w-sm">
        <a href="tel:015430967" class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg font-bold shadow-md hover:bg-blue-700 transition">
            Contact Institute
        </a>
    </div>

    <footer class="mt-auto py-6 text-gray-500 text-sm">
        &copy; {{ date('Y') }} msilverlight.com.np
    </footer>

</body>
</html>
