@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Myoraft provides cardiology briefs, clinic-match desks, procedure stacks, records packet routing, recovery lodging logistics, and aftercare-week support across Boston cardiac corridors.</p>
        <div class="grid-3">
            @foreach([
                ['cardiology-brief','Cardiology Brief','https://images.unsplash.com/photo-1599643478517-5b6e4c75e8c5?auto=format&fit=crop&w=1600&q=80'],
                ['clinic-match-desk','Clinic Match Desk','https://images.unsplash.com/photo-1505118380757-91f785d2ba5d?auto=format&fit=crop&w=1600&q=80'],
                ['procedure-stack','Procedure Stack','https://images.unsplash.com/photo-1505142468610-359e7d316be0?auto=format&fit=crop&w=1600&q=80'],
                ['records-packet-routing','Records Packet Routing','https://images.unsplash.com/photo-1520250265492-8b4653f88ae4?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-lodging','Recovery Lodging','https://images.unsplash.com/photo-1501426026826-31c667bdf23d?auto=format&fit=crop&w=1600&q=80'],
                ['aftercare-week-support','Aftercare-Week Support','https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1600&q=80'],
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
