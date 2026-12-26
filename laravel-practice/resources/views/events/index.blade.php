<x-layout title="Campus Events">
    <h1 class="fw-bold display-5 mb-4">Campus Events</h1>

    <div class="row g-4">
        @foreach ($events as $event)
            <div class="col-md-4">
                <div class="card shadow-sm h-100 p-4">
                    <h3 class="fw-semibold mb-2">
                        <a href="{{ route('events.show', $event) }}" class="text-decoration-none">
                            {{ $event->title }}
                        </a>
                    </h3>
                    <p class="text-dark mb-3">{{ $event->description }}</p>

                    <p class="mb-2"><strong>Club:</strong> {{ $event->club->name }}</p>
                    <p class="mb-2"><strong>Venue:</strong> {{ $event->venue }}</p>
                    <p class="mb-2"><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>
                    <p class="mb-2"><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}</p>
                    <p class="mb-0"><strong>Capacity:</strong> {{ $event->capacity }}</p>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>