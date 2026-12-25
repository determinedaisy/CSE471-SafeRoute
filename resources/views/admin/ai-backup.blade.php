@extends('layouts.app')

@section('title', 'AI Backup Agent | SafeRoute')

@push('styles')
<style>
.ai-backup{max-width:1100px;margin:0 auto;padding:24px 16px 48px}
.ai-sub,.ai-note{color:#6b7280}
.ai-sub{margin:6px 0 22px}
.ai-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
.ai-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:18px}
.ai-label{color:#6b7280;font-size:.8rem;text-transform:uppercase}
.ai-value{font-size:1.5rem;font-weight:700;margin-top:8px}
.ai-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
.ai-btn{border:1px solid #087f83;border-radius:8px;padding:9px 15px;background:#087f83;color:#fff;cursor:pointer;transition:background .15s ease,border-color .15s ease}
.ai-btn.primary{background:#087f83;border-color:#087f83;color:#fff}
.ai-btn.selected{background:#e8dcc5;border-color:#e8dcc5;color:#344b50}
.ai-note{font-size:.85rem;line-height:1.5}
.ai-status{display:inline-block;border-radius:20px;padding:4px 10px;background:#fef3c7;color:#92400e;font-size:.8rem}
.ai-log{white-space:pre-wrap;min-height:80px;background:#f9fafb;border-radius:8px;padding:12px;font-size:.9rem}
</style>
@endpush

@section('content')
<div class="ai-backup">
    <h1>AI Backup Agent</h1>
    <p class="ai-sub">Admin-only, read-only assistance for SafeRoute operations.</p>

    <div class="ai-grid">
        <div class="ai-card">
            <div class="ai-label">Agent status</div>
            <div class="ai-value"><span class="ai-status" id="agentStatus">Loading...</span></div>
            <p class="ai-note">The agent only becomes eligible to assist while enabled.</p>
        </div>
        <div class="ai-card">
            <div class="ai-label">Inactivity delay</div>
            <div class="ai-value">
                <input id="delayMinutes" type="number" min="1" max="30" value="1" style="width:75px">
                <span style="font-size:.9rem">minutes</span>
            </div>
            <button class="ai-btn" id="saveDelay" type="button">Save delay</button>
            <p class="ai-note" id="delayExplanation">After the selected delay without attendance, assistance will be flagged as due.</p>
        </div>
        <div class="ai-card">
            <div class="ai-label">Attendance</div>
            <div class="ai-value" id="attendance">Loading...</div>
            <div class="ai-value" id="elapsedAttendance" style="font-size:1.25rem;color:#087f83">
                Waiting for attendance...
            </div>
            <p class="ai-note">Time elapsed since your last attendance confirmation.</p>
        </div>
    </div>

    <div class="ai-card" style="margin-top:14px">
        <h2 style="font-size:1.05rem;font-weight:600">Admin controls</h2>
        <div class="ai-actions">
            <button class="ai-btn primary" id="enableAgent" type="button">Enable agent</button>
            <button class="ai-btn" id="disableAgent" type="button">Disable agent</button>
            <button class="ai-btn" id="imHere" type="button">I'm here — pause assistance</button>
        </div>
    </div>

    <div class="ai-card" style="margin-top:14px">
        <h2 style="font-size:1.05rem;font-weight:600">AI assistance status</h2>
        <p class="ai-note">The agent cannot approve, reject, resolve, publish, delete, or modify records.</p>
        <div class="ai-log" id="agentLog">Waiting for status...</div>
        <div id="aiAnalysisPanel" class="ai-log" style="margin-top:12px;white-space:pre-wrap">
            No AI analysis has been generated yet.
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content
        || @json(csrf_token());

    const urls = {
        status: @json(route('admin.ai-backup.status')),
        enable: @json(route('admin.ai-backup.enable')),
        disable: @json(route('admin.ai-backup.disable')),
        touch: @json(route('admin.ai-backup.touch')),
        configure: @json(route('admin.ai-backup.configure')),
        analyze: @json(route('admin.ai-backup.analyze'))
    };

    const $ = id => document.getElementById(id);

    const controlButtons = ['enableAgent', 'disableAgent', 'imHere'];
    let agentEnabled = false;
    let delaySeconds = 60;
    let lastSeen = null;
    let assistanceDue = false;
    let analysisRequestedFor = null;

    function selectControl(id) {
        controlButtons.forEach(buttonId => {
            $(buttonId).classList.toggle('selected', buttonId === id);
        });
    }

    async function post(url, data = {}) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || 'Request failed.');
        return result;
    }

    function renderClock() {
        const delayMinutes = delaySeconds / 60;
        $('delayExplanation').textContent =
            `If no attendance is recorded for ${delayMinutes} minute(s), assistance will be flagged as due. This does not start AI analysis.`;

        if (!lastSeen) {
            $('attendance').textContent = 'Not started';
            $('elapsedAttendance').textContent = 'No attendance recorded yet.';
            return;
        }

        const elapsed = Math.max(0, Math.floor(Date.now() / 1000 - lastSeen));
        const remaining = Math.max(0, delaySeconds - elapsed);
        const lastSeenDate = new Date(lastSeen * 1000);

        $('attendance').textContent = 'Last seen: ' + lastSeenDate.toLocaleString();

        const h = Math.floor(elapsed / 3600);
        const m = Math.floor((elapsed % 3600) / 60);
        const s = elapsed % 60;
        $('elapsedAttendance').textContent =
            `Time since attendance: ${h}h ${m}m ${s}s`;

        if (!agentEnabled) {
            $('agentLog').textContent = 'Agent is disabled. Enable it to begin inactivity tracking.';
        } else if (remaining <= 0 || assistanceDue) {
            $('agentLog').textContent = 'Assistance is due. AI analysis is not yet connected.';
        } else {
            const rh = Math.floor(remaining / 3600);
            const rm = Math.floor((remaining % 3600) / 60);
            const rs = remaining % 60;
            $('agentLog').textContent =
                `Time until assistance is due: ${rh}h ${rm}m ${rs}s`;
        }
    }

    async function runAnalysis(cycle) {
        if (analysisRequestedFor === cycle) return;
        analysisRequestedFor = cycle;

        const panel = $('aiAnalysisPanel');
        panel.textContent = 'Gemini is analysing recent safety statistics...';

        try {
            const result = await post(urls.analyze);

            if (result.processing) {
                panel.textContent = 'Analysis is already running in another session.';
                return;
            }

            const data = result.analysis;
            panel.textContent = data
                ? 'Generated: ' + data.generated_at + '\\n\\n' + data.analysis
                : 'Gemini returned no analysis.';
        } catch (error) {
            panel.textContent = 'AI analysis failed: ' + error.message;
        }
    }

    async function refresh() {
        try {
            const response = await fetch(urls.status, {
                headers: {'Accept': 'application/json'}
            });
            if (!response.ok) throw new Error('Could not load agent status.');

            const state = await response.json();
            agentEnabled = !!state.enabled;
            delaySeconds = Math.max(1, Number(state.delay_minutes) || 1) * 60;
            lastSeen = state.last_seen;
            assistanceDue = !!state.assistance_due;
            selectControl(state.selected_control);

            $('agentStatus').textContent = agentEnabled ? 'Enabled' : 'Disabled';
            $('agentStatus').style.background = agentEnabled ? '#dcfce7' : '#fef3c7';
            $('agentStatus').style.color = agentEnabled ? '#166534' : '#92400e';

            if (document.activeElement !== $('delayMinutes')) {
                $('delayMinutes').value = state.delay_minutes;
            }
            renderClock();

            if (agentEnabled && assistanceDue && lastSeen) {
                runAnalysis(lastSeen);
            }
        } catch (error) {
        }
    }

    async function action(callback, successMessage) {
        try {
            await callback();
            await refresh();
        } catch (error) {
        }
    }

    $('enableAgent').addEventListener('click', () =>
        action(() => post(urls.enable), 'Agent enabled.')
    );

    $('disableAgent').addEventListener('click', () =>
        action(() => post(urls.disable), 'Agent disabled.')
    );

    $('imHere').addEventListener('click', () =>
        action(() => post(urls.touch), 'Attendance recorded. Inactivity timer reset.')
    );

    $('saveDelay').addEventListener('click', () => {
        const delay = Number($('delayMinutes').value);
        if (!Number.isInteger(delay) || delay < 1 || delay > 30) {
            return;
        }
        action(
            () => post(urls.configure, {delay_minutes: delay}),
            'Inactivity delay saved.'
        );
    });

    refresh();
    setInterval(renderClock, 1000);
    setInterval(refresh, 5000);
})();
</script>
@endpush
