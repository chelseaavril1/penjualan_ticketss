@extends('layouts.app')
@section('title', 'Chat dengan Admin')

@section('content')
<style>
    .chat-container {
        height: 70vh;
        display: flex;
        flex-direction: column;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 15px;
        background: #f8f9fa;
    }

    .message {
        margin-bottom: 15px;
        padding: 10px 15px;
        border-radius: 18px;
        max-width: 70%;
        word-wrap: break-word;
    }

    .message.user {
        background: #007bff;
        color: white;
        margin-left: auto;
        text-align: right;
    }

    .message.admin {
        background: #e9ecef;
        color: #333;
    }

    .chat-input {
        border-top: 1px solid #dee2e6;
        padding: 15px;
        background: white;
    }

    .chat-form {
        display: flex;
        gap: 10px;
    }

    .chat-form textarea {
        flex: 1;
        border-radius: 20px;
        border: 1px solid #dee2e6;
        padding: 10px 15px;
        resize: none;
    }

    .chat-form button {
        border-radius: 20px;
        padding: 10px 20px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bb-card">
                <div class="card-header">
                    <h5 class="mb-0">💬 Chat dengan Admin</h5>
                </div>

                <div class="card-body p-0">
                    <div class="chat-container">
                        <div class="chat-messages" id="chatMessages">
                            @forelse($messages as $message)
                                <div class="message {{ $message->sender_type === 'user' ? 'user' : 'admin' }}">
                                    <strong>{{ $message->sender_type === 'admin' ? 'Admin' : $message->user->name }}:</strong><br>
                                    {{ $message->message }}
                                    <small class="d-block mt-1 opacity-75">
                                        {{ $message->created_at->format('d M H:i') }}
                                    </small>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5">
                                    Belum ada pesan. Mulai chat dengan admin!
                                </div>
                            @endforelse
                        </div>

                        <div class="chat-input">
                            <form method="POST" action="{{ route('chat.send', $chat) }}" class="chat-form">
                                @csrf
                                <textarea name="message" rows="2" placeholder="Ketik pesan Anda..." required></textarea>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Kirim
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
