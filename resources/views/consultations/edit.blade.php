<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Consultation</title>
</head>

<body>

    <h1>Editar consulta</h1>

    <form action="{{ route('consultations.update', $consultation) }}" method="POST">
        @method('PUT')
        <div>
            <label for="">Informe da data e horário da consulta:</label>
            <input type="text" name="data_horario" value="{{ $consultation->data_horario }}">
        </div>
        <div>
            <label for="">Informe valor:</label>
            <input type="text" name="valor" value="{{ $consultation->valor }}">
        </div>
        <div>
            <label for="">Informe tipo:</label>
            <select name="tipos" id="">
                <option value="padrao">Padrão</option>
                <option value="retorno">Retorno</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </div>
        <div>
            <label for="">Informe o paciente:</label>
            <input type="text" name="paciente" value="{{ $consultation->paciente }}">
        </div>
        <div>
            <label for="">Informe médico:</label>
            <input type="text" name="medico" value="{{ $consultation->medico }}">
        </div>
        <div>
            <input type="submit" value="Enviar">
        </div>
    </form>

</body>

</html>
