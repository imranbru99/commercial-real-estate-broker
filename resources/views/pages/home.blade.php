@extends('layouts.app')

@section('title', 'Floorplate CRE')
@section('meta_description', 'Chicago commercial brokerage for office, industrial, and retail — tour feedback, LOI versions, and lease milestones tracked like deal ops.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Floorplate<br>CRE</h1>
        <p>Chicago commercial brokerage for office, industrial, and retail — tour feedback, LOI versions, and lease milestones tracked like deal ops.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a space search</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See CRE services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Floorplate handles tenant representation, landlord listing, industrial site search, retail corridor placement, LOI negotiation support, and lease administration kickoff across Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['tenant-representation','Tenant Representation','Search and negotiate with tour notes.','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
                ['industrial-site-search','Industrial Search','Dock and clear-height constraints logged.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['loi-negotiation','LOI Negotiation','Numbered counters through agreed draft.','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago chooses Floorplate</h2>
        <p class="lede">Brokers who version LOIs, log tour notes, and publish lease milestones — so tenants and landlords share one truth.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Tour notes that survive</h3>
                <p>Every site visit logs layout, access, and fit concerns.</p>
            </div>
            <div class="panel">
                <h3>LOI version control</h3>
                <p>Counters stay numbered so nobody debates the wrong draft.</p>
            </div>
            <div class="panel">
                <h3>Lease milestone board</h3>
                <p>Diligence, TI, and commencement dates stay visible.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Floorplate ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active deals</div>
                    <div class="metric"><strong>1.8M</strong> SF in play</div>
                    <div class="metric"><strong>41</strong> Tours/mo</div>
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
