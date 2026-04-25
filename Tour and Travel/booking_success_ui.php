<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation | Travel.com</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f9f6;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .container {
            max-width: 600px;
            width: 100%;
            text-align: center;
        }
        .success-msg {
            color: #219150;
            font-size: 28px;
            margin-bottom: 25px;
            font-weight: 700;
        }
        .receipt-card {
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border: 1px solid #eaeaea;
            text-align: left;
            margin-bottom: 30px;
            position: relative;
        }
        .receipt-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 8px;
            background: #219150;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .receipt-header h2 {
            margin: 0;
            color: #10221b;
            font-size: 26px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .receipt-header p {
            margin: 8px 0 0;
            color: #666;
            font-size: 15px;
        }
        .details-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            border-bottom: 1px solid #f6f6f6;
            padding-bottom: 12px;
        }
        .details-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .label {
            font-weight: 600;
            color: #555;
            width: 40%;
        }
        .value {
            color: #111;
            width: 60%;
            text-align: right;
            word-wrap: break-word;
        }
        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-feedback {
            background-color: #219150;
            color: white;
        }
        .btn-feedback:hover {
            background-color: #1a7540;
            transform: translateY(-2px);
        }
        .btn-print {
            background-color: #10221b;
            color: white;
        }
        .btn-print:hover {
            background-color: #0b1712;
            transform: translateY(-2px);
        }
        .btn-home {
            background-color: #fff;
            color: #333;
            border: 2px solid #ddd;
        }
        .btn-home:hover {
            background-color: #f9f9f9;
            border-color: #ccc;
            transform: translateY(-2px);
        }
        
        /* Print Styles */
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .actions, .success-msg {
                display: none !important;
            }
            .receipt-card {
                box-shadow: none !important;
                border: 2px solid #000 !important;
                border-radius: 0 !important;
                margin: 0 !important;
                padding: 40px !important;
            }
            .receipt-card::before {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-msg"><i class="fas fa-check-circle"></i> Thank you for your booking!</div>
        
        <div class="receipt-card" id="receipt">
            <div class="receipt-header">
                <h2>Booking Confirmation</h2>
                <p>Date: <?php echo date('Y-m-d H:i:s'); ?></p>
            </div>
            
            <div class="details-row">
                <div class="label">Package Name:</div>
                <div class="value" style="color: #219150;"><strong><?php echo htmlspecialchars($package_name ?? ''); ?></strong></div>
            </div>
            <div class="details-row">
                <div class="label">Full Name:</div>
                <div class="value"><?php echo htmlspecialchars($name ?? ''); ?></div>
            </div>
            <div class="details-row">
                <div class="label">Email Address:</div>
                <div class="value"><?php echo htmlspecialchars($email ?? ''); ?></div>
            </div>
            <div class="details-row">
                <div class="label">Phone Number:</div>
                <div class="value"><?php echo htmlspecialchars($phone ?? ''); ?></div>
            </div>
            <div class="details-row">
                <div class="label">Message / Request:</div>
                <div class="value"><?php echo nl2br(htmlspecialchars($message ?? '')); ?></div>
            </div>
        </div>

        <div class="actions">
            <button onclick="downloadPDF()" class="btn btn-print"><i class="fas fa-file-pdf"></i> Download PDF</button>
            <a href="feedback.php" class="btn btn-feedback"><i class="fas fa-comment-dots"></i> Give Feedback</a>
            <a href="index.html" class="btn btn-home"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </div>

    <!-- html2pdf Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            var element = document.getElementById('receipt');
            var opt = {
                margin:       10,
                filename:     'booking_confirmation_<?php echo time(); ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            
            // Generate and save the PDF
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
