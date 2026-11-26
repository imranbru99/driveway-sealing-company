@extends('layouts.app')
@section('title', 'Driveway Sealing Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">PitchLine installs residential sealcoating, crack fill, commercial lot care, oil-spot prep, HOA street sealing, and asphalt patching across Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['residential-sealcoating','Residential Sealcoating','https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1200&q=80'],
                ['crack-filling','Crack Filling','https://images.unsplash.com/photo-1504309092620-e3ed876d9b7f?auto=format&fit=crop&w=1200&q=80'],
                ['commercial-lots','Commercial Lots','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80'],
                ['oil-spot-prep','Oil Spot Prep','https://images.unsplash.com/photo-1605276374104-dee2afd513a2?auto=format&fit=crop&w=1200&q=80'],
                ['hoa-streets','HOA Street Sealing','https://images.unsplash.com/photo-1449844908441-88298767f95a?auto=format&fit=crop&w=1200&q=80'],
                ['asphalt-patching','Asphalt Patching','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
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
