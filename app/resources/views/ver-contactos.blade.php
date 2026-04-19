<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contactos</title>
    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            text-align: center;
        }

        table {
            margin: auto;
            margin-top: 30px;
            border-collapse: collapse;
            width: 80%;
            background: white;
            color: black;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        th {
            background: #38bdf8;
        }

        a {
            color: red;
            text-decoration: none;
        }
    </style>
</head>
<body>

<h1>📋 Lista de Contactos</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Acción</th>
    </tr>

    @foreach($contactos as $c)
    <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->nombre }}</td>
        <td>{{ $c->email }}</td>

        <td>
            <form action="/contactos/{{ $c->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('¿Eliminar contacto?')">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</form>
</table>

</body>
</html>
