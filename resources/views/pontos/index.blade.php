<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EcoPonto - Gestão de Coleta</title>
</head>
<body>
    <div>
        <h1>Pontos de Coleta Seletiva</h1>

        <form action="{{ route('pontos.store') }}" method="POST">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Ponto" required>
            <input type="text" name="bairro" placeholder="Bairro" required>
            <input type="text" name="tipo_residuo" placeholder="Tipo de Resíduo" required>
            <button type="submit">
                Cadastrar Ponto
            </button>
        </form>

        <h2>Registrar Descarte</h2>

        @foreach($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach

        <form method="POST" onsubmit="this.action = '{{ url('/pontos') }}/' + this.ponto.value + '/descartes'">
            @csrf
            <select name="ponto" required>
                <option value="">Escolha o ponto</option>
                @foreach($pontos as $ponto)
                    <option value="{{ $ponto->id }}">{{ $ponto->nome }}</option>
                @endforeach
            </select>
            <input type="text" name="cidadao_nome" placeholder="Nome do Cidadão" required>
            <input type="number" name="peso_kg" placeholder="Peso (kg)" step="0.01" min="0.01" required>
            <button type="submit">Registrar Descarte</button>
        </form>

        <table border="1">
            <thead>
                <tr>
                    <th>Ponto</th>
                    <th>Bairro</th>
                    <th>Resíduo</th>
                    <th>Status</th>
                    <th>Total Arrecadado (kg)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pontos as $ponto)
                <tr>
                    <td>{{ $ponto->nome }}</td>
                    <td>{{ $ponto->bairro }}</td>
                    <td>{{ $ponto->tipo_residuo }}</td>
                    <td>{{ $ponto->ativo ? 'Ativo' : 'Inativo' }}</td>
                    <td>{{ number_format($ponto->descartes_sum_peso_kg ?? 0, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
