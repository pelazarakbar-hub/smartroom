@extends('layouts.smartroom')

@section('title', 'Beranda')

@section('content')
<div data-live-refresh>
    @include('partials.header', [
        'home' => true,
        'title' => 'Halo, '.$user->firstName(),
        'caption' => 'SmartRoom · '.$room->name,
    ])

    <article class="insight-banner insight-banner-top card">
        <div class="insight-icon"><x-icon name="spark" /></div>
        <div>
            <span class="label">@php
                    // Data lebih dari 1 jam tidak lagi disebut analisis terkini.
                    $insightOld = $reading && $reading->recorded_at->lt(now()->subHour());
                    $insightAgo = $reading ? str_replace(' yang lalu', ' lalu', $reading->recorded_at->diffForHumans()) : 'Belum ada data';
                @endphp
                <x-icon name="info" :size="14" /> {{ $insightOld ? 'Insight terakhir' : 'AI Insight' }} · {{ $insightAgo }}</span>
            <h2>{{ $banner['title'] }}</h2>
            <p>{{ $banner['description'] }}</p>
            @if ($fan)
                <p class="fan-state"><x-icon :name="$fan->is_on ? 'check' : 'info'" :size="16" /> Kipas saat ini: <strong>{{ $fan->is_on ? 'Nyala' : 'Mati' }}</strong></p>
                <button type="button"
                        data-fan-quick
                        data-url="{{ route('app.devices.toggle', $fan) }}"
                        data-next="{{ $fan->is_on ? '0' : '1' }}">
                    {{ $fan->is_on ? 'Matikan kipas' : 'Nyalakan kipas · One-Tap' }}
                </button>
            @endif
        </div>
    </article>

    <section class="room-status card">
        <div class="status-copy">
            <span class="status-marker {{ $fresh ? '' : 'off' }}"><x-icon :name="$fresh ? 'check' : 'warning'" :size="14" /></span>
            <div>
                <p>Status sistem</p>
                <h2>{{ $fresh ? 'Data terakhir diterima '.str_replace(' yang lalu', ' lalu', $reading->recorded_at->diffForHumans()) : 'Sensor belum mengirim data. Periksa daya dan Wi-Fi.' }}</h2>
            </div>
        </div>
        <div class="room-pill {{ $fresh ? '' : 'off' }}">{{ $fresh ? 'Langsung' : 'Offline' }}</div>
    </section>

    <div class="section-heading"><h2>Sensor Langsung</h2></div>
    <div class="sensor-grid">
        @foreach ($sensors as $sensor)
            <article class="sensor-card card">
                <div class="sensor-icon"><x-icon :name="$sensor['icon']" /></div>
                <p>{{ $sensor['label'] }}</p>
                <strong>{{ $sensor['value'] }}</strong>
                <span class="status-chip {{ $sensor['tone'] }}"><x-icon :name="$sensor['status_icon']" :size="14" /> {{ $sensor['note'] }}</span>
            </article>
        @endforeach
    </div>

    <div class="settings-list card home-shortcut">
        <a class="setting-row clickable" href="{{ route('app.activity') }}">
            <div class="setting-icon"><x-icon name="clock" /></div>
            <div class="setting-copy"><strong>Riwayat aktivitas</strong><span>Lihat kapan kipas dan perangkat lain terakhir dinyalakan</span></div>
            <x-icon name="chevron" :size="18" />
        </a>
    </div>
</div>
@endsection
