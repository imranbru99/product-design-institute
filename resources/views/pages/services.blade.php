@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prodspan offers Product Design Skills Diagnostic, Systems Thinking Coaching, Design Spec Literacy Block, 53rd Street Studio Lab, Product Design Cohort, and VP Design Progress Review across Manhattan, Midtown, Chelsea, SoHo & Greater NYC.</p>
        <div class="grid-3">
            @foreach([
                ['product-design-skills-diagnostic','Product Design Skills Diagnostic','https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1600&q=80'],
                ['systems-thinking-coaching','Systems Thinking Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['design-spec-literacy-block','Design Spec Literacy Block','https://images.unsplash.com/photo-1551650975-87deedd9448a?auto=format&fit=crop&w=1600&q=80'],
                ['53rd-street-studio-lab','53rd Street Studio Lab','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['product-design-cohort','Product Design Cohort','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['vp-design-progress-review','VP Design Progress Review','https://images.unsplash.com/photo-1542744173-05336fcc7ed4?auto=format&fit=crop&w=1600&q=80'],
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
