<table>
	<thead>
		<tr>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">CÓDIGO_POSTULANTE</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">TIPO_DOCUMENTO</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">NRO_DOCUMENTO</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">PRIMER_APELLIDO</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">SEGUNDO_APELLIDO</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">NOMBRE</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">MODALIDAD</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">SEDE</th>
			<th rowspan="2" style="vertical-align: middle; text-align: center;">CARRERA PROFESIONAL</th>
			@foreach ($header as $h)
				<th colspan="3" style="text-align: center;">{{ $h->name }}</th>
			@endforeach
		</tr>
        <tr style="text-align: center;">
            @foreach ($header as $h)
				<th>CORRECTO</th>
				<th>INCORRECTO</th>
				<th>BLANCO</th>
			@endforeach
        </tr>
	</thead>
	<tbody>
		@foreach ($data as $d)
            <tr>
                <td style="text-align: center;">{{ $d['id'] }}</td>
                <td style="text-align: center;">{{ $d['document_type'] }}</td>
                <td style="text-align: center;">{{ $d['document_number'] }}</td>
                <td>{{ $d['first_surname'] }}</td>
                <td>{{ $d['second_surname'] }}</td>
                <td>{{ $d['name'] }}</td>
                <td>{{ $d['modality_name'] }}</td>
                <td>{{ $d['headquarter_name'] }}</td>
                <td>{{ $d['career_name'] }}</td>
			    @foreach ($header as $h)
					<td style="text-align: center;">{{ isset($d['courses'][$h->id]) ? $d['courses'][$h->id]['correct_score'] : 0 }}</td>
					<td style="text-align: center;">{{ isset($d['courses'][$h->id]) ? $d['courses'][$h->id]['incorrect_score'] : 0 }}</td>
					<td style="text-align: center;">{{ isset($d['courses'][$h->id]) ? $d['courses'][$h->id]['blank_score'] : 0 }}</td>
                @endforeach
            </tr>
		@endforeach
	</tbody>
</table>
