@extends('layouts.app')

@section('title', 'PitchLine Sealcoating')
@section('meta_description', 'Professional driveway sealcoating, crack filling, and asphalt care across Columbus and Central Ohio by PitchLine Sealcoating.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>PitchLine<br>Sealcoating</h1>
        <p>Coal-black seal that sheds Ohio rain. Crack fill that holds through freeze-thaw. Driveways that look sharp from curb to garage apron.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a curb visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View sealing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Sealing services</h2>
        <p class="lede">Purpose-built asphalt care for residential driveways, HOA streets, and small commercial lots — never a rushed spray-and-go.</p>
        <div class="grid-3">
            @foreach([
                ['residential-sealcoating','Residential Sealcoating','Two-coat coal-tar or asphalt emulsion systems for home driveways.','https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1200&q=80'],
                ['crack-filling','Crack Filling','Hot rubberized crack fill that blocks water before winter.','https://images.unsplash.com/photo-1504309092620-e3ed876d9b7f?auto=format&fit=crop&w=1200&q=80'],
                ['commercial-lots','Commercial Lots','Phased sealcoating for offices, clinics, and retail pads.','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why PitchLine</h2>
        <p class="lede">Central Ohio crews that treat oil-spot prep and weather windows as non-negotiable — because seal fails when water finds a path.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Weather-smart scheduling</h3>
                <p>We hold for dry pavement and overnight lows that let emulsion cure — no weekend rush in a rain band.</p>
            </div>
            <div class="panel">
                <h3>Prep before pitch</h3>
                <p>Oil spots scrubbed, weeds edged, alligator areas flagged, and cracks filled before the first coat rolls.</p>
            </div>
            <div class="panel">
                <h3>ERP-run routes</h3>
                <p>Quotes, crew days, material lots, and invoices live in one stack — fewer missed call-backs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the PitchLine ERP used to schedule crews, track sealer inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Active jobs</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Curb visits</div>
                </div>
                <div class="bars">
                    <span style="height:35%"></span><span style="height:70%"></span><span style="height:48%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:55%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Jobs & route scheduling</li>
                    <li>Sealer / sand inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the curb</h2>
        <p class="lede">Guides and field notes for homeowners and property managers.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
