<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Projects Data Report - A-1 Pictures</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            margin: 16px;
        }
        .header {
            border-bottom: 2px solid #1e4fa3;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .studio-name {
            font-size: 17px;
            font-weight: bold;
            color: #1e4fa3;
            letter-spacing: 1px;
            margin: 0 0 3px 0;
        }
        .report-title {
            font-size: 12px;
            font-weight: bold;
            color: #334155;
            margin: 0 0 3px 0;
        }
        .meta {
            font-size: 9.5px;
            color: #64748b;
        }
        .filter-info {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            margin-bottom: 12px;
            font-size: 9.5px;
            color: #475569;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        th {
            background-color: #1e4fa3;
            color: #ffffff;
            text-align: left;
            padding: 7px 7px;
            font-size: 8.5px;
            text-transform: uppercase;
            border: 1px solid #1e4fa3;
        }
        td {
            padding: 6px 7px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
            vertical-align: middle;
        }
        tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .poster-img {
            width: 34px;
            height: 46px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
            display: block;
            margin: 0 auto;
        }
        .footer {
            margin-top: 14px;
            font-size: 9.5px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="studio-name">A-1 PICTURES</div>
        <div class="report-title">PROJECTS CATALOG DATA REPORT</div>
        <div class="meta">Printed on: {{ now()->format('d/m/Y H:i') }} WIB | By: {{ session('admin_name', 'Administrator') }}</div>
    </div>

    @if (!empty($filters['search']) || !empty($filters['tipe']) || !empty($filters['musim']))
        <div class="filter-info">
            <strong>Active Filters:</strong>
            @if (!empty($filters['search'])) Search: "{{ $filters['search'] }}" | @endif
            @if (!empty($filters['tipe'])) Type: {{ $filters['tipe'] }} | @endif
            @if (!empty($filters['musim'])) Season: {{ $filters['musim'] }} @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 26px;">No</th>
                <th class="text-center" style="width: 46px;">Poster</th>
                <th>Anime Title</th>
                <th style="width: 72px;">Type</th>
                <th style="width: 110px;">Main Genre</th>
                <th style="width: 90px;">Adaptation Source</th>
                <th style="width: 100px;">Director</th>
                <th class="text-center" style="width: 55px;">Episodes</th>
                <th style="width: 82px;">Release Season</th>
                <th class="text-center" style="width: 68px;">Release Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $index => $project)
                @php
                    $posterSrc = null;
                    if ($project->nama_file_gambar) {
                        if (str_starts_with($project->nama_file_gambar, 'http')) {
                            $posterSrc = $project->nama_file_gambar;
                        } else {
                            $localPath = file_exists(public_path($project->nama_file_gambar))
                                ? public_path($project->nama_file_gambar)
                                : public_path('images/' . basename($project->nama_file_gambar));

                            if (file_exists($localPath)) {
                                $ext = strtolower(pathinfo($localPath, PATHINFO_EXTENSION));
                                $mime = $ext === 'svg' ? 'image/svg+xml' : ($ext === 'jpg' ? 'image/jpeg' : 'image/' . $ext);
                                $posterSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($localPath));
                            }
                        }
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if ($posterSrc)
                            <img src="{{ $posterSrc }}" alt="{{ $project->judul_anime }}" class="poster-img">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $project->judul_anime }}</strong></td>
                    <td>{{ $project->tipe ?? '-' }}</td>
                    <td>{{ $project->genre_utama ?? '-' }}</td>
                    <td>{{ $project->sumber_adaptasi ?? '-' }}</td>
                    <td>{{ $project->sutradara ?? '-' }}</td>
                    <td class="text-center">{{ $project->jumlah_episode ?? '-' }}</td>
                    <td>{{ $project->musim_rilis ?? '-' }}</td>
                    <td class="text-center">{{ $project->tahun_rilis ? $project->tahun_rilis->format('d-m-Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">No project data found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Projects Displayed: <strong>{{ $projects->count() }}</strong>
    </div>
</body>
</html>