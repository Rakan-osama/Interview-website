@props(['before','after','language','filename'=>null])
<h2>Common mistake</h2>
<x-code-block :language="$language" label="Incorrect" :code="$before" />
<x-learning.callout kind="warning" title="Why this fails">{{ $slot }}</x-learning.callout>
<h2>{{ $language === 'sql' ? 'Correct query' : 'Guard the operation' }}</h2>
<x-code-block :language="$language" label="Correct" :filename="$filename" :code="$after" />
