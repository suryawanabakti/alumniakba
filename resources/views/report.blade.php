
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Kuesioner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h2 class="text-center mb-4">Hasil Kuesioner : {{$form->judul}}</h2>
<form method="GET" class="mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="angkatan" class="form-label">Filter Tahun lulus</label>
            <select name="angkatan" id="angkatan" class="form-select">
                <option value="">Semua Tahun lulus</option>
                @foreach ($angkatanList as $angkatan)
                    <option value="{{ $angkatan }}" {{ request('angkatan') == $angkatan ? 'selected' : '' }}>
                        {{ $angkatan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </div>
</form>
<div class="my-4">
    <h4 class="text-center">Grafik Jumlah Mahasiswa Berdasarkan Aktivitas Setelah Lulus</h4>
    <canvas id="barChart" height="100"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const barCtx = document.getElementById('barChart').getContext('2d');

    const barChart = new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($barChartData->toArray())) !!},
            datasets: [{
                label: 'Persentase Mahasiswa (%)',
                data: {!! json_encode(array_values($barChartData->toArray())) !!},
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                borderRadius: 4
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    title: {
                        display: true,
                        text: 'Persentase (%)'
                    }
                }
            }
        }
    });
</script>
     @foreach ($report as $data)
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Pertanyaan: {{ $data['question'] }}</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>{{ $data['question'] }}</th>
                            <th>Nama User</th>
                            <th>NIM</th>
                            <th>Program Studi</th>
                            <th>Tahun lulus</th>
                            <th>Waktu Submit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($data['responseData'] as $response)
                            @php
                                if (empty($response['answer'])) continue; // Skip jika kosong/null
                                $user = $response['user'];
                            @endphp
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $response['answer'] }}</td>
                                <td>{{ $user['name'] ?? '-' }}</td>
                                <td>{{ $user['username'] ?? '-' }}</td>
                                <td>{{ $user['prodi'] ?? '-' }}</td>
                                <td>{{ $user['angkatan'] ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($response['created_at'])->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                        @if ($no === 1)
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data jawaban untuk pertanyaan ini.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endforeach



</body>
</html>

