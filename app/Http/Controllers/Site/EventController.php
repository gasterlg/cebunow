<?php

namespace App\Http\Controllers\Site;

use App\Enums\EventCategory;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Event;
use App\Support\EventCalendar;
use App\Support\Manila;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $r)
    {
        $filters = $r->validate([
            'from' => 'nullable|date', 'to' => 'nullable|date', 'category' => 'nullable|string',
            'area' => 'nullable|integer', 'free' => 'nullable|boolean', 'audience' => 'nullable|string',
        ]);

        $from = isset($filters['from']) ? CarbonImmutable::parse($filters['from'], Manila::tz()) : Manila::now();
        $to = isset($filters['to']) ? CarbonImmutable::parse($filters['to'], Manila::tz()) : $from->addDays(30);
        if ($to->lt($from) || $to->diffInDays($from) > 366) {
            $to = $from->addDays(30);
        }

        $occurrences = EventCalendar::between($from, $to, $filters)->groupBy('day');

        return view('site.events.index', [
            'days' => $occurrences, 'filters' => $filters, 'from' => $from, 'to' => $to,
            'categories' => EventCategory::options(), 'areas' => Area::visible()->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function show(string $slug)
    {
        $event = Event::visible()->with(['venue', 'area', 'organizer', 'hero', 'author', 'tags', 'sponsor'])->where('slug', $slug)->firstOrFail();
        $upcoming = EventCalendar::between(Manila::now(), Manila::now()->addDays(60))->where('event.id', $event->id)->take(5);

        return view('site.events.show', ['event' => $event, 'upcoming' => $upcoming]);
    }

    public function business()
    {
        $now = Manila::now();

        return view('site.events.business', [
            'days' => EventCalendar::between($now, $now->addDays(120), ['audience' => 'business'])->groupBy('day'),
        ]);
    }
}
