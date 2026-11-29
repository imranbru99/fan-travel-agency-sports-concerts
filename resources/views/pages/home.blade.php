@extends('layouts.app')

@section('title', 'Roarcrowd Fan Travel')
@section('meta_description', 'Chicago fan travel for sports and concerts with ticket boards, hotel stacks, and gate pathways on one chart - not a group text that loses the next transfer window.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Roarcrowd<br>Fan Travel</h1>
        <p>Chicago fan travel for sports and concerts with ticket boards, hotel stacks, and gate pathways on one chart - not a group text that loses the next transfer window.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan fan travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse fan packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Roarcrowd provides fan travel briefs, sports away packages, concert city stacks, ticket-hotel bundling, group meetup desks, and trip-week support across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['fan-travel-brief','Fan Travel Brief','Event type captured first.','https://images.unsplash.com/photo-1459749411175-047df1506169?auto=format&fit=crop&w=1600&q=80'],
                ['sports-away-package','Sports Away Package','Gate times before hotel cutoff.','https://images.unsplash.com/photo-1487180144351-b8472da7d491?auto=format&fit=crop&w=1600&q=80'],
                ['concert-city-stack','Concert City Stack','Walkable stays with transfer notes.','https://images.unsplash.com/photo-1506157786151-b8491531f063?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Chicagoland fans choose Roarcrowd</h2>
        <p class="lede">A fan travel agency that treats tickets, hotels, and trip-week support as one continuum sports and concert fans can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Ticket boards that stick</h3>
                <p>Seat maps and transfer windows live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Hotel stacks that do not drift</h3>
                <p>Walkable stays sit beside showtime call notes.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fan ops</h3>
                <p>Packages, supplier inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Roarcrowd ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>52</strong> Fan packages in pipeline</div>
                    <div class="metric"><strong>$385k</strong> Booking pipeline</div>
                    <div class="metric"><strong>21</strong> Open brief slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
