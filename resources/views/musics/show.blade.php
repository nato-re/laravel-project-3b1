<div>
    <div class="container">
        <h1>Detalhes da Música</h1>

        <div class="card">
            <div class="card-body">
                {{-- Exibindo dados protegidos contra ataques XSS --}}
                <p><strong>Nome:</strong> {{ $music->name }}</p> [4]
                <p><strong>Artista:</strong> {{ $music->artista }}</p> [4]
                <p><strong>Álbum:</strong> {{ $music->album }}</p> [4]
                <p><strong>Duração:</strong> {{ $music->duration_seconds }} segundos</p> [4]
            </div>
        </div>

        <div class="mt-3">
            {{-- Links de navegação utilizando rotas nomeadas --}}
            <a href="{{ route('musics.index') }}" class="btn btn-secondary">Voltar para a Lista</a> [5]
            <a href="{{ route('musics.edit', $music->id) }}" class="btn btn-primary">Editar Música</a> [6]
        </div>
    </div>
</div>
