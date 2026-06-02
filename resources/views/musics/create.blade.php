<div>

    <form action="/musics" method="POST">
        @csrf
        @error('name')
            <span style="border: red 2px"> {{ $message }} </span>
        @enderror
        <input name="name" value="{{ old('name') }}" />
        @error('album')
            <span style="border: red 2px"> {{ $message }} </span>
        @enderror
        <input name="album" value="{{ old('album') }}" />
        @error('artista')
            <span style="border: red 2px"> {{ $message }} </span>
        @enderror
        <input name="artista" value="{{ old('artista') }}" />
        @error('duration_seconds')
            <span style="border: red 2px"> {{ $message }} </span>
        @enderror
        <input name="duration_seconds" value="{{ old('duration_seconds') }}" />
        <button type="submit">Criar</button>
    </form>

</div>
