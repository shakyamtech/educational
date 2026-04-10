<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bill - {{ $student->reg_no }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .header-table { width: 100%; line-height: inherit; text-align: left; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details-table th { background: #f9f9f9; border-bottom: 2px solid #eee; padding: 10px; }
        .details-table td { border-bottom: 1px solid #eee; padding: 10px; }
        .total { text-align: right; font-weight: bold; font-size: 18px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td>
                    <h2 style="color: #1a56db;">MICROSOFT SILVERLIGHT INSTITUTE</h2>
                    <p>Lalitpur, Nepal | Tel: 01-5430967</p>
                </td>
                <td style="text-align: right;">
                    <strong>Reg No:</strong> {{ $student->reg_no }}<br>
                    <strong>Date:</strong> {{ date('d M, Y') }}</strong><br>
                    <strong>Class Time:{{$student->class_time}}</strong>
                </td>
            </tr>
        </table>

        <hr>

        <table class="details-table">
            <thead>
                <p><strong>Student Name:</strong> {{ strtoupper($student->name) }}</p>

                <tr>
                    <th>Description (Enrolled Courses)</th>
                    <th style="text-align: right;">Price (NPR)</th>
                </tr>
            </thead>
            <tbody>
                @foreach(explode(',', $student->course) as $c)
                <tr>
                    <td>{{ trim($c) }}</td>
                    <td style="text-align: right;">—</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <p><strong>Enrolled Course:</strong> {{ $student->course }}</p>
         <div style="text-align: right; margin-top: 20px;">
            <p>Total Course Fee: <strong>NPR {{ number_format($total, 2) }}/-</strong></p>
            <p>Amount Paid: <strong>NPR {{ number_format($paid, 2) }}/-</strong></p>
            <p style="color: red;">Remaining Due: <strong>NPR {{ number_format($due, 2) }}/-</strong></p>
        </div>
        </div>

        <div style="margin-top: 50px; border-top: 1px solid #eee; padding-top: 10px; font-size: 12px; text-align: center;">
            This is a computer-generated receipt for the 2083 Batch.
        </div>
    </div>
</body>
</html>
