<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Lista de Easies</h1>
    <a href="{{ route('easy.create') }}">Criar Novo Easy</a>
    <ul>
        @foreach ($easies as $easy)
            <li>{{ $easy->name }} - {{ $easy->descricao }}</li>
        @endforeach
    </ul>
</body>
</html>
