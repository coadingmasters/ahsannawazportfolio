{{-- The card of an article inside an email. Tables and styles on the tags, because mail programs know nothing else. --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0 22px;border:1px solid #ecd2a8;border-radius:14px;background:#fffaf3"><tr><td style="padding:0">
@if ($post->image_url)<a href="{{ route('post', $post) }}"><img src="{{ $post->image_url }}" alt="" width="520" style="display:block;width:100%;height:auto;border:0;border-radius:14px 14px 0 0"></a>@endif
<div style="padding:20px 22px 22px">
<p style="margin:0 0 6px;font:600 12px/1.4 Arial,sans-serif;letter-spacing:1px;text-transform:uppercase;color:#a8661a">{{ $post->topic['name'] }}</p>
<h2 style="margin:0 0 8px;font:500 23px/1.25 Georgia,serif;color:#2c060f"><a href="{{ route('post', $post) }}" style="color:#2c060f;text-decoration:none">{{ $post->title }}</a></h2>
<p style="margin:0 0 16px;font:400 15px/1.55 Arial,sans-serif;color:#4f3a33">{{ Str::limit($post->summary, 170) }}</p>
<a href="{{ route('post', $post) }}" style="display:inline-block;padding:11px 22px;border-radius:99px;background:#7c0c2a;color:#ffffff;font:600 15px/1.2 Arial,sans-serif;text-decoration:none">Read the article</a>
</div></td></tr></table>
