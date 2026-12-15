@props(['columns','rows','caption'])
<div class="table-responsive" tabindex="0">
    <table class="table">
        <caption>{{ $caption }}</caption>
        <thead><tr>@foreach($columns as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
        <tbody>
            @foreach($rows as $row)
                <tr>@foreach($row as $cell)<td>{{ $cell ?? 'NULL' }}</td>@endforeach</tr>
            @endforeach
        </tbody>
    </table>
</div>
