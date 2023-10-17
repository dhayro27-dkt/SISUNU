<table>
    <thead>
        <tr>
            <td>{{ $boolSchool ? 'CÓDIGO MODULAR' : 'CÓDIGO' }}</td>
            <td>{{ $boolSchool ? 'NOMBRE DEL COLEGIO' : 'DESCRIPCIÓN' }}</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $d)
            <tr>
                <td>{{ $d->code }}</td>
                <td>{{ $d->description }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
