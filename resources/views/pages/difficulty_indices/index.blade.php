<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css"> <!-- Archivo de estilos principal -->
    <link rel="stylesheet" media="print" href="print-styles.css"> <!-- Estilos específicos para impresión -->
    <link rel="shortcut icon" href="/img/logo-unu.png" />
    <title>Indice de dificultad del examen</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            
        }
        .title{
            font-size: 16px;
            text-align: center;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .subtitle{
            text-align: center;
            font-weight: bold;
            font-size: 12px;
        }

        .exam_place{
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 0.2cm;
        }

        .contenido {
            
        }
        @page {
            size: 29.7cm 21cm;
            margin: 1cm;
            
        }

        table {
            border-collapse: collapse;
            font-size: 10px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 4px;
            text-align: center;
        }

        .table{
            margin-bottom: 0.3cm;
        }

    </style>
</head>
<body>
    <!-- Contenido de tu página -->
    <div class="contenido">
        <div class="title">PROCESO DE ADMISIÓN {{ $dataExam->process }} - {{ $dataExam->convocatory }}</div>
        <div class="subtitle">ÍNDICE DE DIFICULTAD DEL {{ $dataExam->description }}</div>
        <div class="exam_place">{{ $dataExam->exam_place }}</div>
        @foreach($courses as $i => $area)
        <div>{{ $dataAreas[$i]['name'] }}: {{ $dataAreas[$i]['denomination'] }}</div>
            @foreach($area as $j => $ah)
                <div class="table">
                    <table>
                        <thead>
                            <tr>
                                <td rowspan="2"></td>
                                @foreach ($courses[$i][$j] as $h)
                                    <th colspan="{{ $h['total_questions'] }}">{{ $h['curricular_area_nombre'] }}</th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach ($courses[$i][$j] as $h)
                                    @foreach($h['courses'] as $c)
                                        <th colspan="{{ $c['total_questions'] }}">{{ $c['course_name'] }}</th>
                                    @endforeach
                                @endforeach
                            </tr>
                            <tr>
                                <th>NRO. PREGUNTA</th>
                                @foreach ($courses[$i][$j] as $h)
                                    @foreach($h['courses'] as $c)
                                        @foreach($c['questions'] as $q)
                                            <th>{{ $q['question_number'] }}</th>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>RESPONDIERON CORRECTAMENTE</th>
                                @foreach ($courses[$i][$j] as $h)
                                    @foreach($h['courses'] as $c)
                                        @foreach($c['questions'] as $q)
                                            <td>{{ $questions[$i]['questions'][$q['question_number']]['correct_enrollments'] }}</td>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </tr>
                            <tr>
                                <th>RESPONDIERON INCORRECTAMENTE</th>
                                @foreach ($courses[$i][$j] as $h)
                                    @foreach($h['courses'] as $c)
                                        @foreach($c['questions'] as $q)
                                            <td>{{ $questions[$i]['questions'][$q['question_number']]['incorrect_enrollments'] }}</td>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </tr>
                            <tr>
                                <th>INDICE DE DIFICULTAD</th>
                                @foreach ($courses[$i][$j] as $h)
                                    @foreach($h['courses'] as $c)
                                        @foreach($c['questions'] as $q)
                                            <td>{{ number_format($questions[$i]['questions'][$q['question_number']]['difficulty_index_value'], 4) }}</td>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endforeach
        @endforeach
    </div>
</body>
</html>