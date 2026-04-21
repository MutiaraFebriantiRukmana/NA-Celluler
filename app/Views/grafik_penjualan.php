<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="min-h-screen w-full bg-[#BAF3D8] px-4 py-8 font-sans">

    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl shadow-sm mb-6 border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-800">Grafik Penjualan</h2>
        <p class="text-gray-500 mt-1 text-sm">Analisis data penjualan mingguan dan tren bulanan jangka panjang.</p>
    </div>

    <!-- Empat kotak dibawah header -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-blue-500 font-bold text-xs uppercase tracking-wider mb-1">Total Penjualan</p>
            <h3 class="text-2xl font-extrabold text-gray-800"><?= number_format($total_penjualan, 0, ',', '.') ?> Unit</h3>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-green-500 font-bold text-xs uppercase tracking-wider mb-1">Total Keuntungan</p>
            <h3 class="text-2xl font-extrabold text-gray-800">Rp <?= number_format($total_keuntungan, 0, ',', '.') ?></h3>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-amber-500 font-bold text-xs uppercase tracking-wider mb-1">Rata-rata Unit</p>
            <h3 class="text-2xl font-extrabold text-gray-800"><?= number_format($rata_rata_bulanan, 0, ',', '.') ?> /bln</h3>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <p class="text-purple-500 font-bold text-xs uppercase tracking-wider mb-1">Rata-rata Profit</p>
            <h3 class="text-2xl font-extrabold text-gray-800">Rp <?= number_format($rata_rata_profit, 0, ',', '.') ?></h3>
        </div>
    </div>

    <!-- Dua grafik mingguan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Grafik Unit Mingguan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-bold text-gray-700">Grafik Penjualan Mingguan</h4>
                <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-lg font-semibold">Tahun Ini</span>
            </div>
            <div id="chartUnitWeekly"></div>
        </div>
        <!-- Grafik Profit Mingguan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-bold text-gray-700">Grafik Keuntungan Mingguan</h4>
                <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-lg font-semibold">Tahun Ini</span>
            </div>
            <div id="chartProfitWeekly"></div>
        </div>
    </div>

    <!-- Grafik Bulanan-->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
        <div class="flex justify-between items-center mb-4">
            <h4 class="font-bold text-gray-700">Analisis Grafik Bulanan (Jangka Panjang)</h4>
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-lg font-semibold">All Time</span>
        </div>
        <div id="chartCombinedMonthly"></div>
    </div>

    <!-- KOTAK PERFORMA -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-4">Penjualan Bulan Ini (<?= $bulan_ini_nama ?>)</h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                    <span class="text-gray-600 text-sm">Penjualan:</span>
                    <span class="font-bold text-green-600"><?= $qty_bulan_ini ?> unit</span>
                </div>
                <div class="flex justify-between items-center pt-1">
                    <span class="text-gray-600 text-sm">Keuntungan:</span>
                    <span class="font-bold text-green-600">Rp <?= number_format($profit_bulan_ini, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-4"> Perbandingan dengan Bulan Lalu</h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                    <span class="text-gray-600 text-sm">Perubahan Unit:</span>
                    <span class="font-bold <?= $trend_qty >= 0 ? 'text-green-500' : 'text-red-500' ?>">
                        <?= $trend_qty >= 0 ? '+' : '' ?><?= $trend_qty ?> unit
                    </span>
                </div>
                <div class="flex justify-between items-center pt-1">
                    <span class="text-gray-600 text-sm">Perubahan Profit:</span>
                    <span class="font-bold <?= $trend_profit >= 0 ? 'text-green-500' : 'text-red-500' ?>">
                        <?= $trend_profit >= 0 ? '+' : '' ?>Rp <?= number_format($trend_profit, 0, ',', '.') ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>

<!-- BAGIAN SCRIPT -->
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // DATA DARI CONTROLLER 
    const lblWeek    = <?= $lbl_mingguan ?? '[]' ?>; 
    const qtyWeek    = <?= $qty_mingguan ?? '[]' ?>;
    const profitWeek = <?= $profit_mingguan ?? '[]' ?>;

    const lblMonth    = <?= $lbl_bulanan ?? '[]' ?>; 
    const qtyMonth    = <?= $qty_bulanan ?? '[]' ?>;
    const profitMonth = <?= $profit_bulanan ?? '[]' ?>;

    // CONFIG UMUM (MINGGUAN)
    const commonOptions = {
        fontFamily: 'Inter, sans-serif',
        toolbar: { show: false },
        plotOptions: { 
            bar: { 
                borderRadius: 4, 
                columnWidth: '15%', 
                distributed: false 
            } 
        },
        dataLabels: { enabled: false },
        grid: { strokeDashArray: 4, padding: { left: 10, right: 10 } }
    };

    // RENDER GRAFIK 

    // GRAFIK UNIT MINGGUAN 
    if(document.querySelector("#chartUnitWeekly")) {
        new ApexCharts(document.querySelector("#chartUnitWeekly"), {
            ...commonOptions,
            series: [{ name: 'Unit Terjual', data: qtyWeek }],
            chart: { type: 'bar', height: 250 },
            colors: ['#3B82F6'], 
            xaxis: { categories: lblWeek },
            yaxis: { labels: { formatter: (val) => val.toFixed(0) }, min: 0 }
        }).render();
    }

    // GRAFIK PROFIT MINGGUAN 
    if(document.querySelector("#chartProfitWeekly")) {
        new ApexCharts(document.querySelector("#chartProfitWeekly"), {
            ...commonOptions,
            series: [{ name: 'Keuntungan', data: profitWeek }],
            chart: { type: 'bar', height: 250 }, 
            colors: ['#10B981'], 
            xaxis: { categories: lblWeek },
            yaxis: { 
                labels: { formatter: (val) => "Rp " + (val/1000).toFixed(0) + "k" } 
            },
            tooltip: {
                y: { formatter: (val) => "Rp " + val.toLocaleString('id-ID') }
            }
        }).render();
    }

    // GRAFIK BULANAN -> jangkauannya /tahun
    if(document.querySelector("#chartCombinedMonthly")) {
        new ApexCharts(document.querySelector("#chartCombinedMonthly"), {
            series: [
                { name: 'Unit Penjualan', type: 'column', data: qtyMonth },
                { name: 'Keuntungan', type: 'column', data: profitMonth } 
            ],
            chart: { 
                height: 350, 
                type: 'bar', 
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif',
                stacked: false 
            },
            
            colors: ['#3B82F6', '#10B981'], 
            
            plotOptions: { 
                bar: { 
                    horizontal: false,
                    columnWidth: '15%', 
                    borderRadius: 3,
                },
            },
            
            dataLabels: { enabled: false },
            stroke: { show: true, width: 5, colors: ['transparent'] }, 
            
            labels: lblMonth, 
            
            yaxis: [
                {
                    seriesName: 'Unit Penjualan',
                    title: { text: 'Unit Terjual', style: { color: '#3B82F6' } },
                    min: 0,
                    labels: { 
                        style: { colors: '#3B82F6' },
                        formatter: (val) => val.toFixed(0) 
                    }
                },
                {
                    opposite: true, 
                    seriesName: 'Keuntungan',
                    title: { text: 'Keuntungan (Rp)', style: { color: '#10B981' } },
                    min: 0,
                    labels: { 
                        style: { colors: '#10B981' },
                        formatter: function (val) {
                            if(val >= 1000000) return (val / 1000000).toFixed(1) + "jt";
                            if(val >= 1000) return (val / 1000).toFixed(0) + "k";
                            return val;
                        }
                    }
                }
            ],
            tooltip: {
                shared: true,
                intersect: false,
                y: {
                    formatter: function (val, { seriesIndex }) {
                        if(seriesIndex === 1) return "Rp " + val.toLocaleString('id-ID');
                        return val + " unit";
                    }
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'left'
            }
        }).render();
    }
</script>
<?= $this->endSection() ?>