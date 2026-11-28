@extends('layouts.app')

@section('title', 'Pronghaven Jewel Repair')
@section('meta_description', 'Seattle jewelry repair with metal-type tickets, stone photos, and ERP-tracked sizing — so heirlooms return with notes, not surprises.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pronghaven<br>Jewel Repair</h1>
        <p>Seattle jewelry repair with metal-type tickets, stone photos, and ERP-tracked sizing — so heirlooms return with notes, not surprises.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a jewelry intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View repair services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pronghaven handles prong retipping, chain soldering, ring sizing, clasp replacement, stone tightening, and rhodium touch-ups across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['prong-retipping','Prong Retipping','Photographed seats before torch work.','https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1600&q=80'],
                ['ring-sizing','Ring Sizing','Before/after size with metal notes.','https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1600&q=80'],
                ['chain-repair','Chain Repair','Karat-matched solder on breaks.','https://images.pexels.com/photos/1191531/pexels-photo-1191531.jpeg?auto=compress&cs=tinysrgb&w=1600'],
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
        <h2>Why Eastside clients choose Pronghaven</h2>
        <p class="lede">Bench work that photographs prongs and logs karat before the torch — every piece has a trail.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Intake photos</h3>
                <p>Stones, prongs, and clasps documented day one.</p>
            </div>
            <div class="panel">
                <h3>Metal-matched work</h3>
                <p>Karat and solder type sit on the ticket.</p>
            </div>
            <div class="panel">
                <h3>ERP sizing holds</h3>
                <p>Ring sizes and chain lengths update with parts.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pronghaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>33</strong> Pieces in shop</div>
                    <div class="metric"><strong>$71k</strong> Pipeline</div>
                    <div class="metric"><strong>120</strong> Findings SKUs</div>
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
