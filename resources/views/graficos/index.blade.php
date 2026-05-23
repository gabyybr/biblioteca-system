@extends('layout')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-md">

    <h1 class="text-3xl font-bold text-blue-900 mb-8">
        📊 Gráfico de Livros
    </h1>

    <div class="bg-gray-100 p-6 rounded-xl">

        <canvas id="graficoLivros" height="100"></canvas>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    const labels = @json($livros->pluck('titulo'));

    const dados = @json($livros->pluck('quantidade'));

    const ctx = document.getElementById('graficoLivros').getContext('2d');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{

                label: 'Quantidade de Livros',

                data: dados,

                backgroundColor: [
                    '#1E3A8A',
                    '#2563EB',
                    '#3B82F6',
                    '#60A5FA',
                    '#93C5FD'
                ],

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true

                }

            }

        }

    });

</script>

@endsection