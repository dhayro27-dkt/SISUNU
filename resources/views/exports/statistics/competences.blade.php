<table>
	<thead>
		<tr>
			<td colspan="{{ (3 + $showModality) + 3 * count($header) }}" style="vertical-align: middle; text-align: center;">
				{{ $headquarter_name }}
			</td>
		</tr>
		<tr>
			<td colspan="{{ (3 + $showModality) + 3 * count($header) }}" style="vertical-align: middle; text-align: center;">
				{{ $career_name }}
			</td>
		</tr>
		<tr>
			<th rowspan="3" style="vertical-align: middle; text-align: center;">TIPO_DOC</th>
			<th rowspan="3" style="vertical-align: middle; text-align: center;">NRO_DOC</th>
			<th rowspan="3" style="vertical-align: middle;">NOMBRE_COMPLETO</th>
			@if($showModality) <th rowspan="3" style="vertical-align: middle;">MODALIDAD DE ADMISIÓN</th> @endif
			<th colspan="{{ 3 * count($header) }}" style="text-align: center;">COMPETENCIAS</th>
		</tr>
		<tr>
			@foreach ($header as $h)
				<th colspan="3" style="text-align: center;">{{ $h->name }} - {{ $h->denomination }}</th>
			@endforeach
		</tr>
        <tr>
            @foreach ($header as $h)
				<th style="vertical-align: middle; text-align: center;">DESEMPEÑO</th>
				<th style="vertical-align: middle; text-align: center;">PREGUNTAS CORRECTAS</th>
				<th style="vertical-align: middle; text-align: center;">PORCENTAJE</th>
			@endforeach
        </tr>
	</thead>
	<tbody>
		@foreach ($data as $d)
            <tr>
                <td style="text-align: center;">{{ $d['document_type'] }}</td>
                <td style="text-align: center;">{{ $d['document_number'] }}</td>
                <td>{{ $d['fullname'] }}</td>
                @if($showModality) <td>{{ $d['modality_name'] }}</td> @endif
			    @foreach ($header as $h)
					<td style="text-align: center;">{{ isset($d['competences'][$h->id]) ? $d['competences'][$h->id]['performance_level'] : '-' }}</td>
					<td style="text-align: center;">{{ isset($d['competences'][$h->id]) ? $d['competences'][$h->id]['correct_question'] : '-' }}</td>
					<td style="text-align: center;">{{ isset($d['competences'][$h->id]) ? $d['competences'][$h->id]['percentage'] : '-' }}</td>
                @endforeach
            </tr>
		@endforeach
	</tbody>
</table>