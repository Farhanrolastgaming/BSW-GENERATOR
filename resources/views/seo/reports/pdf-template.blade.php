<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan SEO - {{ $site->name }}</title>
    <style>
        @page {
            margin: 28px 32px 35px 32px;
            size: a4 portrait;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .agency-title {
            font-size: 18px;
            font-weight: 800;
            color: #1e1b4b;
            letter-spacing: -0.5px;
            margin: 0;
            text-transform: uppercase;
        }
        .agency-sub {
            font-size: 10px;
            font-weight: 600;
            color: #6366f1;
            letter-spacing: 0.5px;
            margin-top: 2px;
            text-transform: uppercase;
        }
        .report-badge {
            display: inline-block;
            background-color: #e0e7ff;
            color: #3730a3;
            font-size: 9px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .meta-table {
            width: 100%;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 18px;
        }
        .meta-label {
            font-size: 9.5px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 600;
        }
        .meta-value {
            font-size: 11.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .section-title {
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
            border-bottom: 1.5px solid #cbd5e1;
            padding-bottom: 4px;
            margin-top: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .kpi-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: separate;
            border-spacing: 6px;
        }
        .kpi-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }
        .kpi-box-primary {
            background-color: #eff6ff;
            border-color: #bfdbfe;
        }
        .kpi-box-success {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
        }
        .kpi-box-purple {
            background-color: #f5f3ff;
            border-color: #ddd6fe;
        }
        .kpi-label {
            font-size: 9px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .kpi-value {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }
        .kpi-sub {
            font-size: 8.5px;
            color: #64748b;
            margin-top: 2px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
            vertical-align: top;
            word-break: break-word;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .page-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
            background-color: #e0e7ff;
            color: #3730a3;
        }
        .page-badge-top {
            background-color: #d1fae5;
            color: #065f46;
        }
        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $visitorsCount = $visitorsCount ?? ($trafficStat?->visitors_count ?? 0);
        $prevVisitorsCount = $prevVisitorsCount ?? ($prevTrafficStat?->visitors_count ?? 0);
    @endphp

    <table class="header-table">
        <tr>
            <td>
                <h1 class="agency-title">Berkah Solo Web</h1>
                <div class="agency-sub">Laporan Resmi Performa Bulanan SEO & Konten</div>
            </td>
            <td style="text-align: right; vertical-align: middle;">
                <span class="report-badge">Periode: {{ $periodName }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td style="width: 35%;">
                <div class="meta-label">Website / Blog</div>
                <div class="meta-value">{{ $site->name }}</div>
                <div style="font-size: 9.5px; color: #4f46e5;">{{ $site->url }}</div>
            </td>
            <td style="width: 20%;">
                <div class="meta-label">Platform</div>
                <div class="meta-value">{{ ($isBlogger ?? false) ? 'Google Blogger' : 'WordPress' }}</div>
            </td>
            <td style="width: 25%;">
                <div class="meta-label">Klien / Pemilik</div>
                <div class="meta-value">{{ $client?->name ?? '-' }}</div>
            </td>
            <td style="width: 20%; text-align: right;">
                <div class="meta-label">Tanggal Cetak</div>
                <div class="meta-value" style="font-size: 10px;">{{ $generatedAt }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">1. Ringkasan Traffic & Produktivitas Konten</div>
    <table class="kpi-table">
        <tr>
            <td class="kpi-box kpi-box-primary" style="width: 25%;">
                <div class="kpi-label">Total Pengunjung</div>
                <div class="kpi-value">{{ number_format($visitorsCount) }}</div>
                <div class="kpi-sub">{{ $momGrowth >= 0 ? '+' : '' }}{{ $momGrowth }}% MoM (bln lalu: {{ number_format($prevVisitorsCount) }})</div>
            </td>
            <td class="kpi-box" style="width: 25%;">
                <div class="kpi-label">Tayangan (Views)</div>
                <div class="kpi-value">{{ number_format($monthlyPageViews) }}</div>
                <div class="kpi-sub">Total post views: {{ number_format($totalPostViews) }}</div>
            </td>
            <td class="kpi-box kpi-box-success" style="width: 25%;">
                <div class="kpi-label">Artikel Terbit</div>
                <div class="kpi-value">{{ number_format($publishedPosts->count()) }}</div>
                <div class="kpi-sub">Bulan lalu: {{ number_format($prevPublishedCount) }} artikel</div>
            </td>
            <td class="kpi-box kpi-box-purple" style="width: 25%;">
                <div class="kpi-label">Produktivitas</div>
                <div class="kpi-value">{{ number_format($avgWordCount) }} kata</div>
                <div class="kpi-sub">Terbit: {{ $successPublishCount }} | Draf: {{ $draftArticlesCount }} | Gagal: {{ $failedPublishCount }}</div>
            </td>
        </tr>
    </table>

    @php
        $trendItems = $trafficTrend ?? [];
        $maxTrendVal = 1;
        foreach ($trendItems as $ti) {
            $maxTrendVal = max($maxTrendVal, (int) ($ti['visitors'] ?? 0), (int) ($ti['views'] ?? 0));
        }
    @endphp
    @if(!empty($trendItems))
        <div class="section-title">2. Grafik Tren Kunjungan Harian — {{ $periodName }}</div>
        <div style="border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 10px 8px 10px; margin-bottom: 14px; background-color: #ffffff;">
            <div style="margin-bottom: 6px; font-size: 9px; color: #475569; text-align: right;">
                <span style="display: inline-block; width: 8px; height: 8px; background-color: #4f46e5; margin-right: 3px; vertical-align: middle;"></span>
                <span style="margin-right: 10px;">Pengunjung (Visitors)</span>
                <span style="display: inline-block; width: 8px; height: 8px; background-color: #0ea5e9; margin-right: 3px; vertical-align: middle;"></span>
                <span>Tayangan (Views)</span>
            </div>
            <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">
                <tr>
                    @foreach($trendItems as $ti)
                        @php
                            $vVal = (int) ($ti['visitors'] ?? 0);
                            $pvVal = (int) ($ti['views'] ?? 0);
                            $vH = $vVal > 0 ? max(3, (int) round(($vVal / $maxTrendVal) * 70)) : 1;
                            $pvH = $pvVal > 0 ? max(3, (int) round(($pvVal / $maxTrendVal) * 70)) : 1;
                        @endphp
                        <td style="height: 76px; vertical-align: bottom; text-align: center; padding: 0 1px; border-bottom: 1px solid #cbd5e1;">
                            <div style="display: inline-block; width: 42%; height: {{ $vH }}px; background-color: {{ $vVal > 0 ? '#4f46e5' : '#e2e8f0' }}; vertical-align: bottom;"></div><div style="display: inline-block; width: 42%; height: {{ $pvH }}px; background-color: {{ $pvVal > 0 ? '#0ea5e9' : '#f1f5f9' }}; vertical-align: bottom; margin-left: 1px;"></div>
                        </td>
                    @endforeach
                </tr>
                <tr>
                    @foreach($trendItems as $ti)
                        <td style="text-align: center; font-size: 7px; color: #64748b; padding-top: 3px;">
                            {{ $ti['label'] }}
                        </td>
                    @endforeach
                </tr>
            </table>
        </div>
    @endif

    <div class="section-title">{{ !empty($trendItems) ? '3.' : '2.' }} Daftar Artikel Terbit</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%; text-align: center;">No</th>
                <th style="width: 36%;">Judul Artikel</th>
                <th style="width: 40%;">Link Artikel</th>
                <th style="width: 18%;">Tanggal Publish</th>
            </tr>
        </thead>
        <tbody>
            @forelse($publishedPosts as $idx => $post)
                <tr>
                    <td style="text-align: center;">{{ $idx + 1 }}</td>
                    <td style="font-weight: 700;">{{ $post->title }}</td>
                    <td style="color: #4f46e5;">{{ $post->url }}</td>
                    <td>{{ $post->published_at ? $post->published_at->format('d M Y, H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #64748b; padding: 14px;">
                        Belum ada artikel terbit pada periode {{ $periodName }}.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Platform SEO Berkah Solo Web • {{ $generatedAt }}
    </div>
</body>
</html>
