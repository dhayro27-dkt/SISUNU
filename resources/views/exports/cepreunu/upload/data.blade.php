<table>
    <thead>
        <tr>
            <td>CÓDIGO</td>
            <td>DESCRIPCIÓN</td>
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
