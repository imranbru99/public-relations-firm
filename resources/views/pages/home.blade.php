@extends('layouts.app')

@section('title', 'Signalcraft PR')
@section('meta_description', 'Brooklyn public relations for launches, media desks, and crisis retainers — pitches, coverage, and invoices tracked so founders see signal, not vanity metrics.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Signalcraft<br>PR</h1>
        <p>Brooklyn public relations for launches, media desks, and crisis retainers — pitches, coverage, and invoices tracked so founders see signal, not vanity metrics.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a media consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View PR services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Signalcraft PR delivers media relations, product launch campaigns, crisis communications, thought-leadership desks, influencer coordination, and brand narrative workshops across NYC.</p>
        <div class="grid-3">
            @foreach([
                ['media-relations','Media Relations','Pitch logs with weekly coverage notes.','https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1600&q=80'],
                ['launch-campaign','Launch Campaign','Embargo plans and day-of runbooks.','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['crisis-communications','Crisis Communications','On-call retainers with holding statements.','https://images.unsplash.com/photo-1492724441997-5dc865305da7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why NYC brands choose Signalcraft</h2>
        <p class="lede">A PR firm that treats narratives, reporter lists, and crisis playbooks as operational assets — logged on every engagement.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Narrative before outreach</h3>
                <p>We lock the story before the first pitch so coverage stays coherent.</p>
            </div>
            <div class="panel">
                <h3>Desk you can audit</h3>
                <p>Pitch logs and hits sit on the project card for weekly reviews.</p>
            </div>
            <div class="panel">
                <h3>ERP-run retainers</h3>
                <p>Crisis hours, launch sprints, and invoices share one client timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Signalcraft ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Active desks</div>
                    <div class="metric"><strong>$224k</strong> Retainer pipeline</div>
                    <div class="metric"><strong>7</strong> Launch sprints</div>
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
