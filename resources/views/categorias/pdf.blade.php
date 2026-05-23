<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relatório de Categorias</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            font-size: 12px;
        }

        .info {
            margin-bottom: 15px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #333;
            color: #fff;
            padding: 8px;
            font-size: 11px;
        }

        table td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 11px;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: right;
        }
    </style>

</head>
<body>

<!-- CABEÇALHO ESTILO BIBLIOTECA -->
<div class="header">
    <h1>Sistema de Biblioteca</h1>
    <p>Relatório de Categorias Cadastradas</p>
</div>

<!-- INFO -->
<div class="info">
    <strong>Data do relatório:</strong> {{ date('d/m/Y H:i') }}
</div>

<!-- TABELA -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($categorias as $categoria)
        <tr>
            <td>{{ $categoria->id }}</td>
            <td>{{ $categoria->nome }}</td>
            <td>{{ $categoria->descricao }}</td>
            <td>{{ $categoria->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- RODAPÉ -->
<div class="footer">
    Gerado automaticamente pelo Sistema de Biblioteca
</div>

</body>
</html>