@extends('base.base')
@section('title')
    <h5 class="dashbord" style="color: #9575CD;">Dashboard</h5>
@endsection
@section('content')
    <!-- [ sample-page ] start -->
    <div class="row">
        <div class="col-xl-4 col-md-4">

            {{-- bachelier --}}
            <div class="card bg-secondary-dark dashnum-card text-white overflow-hidden">
                <span class="round small"></span>
                <span class="round big"></span>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="avtar avtar-lg">
                                <i class="text-white ti ti-credit-card"></i>
                            </div>
                            <span>Toutes les Demandes</span>
                        </div>
                    </div>
                    <span class="text-white d-block f-34 f-w-500 my-2">{{ $demande }}<i
                            class="ti ti-arrow-up-right-circle opacity-50"></i></span>
                    <p class="mb-0 opacity-50">Total demande de bourse éxterieur </p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4">
            <div class="card bg-primary-dark dashnum-card text-white overflow-hidden">
                <span class="round small"></span>
                <span class="round big"></span>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <div class="avtar avtar-lg">
                                <i class="text-white ti ti-credit-card"></i>
                            </div>
                            <span>Demandes Journalières</span>
                        </div>
                    </div>
                    <span class="text-white d-block f-34 f-w-500 my-2">{{ $demandeNow }} <i
                            class="ti ti-arrow-up-right-circle opacity-50"></i></span>
                    <p class="mb-0 opacity-50">Total demande aujourd'hui</p>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4">

            {{-- pays donnateur --}}
            <div class="card dashnum-card dashnum-card-small  overflow-hidden">
                <span class="round bg-danger small"></span>
                <span class="round bg-danger big"></span>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar avtar-lg">
                            <i class="text-danger ti ti-credit-card"></i>
                        </div>
                        <div class="ms-2">
                            <h4 class="mb-1">{{ $universitaire }}<i class="ti ti-arrow-up-right-circle opacity-50"></i>
                            </h4>
                            <p class="mb-0 opacity-50 text-sm">Total de demande Fiche rose</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- demande d'aujourd'hui --}}
            <div class="card dashnum-card dashnum-card-small overflow-hidden">
                <span class="round bg-warning small"></span>
                <span class="round bg-warning big"></span>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="avtar avtar-lg bg-light-warning">
                            <i class="text-warning ti ti-credit-card"></i>
                        </div>
                        <div class="ms-2">
                            <h4 class="mb-1">{{ $bachelier }}<i class="ti ti-arrow-up-right-circle opacity-50"></i>
                            </h4>
                            <p class="mb-0 opacity-50 text-sm">Total de demande Fiche jaune </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class=" graph">
                            <div class="chart-graph col-12 col-md-7">
                                <canvas id="myChart"></canvas>
                            </div>
                            {{-- <div class=" chart-graph col-12 col-md-4">
        
                                    <canvas id="myChart2">
        
                                    </canvas>
                                </div> --}}
                        </div>
                    </div>
                    <div id="growthchart"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col">
                            <h4>{{ $bourses}} Bourses Exterieures</h4>
                        </div>
                        <div class="col-auto"> </div>
                    </div>
                    <div class="rounded bg-light-secondary overflow-hidden mb-3">
                        <div class="px-3 pt-3">
                            <div class="row mb-1 align-items-start">
                                <div class="col">
                                    <h5 class="text-secondary mb-0">Bourse</h5>
                                    <small class="text-muted">par Pays</small>
                                </div>
                                <div class="col-auto">
                                    <h4 class="mb-0">Fiche</h4>
                                </div>
                            </div>
                        </div>
                        <div id="bajajchart"></div>
                    </div>
                    <ul class="list-group list-group-flush">
                        @if (empty($bourse))
                            <p>Aucun bourse disponible</p>
                        @else
                            <table>
                                @foreach ($bourse as $item)
                                    <li class="list-group-item px-0">
                                        <div class="row align-items-start">
                                            <div class="col">
                                                <h6 class="mb-0">{{ $item->pays->PAYS }}</h6>

                                            </div>
                                            <div class="col-auto ">
                                                <label for="" class="text-warning"><i
                                                        class="fas fa-file"></i></label>
                                                <input type="checkbox" disabled id="verification" name="verification"
                                                    {{ $item->FICHE == 0 ? 'checked' : '' }}>
                                            </div>
                                            <div class="col-auto ">
                                                <label for="" class="text-danger"><i
                                                        class="fas fa-file"></i></label>
                                                <input type="checkbox" disabled id="verification" name="verification"
                                                    {{ $item->FICHE == 1 ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </table>
                            {{ $bourse->links('vendor.pagination.bootstrap-4') }}
                        @endif
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <script src="{{ asset('template/js/chart.js') }}"></script>
    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Fiche Jaune', 'Fiche Rose', 'Totale demande', 'Totale demande Journalière'],
                datasets: [{
                    label: '# Graphe',
                    data: ['{{ $bachelier }}', '{{ $universitaire }}', '{{ $demande }}',
                        '{{ $demandeNow }}'
                    ],
                    backgroundColor: ['#FED96A', '#E8858F', '#542CA7',
                        '#1C76DA'
                    ], // Set three different colors here
                    borderWidth: 1

                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ctx2 = document.getElementById('myChart2');

        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: ['Fiche Jaune', 'Fiche Rose', 'Bourses', 'Total demande'],
                datasets: [{
                    label: '# Graphe',
                    data: [5, 20, 30, 5],
                    backgroundColor: ['#DEF55B', '#E980D5', 'rgb(73, 1, 49)',
                        'rgb(65, 7, 121)'
                    ], // Set three different colors here
                    borderWidth: 1

                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        let x = 0;
        document.querySelector(".menu-burger").addEventListener('click', (e) => {
            // alert('test')
            if (x % 2 == 0) {

                x++;
                $('aside').css('transform', "translateX(0)");
            } else {
                x++;
                $('aside').css('transform', "translateX(-500px)");
            }

        })
    </script>
@endsection
