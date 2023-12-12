<table>
    <tr>
        <th>CODIGO</th>
        <th>TIPOS DE DOCUMENTOS</th>
    </tr>
    @foreach ($document_types as $dt)
        <tr>
            <th>{{ $dt->id }}</th>
            <th>{{ $dt->description }}</th>
        </tr>
    @endforeach
    <tr></tr>

    <tr>
        <th>CODIGO</th>
        <th>ESTADO CIVIL</th>
    </tr>
    <tr>
        <th>SOLTERO(A)</th>
        <th>SOLTERO(A)</th>
    </tr>
    <tr>
        <th>CASADO(A)</th>
        <th>CASADO(A)</th>
    </tr>
    <tr>
        <th>VIUDO(A)</th>
        <th>VIUDO(A)</th>
    </tr>
    <tr>
        <th>DIVORCIADO(A)</th>
        <th>DIVORCIADO(A)</th>
    </tr>
    <tr></tr>

    <tr>
        <th>CODIGO</th>
        <th>SEXO</th>
    </tr>
    <tr>
        <td>M</td>
        <td>MASCULINO</td>
    </tr>
    <tr>
        <td>F</td>
        <td>FEMENINO</td>
    </tr>
    <tr></tr>

    <tr>
        <th>CODIGO</th>
        <th>TIPO DE COLEGIO</th>
    </tr>
    @foreach ($schoolTypes as $st)
        <tr>
            <th>{{ $st->id }}</th>
            <th>{{ $st->name }}</th>
        </tr>
    @endforeach
    <tr></tr>

    <tr>
        <th>CODIGO</th>
        <th>CONDICIÓN DE DISCAPACIDAD</th>
    </tr>
    <tr>
        <td>0</td>
        <td>NO</td>
    </tr>
    <tr>
        <td>1</td>
        <td>SI</td>
    </tr>
    <tr></tr>

    <tr>
        <th>CODIGO</th>
        <th>TIPO DE DISCAPACIDAD</th>
    </tr>
    @foreach ($disabilities as $d)
        <tr>
            <th>{{ $d->id }}</th>
            <th>{{ $d->description }}</th>
        </tr>
    @endforeach
</table>
