@extends('errors.layout', ['code' => 403, 'title' => 'This door is locked', 'text' => 'You don’t have permission to view this page. If you think that’s a mistake, get in touch.'])
@section('illustration')<rect x="80" y="62" width="60" height="50" rx="8"/><path d="M92 62V48a18 18 0 0 1 36 0v14"/><line x1="110" y1="82" x2="110" y2="94"/>@endsection

