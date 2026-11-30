<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Laporan UKS')</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #0F172A;
            margin: 18px;
        }
        .report-header {
            border-bottom: 2px solid #B91C1C;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .report-org {
            font-size: 11px;
            font-weight: bold;
            color: #B91C1C;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0 0 2px;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 4px;
            color: #0F172A;
        }
        .report-meta {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #CBD5E1;
            padding: 6px 7px;
            text-align: left;
            vertical-align: top;
        }
        thead th {
            background-color: #F1F5F9;
            font-weight: bold;
            color: #0F172A;
        }
        tbody tr:nth-child(even) {
            background-color: #F8FAFC;
        }
        .num {
            white-space: nowrap;
        }
        .empty-note {
            padding: 14px;
            border: 1px solid #CBD5E1;
            text-align: center;
            color: #475569;
        }
        .report-footer {
            margin-top: 14px;
            font-size: 9px;
            color: #475569;
        }
    </style>
</head>
<body>
    <header class="report-header">
        <p class="report-org">Unit Kesehatan Sekolah (UKS)</p>
        <h1 class="report-title">@yield('report_title')</h1>
        <p class="report-meta">
            Tanggal Export: {{ $tanggalExport->format('d/m/Y H:i') }} WITA
            @hasSection('report_filter')
                | @yield('report_filter')
            @endif
        </p>
    </header>

    @yield('content')

    <footer class="report-footer">
        Dicetak dari Sistem Informasi UKS | Total data: @yield('total_rows', '0') baris
    </footer>
</body>
</html>
