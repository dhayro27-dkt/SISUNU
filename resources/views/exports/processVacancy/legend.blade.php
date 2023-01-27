<table>
    <tr>
        <td colspan="3">PROCESO DE ADMISIÓN 2022</td>
    </tr>
	<tr>
		<td colspan="3">LEYENDA</td>
	</tr>
	@foreach ($headquarters as $h)
		<tr>
			<td>H{{ $h->id }}</td>
			<td>|=></td>
			<td>{{ $h->name }}</td>
		</tr>
	@endforeach
	@foreach ($careers as $c)
		<tr>
			<td>C{{ $c->id }}</td>
			<td>|=></td>
			<td>{{ $c->name }}</td>
		</tr>
	@endforeach
	@foreach ($modalities as $m)
		<tr>
			<td>M{{ $m->id }}</td>
			<td>|=></td>
			<td>{{ $m->name }}</td>
		</tr>
	@endforeach
</table>
