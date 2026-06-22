@extends('admin.dashboard.main')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Statistik Cards dalam Grid 4 Kolom -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
            <!-- Card Berita -->
            <div
                class="group bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-md shadow-cyan-200/50 group-hover:scale-110 transition-transform duration-200">
                    <i data-lucide="newspaper" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-500">Berita</p>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($count['news']) }}</h3>
                        <span class="text-xs font-medium text-gray-400 bg-gray-100 px-2 py-1 rounded-full">Post</span>
                    </div>
                </div>
            </div>

            <!-- Card File Unduhan -->
            <div
                class="group bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-md shadow-emerald-200/50 group-hover:scale-110 transition-transform duration-200">
                    <i data-lucide="download-cloud" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-500">File Unduhan</p>
                    <div class="flex items-baseline">
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($count['download']) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Card Galeri -->
            <div
                class="group bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-md shadow-amber-200/50 group-hover:scale-110 transition-transform duration-200">
                    <i data-lucide="image" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-500">Galeri</p>
                    <div class="flex items-baseline">
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($count['gallery']) }}</h3>
                    </div>
                </div>
            </div>


            <!-- Card Video -->
            <div
                class="group bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-md shadow-yellow-200/50 group-hover:scale-110 transition-transform duration-200">
                    <i data-lucide="film" class="w-6 h-6 text-white"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-500">Video</p>
                    <div class="flex items-baseline">
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($count['video']) }}</h3>
                    </div>
                </div>
            </div>
        </div>


        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Statistik Kunjungan</h2>
                    <p class="text-sm text-gray-500 mt-0.5">
                        Statistik berdasarkan pilihan periode yang dipilih.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <form action="{{ url()->current() }}" method="GET" id="filterForm" class="flex items-center">
                        <select name="filter" onchange="document.getElementById('filterForm').submit()"
                            class="text-sm border-gray-200 rounded-lg focus:ring-cyan-500 focus:border-cyan-500">
                            <option value="day" {{ $currentFilter == 'day' ? 'selected' : '' }}>7 Hari Terakhir</option>
                            <option value="month" {{ $currentFilter == 'month' ? 'selected' : '' }}>12 Bulan Terakhir
                            </option>
                            <option value="year" {{ $currentFilter == 'year' ? 'selected' : '' }}>5 Tahun Terakhir
                            </option>
                        </select>
                    </form>

                    <span class="hidden md:flex items-center gap-2 text-sm text-gray-600 border-l pl-4">
                        <span class="w-3 h-3 bg-cyan-500 rounded-full"></span>
                        Total: {{ number_format($totalWeekly) }}
                    </span>
                </div>
            </div>
            <div class="h-[350px] w-full">
                <canvas id="visitChart"></canvas>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('visitChart').getContext('2d');

            const labels = {!! json_encode($labels) !!};
            const dataCounts = {!! json_encode($counts) !!};

            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(14, 165, 233, 0.2)');
            gradient.addColorStop(1, 'rgba(14, 165, 233, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Kunjungan',
                        data: dataCounts,
                        borderColor: '#0ea5e9',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#0ea5e9',
                        pointBorderWidth: 2,
                        pointHoverBackgroundColor: '#0ea5e9',
                        pointHoverBorderColor: '#ffffff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleColor: '#f1f5f9',
                            bodyColor: '#cbd5e1',
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return `Kunjungan: ${context.parsed.y.toLocaleString()} orang`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f1f5f9',
                                drawBorder: false
                            },
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        });
    </script>
@endsection
