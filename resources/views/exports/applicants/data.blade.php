<table>
	<thead>
		<tr>
			<th>SEDE O FILIAL</th>
			<th>CARRERA PROFESIONAL</th>
			@foreach ($modalities as $m)
				<th>M{{ $m->id }}</th>
			@endforeach
		</tr>
	</thead>
	<tbody>
		@foreach ($headquarters as $h)
			@foreach ($h->careers as $c)
				<tr>
					<td>H{{ $h->id }}</td>
					<td>C{{ $c->pivot->career_id }}</td>
				</tr>
			@endforeach
		@endforeach
	</tbody>
</table>
