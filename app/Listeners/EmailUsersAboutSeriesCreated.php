<?php

namespace App\Listeners;

use App\Mail\SeriesCreated;
use App\Events\SeriesCreatedEvent;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class EmailUsersAboutSeriesCreated implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle( SeriesCreatedEvent $event): void
    {
        $userList = User::all();
        foreach ($userList as $index => $user) {
            $email = new SeriesCreated(
            $event->seriesName,
            $event->seriesId,
            $event->seriesSeasonsQty,
            $event->seriesEpisodesPerSeason,
        );

            $when = now()->addSeconds($index * 5);
            Mail::to($user)->later($when,$email);
        }
    }
}
