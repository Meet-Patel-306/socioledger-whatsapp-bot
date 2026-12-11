<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Buy Items Invoice</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            background: #ffffff;
        }

        .container {
            width: 100%;
        }

        .header {
            background-color: #111827;
            color: #ffffff;
            padding: 25px;
            text-align: center;
        }

        .shop-name {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .invoice-title {
            font-size: 14px;
            margin-top: 8px;
            color: #d1d5db;
        }

        .invoice-badge {
            margin-top: 20px;
            text-align: right;
            color: #6b7280;
            font-size: 11px;
        }

        .section {
            margin-top: 25px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 9px 5px;
            border-bottom: 1px solid #e5e7eb;
        }

        .label {
            color: #6b7280;
            width: 35%;
        }

        .value {
            font-weight: bold;
            color: #111827;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .items-table th {
            background-color: #1f2937;
            color: #ffffff;
            padding: 12px;
            text-align: left;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .items-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .summary {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .summary td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .summary .label {
            color: #6b7280;
        }

        .total-box {
            margin-top: 25px;
            background-color: #f3f4f6;
            padding: 18px;
            text-align: right;
        }

        .total-label {
            font-size: 12px;
            color: #6b7280;
        }

        .total-amount {
            font-size: 22px;
            font-weight: bold;
            color: #111827;
            margin-top: 5px;
        }

        .footer {
            margin-top: 60px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
            color: #6b7280;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Header -->
        <div class="header">
            <h2 class="shop-name">{{ $shopName }}</h2>
            <div class="invoice-title">BUY ITEMS INVOICE</div>
        </div>

        <!-- Invoice Number -->
        <div class="invoice-badge">
            Invoice: <strong>{{ $number }}</strong>
        </div>

        <!-- Customer Details -->
        <div class="section">
            <div class="section-title">Invoice Details</div>

            <table class="details-table">
                <tr>
                    <td class="label">Invoice Number</td>
                    <td class="value">{{ $number }}</td>
                </tr>

                <tr>
                    <td class="label">Invoice Date</td>
                    <td class="value">{{ $date }}</td>
                </tr>

                <tr>
                    <td class="label">Party Name</td>
                    <td class="value">{{ $from }}</td>
                </tr>

                <tr>
                    <td class="label">Mobile Number</td>
                    <td class="value">{{ $mobile }}</td>
                </tr>

                <tr>
                    <td class="label">Delivery Mode</td>
                    <td class="value">{{ $delivery }}</td>
                </tr>
            </table>
        </div>

        <!-- Items -->
        <div class="section">
            <div class="section-title">Items Summary</div>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Gross Weight</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Jewellery Items</td>
                        <td>{{ $pcs }} Pcs</td>
                        <td>{{ $grossWeight }} g</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Weight Summary -->
        <div class="section">
            <div class="section-title">Weight Details</div>

            <table class="summary">
                <tr>
                    <td class="label">Gross Weight</td>
                    <td align="right"><strong>{{ $grossWeight }} g</strong></td>
                </tr>

                <tr>
                    <td class="label">Net Weight</td>
                    <td align="right"><strong>{{ $netWeight }} g</strong></td>
                </tr>

                <tr>
                    <td class="label">Fine Weight</td>
                    <td align="right"><strong>{{ $fineWeight }} g</strong></td>
                </tr>

                <tr>
                    <td class="label">Goods Pieces</td>
                    <td align="right"><strong>{{ $goodsPcs }}</strong></td>
                </tr>
            </table>
        </div>

        <!-- Total Amount -->
        <div class="total-box">
            <div class="total-label">TOTAL AMOUNT</div>

            <div class="total-amount">
                ₹{{ number_format((float) $amount, 2) }}
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
            <strong>{{ $shopName }}</strong>
        </div>

    </div>

</body>

</html>
