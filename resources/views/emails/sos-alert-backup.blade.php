<h2>URGENT: SOS Alert from {{ $alert->user?->name ?? 'a SafeRoute user' }}</h2>
<p>Hi {{ $contact->name }},</p>
<p>You are listed as a trusted contact. An SOS alert has been triggered:</p>
<blockquote style="border-left:4px solid #dc2626;padding-left:12px;margin:12px 0;">
    {!! nl2br(e($alert->message)) !!}
</blockquote>
<p>
    <a href="{{ $ackUrl }}" style="display:inline-block;padding:10px 18px;background:#dc2626;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;">
        Open Live Alert &amp; Respond
    </a>
</p>
<p>If the button does not work, open this link: {{ $ackUrl }}</p>
