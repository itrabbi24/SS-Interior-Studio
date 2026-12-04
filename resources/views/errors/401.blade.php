@extends('errors.layout', ['code' => 401, 'title' => 'Please sign in first', 'text' => 'This area is for signed-in team members only.'])
@section('illustration')<rect x="80" y="62" width="60" height="50" rx="8"/><path d="M92 62V48a18 18 0 0 1 36 0v14"/><line x1="110" y1="82" x2="110" y2="94"/>@endsection
@section('second')<a class="btn g" href="/admin/login">Sign in</a>@endsection
