<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal {{ $period->label() }}</title>
    <style>
        @page {
            margin: 5mm 5mm 4mm 5mm;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
        }
        .judul {
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            font-size: 22px;
            text-align: center;
            letter-spacing: 0.3px;
            margin-top: 2px;
            margin-bottom: 1px;
        }
        table {
            border-collapse: collapse;
        }
        /* Wrapper: tabel utama | gap | keterangan masuk */
        table.layout {
            width: 100%;
            border-collapse: collapse;
        }
        table.layout > tbody > tr > td {
            vertical-align: top;
            padding: 0;
            border: none;
        }
        td.col-main { width: 87.9%; }
        td.col-gap { width: 2.45%; }
        td.col-recap { width: 9.65%; }

        /* ---- Tabel utama ---- */
        table.main {
            width: 100%;
            table-layout: fixed;
        }
        table.main td, table.main th {
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            padding: 2px 1px;
            font-size: 9px;
            font-weight: bold;
            height: 16px;
        }
        table.main th {
            background-color: #fff;
            height: 13px;
        }
        .nama-col {
            text-align: left;
            padding-left: 3px;
            white-space: nowrap;
        }
        table.main tr.kelompok-row td {
            height: 13px;
            font-size: 9px;
            letter-spacing: 0.4px;
        }

        /* ---- Tabel keterangan masuk ---- */
        table.recap {
            width: 100%;
            table-layout: fixed;
        }
        table.recap th {
            border: 1px solid #000;
            background-color: #fff;
            text-align: center;
            vertical-align: middle;
            font-size: 9px;
            font-weight: bold;
            height: 13px;
            padding: 2px 1px;
        }
        table.recap th.ket-head {
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        table.recap td.ket-cell {
            border-left: 1px solid #fff;
            border-right: 1px solid #fff;
            border-top: 1px solid #fff;
            border-bottom: 1px solid #fff;
            text-align: center;
            vertical-align: middle;
            font-size: 9px;
            font-weight: bold;
            height: 16px;
            padding: 2px 1px;
        }
        table.recap td.ket-cell.left-b { border-left: 1px solid #000; }
        table.recap td.ket-cell.outer-right { border-right: 1px solid #000; }
        table.recap td.ket-cell.last { border-bottom: 1px solid #000; }
        table.recap tr.kelompok-row td.ket-blank {
            border: 1px solid #000;
            height: 13px;
            font-size: 9px;
            text-align: center;
            vertical-align: middle;
        }
        table.recap tr.kelompok-row td.ket-cell {
            height: 13px;
        }

        /* Warna cells */
        .off, .cuti {
            background-color: #d0421b;
            color: #fff;
        }
        .req-off {
            background-color: #d0421b;
            color: #00b0f0;
        }
        .ngosek {
            background-color: #ffff00;
            color: #000;
        }
        .gc {
            background-color: #92d050;
            color: #000;
        }
        .req {
            background-color: #00b0f0;
            color: #000;
        }
        .limbah {
            background-color: #bfbfbf;
            color: #000;
        }

        /* Legenda */
        table.legend {
            width: 33mm;
            margin-top: 8px;
            margin-left: 2px;
        }
        table.legend td {
            width: 33mm;
            height: 4.2mm;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #000;
        }
        .notes {
            margin-top: 6px;
            font-size: 9px;
            line-height: 1.5;
        }
        .notes-title {
            margin-bottom: 1px;
        }
    </style>
</head>
<body>
    <div class="judul">BULAN : {{ strtoupper($period->label()) }}</div>

    @php
        $totalDays = count($days);
        $rowsByKelompok = $employees->groupBy('kelompok');
        $dayRecapHeader = ['M', 'C', 'OFF', 'HK'];
        // proporsi tabel utama: NO 68, NAMA 288, NIK 76, hari 76.26 (dari lebar 2796)
        $fixedMainPct = 2.43 + 10.3 + 2.72;
        $dayPct = round((100 - $fixedMainPct) / $totalDays, 3);
        $no = 1;
    @endphp

    <table class="layout">
        <tbody>
            <tr>
                <td class="col-main">
                    <table class="main">
                        <colgroup>
                            <col width="2.43%">
                            <col width="10.3%">
                            <col width="2.72%">
                            @foreach($days as $day => $info)
                                <col width="{{ $dayPct }}%">
                            @endforeach
                        </colgroup>
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 2.43%;">NO</th>
                                <th rowspan="2" style="width: 10.3%;">NAMA</th>
                                <th rowspan="2" style="width: 2.72%;">NIK</th>
                                @foreach($days as $day => $info)
                                    <th style="width: {{ $dayPct }}%;">{{ strtolower($info['name']) }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($days as $day => $info)
                                    <th>{{ $day }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rowsByKelompok as $kelompok => $list)
                                <tr class="kelompok-row">
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td colspan="{{ $totalDays }}">{{ strtoupper($kelompok) }}</td>
                                </tr>
                                @foreach($list as $employee)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td class="nama-col">{{ strtoupper($employee->nama) }}</td>
                                        <td>{{ $employee->nik }}</td>
                                        @foreach($days as $day => $info)
                                            @php
                                                $key = $employee->id . '-' . $day;
                                                $entry = $entries[$key] ?? null;
                                                $text = '';
                                                $class = '';
                                                if ($entry) {
                                                    $text = strtolower($entry->type);
                                                    if ($entry->type === 'off' || $entry->type === 'cuti') {
                                                        if ($entry->is_request && $entry->type === 'off') {
                                                            $class = 'req-off';
                                                        } else {
                                                            $class = 'off';
                                                        }
                                                    } elseif ($entry->is_request) {
                                                        $class = 'req';
                                                    } elseif ($entry->task === 'gc') {
                                                        $class = 'gc';
                                                    } elseif ($entry->task === 'ngosek') {
                                                        $class = 'ngosek';
                                                    } elseif ($entry->task === 'limbah') {
                                                        $class = 'limbah';
                                                    }
                                                }
                                            @endphp
                                            <td class="{{ $class }}">{{ $text }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </td>
                <td class="col-gap"></td>
                <td class="col-recap">
                    <table class="recap">
                        <colgroup>
                            <col style="width: 25%;">
                            <col style="width: 25%;">
                            <col style="width: 25%;">
                            <col style="width: 25%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th colspan="4" class="ket-head">KETERANGAN MASUK</th>
                            </tr>
                            <tr>
                                @foreach($dayRecapHeader as $label)
                                    <th>{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rowsByKelompok as $kelompok => $list)
                                <tr class="kelompok-row">
                                    <td colspan="4" class="ket-blank"></td>
                                </tr>
                                @php $lastIdx = count($list) - 1; @endphp
                                @foreach($list as $idx => $employee)
                                    @php $recap = $recaps[$employee->id] ?? ['M' => 0, 'C' => 0, 'OFF' => 0, 'CUTI' => 0, 'HK' => 0]; @endphp
                                    <tr>
                                        <td class="ket-cell left-b {{ $idx === $lastIdx ? 'last' : '' }}">{{ $recap['M'] }}</td>
                                        <td class="ket-cell {{ $idx === $lastIdx ? 'last' : '' }}">{{ $recap['C'] }}</td>
                                        <td class="ket-cell {{ $idx === $lastIdx ? 'last' : '' }}">{{ $recap['OFF'] }}</td>
                                        <td class="ket-cell outer-right {{ $idx === $lastIdx ? 'last' : '' }}">{{ $recap['HK'] }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <table class="legend">
        <tr><td style="background-color:#d0421b; color:#000;">OFF</td></tr>
        <tr><td style="background-color:#ffff00; color:#000;">NGOSEK</td></tr>
        <tr><td style="background-color:#92d050; color:#000;">GC</td></tr>
        <tr><td style="background-color:#00b0f0; color:#000;">REQ</td></tr>
        <tr><td style="background-color:#bfbfbf; color:#000;">BERSIHKAN LIMBAH SAMPING</td></tr>
    </table>

    <div class="notes">
        <div class="notes-title">Ket</div>
        <div>• Ngosek sebelum libur semua ( cewek mushola, wc gelas/piring. cowok westafle, bawah westafle, gelas/piring) gelas/piring min 3pcs</div>
        <div>• Untuk yang cewek yang mau libur, paginya ngosek wc dulu</div>
    </div>
</body>
</html>
