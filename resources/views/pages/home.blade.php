@extends('layouts.app')

@section('title', 'Myoraft Heart Pathways')
@section('meta_description', 'Boston cardiac trips with case boards, clinic windows, and aftercare holds on one chart - not a group chat that loses the next clearance.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Myoraft<br>Heart Pathways</h1>
        <p>Boston cardiac trips with case boards, clinic windows, and aftercare holds on one chart - not a group chat that loses the next clearance.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a cardiac case</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse cardiac services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Myoraft provides cardiology briefs, clinic-match desks, procedure stacks, records packet routing, recovery lodging logistics, and aftercare-week support across Boston cardiac corridors.</p>
        <div class="grid-3">
            @foreach([
                ['cardiology-brief','Cardiology Brief','Imaging and goals first.','https://images.unsplash.com/photo-1599643478517-5b6e4c75e8c5?auto=format&fit=crop&w=1600&q=80'],
                ['clinic-match-desk','Clinic Match Desk','Clearance notes before tickets.','https://images.unsplash.com/photo-1505118380757-91f785d2ba5d?auto=format&fit=crop&w=1600&q=80'],
                ['procedure-stack','Procedure Stack','Days through last aftercare morning.','https://images.unsplash.com/photo-1505142468610-359e7d316be0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Boston travelers choose Myoraft</h2>
        <p class="lede">A cardiac surgery tourism agency that treats cardiology briefs, clinic desks, and aftercare lodging as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Case boards that stick</h3>
                <p>Clinic notes and aftercare windows live with the case.</p>
            </div>
            <div class="panel">
                <h3>Clinic windows that do not drift</h3>
                <p>OR holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cardiac ops</h3>
                <p>Cases, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Myoraft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Cardiac cases in pipeline</div>
                    <div class="metric"><strong>$1.4M</strong> Booking pipeline</div>
                    <div class="metric"><strong>6</strong> Open brief slots</div>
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
