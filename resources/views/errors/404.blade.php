@extends('errors.layout', ['code' => 404, 'title' => 'This room doesn’t exist', 'text' => 'The page you’re looking for may have moved or never been built. Let’s get you back to a space that does.'])
@section('illustration')<path d="M70 132V40a40 40 0 0 1 80 0v92"/><path d="M88 132V50a22 22 0 0 1 44 0v82"/><line x1="125" y1="92" x2="125" y2="98"/>@endsection
@section('second')<a class="btn g" href="/portfolio">See our projects</a>@endsection
