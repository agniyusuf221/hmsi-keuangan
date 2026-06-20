<x-app-layout>
    <div class="space-y-6">
        <div>
            <h4 class="text-2xl font-bold text-gray-800 tracking-tight">Ringkasan Keuangan</h4>
            <p class="text-xs text-gray-400 mt-0.5">Periode Kepengurusan HMSI 2026-2027</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Saldo Kas</p>
                    <h3 class="text-xl font-bold text-slate-800 mt-0.5">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Pemasukan</p>
                    <h3 class="text-xl font-bold text-slate-800 mt-0.5">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs flex items-center gap-4">
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center text-xl">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Pengeluaran</p>
                    <h3 class="text-xl font-bold text-slate-800 mt-0.5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs lg:col-span-2">
                <h5 class="text-sm font-bold text-slate-800 mb-4">Arus Kas Bulanan</h5>
                <div class="relative h-64 w-full">
                    <canvas id="chartArusKas"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs">
                <h5 class="text-sm font-bold text-slate-800 mb-4">Alokasi Dana per Bidang</h5>
                <div class="relative h-64 w-full flex justify-center">
                    <canvas id="chartPieBidang"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-xs w-full">
            <h5 class="text-sm font-bold text-slate-800 mb-4">Perbandingan Pemasukan vs Pengeluaran</h5>
            <div class="relative h-72 w-full">
                <canvas id="chartPerbandinganBar"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Ambil data array dari Laravel Controller secara aman
        const labelBulan = @json($namaBulan);
        const dataPemasukan = @json($pemasukanBulanan);
        const dataPengeluaran = @json($pengeluaranBulanan);

        // 1. Line Chart: Arus Kas Bulanan (Menggunakan Data Riil)
        new Chart(document.getElementById('chartArusKas').getContext('2d'), {
            type: 'line',
            data: {
                labels: labelBulan,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: dataPemasukan,
                        borderColor: '#ff9f43',
                        backgroundColor: 'transparent',
                        tension: 0.3,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#ff9f43'
                    },
                    {
                        label: 'Pengeluaran',
                        data: dataPengeluaran,
                        borderColor: '#0084ff',
                        backgroundColor: 'transparent',
                        tension: 0.3,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#0084ff'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12 } }
                },
                scales: { 
                    y: { 
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    } 
                }
            }
        });

        // 2. Pie Chart: Alokasi Bidang (Dummy Figma)
        new Chart(document.getElementById('chartPieBidang').getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Bidang IPTEK (35%)', 'Kaderisasi (25%)', 'Minat Bakat (20%)', 'Humas (12%)', 'Lainnya (8%)'],
                datasets: [{
                    data: [35, 25, 20, 12, 8],
                    backgroundColor: ['#0084ff', '#ff9f43', '#10ac84', '#9b5de5', '#8395a7'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
                }
            }
        });

        // 3. Bar Chart: Perbandingan Pemasukan vs Pengeluaran (Menggunakan Data Riil)
        new Chart(document.getElementById('chartPerbandinganBar').getContext('2d'), {
            type: 'bar',
            data: {
                labels: labelBulan,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: dataPemasukan,
                        backgroundColor: '#10ac84', // Warna hijau emerald/teal khas figma masuk
                        borderRadius: 6,
                        maxBarThickness: 25
                    },
                    {
                        label: 'Pengeluaran',
                        data: dataPengeluaran,
                        backgroundColor: '#ff4d4d', // Warna merah khas figma keluar
                        borderRadius: 6,
                        maxBarThickness: 25
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12 } }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>