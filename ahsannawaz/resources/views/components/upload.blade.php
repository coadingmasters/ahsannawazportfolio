{{-- A field for one file: drop it or pick it, then its name, size and a button to take it out. Motion: public/js/admin-work.js [data-up]. --}}
@props(['name', 'id' => $name, 'say' => 'Drop your file here', 'badge' => 'File', 'max' => 5, 'accept' => '', 'note' => 'Ready to upload'])
<div {{ $attributes->only('class')->class('fup') }} data-up data-max="{{ $max }}">
    <input id="{{ $id }}" type="file" name="{{ $name }}" accept="{{ $accept }}" aria-describedby="{{ $id }}-say" {{ $attributes->except('class') }}>
    <div class="fup-ask" id="{{ $id }}-say">
        <span class="fup-art" aria-hidden="true">
            <svg viewBox="0 0 64 76"><path class="pg" d="M8 2h33l21 21v45a6 6 0 0 1-6 6H8a6 6 0 0 1-6-6V8a6 6 0 0 1 6-6z"/><path class="fo" d="M41 2v15a6 6 0 0 0 6 6h15z"/><path class="ln" d="M13 14h17M13 23h17"/><path class="go" d="M32 60V38M22 47l10-10 10 10"/></svg>
            <i>{{ $badge }}</i>
        </span>
        <p><b>{{ $say }}</b><span>or <u>browse your files</u></span><small>{{ $badge }}, up to {{ $max }} MB</small></p>
    </div>
    <div class="fup-got" role="status" hidden>
        <span class="fup-tile"><img alt="" hidden><i>{{ $badge }}</i></span>
        <p><b data-up-name></b><small><span data-up-size></span><em><x-ai n="tick"/> {{ $note }}</em></small></p>
        <button type="button" data-up-out aria-label="Take this file out"><x-ai n="close"/></button>
    </div>
</div>
