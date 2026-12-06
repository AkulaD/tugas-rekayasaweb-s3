@extends('layouts.app')

@section('title', 'Event')

@section('content')
<div class="py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="d-flex align-items-center mb-4">
                <h2 class="fw-bold text-dark mb-0">EVENT</h2>
            </div>

            <div class="list-group list-group-flush border-top border-bottom border-dark">
                @forelse ($events as $event)
                    <a href="{{ $event->link }}" target="_blank" rel="noopener noreferrer" class="list-group-item list-group-item-action py-3 px-0 d-flex justify-content-between align-items-center border-bottom text-decoration-none">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ $event->nama }}</h6>
                            <small class="text-muted">{{ $event->tanggal_event->format('Y.m.d') }}</small>
                        </div>
                        <i class="bi bi-play-fill text-dark fs-5 ms-3"></i>
                    </a>
                @empty
                    <div class="py-4 text-center text-muted">No event announcements available.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection