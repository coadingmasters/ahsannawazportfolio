@php
    // Mail programs only read styles that stand on the tags.
    $look = [
        'p' => 'margin:0 0 16px;font:400 16px/1.6 Arial,sans-serif;color:#33231d', 'h2' => 'margin:26px 0 10px;font:500 24px/1.3 Georgia,serif;color:#2c060f', 'h3' => 'margin:22px 0 8px;font:500 19px/1.35 Georgia,serif;color:#2c060f',
        'ul' => 'margin:0 0 16px;padding-left:22px', 'ol' => 'margin:0 0 16px;padding-left:22px', 'li' => 'margin:0 0 6px;font:400 16px/1.6 Arial,sans-serif;color:#33231d',
        'blockquote' => 'margin:0 0 16px;padding:4px 0 4px 16px;border-left:3px solid #d99a34', 'pre' => 'margin:0 0 16px;padding:14px;border-radius:10px;background:#1a0d14;color:#ffe9cf;font:14px/1.5 monospace;white-space:pre-wrap', 'img' => 'max-width:100%;height:auto;border-radius:10px',
    ];
    // The card of the article has its own styles, so tags with a style stay as they are.
    foreach ($look as $tag => $style) {
        $body = preg_replace('~<'.$tag.'(?=[ >/])(?![^>]*style=)~', '<'.$tag.' style="'.$style.'"', $body);
    }
    $body = preg_replace('~<a (?![^>]*style=)~', '<a style="color:#a30f34" ', $body);
@endphp
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $campaign->subject }}</title></head>
<body style="margin:0;padding:0;background:#fbeee0">
<div style="display:none;max-height:0;overflow:hidden;opacity:0">{{ $campaign->preview }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fbeee0"><tr><td align="center" style="padding:28px 14px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background:#ffffff;border-radius:18px;border:1px solid #ecd2a8">
<tr><td style="padding:22px 30px;border-radius:17px 17px 0 0;background:#1a0d14;border-bottom:3px solid #d99a34"><a href="{{ url('/') }}" style="font:500 22px/1.2 Georgia,serif;color:#f3cf95;text-decoration:none">Ahsan Nawaz</a><div style="font:400 13px/1.5 Arial,sans-serif;color:#e8d5c4">Laravel CRM &amp; SaaS Developer</div></td></tr>
<tr><td style="padding:30px 30px 16px">{!! $body !!}</td></tr>
<tr><td style="padding:18px 30px 26px;border-top:1px solid #f3e1cf;font:400 13px/1.6 Arial,sans-serif;color:#7a625a">You get this email because you joined the list on <a href="{{ url('/') }}" style="color:#7a625a">{{ request()->getHost() }}</a>.<br>@if ($person->token)<a href="{{ route('newsletter.leave', $person->token) }}" style="color:#a30f34">Unsubscribe</a> &middot; @endif<a href="{{ route('privacy') }}" style="color:#7a625a">Privacy</a></td></tr>
</table></td></tr></table>
@if ($send)<img src="{{ route('newsletter.open', $send) }}" width="1" height="1" alt="" style="display:block;border:0">@endif
</body></html>
