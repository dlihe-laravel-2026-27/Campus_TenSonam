<x-layout :title="$event->title">
    <div class="mb-3">
        <a href="{{ route('events.index') }}" class="text-decoration-none">&larr; Back to Events</a>
    </div>

    <div class="card shadow-sm p-4">
        <h1 class="fw-bold display-6 mb-3">{{ $event->title }}</h1>

        <p class="mb-2"><strong>Club:</strong> {{ $event->club->name }}</p>
        <p class="mb-2"><strong>Venue:</strong> {{ $event->venue }}</p>
        <p class="mb-3"><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>

        <p class="text-dark mb-0">{{ $event->description }}</p>
    </div>
</x-layout>
