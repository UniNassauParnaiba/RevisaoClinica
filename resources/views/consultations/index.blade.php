<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div>
        <a href="{{ route('consultations.create') }}">Adicionar</a>
    </div>

    @if (session('success'))
        <h1>{{ session('success') }}</h1>
    @endif

    <table border="1px">
        <thead>
            <th>id</th>
            <th>data</th>
            <th>valor</th>
            <th>Tipo</th>
            <th>Medico</th>
            <th>paciente</th>
            <th>Acoes</th>
        </thead>
        <tbody>

            @foreach ($consultations as $consultation)
                <tr>
                    <td>{{ $consultation->id }}</td>
                    <td>{{ $consultation->data_horario }}</td>
                    <td>{{ $consultation->valor }}</td>
                    <td>{{ $consultation->tipos }}</td>
                    <td>{{ $consultation->medico }}</td>
                    <td>{{ $consultation->paciente }}</td>
                    <td>
                        <a href="{{ route('consultations.edit', $consultation->id) }}">
                            Editar
                        </a>
                        <form action="{{ route('consultations.destroy', $consultation) }}" method="POST">
                            @method('DELETE')
                            <button>Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>



</body>

</html>
