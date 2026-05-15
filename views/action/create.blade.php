<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{route('pet.store')}}" method="post">
        @csrf 
        <<input type="text" name="nome" placeholder="Nome do Pet">
        <input type="text" name="raça" placeholder="Raça">
        <input type="text" name="serviço" placeholder="Ex: Banho">
        <input type="date" name="dia">

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
