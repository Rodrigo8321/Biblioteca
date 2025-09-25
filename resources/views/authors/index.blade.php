<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Autores e Livros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Autores e Livros</h1>

    <!-- Botões de Cadastro -->
    <div class="mb-4">
        <a href="{{ route('authors.create') }}" class="btn btn-primary">Novo Autor</a>
        <a href="{{ route('books.create') }}" class="btn btn-success">Novo Livro</a>
    </div>

    <!-- Lista de Autores -->
    <h2 class="mt-4">Lista de Autores</h2>
    @if($authors->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($authors as $autor)
                    <tr>
                        <td>{{ $autor->id }}</td>
                        <td>{{ $autor->name }}</td>
                        <td>
                            <a href="{{ route('authors.show', $autor->id) }}" class="btn btn-info btn-sm">Ver</a>
                            <a href="{{ route('authors.edit', $autor->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('authors.destroy', $autor->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">Nenhum autor cadastrado.</div>
    @endif

    <!-- Lista de Livros -->
    <h2 class="mt-5">Lista de Livros</h2>
    @if($books->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Autor</th>
                    <th>Data de Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $livro)
                    <tr>
                        <td>{{ $livro->id }}</td>
                        <td>{{ $livro->title }}</td>
                        <td>{{ $livro->author->name }}</td>
                        <td>{{ $livro->data_cadastro ? \Carbon\Carbon::parse($livro->data_cadastro)->format('d/m/Y') : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('books.show', $livro->id) }}" class="btn btn-info btn-sm">Ver</a>
                            <a href="{{ route('books.edit', $livro->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('books.destroy', $livro->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">Nenhum livro cadastrado.</div>
    @endif
</div>
</body>
</html>
