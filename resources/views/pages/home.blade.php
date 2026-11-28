@extends('layouts.app')

@section('title', 'Wagledger Pet Co')
@section('meta_description', 'Austin pet retail for nutrition desks, enrichment toys, and grooming appointments — bag holds, special diets, and invoices on one ERP record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Wagledger<br>Pet Co</h1>
        <p>Austin pet retail for nutrition desks, enrichment toys, and grooming appointments — bag holds, special diets, and invoices on one ERP record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book nutrition or groom</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View pet services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Wagledger provides pet food retail, nutrition consults, enrichment desks, grooming appointments, special-order diets, and auto-ship bag holds across Austin.</p>
        <div class="grid-3">
            @foreach([
                ['nutrition-desk','Nutrition Desk','Diet transitions with clear notes.','https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=80'],
                ['grooming-visit','Grooming Visits','Coat notes and pickup windows.','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['bag-hold-autoship','Bag Holds','Reserved SKUs on a reliable cadence.','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin pet parents choose Wagledger</h2>
        <p class="lede">A South Congress floor that treats diet transitions and enrichment as seriously as cute collars.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Nutrition desks</h3>
                <p>Food swaps with transition notes — not just the loudest bag on the shelf.</p>
            </div>
            <div class="panel">
                <h3>Grooming on the books</h3>
                <p>Appointments with coat notes and pickup texts that actually send.</p>
            </div>
            <div class="panel">
                <h3>ERP-run stock</h3>
                <p>Special diets, flea SKUs, and invoices stay aligned for regulars.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Wagledger ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Open tickets</div>
                    <div class="metric"><strong>$54k</strong> Pipeline</div>
                    <div class="metric"><strong>860</strong> SKUs live</div>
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
