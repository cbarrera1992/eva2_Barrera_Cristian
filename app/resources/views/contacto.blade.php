<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto</title>
<h1>Formulario de Contacto</h1>

    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            text-align: center;
        }

        form {
            background: white;
            padding: 20px;
            width: 400px;
            margin: auto;
            margin-top: 50px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        input, textarea {
            width: 90%;
            padding: 10px;
            margin: 10px;
        }

        button {
            background: green;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h1>📩 Contacto</h1>

<form method="POST" action="/enviar">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre">
    <input type="email" name="email" placeholder="Email">
    <textarea name="mensaje" placeholder="Mensaje"></textarea>

    <button type="submit">Enviar</button>
@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif
</form>

</body>
</html>
