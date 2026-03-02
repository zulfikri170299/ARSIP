<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Arsip Surat - {{ date('d M Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }

        .header p {
            margin: 0;
            color: #666;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header">
        <h2>LAPORAN ARSIP SURAT</h2>
        <p>Dicetak pada: {{ date('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">NO</th>
                <th style="width: 20%;">Bagian</th>
                <th style="width: 20%;">No. Surat</th>
                <th style="width: 30%;">Perihal</th>
                <th style="width: 15%;">Tanggal Kirim</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($surats as $s)
                @php
                    // Determine Bagian names
                    $bagianNames = $s->bagians->count() > 0 ? $s->bagians->pluck('name')->implode(', ') : 'Belum Distribusi';

                    // Determine Status Based on Role Context
                    if (Auth::user()->hasRole('Super Admin')) {
                        $overallStatus = 'Menunggu';
                        if ($s->bagians->count() > 0) {
                            $allDone = true;
                            $anyProcess = false;
                            foreach ($s->bagians as $b) {
                                if ($b->pivot->status !== 'selesai')
                                    $allDone = false;
                                if (in_array($b->pivot->status, ['diterima', 'diproses', 'menunggu_disposisi', 'didisposisikan']))
                                    $anyProcess = true;
                            }
                            if ($allDone)
                                $overallStatus = 'Selesai';
                            elseif ($anyProcess)
                                $overallStatus = 'Diproses Dept';
                            else
                                $overallStatus = 'Terdistribusi';
                        }
                        $status = $overallStatus;
                    } else {
                        $myBagian = $s->bagians->where('id', Auth::user()->bagian_id)->first();
                        $status = ucfirst(str_replace('_', ' ', $myBagian ? $myBagian->pivot->status : 'menunggu'));
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $bagianNames }}</td>
                    <td>{{ $s->nomor_surat }}</td>
                    <td>{{ $s->perihal }}</td>
                    <td align="center">
                        @if($s->bagians->count() > 0)
                            {{ $s->created_at->format('d M Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data arsip surat pada periode yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>E-Arsip Digital</p>
    </div>
</body>

</html>