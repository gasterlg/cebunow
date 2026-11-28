<?php

namespace App\Http\Controllers\Site;

use App\Enums\EventCategory;
use App\Enums\EventSource;
use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Event;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/** Free public event submissions (spec §16.2 /events/submit/). They land as unpublished drafts in a moderation queue. */
class EventSubmissionController extends Controller
{
    public function create()
    {
        return view('site.events.submit', [
            'categories' => EventCategory::options(), 'areas' => Area::visible()->orderBy('name')->pluck('name', 'id'),
            'ts' => Crypt::encryptString((string) now()->timestamp),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:'.implode(',', array_column(EventCategory::cases(), 'value'))],
            'date' => ['required', 'date', 'after_or_equal:today', 'before:+18 months'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'venue_text' => ['required', 'string', 'max:200'],
            'area_id' => ['nullable', 'exists:areas,id'],
            'is_free' => ['nullable', 'boolean'],
            'price_min_php' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'ticket_url' => ['nullable', 'url', 'max:300'],
            'description' => ['nullable', 'string', 'max:2000'],
            'organizer_text' => ['nullable', 'string', 'max:150'],
            'submitter_name' => ['required', 'string', 'max:100'],
            'submitter_email' => ['required', 'email:rfc', 'max:190'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'], // honeypot
            'ts' => ['required', 'string'],
        ], ['consent.accepted' => 'Please confirm you are allowed to share this event.']);

        // Anti-bot: a real person needs more than a few seconds to fill the form.
        try {
            $age = now()->timestamp - (int) Crypt::decryptString($data['ts']);
        } catch (\Throwable) {
            $age = 0;
        }
        abort_if($age < 5 || $age > 86400, 422, 'Please reload the page and try again.');

        $tz = config('site.timezone');
        $start = CarbonImmutable::parse($data['date'].' '.$data['start_time'], $tz);
        $end = ! empty($data['end_time']) ? CarbonImmutable::parse($data['date'].' '.$data['end_time'], $tz) : null;
        if ($end && $end->lte($start)) {
            $end = $end->addDay(); // past midnight
        }

        Event::create([
            'title' => strip_tags($data['title']),
            'category' => $data['category'],
            'start_at' => $start->utc(), 'end_at' => $end?->utc(),
            'venue_text' => strip_tags($data['venue_text']),
            'area_id' => $data['area_id'] ?? null,
            'is_free' => (bool) ($data['is_free'] ?? false),
            'price_min_php' => $data['price_min_php'] ?? null,
            'ticket_url' => $data['ticket_url'] ?? null,
            'description' => isset($data['description']) ? strip_tags($data['description']) : null,
            'organizer_text' => isset($data['organizer_text']) ? strip_tags($data['organizer_text']) : null,
            'submitter_name' => strip_tags($data['submitter_name']),
            'submitter_email' => $data['submitter_email'],
            'source' => EventSource::Submission,
            'status' => Status::Draft,
            'human_verified' => false,
        ]);

        return redirect()->route('events.submit')->with('submitted', true);
    }
}
