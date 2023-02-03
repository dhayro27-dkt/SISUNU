<table>
    <tr>
        <td colspan="6">
            <strong>PROCESO DE ADMISIÓN {{ $convocatory->process->name }} - {{ $convocatory->name }}</strong>
        </td>
    </tr>
    <tr>
        <td colspan="2">MODALIDAD DE ADMISIÓN</td>
        <td colspan="2">LUGARES DE INSCRIPCIÓN</td>
        <td colspan="2">CARRERAS PROFESIONALES</td>
    </tr>
    <tr>
        <td>Código</td>
        <td>Descripción</td>
        <td>Código</td>
        <td>Descripción</td>
        <td>Código</td>
        <td>Descripción</td>
    </tr>

    @foreach ($modalities as $modality)
        @foreach ($modality as $m)
        <tr>
            @if ($m['count'])
                <td rowspan="{{ $m['count'] }}">{{ $m['modality_code'] }}</td>
                <td rowspan="{{ $m['count'] }}">{{ $m['modality_name'] }}</td>
            @endif
            <td>{{ $m['place_code'] }}</td>
            <td>{{ $m['place_name'] }}</td>
            <td>{{ $m['career_code'] }}</td>
            <td>{{ $m['career_name'] }}</td>
        </tr>
        @endforeach
    @endforeach

</table>
