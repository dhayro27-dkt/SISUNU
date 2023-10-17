<table>
	<thead>
		<tr>
			@foreach ($dataHeader as $d)
				<th>{{ $d['description'] }}</th>
			@endforeach
		</tr>
	</thead>
	<tbody>
		@foreach ($data as $d)
		<tr>
			@foreach ($d as $e)
					<td> {{$e}} </td>
			@endforeach
		</tr>
		@endforeach
	</tbody>
</table>
