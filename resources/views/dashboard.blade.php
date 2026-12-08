@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    
    <div>
        <h2 class="fw-bold mb-0">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard Admin
        </h2>
        <small class="text-muted">
            Ringkasan data inventaris barang
        </small>
    </div>

    <div class="text-end">
        <span class="badge bg-primary fs-6">
            {{ now()->timezone('Asia/Jakarta')->format('d M Y') }}
        </span>
    </div>

</div>

<div class="alert alert-success shadow-sm border-0">
    Selamat datang,
    <strong>{{ Auth::user()->name }}</strong> 👋
</div>

<div class="row">

    <!-- Total Barang -->
    <div class="col-md-4 mb-3">

        <div class="card dashboard-card shadow border-0 bg-primary text-white h-100 rounded-4">

            <div class="card-body">

                <div class="d-flex justify-content-between">

                    <div>
                        
                        <small>Total Barang</small>

                        <h2 class="fw-bold mt-2">
                            {{ $totalBarang }}
                        </h2>

                        <small class="opacity-75">
                        100% Data Inventaris
                        </small>

                    </div>

                    <div class="fs-1">
                        <i class="bi bi-box-seam"></i>
                    </div>

                </div>
                
            </div>

        </div>

    </div>

    <!-- Total stock -->
    <div class="col-md-4 mb-3">

        <div class="card dashboard-card shadow border-0 bg-success text-white h-100 rounded-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">
                    <div>

                        <small>Total Stok</small>

                        <h2 class="fw-bold mt-2">
                            {{ $totalStok }}
                        </h2>

                        <small class="opacity-75">
                            Unit Barang
                        </small>

                    </div>

                    <div class="fs-1">
                        <i class="bi bi-stack"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Nilai Inventaris -->
    <div class="col-md-4 mb-3">

        <div class="card dashboard-card shadow border-0 bg-dark text-white h-100 rounded-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                       <small>Nilai Inventaris</small>

                       <h3 class="fw-bold mt-2">
                        Rp {{ number_format($totalNilai,0,',','.') }}
                       </h3>

                      <small class="opacity-75">
                        Total Aset Gudang
                      </small>

                    </div>

                    <div class="fs-1">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row mt-3">

    <!-- Stok Menipis -->
    <div class="col-md-6">

        <div class="card dashboard-card shadow border-warning h-100 rounded-4 bg-warning-subtle">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">
                    
                    <div>

                        <small class="text-warning">
                            Stok Menipis
                        </small>

                        <h2 class="fw-bold">
                            {{ $stokMenipis }}
                        </h2>

                        <small>
                            Perlu Restock
                        </small>

                    </div>

                    <div class="fs-1">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Barang Habis -->
    <div class="col-md-6">

        <div class="card dashboard-card shadow border-danger h-100 rounded-4 bg-danger-subtle">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">
                    <div>

                        <small class="text-danger">
                            Barang Habis
                        </small>

                        <h2 class="fw-bold">
                            {{ $barangHabis }}
                        </h2>
                        
                        <small>
                            Segera Ditambah
                        </small>

                    </div>

                    <div class="fs-1">
                        <i class="bi bi-x-circle"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-6">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white fw-bold border-0">
                📊 Grafik Stok Barang
            </div>

            <div class="card-body">

                <div style="height:350px">
                    <canvas id="stokChart"></canvas>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow-sm border-0 rounded-4">

            <div class="card-header bg-white fw-bold border-0">
                💰5 Barang Termahal
            </div>

            <div class="card-body">

                <div style="height:350px">
                    <canvas id="hargaChart"></canvas>
                </div>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm border-0 rounded-4 mt-4">

    <div class="card-header bg-white fw-bold border-0">
        📈Nilai Inventaris per Barang
    </div>

    <div class="card-body">

        <div style="height:350px">

            <canvas id="nilaiChart"></canvas>

        </div>
    </div>

</div>

<div class="card shadow-sm border-0 rounded-4 mt-4 mb-5">

    <div class="card-header bg-white fw-bold border-0">
        🥧Kondisi Stok
    </div>

    <div class="card-body">

       <div style="height:350px">

            <canvas id="pieChart"></canvas>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>
    const ctx = document.getElementById('stokChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: @json($labels),

            datasets: [{
                label: 'Jumlah Stok',
                data: @json($stok),

                backgroundColor: [
                     '#0d6efd',
                     '#198754',
                     '#ffc107',
                     '#dc3545',
                     '#6f42c1',
                     '#20c997',
                     '#fd7e14',
                     '#6610f2'
                ],

                borderRadius: 8
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            
             animation: {
                    duration: 1200
            },

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {

                        callback: function(value){
                            return new Intl.NumberFormat('id-ID').format(value);
                        }

                    }
                }
            }
        }
    });

    new Chart(document.getElementById('hargaChart'),{

        type:'bar',

        data:{

            labels:@json($barangTermahal->pluck('nama_barang')),

            datasets:[{

                label:'Harga',

                data:@json($barangTermahal->pluck('harga')),

                backgroundColor:'#198754'

            }]

        },

        options:{
             
            animation: {
                    duration: 1500
            },

            responsive:true,

            maintainAspectRatio:false,

            plugins:{

                legend:{
                    display:false
                }

            },

            scales:{
                y:{
                    beginAtZero:true,

                    ticks:{
                        callback:function(value){
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }   
                }
            }

        }

    });

    new Chart(document.getElementById('nilaiChart'),{

        type:'line',

        data:{

            labels:@json($inventaris->pluck('nama_barang')),

            datasets:[{

                label:'Nilai Inventaris',

                data:@json($inventaris->map(fn($b)=>$b->harga*$b->stok)),

                borderColor:'#0d6efd',

                fill:false,

                tension:0.3

            }]

        },

        options:{

            responsive: true,
            maintainAspectRatio: false,
            
            animation: {
                    duration: 1500
            },

            plugins:{

                legend:{
                    display:false
                }

            },

            scales:{

                y:{

                    ticks:{

                        callback:function(value){

                            return 'Rp '+value.toLocaleString('id-ID');

                        }

                    }

                }

            }

        }

    });

    new Chart(document.getElementById('pieChart'),{

        type:'pie',

        data:{

            labels:[
                'Stok Aman',
                'Stok Menipis',
                'Stok Habis'
            ],

            datasets:[{

                data:[
                    {{ $totalBarang-$stokMenipis-$barangHabis }},
                    {{ $stokMenipis }},
                    {{ $barangHabis }}
                ],

                backgroundColor:[
                    '#198754',
                    '#ffc107',
                    '#dc3545'
                ]

            }]

        },

        options:{

            responsive: true,
            maintainAspectRatio: false,

            animation: {
                    duration: 1500
            },

            plugins:{

                legend:{

                    position:'bottom'

                }

            }

        }

    });

</script>

@endpush