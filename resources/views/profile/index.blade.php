@extends('layouts.app')
@section('content')
<div class="p-8 text-center text-2xl text-gray-600">
    Halaman {{ request()->segment(count(request()->segments())) }} sedang dalam pengembangan
</div>
@endsection