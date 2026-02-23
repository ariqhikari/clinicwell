<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>{{ $medicalCheckup->appointment->code }}</title>

    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            /* border: 1px solid #eee; */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 10px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 18px;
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
        }

        .invoice-box table tr.details td {
            padding-bottom: 10px;
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }

        /** RTL **/
        .invoice-box.rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }

        .invoice-box.rtl table {
            text-align: right;
        }

        .invoice-box.rtl table tr td:nth-child(2) {
            text-align: left;
        }

        .text-blue {
            color: #44A0F4;
        }

        .pres-table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px;
        }

        .pres-table tr:nth-child(2n-1) td {
            background: #F5F5F5;
        }

        .pres-table th,
        .pres-table td {
            text-align: left;
            border: 1px solid #C1CED9;
            padding: 4px;
        }

        .pres-table th {
            padding-right: 20px;
            color: #5D6975;
            border-bottom: 1px solid #C1CED9;
            white-space: nowrap;
            font-weight: normal;
        }

        .pres-table .service,
        .pres-table .desc {
            text-align: left;
        }

        .pres-table td {
            padding: 20px;
            text-align: left;
        }

        .pres-table td.medicine {
            vertical-align: top;
            text-align: left !important;
        }

        .pres-table td.grand {
            border-top: 1px solid #5D6975;
            ;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                <img src="{{ public_path('images/logo.png') }}" style="width: 100%; max-width: 300px" />
                            </td>
                            <td>
                                <span class="text-blue" style="margin-right: 20px;">Kode Pemeriksaan</span>
                                {{ $medicalCheckup->appointment->code }} <br />
                                <span class="text-blue" style="margin-right: 20px;">Tanggal Pemeriksaan</span>
                                {{ $medicalCheckup->appointment->date }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table cellpadding="0" cellspacing="0">
            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <span class="text-blue">Data Dokter</span><br />
                                <b>{{ $medicalCheckup->appointment->doctor->user->name }}</b> <br>
                                {{ $medicalCheckup->appointment->doctor->specialization->name }}
                            </td>
                            <td>
                                <span class="text-blue">Data Pasien</span><br />
                                <b>{{ $medicalCheckup->appointment->patient->name }}</b> <br>
                                {{ $medicalCheckup->appointment->patient->address }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        @if(count($medicalCheckup->treatments) > 0)
        <h3>Tindakan</h3>

        <table class="pres-table">
            <thead>
                <tr>
                    <th class="no">No</th>
                    <th class="medicine">Kode Tindakan</th>
                    <th class="desc">Nama Tindakan</th>
                    <th>Catatan</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicalCheckup->treatments as $prescription)
                <tr>
                    <td class="no">{{ $loop->index + 1 }}</td>
                    <td class="medicine" style="text-align: left;">{{ $prescription->treatment->code }}</td>
                    <td class="unit">{{ $prescription->treatment->name }}</td>
                    <td class="total"> {{ $prescription->note }}</td>
                    <td style="text-align: right;">{{ money_format($prescription->treatment->price) }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="4" style="text-align: center;">Total</td>
                    <td>{{ money_format($medicalCheckup->total_price) }}</td>
                </tr>
            </tbody>
        </table>
        @endif

        @if(count($medicalCheckup->prescriptions) > 0)
        <h3 style="margin-top: 50px;">Resep Obat</h3>

        <table class="pres-table">
            <thead>
                <tr>
                    <th class="no">No</th>
                    <th class="medicine">Nama Obat</th>
                    <th class="desc">Dosis</th>
                    <th>Durasi</th>
                    <th>Waktu</th>
                    <th>Rentan Dosis</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($medicalCheckup->prescriptions as $prescription)
                <tr>
                    <td class="no">{{ $loop->index + 1 }}</td>
                    <td class="medicine" style="text-align: left;">{{ $prescription->medicine?->name }}</td>
                    <td class="unit">{{ $prescription->dosage }}</td>
                    <td class="qty">{{ $prescription->day }}</td>
                    <td class="total">{{ $prescription->time }}</td>
                    <td class="total">{{ $prescription->dose_interval }}</td>
                    <td class="total">{{ $prescription->comment }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</body>
