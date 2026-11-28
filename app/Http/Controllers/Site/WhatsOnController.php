<?php

namespace App\Http\Controllers\Site;

use App\Enums\PickSetType;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Event;
use App\Models\PickSet;
use App\Support\EventCalendar;
use App\Support\Manila;

class WhatsOnController extends Controller
{
    public function hub()
    {
        $now = Manila::now();

        return view('site.whatson.hub', [
            'week' => PickSet::currentFor(PickSetType::Week)?->load('items.item'),
            'weekend' => PickSet::currentFor(PickSetType::Weekend)?->load('items.item'),
            'today' => EventCalendar::between($now, $now->addDay())->take(8),
            'seasonal' => Article::visible()->where('section', 'whats-on')->latest('published_at')->take(6)->get(),
            'markets' => Event::visible()->where('category', 'market')->whereNotNull('recurrence')->orderBy('title')->get(),
        ]);
    }

    public function week()
    {
        $set = PickSet::currentFor(PickSetType::Week)?->load('items.item');

        return view('site.whatson.picks', ['set' => $set, 'heading' => 'This week in Cebu: 5 editor picks', 'type' => 'week']);
    }

    public function weekend()
    {
        $set = PickSet::currentFor(PickSetType::Weekend)?->load('items.item');
        $now = Manila::now();
        $fri = $now->startOfWeek()->addDays(4);

        return view('site.whatson.picks', [
            'set' => $set, 'heading' => 'This weekend: things worth leaving the house for', 'type' => 'weekend',
            'markets' => Event::visible()->where('category', 'market')->whereNotNull('recurrence')->orderBy('title')->get(),
            'occurrences' => EventCalendar::between($fri, $fri->addDays(2)),
        ]);
    }

    public function today()
    {
        $now = Manila::now();

        return view('site.whatson.today', [
            'today' => EventCalendar::between($now, $now),
            'tomorrow' => EventCalendar::between($now->addDay(), $now->addDay()),
        ]);
    }
}
