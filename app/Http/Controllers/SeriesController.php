<?php

namespace App\Http\Controllers;

use App\Events\SeriesCreatedEvent;
use App\Http\Requests\SeriesFormRequest;
use App\Mail\SeriesCreated;
use App\Repositories\SeriesRepository;
use Illuminate\Http\Request;
use App\Models\Series;
use Illuminate\Support\Facades\Mail;
use App\Models\User;


class SeriesController extends Controller
{
    public function __construct(private SeriesRepository $repository) 
    {
    }
    public function index(Request $request)
    {
        $series = Series::all();
        $mensagemSucesso = $request->session()->get('mensagem.sucesso');

        return view('series.index')->with('series', $series)->with('mensagemSucesso', $mensagemSucesso);
    }

    public function create()
    {
        return view('series.create');
    }

    public function store(SeriesFormRequest $request)
    {
        $coverPath = $request->hasFile('cover')
            ? $request->file('cover')->store('series_cover', 'public')
            : null;
        $request->coverPath = $coverPath;
        $serie = $this->repository->add($request);
        \App\Events\SeriesCreatedEvent::dispatch(
            $serie->nome,
            $serie->id,
            $request->seasonsQty,
            $request->episodesPerSeason,
        );

        $user = $request->user();
        if(!$user){
            return redirect()->route('login')->withErrors('voce precisa estar logado');
        }
        
        return to_route('series.index')->with('mensagem.sucesso', "Serie '{$serie->nome}' criada com sucesso");
    }

    public function destroy(Series $series)
    {
        $series->delete();

        return to_route('series.index')->with('mensagem.sucesso',"Serie '{$series->nome}' removida com sucesso");
    }

    public function edit(Series $series)
    {
        return view('series.edit')->with('serie', $series);
    }

    public function update(Series $series, SeriesFormRequest $request )
    {
        $series->fill($request->all());
        $series->save();

        return to_route('series.index')->with('mensagem.sucesso', "Serie '{$series->nome}' atualizada com sucesso" );
    }

}