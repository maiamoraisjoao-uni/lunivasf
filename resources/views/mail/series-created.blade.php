@component('mail::message')
    # {{ $nomeSerie }} Criada

    A serie {{ $nomeSerie }} com {{ $seasonsQty }} Temporadas e {{ $episodesPerSeason}} episodios por temporada foi Criada

    Acesse aqui:
@component('mail::button', ['url'=> route('seasons.index', $idSerie)])
    Ver serie    
@endcomponent

@endcomponent