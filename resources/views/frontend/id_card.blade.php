<!DOCTYPE html>
<html>
<head>
    <title>Student ID - {{ $student->name }}</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
   <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ time() }}">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        #printable-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            padding: 20px;
        }

        .id-card {
            width: 355px;
            height: 228px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
            border: 1px solid #ddd;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        /* --- Header --- */
        .header {
            background-color: #004a99;
            color: white;
            padding: 5px 5px;
            text-align: center;
            flex-shrink: 0;
        }

        .header h1 {
            margin: 0;
            font-size: 15px;
            text-transform: uppercase;
        }

        .contact-info {
            font-size: 9px;
            margin-top: 1px;
        }

        .card-body {
            display: flex;
            flex-grow: 1;
            padding: 10px;
        }

        /* --- Front Left --- */
        .left-section {
            width: 30%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            border-right: 2px solid #eee;
        }

        .company-logo {
            width: 50px;
            height: 48px;
            margin-bottom: 3px;
        }

        .student-photo {
            width: 65px;
            height: 80px;
            border: 1.5px solid #004a99;
            object-fit: cover;
            border-radius: 4px;
        }

        .photo-label {
            font-size: 9px;
            font-weight: bold;
            color: #004a99;
            margin-top: 1px;
            text-transform: uppercase;
            position: relative;
            width: 100%;
            text-align: center;
        }

        /* --- Front Right --- */
      .right-section {
        width: 65%;
        padding-left: 20px;
        position: relative; /* This is the anchor */
        display: flex;
        flex-direction: column;
        min-height: 10px; /* Ensures enough space for the QR at the bottom */
    }

        .details h2 {
            margin: 2px 0 5px 0;
            font-size: 16px;
            color: #004a99;
        }

        .details p {
            margin: 2px 0;
            font-size: 11px;
            color: #333;
            line-height: 1.3;
        }

       .qr-code-wrapper {
            position: absolute;
            bottom: 5px; /* Pins it to the very bottom */
            right: 25px; /* Pins it to the right */
            line-height: 0;
        }

        /* --- Back Side --- */
        .back-main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            padding: 10px 15px;
        }

        .back-content {
            font-size: 12px;
            color: #444;
            flex-grow: 1;
        }

        .auth-section-back {
            text-align: center;
            margin-bottom: 10px;
            position: relative;
        }

        .footer-back {
            background: #eee;
            font-size: 10px;
            text-align: center;
            padding: 6px 0;
            width: 100%;
            border-top: 1px solid #ddd;
            color: #004a99;
            font-weight: bold;
            flex-shrink: 0;
        }

        .digital-signature {
            width: 35px;
            height: auto;
            position: absolute;
            z-index: 2;
            pointer-events: none;
        }

        @media print {
            body { background: none; }
            .action-buttons { display: none; }
            #printable-area { padding: 0; }
            .id-card {
                box-shadow: none;
                border: 1px solid #000;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<div id="printable-area">
    <div class="id-card">
        <div class="header">
            <h1>Microsoft Silverlight Institute</h1>
            <div class="contact-info">Lagankhel, Lalitpur | 01-5430967 | Estd 2068 BS</div>
             <div style="font-size: 14px; font-weight: bold; margin-top: 2px;">STUDENT ID CARD</div>
        </div>

        <div class="card-body">
            <div class="left-section">
                <img src="/template/images/logo.webp" class="company-logo">
                <img src="{{ asset('storage/' . $student->photo) }}" class="student-photo">
                <div class="photo-label">
                    <img src="/template/images/Sign.png"  class="digital-signature" style="bottom: 1px; left: 50%; transform: translateX(-50%); width: 45px;">
                    <br>
                    <div class="qr-code-wrapper">PRINCIPAL</div>
                </div>
            </div>

            <div class="right-section">
                <div class="details">
                    <h2>{{ strtoupper($student->name) }}</h2>
                    <p>Roll No: <b>{{ $student->roll }}</b></p>
                    <p>Reg No: <b>{{ $student->reg_no }}</b></p>
                    <p>Course: <b>{{ $student->course }}</b></p>
                    <p>Admitted: <b>{{ \Carbon\Carbon::parse($student->admissiondate)->format('Y-m-d') }}</b></p>
                    <p>Valid Till: <b>{{ $student->expiry_date ?? '2027-03-26' }}</b></p>
                </div>
                <div class="qr-code-wrapper">
                    {!! QrCode::size(50)->generate("http://192.168.1.10:8000/verify/student/" . $student->id) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="id-card">
        <div class="header"><h1>TERMS & CONDITIONS</h1></div>

        <div class="back-main-content">
            <div class="back-content">
                <ul style="padding-left: 15px; margin: 5px 0;">
                    <li>This card is the property of Microsoft Silverlight Institute.</li>
                    <li>Always wear this card while on the institute premises.</li>
                    <li>In case of loss, inform the administration immediately.</li>
                    <li>If found, please return to the office address on the front.</li>
                </ul>
            </div>

            <div class="auth-section-back">
                <img src="/template/images/Sign.png" class="digital-signature" style="bottom: 8px; left: 50%; transform: translateX(-50%); width: 65px;">
                <p style="margin:0;">__________________________</p>
                <small style="font-size: 8px; font-weight: bold; text-transform: uppercase;">Authorized Signature</small>
            </div>
        </div>

        <div class="footer-back">
            www.msilverlight.com.np
        </div>
    </div>
</div>

<div class="action-buttons" style="text-align:center; margin: 30px 0; display: flex; justify-content: center; gap: 15px;">
    <button onclick="window.print()" style="padding: 12px 25px; cursor: pointer; background-color: #004a99; color: white; border: none; border-radius: 5px; font-weight: bold;">
        Print Card
    </button>
    <button onclick="downloadPDF()" style="padding: 12px 25px; cursor: pointer; background-color: #28a745; color: white; border: none; border-radius: 5px; font-weight: bold;">
        Download PDF
    </button>
</div>

<script>
    function downloadPDF() {
        const element = document.getElementById('printable-area');
        const options = {
            margin: [10, 5, 10, 5],
            filename: 'MSI_ID_{{ $student->reg_no }}.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 3, useCORS: true },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };
        html2pdf().set(options).from(element).save();
    }
</script>

</body>
</html>
