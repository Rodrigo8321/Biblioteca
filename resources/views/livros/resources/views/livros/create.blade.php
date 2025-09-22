<form action="{{ route('livros.store') }}" method="POST">
    @csrf
    <input type="text" name="titulo" placeholder="Título do livro">
    
    <select name="autor_id">
        @foreach($autores as $autor)
            <option value="{{ $autor->id }}">{{ $autor->nome }}</option>
        @endforeach
    </select>
    
    <button type="submit">Salvar</button>
</form>
