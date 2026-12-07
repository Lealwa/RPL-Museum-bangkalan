<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f7f4">
    <title>Dashboard Admin | Museum Cakraningrat</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-shell">
        <aside class="sidebar">
            <a class="brand" href="/dashboard">
                <img src="{{ asset('img/Icon Logo.png') }}" alt="">
                <span>
                    <strong>Museum</strong>
                    <small>Cakraningrat</small>
                </span>
            </a>

            <p class="nav-caption">MENU UTAMA</p>
            <nav class="navigation" aria-label="Navigasi admin">
                <a class="nav-link active" href="/dashboard" aria-current="page">
                    <span class="nav-icon" aria-hidden="true">▦</span>
                    <span>Statistik</span>
                </a>
                <a class="nav-link" href="/info">
                    <span class="nav-icon" aria-hidden="true">▤</span>
                    <span>Data tiket</span>
                </a>
            </nav>

            <div class="sidebar-note">
                <span class="note-icon" aria-hidden="true">✦</span>
                <strong>Warisan budaya Madura</strong>
                <p>Kelola informasi museum dan pantau aktivitas tiket dari satu tempat.</p>
            </div>

            <form class="logout-form" action="{{ route('akun.logout') }}" method="post">
                @csrf
                <button type="submit" name="logout">
                    <span aria-hidden="true">↪</span>
                    Keluar dari akun
                </button>
            </form>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">PANEL ADMINISTRATOR</p>
                    <p class="topbar-title">Museum Cakraningrat, Bangkalan</p>
                </div>
                <div class="admin-profile">
                    <span class="profile-avatar" aria-hidden="true">A</span>
                    <span>
                        <strong>Administrator</strong>
                        <small>Pengelola museum</small>
                    </span>
                </div>
            </header>

            <section class="page-heading">
                <div>
                    <p class="eyebrow">RINGKASAN AKTIVITAS</p>
                    <h1>Dashboard statistik</h1>
                    <p class="heading-copy">Pantau penjualan tiket dan pemasukan museum dalam satu tampilan.</p>
                </div>
                <a class="heading-link" href="/info">
                    Lihat data tiket
                    <span aria-hidden="true">→</span>
                </a>
            </section>

            <section class="summary-grid" aria-label="Ringkasan data">
                <article class="summary-card">
                    <div class="summary-icon ticket-icon" aria-hidden="true">▤</div>
                    <p class="summary-label">Tiket terjual</p>
                    <p class="summary-value">{{ number_format(array_sum(array_column($newPemesanan, 'total_tiket')), 0, ',', '.') }}</p>
                    <p class="summary-footnote">Total tiket pada transaksi selesai</p>
                </article>
                <article class="summary-card">
                    <div class="summary-icon income-icon" aria-hidden="true">↗</div>
                    <p class="summary-label">Total pemasukan</p>
                    <p class="summary-value currency">Rp {{ number_format(array_sum(array_column($newPemesanan, 'total_harga')), 0, ',', '.') }}</p>
                    <p class="summary-footnote">Dari transaksi selesai</p>
                </article>
                <article class="summary-card">
                    <div class="summary-icon transaction-icon" aria-hidden="true">▧</div>
                    <p class="summary-label">Data transaksi</p>
                    <p class="summary-value">{{ number_format(count($newPemesanan), 0, ',', '.') }}</p>
                    <p class="summary-footnote">Periode transaksi tercatat</p>
                </article>
                <article class="summary-card unavailable-card">
                    <div class="summary-icon expense-icon" aria-hidden="true">—</div>
                    <p class="summary-label">Pengeluaran</p>
                    <p class="summary-value unavailable-value">Belum tersedia</p>
                    <p class="summary-footnote">Belum ada data pengeluaran</p>
                </article>
            </section>

            <section class="panel table-panel">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">RINCIAN</p>
                        <h2>Ringkasan transaksi</h2>
                    </div>
                    <span class="record-count">{{ count($newPemesanan) }} data</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Tiket terjual</th>
                                <th scope="col">Pemasukan</th>
                                <th scope="col">Pengeluaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($newPemesanan as $pemesanan)
                                <tr>
                                    <td class="date-cell">{{ date('d M Y', strtotime($pemesanan['tanggal'])) }}</td>
                                    <td><span class="ticket-pill">{{ number_format($pemesanan['total_tiket'], 0, ',', '.') }} tiket</span></td>
                                    <td class="amount-cell">Rp {{ number_format($pemesanan['total_harga'], 0, ',', '.') }}</td>
                                    <td class="muted-cell">Belum tersedia</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="empty-state" colspan="4">
                                        <span aria-hidden="true">▤</span>
                                        <strong>Belum ada transaksi selesai</strong>
                                        <small>Data penjualan tiket akan muncul di sini.</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="charts-grid" aria-label="Grafik statistik">
                <article class="panel chart-panel">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">PERFORMA</p>
                            <h2>Pemasukan museum</h2>
                            <p class="section-copy">Pendapatan dari transaksi tiket selesai</p>
                        </div>
                        <span class="chart-marker income-marker" aria-hidden="true"></span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="financeChart" role="img" aria-label="Grafik pemasukan museum"></canvas>
                    </div>
                </article>

                <article class="panel chart-panel">
                    <div class="section-heading">
                        <div>
                            <p class="eyebrow">PERFORMA</p>
                            <h2>Penjualan tiket</h2>
                            <p class="section-copy">Jumlah tiket pada transaksi selesai</p>
                        </div>
                        <span class="chart-marker ticket-marker" aria-hidden="true"></span>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="visitorChart" role="img" aria-label="Grafik jumlah tiket terjual"></canvas>
                    </div>
                </article>
            </section>

            <footer class="page-footer">© {{ date('Y') }} Museum Cakraningrat · Bangkalan, Madura</footer>
        </main>
    </div>

    <script>
        const pemesananData = @json(array_values($newPemesanan));
        const labels = pemesananData.map(item => new Date(item.tanggal).toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short'
        }));
        const chartFont = "'Inter', 'Segoe UI', sans-serif";

        const baseOptions = {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#17251e',
                    padding: 12,
                    titleFont: { family: chartFont, weight: '600' },
                    bodyFont: { family: chartFont },
                    displayColors: false
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { color: '#849087', font: { family: chartFont, size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false, dash: [4, 4] },
                    grid: { color: '#edf0ec' },
                    ticks: {
                        color: '#849087',
                        font: { family: chartFont, size: 11 },
                        precision: 0
                    }
                }
            }
        };

        new Chart(document.getElementById('financeChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Pemasukan',
                    data: pemesananData.map(item => Number(item.total_harga)),
                    backgroundColor: '#7c9a69',
                    hoverBackgroundColor: '#607c50',
                    borderRadius: 6,
                    maxBarThickness: 36
                }]
            },
            options: {
                ...baseOptions,
                scales: {
                    ...baseOptions.scales,
                    y: {
                        ...baseOptions.scales.y,
                        ticks: {
                            ...baseOptions.scales.y.ticks,
                            callback: value => 'Rp ' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact',
                                maximumFractionDigits: 1
                            }).format(value)
                        }
                    }
                },
                plugins: {
                    ...baseOptions.plugins,
                    tooltip: {
                        ...baseOptions.plugins.tooltip,
                        callbacks: {
                            label: context => 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y)
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('visitorChart'), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Tiket terjual',
                    data: pemesananData.map(item => Number(item.total_tiket)),
                    borderColor: '#c58a43',
                    backgroundColor: 'rgba(197, 138, 67, 0.13)',
                    pointBackgroundColor: '#c58a43',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                ...baseOptions,
                plugins: {
                    ...baseOptions.plugins,
                    tooltip: {
                        ...baseOptions.plugins.tooltip,
                        callbacks: {
                            label: context => new Intl.NumberFormat('id-ID').format(context.parsed.y) + ' tiket'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
