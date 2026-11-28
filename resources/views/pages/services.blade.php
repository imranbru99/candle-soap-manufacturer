@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kilnlather manufactures poured candles, cold-process soap, scent R&D, private-label runs, wholesale case packs, and gift assortments for Vermont and New England accounts.</p>
        <div class="grid-3">
            @foreach([
                ['candle-pours','Candle Pours','https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=1600&q=80'],
                ['soap-batches','Soap Batches','https://images.unsplash.com/photo-1608571423902-eed4a5adaeb8?auto=format&fit=crop&w=1600&q=80'],
                ['scent-rd','Scent R&D','https://images.unsplash.com/photo-1602607350154-c0a4a0b5c1f0?auto=format&fit=crop&w=1600&q=80'],
                ['private-label','Private Label','https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1600&q=80'],
                ['gift-assortments','Gift Assortments','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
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
