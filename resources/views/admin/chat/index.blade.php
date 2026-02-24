@extends('layouts.app')
@section('title', 'Daftar Chat')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card bb-card">
                <div class="card-header">
                    <h5 class="mb-0">💬 Daftar Chat</h5>
                </div>

                <div class="card-body">
                    @if($chats->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($chats as $chat)
                                <a href="{{ route('admin.chat.show', $chat->user_id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $chat->user->name }}</strong>
                                        @if($chat->messages->first())
                                            <br>
                                            <small class="text-muted">
                                                {{ Str::limit($chat->messages->first()->message, 50) }}
                                                • {{ $chat->messages->first()->created_at->diffForHumans() }}
                                            </small>
                                        @endif
                                    </div>
                                    @if($chat->messages->where('is_read', false)->where('sender_type', 'user')->count() > 0)
                                        <span class="badge bg-danger rounded-pill">
                                            {{ $chat->messages->where('is_read', false)->where('sender_type', 'user')->count() }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-chat-dots fs-1 text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada chat</h6>
                            <p class="text-muted small">Chat akan muncul di sini ketika user memulai percakapan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
