@extends('layouts.main')

@section('container')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    @keyframes smoothFadeUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .auto-animate {
        opacity: 0;
        animation: smoothFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }
    .delay-4 { animation-delay: 0.4s; }

    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #d4d4d8; border-radius: 10px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: #a1a1aa; }
</style>

{{-- 1. HEADER --}}
<div class="mb-12 flex flex-col md:flex-row md:justify-between md:items-end gap-4 auto-animate">
    <div>
        {{-- Warna diubah ke Putih agar kontras dengan background metalik --}}
        <h1 class="text-5xl md:text-7xl font-black text-white italic tracking-tighter uppercase leading-none drop-shadow-md">
            ADMIN <span class="text-white/60">INSIGHTS</span>
        </h1>
        <p class="text-white/80 font-bold text-[10px] md:text-xs tracking-[0.3em] uppercase mt-4 italic border-l-2 border-white/40 pl-3 drop-shadow-sm">
            Visualizing library performance and activity
        </p>
    </div>
</div>

{{-- 2. COMPACT STATS GRID --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
    <div class="auto-animate delay-1 bg-white border border-zinc-100 p-8 rounded-[2.5rem] shadow-xl hover:-translate-y-1 transition-all duration-500">
        <span class="text-zinc-500 font-black text-[9px] uppercase tracking-[0.2em]">Books Data</span>
        <h3 class="text-5xl font-black text-black italic mt-3 leading-none">{{ $totalBooks ?? 0 }}</h3>
        <p class="text-zinc-500 text-[10px] font-bold uppercase mt-3 tracking-widest">Inventory Count</p>
    </div>

    <div class="auto-animate delay-2 bg-white border border-zinc-100 p-8 rounded-[2.5rem] shadow-xl hover:-translate-y-1 transition-all duration-500">
        <span class="text-zinc-500 font-black text-[9px] uppercase tracking-[0.2em]">Member Data</span>
        <h3 class="text-5xl font-black text-black italic mt-3 leading-none">{{ $totalMembers ?? 0 }}</h3>
        <p class="text-zinc-500 text-[10px] font-bold uppercase mt-3 tracking-widest">Active Users</p>
    </div>

    <div class="auto-animate delay-3 bg-zinc-50 border border-zinc-100 p-8 rounded-[2.5rem] shadow-xl hover:-translate-y-1 transition-all duration-500">
        <span class="text-zinc-500 font-black text-[9px] uppercase tracking-[0.2em]">Current</span>
        <h3 class="text-5xl font-black text-black italic mt-3 leading-none">{{ $activeTransactions ?? 0 }}</h3>
        <p class="text-zinc-500 text-[10px] font-bold uppercase mt-3 tracking-widest">Ongoing Loans</p>
    </div>

    <a href="{{ route('books.create') }}" class="auto-animate delay-4 group bg-black border border-black p-8 rounded-[2.5rem] flex flex-col justify-between shadow-2xl hover:bg-zinc-900 hover:-translate-y-1 transition-all duration-500">
        <span class="text-zinc-400 font-black text-[9px] uppercase tracking-[0.2em]">Quick Task</span>
        <div class="flex justify-between items-end mt-4">
            <h3 class="text-2xl font-black text-white italic uppercase leading-none tracking-widest group-hover:text-zinc-300 transition-colors">Add <br> Asset</h3>
            <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-white group-hover:text-black transition-colors duration-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white group-hover:text-black transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                </svg>
            </div>
        </div>
    </a>
</div>

{{-- 3. ANALYTICS & RECENT --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-12">
    
    {{-- Main Chart Area --}}
    <div class="auto-animate delay-2 xl:col-span-2 bg-white border border-zinc-100 rounded-[2.5rem] shadow-xl flex flex-col overflow-hidden">
        
        <div class="p-8 pb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 border-b border-zinc-100">
            <div>
                <h2 class="text-3xl font-black text-black italic uppercase tracking-tighter">Loan Analytics</h2>
                <p id="chartMonthTitle" class="text-zinc-500 text-[9px] font-bold uppercase tracking-[0.2em] mt-1">
                    Monthly Performance: {{ $fullMonthName ?? date('F') }}
                </p>
            </div>
            
            <div class="flex items-center gap-3">
                <label class="text-[9px] font-black uppercase tracking-widest text-zinc-500">Select Month:</label>
                <div class="relative">
                    <select onchange="updateChartData(this.value)" class="appearance-none bg-black text-white hover:bg-zinc-800 rounded-xl text-[10px] font-black uppercase tracking-widest py-3 pl-5 pr-10 cursor-pointer transition-colors shadow-md focus:outline-none">
                        @php 
                            $months = ['01'=>'January', '02'=>'February', '03'=>'March', '04'=>'April', '05'=>'May', '06'=>'June', '07'=>'July', '08'=>'August', '09'=>'September', '10'=>'October', '11'=>'November', '12'=>'December']; 
                            $currentSelected = $selectedMonth ?? date('m');
                        @endphp
                        @foreach($months as $num => $name)
                            <option value="{{ $num }}" {{ $currentSelected == $num ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="w-3 h-3 absolute right-4 top-3.5 pointer-events-none text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>

        {{-- Quick Stats Row --}}
        <div class="px-8 mt-8 grid grid-cols-2 gap-4 border-b border-zinc-100 pb-6">
            <div>
                <span class="text-[9px] text-zinc-500 font-bold uppercase tracking-widest block mb-1">Total Period Loans</span>
                <span id="statTotalLoans" class="text-3xl font-black text-black italic">{{ $totalLoansPeriod ?? 0 }}</span>
            </div>
            <div class="border-l border-zinc-100 pl-6">
                <span class="text-[9px] text-zinc-500 font-bold uppercase tracking-widest block mb-1">Max Daily Request</span>
                <span id="statMaxDaily" class="text-3xl font-black text-black italic">
                    {{ $maxDaily ?? 0 }} <span class="text-[10px] text-zinc-400 ml-1">/ day</span>
                </span>
            </div>
        </div>

        {{-- The Canvas --}}
        <div class="relative w-full flex-1 p-6 min-h-[350px]">
            <canvas id="trafficChart"></canvas>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="auto-animate delay-3 bg-white border border-zinc-100 p-8 rounded-[2.5rem] shadow-xl flex flex-col h-full">
        <div class="flex justify-between items-center mb-8 pb-6 border-b border-zinc-100">
            <h2 class="text-3xl font-black text-black italic uppercase tracking-tighter">Updates</h2>
        </div>
        
        <div class="space-y-6 flex-1 overflow-y-auto pr-2 custom-scrollbar max-h-[350px]">
            @forelse($recentActivities ?? [] as $activity)
            <div class="relative pl-6 group">
                @if(!$loop->last)
                <div class="absolute left-[3px] top-3 w-[2px] h-full bg-zinc-100 group-hover:bg-zinc-200 transition-colors"></div>
                @endif
                <div class="absolute left-0 top-1.5 w-2 h-2 bg-black rounded-full shadow-[0_0_0_4px_white]"></div>
                <p class="text-black text-xs font-bold leading-relaxed uppercase tracking-tight">
                    {{ $activity->member->name ?? 'Unknown User' }} <span class="text-zinc-500 italic font-normal lowercase px-1">took</span> <span class="text-black font-black">{{ $activity->book->title ?? 'Unknown Book' }}</span>
                </p>
                <p class="text-zinc-500 text-[9px] font-black uppercase mt-1 tracking-widest italic">{{ $activity->created_at->diffForHumans() }}</p>
            </div>
            @empty
            <div class="h-full flex flex-col items-center justify-center py-10 opacity-50">
                <svg class="w-12 h-12 text-zinc-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <p class="text-zinc-500 italic text-[10px] uppercase font-black tracking-[0.2em]">Empty Logs</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    let myAnalyticsChart;

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('trafficChart');
        if(!ctx) return; 
        const context = ctx.getContext('2d');

        const labelsData = {!! json_encode($chartLabels ?? []) !!};
        const borrowsData = {!! json_encode($chartBorrows ?? []) !!};
        const returnsData = {!! json_encode($chartReturns ?? []) !!};

        myAnalyticsChart = new Chart(context, {
            type: 'bar', 
            data: {
                labels: labelsData,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Total Borrows',
                        data: borrowsData, 
                        backgroundColor: '#d4d4d8', 
                        borderRadius: 4,
                        barPercentage: 0.7, 
                        order: 2, 
                        yAxisID: 'y' 
                    },
                    {
                        type: 'line',
                        label: 'Active Returns',
                        data: returnsData, 
                        borderColor: '#000000', 
                        borderWidth: 3,
                        tension: 0,
                        pointRadius: 4, 
                        pointHoverRadius: 8,
                        pointBackgroundColor: '#ffffff', 
                        pointBorderColor: '#000000', 
                        pointBorderWidth: 2.5,
                        fill: false,
                        order: 1, 
                        yAxisID: 'y1' 
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                plugins: { 
                    legend: { 
                        display: true,
                        position: 'bottom', 
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20,
                            font: { family: 'Inter', size: 10, weight: 'bold' },
                            color: '#52525b' // Diubah agar lebih tegas
                        }
                    },
                    tooltip: {
                        backgroundColor: '#000000',
                        titleFont: { family: 'Inter', size: 10, weight: 'bold' },
                        bodyFont: { family: 'Inter', size: 13, weight: 'bold' },
                        padding: 12,
                        cornerRadius: 8,
                        usePointStyle: true
                    }
                },
                scales: {
                    y: { 
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: '#f4f4f5', drawBorder: false },
                        ticks: { color: '#71717a', font: { family: 'Inter', weight: 'bold', size: 10 }, stepSize: 1 }
                    },
                    y1: { 
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false }, 
                        ticks: { color: '#71717a', font: { family: 'Inter', weight: 'bold', size: 10 }, stepSize: 1 }
                    },
                    x: { 
                        grid: { display: false }, 
                        ticks: { color: '#3f3f46', font: { family: 'Inter', weight: '900', size: 8 }, maxTicksLimit: 15 } 
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
            }
        });
    });

    // FUNGSI AJAX AMAN (TIDAK ADA LOGIKA YANG DIUBAH)
    function updateChartData(month) {
        fetch(`/admin/dashboard?month=${month}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('chartMonthTitle').innerText = 'Monthly Performance: ' + data.monthName;
            document.getElementById('statTotalLoans').innerText = data.totalLoans;
            document.getElementById('statMaxDaily').innerHTML = data.maxDaily + ' <span class="text-[10px] text-zinc-400 ml-1">/ day</span>';

            myAnalyticsChart.data.labels = data.labels;
            myAnalyticsChart.data.datasets[0].data = data.borrows;
            myAnalyticsChart.data.datasets[1].data = data.returns;
            
            myAnalyticsChart.update();
        })
        .catch(error => console.error('Error fetching data:', error));
    }
</script>
@endsection