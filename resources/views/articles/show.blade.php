@extends('layouts.app')

@section('title', 'Chi tiết bài viết')

@section('content')
    <h2>{{ $article->title }}</h2>
    <p>{{ $article->body }}</p>
@endsection
