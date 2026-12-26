<div class="rv-wrap">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(360px,1fr));gap:20px;margin-top:28px;align-items:start">
        <section>
            <h2 style="font-size:19px;margin:0 0 10px">Points given for confirmations</h2>
            <div class="rv-card">
                <table class="rv-table">
                    <thead><tr><th>Commuter</th><th>Report</th><th>Points</th></tr></thead>
                    <tbody>
                        @forelse ($credits as $c)
                            <tr><td><strong>{{ $names[$c->user_id] ?? 'Unknown' }}</strong></td><td>#{{ $c->report_id }}</td><td><span class="rv-badge verified">+{{ $c->points }}</span></td></tr>
                        @empty
                            <tr><td colspan="3">None yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section>
            <h2 style="font-size:19px;margin:0 0 10px">False-report strikes</h2>
            <div class="rv-card">
                <table class="rv-table">
                    <thead><tr><th>User</th><th>Strikes</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($flagged as $p)
                            <tr>
                                <td><strong>{{ $names[$p->user_id] ?? 'Unknown' }}</strong></td>
                                <td>{{ $p->false_reports }}</td>
                                <td>
                                    @if ($p->suspended_until?->isFuture())
                                        <span class="rv-badge rejected">Suspended until {{ $p->suspended_until->format('j M Y') }}</span>
                                        <form method="POST" action="{{ route('safety.verification.lift', $p->user_id) }}" style="display:inline">
                                            @csrf
                                            <button class="rv-tab">Lift</button>
                                        </form>
                                    @else
                                        <span class="rv-badge verified">Active</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No strikes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
