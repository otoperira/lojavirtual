<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Produtos</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            margin: 30px;
        }

        .header {
            border-bottom: 3px solid #f59e0b;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 22px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .header p {
            margin: 4px 0 0;
            color: #666;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead tr {
            background-color: #1a1a1a;
            color: #f59e0b;
        }

        th {
            padding: 8px 10px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e5e5;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .price {
            font-weight: bold;
            color: #b45309;
            white-space: nowrap;
        }

        .qty {
            text-align: center;
        }

        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>CineStore — Relatório de Acervo</h1>
        <p>Gerado em: {{ now()->format('d/m/Y \à\s H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Gênero</th>
                <th>Sinopse</th>
                <th class="qty">Estoque</th>
                <th>Preço</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td>{{ ucfirst(mb_strtolower($product->type_name, 'UTF-8')) }}</td>
                    <td>{{ $product->description }}</td>
                    <td class="qty">{{ $product->quantity }}</td>
                    <td class="price">R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        CineStore Inventory Management System &copy; {{ date('Y') }} — Total de produtos: {{ count($products) }}
    </div>

</body>
</html>