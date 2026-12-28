{{-- A short email about a call or a new message. Mail programs only read styles that stand on the tags.
     $title, $text, $rows (name => value), and if needed $quote, $button [text, address], $foot --}}
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title }}</title></head>
<body style="margin:0;padding:0;background:#fbeee0">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fbeee0"><tr><td align="center" style="padding:28px 14px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:18px;border:1px solid #ecd2a8">
<tr><td style="padding:22px 30px;border-radius:17px 17px 0 0;background:#1a0d14;border-bottom:3px solid #d99a34"><a href="{{ url('/') }}" style="font:500 22px/1.2 Georgia,serif;color:#f3cf95;text-decoration:none">Ahsan Nawaz</a><div style="font:400 13px/1.5 Arial,sans-serif;color:#e8d5c4">Laravel CRM &amp; SaaS Developer</div></td></tr>
<tr><td style="padding:30px 30px 24px">
<h1 style="margin:0 0 12px;font:500 28px/1.25 Georgia,serif;color:#6b0420">{{ $title }}</h1>
<p style="margin:0 0 20px;font:400 16px/1.6 Arial,sans-serif;color:#33231d">{{ $text }}</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 20px;background:#fdf5ec;border:1px solid #ecd2a8;border-radius:12px">
@foreach ($rows as $name => $value)
<tr><td style="padding:11px 8px 11px 18px;width:96px;vertical-align:top;font:400 14px/1.5 Arial,sans-serif;color:#7a625a;{{ $loop->first ? '' : 'border-top:1px solid #f3e1cf' }}">{{ $name }}</td><td style="padding:11px 18px 11px 8px;font:700 15px/1.5 Arial,sans-serif;color:#2c060f;word-break:break-word;{{ $loop->first ? '' : 'border-top:1px solid #f3e1cf' }}">{{ $value }}</td></tr>
@endforeach
</table>
@if ($quote ?? null)<p style="margin:0 0 20px;padding:4px 0 4px 16px;border-left:3px solid #d99a34;font:400 15px/1.6 Arial,sans-serif;color:#33231d">{!! nl2br(e($quote)) !!}</p>@endif
@isset($button)<p style="margin:0 0 6px"><a href="{{ $button[1] }}" style="display:inline-block;padding:14px 28px;border-radius:99px;background:#8d1238;color:#ffffff;font:700 15px/1.2 Arial,sans-serif;text-decoration:none">{{ $button[0] }}</a></p>@endisset
@if ($foot ?? null)<p style="margin:18px 0 0;font:400 14px/1.6 Arial,sans-serif;color:#7a625a">{{ $foot }}</p>@endif
</td></tr>
<tr><td style="padding:16px 30px 22px;border-top:1px solid #f3e1cf;font:400 13px/1.6 Arial,sans-serif;color:#7a625a">Sent by <a href="{{ url('/') }}" style="color:#7a625a">{{ parse_url(url('/'), PHP_URL_HOST) }}</a> &middot; <a href="{{ route('privacy') }}" style="color:#7a625a">Privacy</a></td></tr>
</table></td></tr></table>
</body></html>
