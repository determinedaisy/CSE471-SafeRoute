@extends('layouts.app')

@section('title', 'Dashboard | SafeRoute')

@push('styles')
<style>
    .dashboard-page {
        max-width: 1200px;
        margin: auto;
    }

    .dashboard-welcome {
        background: linear-gradient(120deg, #087f83, #075e68);
        color: white;
        padding: 32px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .dashboard-welcome h1 {
        font-size: 26px;
        margin: 0 0 10px;
    }

    .dashboard-welcome p {
        color: #d9eeee;
        font-size: 14px;
        margin: 0;
        line-height: 1.7;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(32,63,68,.035);
    }

    .dashboard-card .icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #e5f4f3;
        color: #087f83;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .dashboard-card h3 {
        color: #29464b;
        font-size: 15px;
        margin: 0 0 8px;
    }

    .dashboard-card p {
        color: #849396;
        font-size: 12px;
        line-height: 1.6;
        margin: 0 0 15px;
    }

    .dashboard-link {
        color: #087f83;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .dashboard-link:hover {
        text-decoration: underline;
    }

    .dashboard-info {
        background: white;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 23px;
    }

    .dashboard-info h2 {
        color: #29464b;
        font-size: 17px;
        margin: 0 0 17px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #edf1f1;
        font-size: 13px;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row span:first-child {
        color: #849396;
    }

    .info-row span:last-child {
        color: #29464b;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    @media(max-width: 800px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="dashboard-page">

    <div class="dashboard-welcome">
        <h1>Welcome back, {{ Auth::user()->name }}!</h1>
        <p>
            Your journey, your safety.
            Manage your SafeRoute account and emergency safety settings from here.
        </p>
    </div>

    <div class="dashboard-grid">

        {{-- Trusted Contacts --}}
        <div class="dashboard-card">
            <div class="icon">&#9825;</div>
            <h3>Trusted Contacts</h3>
            <p>Manage the people who can be contacted during an emergency.</p>
            <a href="{{ route('trusted-contacts.index') }}" class="dashboard-link">
                Manage Contacts &rarr;
            </a>
        </div>
                {{-- SOS Preferences --}}
        <div class="dashboard-card">
            <div class="icon">&#9881;</div>
            <h3>SOS Preferences</h3>
            <p>Customize your emergency message and choose alert recipients.</p>
            <a href="{{ route('sos-preferences.index') }}" class="dashboard-link">
                Manage Preferences &rarr;
            </a>
        </div>

        {{-- Unsafe-Area Reporting --}}
        <div class="dashboard-card">
            <div class="icon">&#9873;</div>
            <h3>Report Unsafe Area</h3>
            <p>Drop a pin, describe what happened, and help the community verify unsafe spots.</p>
            <a href="{{ route('safety.report') }}" class="dashboard-link">
                Open Reporting &rarr;
            </a>
        </div>
        @if(auth()->user()?->role === 'admin')
        <div class="dashboard-card">
            <div class="icon">&#10003;</div>
            <h3>Review Reports</h3>
            <p>See which commuter filed each report, then approve it for the heatmap or reject it.</p>
            <a href="{{ route('safety.admin.reports') }}" class="dashboard-link">
                Open Review Queue &rarr;
            </a>
        </div>
        @endif

        {{-- Report Verification --}}
        <div class="dashboard-card">
            <div class="icon">&#9733;</div>
            <h3>Report Verification</h3>
            <p>Confirm incidents near you, earn points and badges, and see the top reporters.</p>
            <a href="{{ route('safety.report', ['tab' => 'requests']) }}" class="dashboard-link">
                Open Verification &rarr;
            </a>
        </div>

        {{-- Safer Routes --}}
        <div class="dashboard-card">
            <div class="icon">&#10148;</div>
            <h3>Safer Routes</h3>
            <p>Compare the fastest route with the safest one, scored against verified reports.</p>
            <a href="{{ route('safety.safer-routes') }}" class="dashboard-link">
                Compare Routes &rarr;
            </a>
        </div>

        {{-- Safety Heatmap --}}
        <div class="dashboard-card">
            <div class="icon">&#9728;</div>
            <h3>Safety Heatmap</h3>
            <p>See hotspots of verified reports and filter by category, time of day and date.</p>
            <a href="{{ route('safety.heatmap') }}" class="dashboard-link">
                Open Heatmap &rarr;
            </a>
        </div>

        {{-- Alert Log & Analytics --}}
        @if(auth()->user()?->role === 'admin')
            <div class="dashboard-card">
                <div class="icon">&#9776;</div>
                <h3>Alert Log & Analytics</h3>
                <p>Review SOS alert history, notification records, and safety analytics.</p>
                <a href="{{ route('alerts.index') }}" class="dashboard-link">
                    View Alert Log &rarr;
                </a>
            </div>
        @endif

        {{-- AI Backup Agent --}}
        @if(auth()->user()?->role === 'admin')
            <div class="dashboard-card">
                <div class="icon">✦</div>
                <h3>AI Backup Agent</h3>
                <p>Monitor admin attendance and provide temporary AI assistance when needed.</p>
                <a href="{{ route('admin.ai-backup') }}" class="dashboard-link">
                    Open AI Backup Agent &rarr;
                </a>
            </div>
        @endif

        {{-- AI Area Risk Summary --}}
        <div class="dashboard-card">
            <div class="icon">&#9888;</div>
            <h3>AI Area Risk Summary</h3>
            <p>Get AI-powered safety summaries and incident breakdowns for any area.</p>
            <a href="{{ route('risk-summary.index') }}" class="dashboard-link">
                Analyze an Area &rarr;
            </a>
        </div>

        {{-- Safe Places Directory --}}
        <div class="dashboard-card">
            <div class="icon">&#9962;</div>
            <h3>Safe Places Directory</h3>
            <p>Find nearby verified police stations, hospitals, pharmacies, and help desks.</p>
            <a href="{{ route('safe-places.index') }}" class="dashboard-link">
                Browse Safe Places &rarr;
            </a>
        </div>

        {{-- Account Overview --}}
        <div class="dashboard-card">
            <div class="icon">&#9834;</div>
            <h3>Account Overview</h3>
            <p>View your SafeRoute account information.</p>
            <a href="#account-information" class="dashboard-link">
                View Account &rarr;
            </a>
        </div>

    </div>

    <div class="dashboard-info" id="account-information">
        <h2>Account Information</h2>

        <div class="info-row">
            <span>Name</span>
            <span>{{ Auth::user()->name }}</span>
        </div>

        <div class="info-row">
            <span>Email</span>
            <span>{{ Auth::user()->email }}</span>
        </div>

        <div class="info-row">
            <span>Account Type</span>
            <span>{{ ucfirst(Auth::user()->role) }}</span>
        </div>

        <form method="POST" action="{{ route('weekly-digest.update') }}" class="info-row">
            @csrf
            <span>Weekly email digest</span>
            <label>
                <input type="checkbox" name="enabled" value="1" onchange="this.form.submit()"
                    @checked(Auth::user()->weekly_digest_enabled)>
                Email me new reports along my saved routes
            </label>
        </form>
    </div>

</div>

@endsection