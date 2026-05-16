<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Raça</th>
            <th>Serviço</th>
            <th>Dia</th>
            <th>Ações</th>
        </tr>
            

            @foreach($BanhoTosa as $i)
            <tr>
                <td>{{$i->id}}</td>
                <td>{{$i->nome}}</td>
                <td>{{$i->raça}}</td>
                <td>{{$i->serviço}}</td>
                <td>{{$i->dia}}</td>
                <td><form action="{{ route('pet.destroy', $i->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        
    </table>

    
    
    <style>
    table {
        border-collapse: collapse; /* Faz com que as bordas fiquem simples, não duplas */
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }
</style>
    
</body>
</html>
