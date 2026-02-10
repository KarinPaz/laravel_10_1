<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de productos</title>
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --danger: #dc2626;
            --danger-dark: #b91c1c;
            --bg: #f3f4f6;
            --card-bg: #ffffff;
            --border: #e5e7eb;
            --text-main: #111827;
            --text-muted: #6b7280;
            --radius: 0.5rem;
            --shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1rem 3rem;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.75rem;
        }

        .card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        h1 {
            font-size: 1.6rem;
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1.1rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.08s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.32);
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background-color: var(--danger-dark);
        }

        .btn-sm {
            padding: 0.35rem 0.7rem;
            font-size: 0.8rem;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: calc(var(--radius) - 0.1rem);
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
            background-color: #fff;
        }

        thead {
            background-color: #f9fafb;
        }

        th, td {
            padding: 0.75rem 0.9rem;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
        }

        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tbody tr:hover {
            background-color: #eef2ff;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            background-color: #e0f2fe;
            color: #075985;
        }

        .actions {
            display: flex;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .alert {
            border-radius: var(--radius);
            padding: 0.75rem 1rem;
            margin-bottom: 1.2rem;
            font-size: 0.9rem;
            background-color: #ecfdf3;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .empty-state {
            padding: 1.5rem 0.5rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .pagination {
            margin-top: 1.25rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            justify-content: flex-end;
            font-size: 0.82rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.35rem 0.6rem;
            border-radius: 999px;
            text-decoration: none;
            border: 1px solid transparent;
            color: var(--text-muted);
        }

        .pagination .active {
            background-color: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .pagination a:hover {
            background-color: #e5e7eb;
        }

        @media (max-width: 640px) {
            .card {
                padding: 1.2rem;
            }

            h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>Gestión de productos</h1>
                <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo producto</a>
            </div>

            @if (session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->nombre }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($product->descripcion, 60) }}</td>
                                <td>
                                    <span class="badge">
                                        $ {{ number_format($product->precio, 2, ',', '.') }}
                                    </span>
                                </td>
                                <td>{{ $product->stock }}</td>
                                <td class="text-center">
                                    <div class="actions">
                                        <a href="{{ route('productos.edit', $product) }}" class="btn btn-sm btn-primary">Editar</a>
                                        <form action="{{ route('productos.destroy', $product) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    No hay productos registrados. Crea el primero con el botón "Nuevo producto".
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products instanceof \Illuminate\Contracts\Pagination\Paginator)
                <div class="pagination">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</body>
</html>

