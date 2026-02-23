<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <style>
        .top_rw{ background-color:#f4f4f4; }
        button{ padding:5px 10px; font-size:14px;}
        .invoice-box {
            max-width: 890px;
            margin: auto;
            padding:10px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 14px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-bottom: solid 1px #ccc;
        }
        .invoice-box table td {
            padding: 5px;
            vertical-align:middle;
        }
        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            font-size:12px;
        }
        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.item td{
            border-bottom: 1px solid #eee;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        .rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }
        .rtl table {
            text-align: right;
        }
        .rtl table tr td:nth-child(2) {
            text-align: left;
        }

        .text-blue {
            color: #44A0F4;
            font: bold;
        }
    </style>
    <title>Invoice #{{ $medicalCheckup->appointment->code }}</title>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top_rw">
                <td colspan="2">
                    <img src="{{ public_path('images/logo.png') }}" style="width: 100%; max-width: 240px" />
                </td>
                <td  style="width:50%; margin-right: 10px;">
                    <span class="text-blue" style="margin-right: 20px;">Kode Pemeriksaan</span>
                    {{ $medicalCheckup->appointment->code }} <br>
                    <span class="text-blue" style="margin-right: 20px;">Tanggal Pemeriksaan</span>
                    {{ $medicalCheckup->appointment->date }}
                </td>
            </tr>
        </table>

        <table>
            <tr class="top">
                <td colspan="3">
                    <table>
                        <tr>
                            <td colspan="2">
                                <span class="text-blue">Data Dokter</span> <br>
                                {{ $medicalCheckup->appointment->doctor->user->name }} <br>
                                {{ $medicalCheckup->appointment->doctor->specialization->name }}
                            </td>
                            <td>
                                <span class="text-blue">Data Pasien</span> <br>
                                {{ $medicalCheckup->appointment->patient->name }}<br>
                                {{ $medicalCheckup->appointment->patient->address }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            @if(count($medicalCheckup->treatments) > 0)
                <tr class="information">
                    <td colspan="3">
                        <table>
                            <tr>
                                <td>
                                <b> Tindakan </b> <br>
                                    @foreach($medicalCheckup->treatments as $val)
                                        {{ $val->treatment->name }} -
                                        {{ $val->note }} <br>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endif
            @if(count($medicalCheckup->prescriptions) > 0)
                <tr class="information">
                    <td colspan="3">
                        <table>
                            <tr>
                                <td>
                                <b> Resep Obat </b> <br>
                                    @foreach($medicalCheckup->prescriptions as $prescription)
                                        {{ $prescription->medicine?->name }} -
                                        ({{ $prescription->dose_interval }})
                                        {{ $prescription->day }}
                                        {{ $prescription->time }} -
                                        {{ $prescription->comment }} <br>
                                    @endforeach
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            @endif
        </table>

        <table cellspacing="0px" cellpadding="2px">
            <tr class="heading">
                <td style="width:35%;">
                    ITEM
                </td>
                <td style="width:20%; text-align:center;">
                    QTY
                </td>
                <td style="width:20%; text-align:right;">
                    HARGA
                </td>
                <td style="width:25%; text-align:right;">
                    TOTAL AMOUNT
                </td>
            </tr>
            @if(count($medicalCheckup->prescriptions) > 0)
                @foreach($medicalCheckup->prescriptions as $prescription)
                    <tr class="item">
                        <td style="width:35%;">
                            {{ $prescription->medicine?->name }}
                        </td>
                        <td style="width:20%; text-align:center;">
                            {{ $prescription->dosage }}
                        </td>
                        <td style="width:20%; text-align:right;">
                            {{ money_format($prescription->medicine?->selling_price) }}
                        </td>
                        <td style="width:25%; text-align:right;">
                            {{ money_format($prescription->dosage * $prescription->medicine?->selling_price) }}
                        </td>
                    </tr>
                @endforeach
            @endif
            @if(count($medicalCheckup->treatments) > 0)
                @foreach($medicalCheckup->treatments as $prescription)
                    <tr class="item">
                        <td style="width:35%;">
                            {{ $prescription->treatment->name }} ({{$prescription->treatment->code}})
                        </td>
                        <td style="width:20%; text-align:center;">
                            1
                        </td>
                        <td style="width:20%; text-align:right;">
                            {{ money_format($prescription->treatment->price) }}
                        </td>
                        <td style="width:25%; text-align:right;">
                            {{ money_format($prescription->treatment->price) }}
                        </td>
                    </tr>
                @endforeach
            @endif
            {{-- <tr class="item">
                <td style="width:35%;"> <b> Grand Total </b> </td>
                <td style="width:20%; text-align:center;">
                    {{ $totalQty }}
                </td>
                <td colspan="2" style="width:45%; text-align:right;">
                    {{ money_format($subTotal) }}
                </td>
            </tr> --}}
        </table>
        <table style="width: 100%;border-spacing: 0;">
            <tbody>
                <tr>
                    <th style="text-align: start; color: #1A1C21;">Subtotal</th>
                    <td style="text-align: end; color: #1A1C21;"> {{ money_format($subTotal) }}</td>
                </tr>
                <tr>
                    <th style="text-align: start; color: #1A1C21;">Jumlah dibayarkan</th>
                    <td style="text-align: end; color: #1A1C21;">{{ money_format($medicalCheckup->payment->paid_amount ?? 0) }}</td>
                </tr>
                <tr>
                    <th style="text-align: start; color: #1A1C21;">Jumlah Kembalian</th>
                    <td style="text-align: end; color: #1A1C21;">{{ money_format($medicalCheckup->payment->change_amount ?? 0) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
