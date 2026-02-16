@extends('assignment')

@section('content')
    <p>This is the content from the child view.</p>

    @php
        $topics = ['Routing', 'Layouts', 'Directives'];
    @endphp

    <ul style="list-style-position: inside;">
        @foreach($topics as $topic)
            <li>{{ $topic }}</li>
        @endforeach
    </ul>
@endsection