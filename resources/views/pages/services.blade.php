@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Roarcrowd provides fan travel briefs, sports away packages, concert city stacks, ticket-hotel bundling, group meetup desks, and trip-week support across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['fan-travel-brief','Fan Travel Brief','https://images.unsplash.com/photo-1459749411175-047df1506169?auto=format&fit=crop&w=1600&q=80'],
                ['sports-away-package','Sports Away Package','https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=1600&q=80'],
                ['concert-city-stack','Concert City Stack','https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=1600&q=80'],
                ['ticket-hotel-bundle','Ticket-Hotel Bundle','https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1600&q=80'],
                ['group-meetup-desk','Group Meetup Desk','https://images.unsplash.com/photo-1524368536910-94bf50428285?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1598974357801-cbca100e65e3?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
