@extends('layouts.layout_page')

@section('title',  $page->title)

@section('content')
<h1 class="text-xl lg:text-3xl text-hitambaznas font-semibold text-center mb-10">{{ $page->meta_title }}</h1>
<div class="text-sm lg:text-base text-hitambaznas font-light mb-10">
    {!! $page->body !!}
</div>
@endsection