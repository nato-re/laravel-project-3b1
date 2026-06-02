    <a href="{{ route('musics.create') }}" class="btn btn-success">Nova Música</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Artista</th>
                    <th>Álbum</th>
                    <th>Duração</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop para percorrer a coleção de músicas enviada pelo Controller --}}
                @foreach($musics as $music)
                    <tr>
                        <td>{{ $music->name }}</td>
                        <td>{{ $music->artista }}</td>
                        <td>{{ $music->album }}</td>
                        <td>{{ $music->duration_seconds }}s</td>
                        <td>
                            <div class="btn-group">
                                {{-- Link para visualizar detalhes --}}
                                <a href="{{ route('musics.show', $music->id) }}" class="btn btn-sm btn-info">Ver</a>
                                
                                {{-- Link para edição --}}
                                <a href="{{ route('musics.edit', $music->id) }}" class="btn btn-sm btn-primary">Editar</a>

                                {{-- Formulário para exclusão com proteção CSRF e spoofing de método --}}
                                <form action="{{ route('musics.destroy', $music->id) }}" method="POST" style="display:inline">
                                    {{-- @propto  --}}
                                    @csrf {{-- Proteção contra ataques CSRF --}}
                                    @method('DELETE') {{-- Simula o verbo HTTP DELETE --}}
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
