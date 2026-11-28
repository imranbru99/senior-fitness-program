@extends('layouts.app')

@section('title', 'Steadystride Fitness')
@section('meta_description', 'Steadystride Fitness is a Portland senior fitness program for balance, strength, and mobility classes with membership ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Steadystride<br>Fitness</h1>
        <p>Senior fitness with patience and progress — Portland balance labs, chair strength, and walking clubs tracked from intake to ongoing membership.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule an intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Steadystride offers balance labs, chair strength, mobility flows, walking clubs, caregiver partner sessions, and home-visit assessments across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['balance-lab','Balance Lab','Fall-prevention drills with coach spotting.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['chair-strength','Chair Strength','Seated and stand options for power.','https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1600&q=80'],
                ['mobility-flow','Mobility Flow','Gentle range-of-motion sequences.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland seniors choose Steadystride</h2>
        <p class="lede">Coaches who listen first — clear progress notes, safe progressions, and memberships that stay documented.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Safety before intensity</h3>
                <p>Every class scales to mobility and energy that day.</p>
            </div>
            <div class="panel">
                <h3>Progress you can feel</h3>
                <p>Balance and strength notes track wins beyond the scale.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Intakes, packs, and invoices sync so every member has a clear next step.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Steadystride ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>142</strong> Active members</div>
                    <div class="metric"><strong>$28k</strong> MRR</div>
                    <div class="metric"><strong>54</strong> Classes / mo</div>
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
        <p class="lede">Practical notes for customers and staff.</p>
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