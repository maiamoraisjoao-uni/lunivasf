<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Repositories\SeriesRepository;
use App\Http\Requests\SeriesFormRequest;
use Tests\TestCase;

class SeriesRepositoryTest extends TestCase
{
    use RefreshDatabase;
    public function test_when_a_series_is_created_its_season_and_episodes_must_also_be_created(): void
    {
        /** @var SeriesRepository $repository */
        $repository = $this->app->make(SeriesRepository::class);
        $request = new SeriesFormRequest();
        $request->nome = 'nome serie';
        $request->seasonsQty = 1;
        $request->episodesPerSeason =1;
        
        $repository->add($request);

        $this->assertDatabaseHas('series', ['nome' => 'nome serie']);
        $this->assertDatabaseHas('seasons', ['number'=> '1']);
        $this->assertDatabaseHas('episodes', ['number'=> '1']);
    }
}
