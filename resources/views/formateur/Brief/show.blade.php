<h2>Briefs commençant par : {{ $letter }}</h2>

<ul>
@foreach($briefs as $brief)
    <li>{{ $brief->title }}</li>
@endforeach
</ul>
