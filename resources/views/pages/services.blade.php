@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkledger writes website copy, product descriptions, email sequences, brand voice guides, and campaign landing pages across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['website-copy','Website Copy','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['product-descriptions','Product Descriptions','https://images.unsplash.com/photo-1434030219089-0b0ac31eec0d?auto=format&fit=crop&w=1600&q=80'],
                ['email-sequences','Email Sequences','https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1600&q=80'],
                ['brand-voice-guide','Brand Voice Guide','https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?auto=format&fit=crop&w=1600&q=80'],
                ['landing-pages','Landing Pages','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['retainer-hours','Retainer Hours','https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=1600&q=80'],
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
