@props(['title','kind'=>'note'])
<aside class="lesson-callout callout-{{ $kind }}">
    <h3>{{ $title }}</h3>{{ $slot }}
</aside>
