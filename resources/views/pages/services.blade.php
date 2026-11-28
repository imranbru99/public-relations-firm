@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Signalcraft PR delivers media relations, product launch campaigns, crisis communications, thought-leadership desks, influencer coordination, and brand narrative workshops across NYC.</p>
        <div class="grid-3">
            @foreach([
                ['media-relations','Media Relations','https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1600&q=80'],
                ['launch-campaign','Launch Campaign','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['crisis-communications','Crisis Communications','https://images.unsplash.com/photo-1492724441997-5dc865305da7?auto=format&fit=crop&w=1600&q=80'],
                ['thought-leadership','Thought Leadership','https://images.unsplash.com/photo-1432888498266-38ffec0b7e3d?auto=format&fit=crop&w=1600&q=80'],
                ['influencer-coordination','Influencer Coordination','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['narrative-workshop','Narrative Workshop','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?auto=format&fit=crop&w=1600&q=80'],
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
