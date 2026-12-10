@extends('layouts.app')

@section('content')

<div class="prose ml-4">
    <h2 class="prose-lg">id = {{ $message->id }} のメッセージ詳細ページ</h2>
</div>

<table class="table w-full my-4">
    <tr>
        <th>id</th>
        <td>{{ $message->id }}</td>
    </tr>

    <tr>
        <th>メッセージ</th>
        <td>{{ $message->content }}</td>
    </tr>
</table>

{{-- メッセージ編集ページへのリンク --}}
<a class="btn btn-neutral btn-outline" href="{{ route('messages.edit', $message->id) }}">このメッセージを編集</a>

@endsection