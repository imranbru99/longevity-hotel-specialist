@extends('layouts.app')

@section('title', 'Chronovale Longevity Hotels')
@section('meta_description', 'San Diego longevity hotels with biomarker boards, suite windows, and restorative holds on one chart - not a wellness pamphlet that loses the next longevity wing.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Chronovale<br>Longevity Hotels</h1>
        <p>San Diego longevity hotels with biomarker boards, suite windows, and restorative holds on one chart - not a wellness pamphlet that loses the next longevity wing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Match a longevity hotel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse longevity services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Chronovale provides intake briefs, biomarker-match desks, longevity itinerary stacks, restorative lodging logistics, protocol packet routing, and stay-week support across San Diego longevity hotel corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Hotels and biomarkers first.','https://images.unsplash.com/photo-1482192505345-5655af888cc4?auto=format&fit=crop&w=1600&q=80'],
                ['biomarker-match-desk','Biomarker Match Desk','Panel notes before deposits.','https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1600&q=80'],
                ['longevity-itinerary','Longevity Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1454497403536-31047c4ead11?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why San Diego travelers choose Chronovale</h2>
        <p class="lede">A longevity hotel desk that treats intake briefs, biomarker desks, and restorative lodging as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Biomarker boards that stick</h3>
                <p>Suite notes and restorative windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Suite windows that do not drift</h3>
                <p>Travel holds sit beside hotel maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run longevity ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Chronovale ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>17</strong> Longevity stays in pipeline</div>
                    <div class="metric"><strong>$1.1M</strong> Booking pipeline</div>
                    <div class="metric"><strong>11</strong> Open intake slots</div>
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
