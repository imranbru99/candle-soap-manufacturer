@extends('layouts.app')

@section('title', 'Kilnlather Works')
@section('meta_description', 'Burlington candle and soap manufacturing with batch lots, scent locks, and wholesale cases tracked in one ERP — so retailers restock the same formula.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kilnlather<br>Works</h1>
        <p>Burlington candle and soap manufacturing with batch lots, scent locks, and wholesale cases tracked in one ERP — so retailers restock the same formula.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a wholesale sample</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse manufacturing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kilnlather manufactures poured candles, cold-process soap, scent R&D, private-label runs, wholesale case packs, and gift assortments for Vermont and New England accounts.</p>
        <div class="grid-3">
            @foreach([
                ['candle-pours','Candle Pours','Lot-coded pours with cure notes.','https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=1600&q=80'],
                ['soap-batches','Soap Batches','Cold-process with cure calendars.','https://images.unsplash.com/photo-1608571423902-eed4a5adaeb8?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-cases','Wholesale Cases','Cases that match the invoice.','https://images.unsplash.com/photo-1602607350154-c0a4a0b5c1f0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why New England buyers choose Kilnlather</h2>
        <p class="lede">A maker that treats pour schedules, scent formulas, and case invoices as one batch record — not handwritten notes on a wax drum.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Batch-lot traceability</h3>
                <p>Every jar and bar carries a lot that maps to the pour day.</p>
            </div>
            <div class="panel">
                <h3>Scent formula locks</h3>
                <p>Wholesale reorders match the first approved sample.</p>
            </div>
            <div class="panel">
                <h3>Case packs that reconcile</h3>
                <p>Invoices match case counts before the truck leaves.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kilnlather ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open batches</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>220</strong> Cases</div>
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
