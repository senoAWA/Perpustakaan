@extends('layout.index')
@section('content')
@section('page_title', 'Notifikasi')
@section('title', 'Notifikasi')
<div class="min-h-screen bg-slate-50 p-4 md:p-8">
    <div class=" bg-white rounded-2xl shadow-sm border border-slate-200">
        
        <div class="p-6 border-b flex items-center justify-between">
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <i class="ph-fill ph-bell text-amber-500"></i> Notifikasi
            </h1>
            <form action="/update-notif/{{ Auth::user()->Anggota->id }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="text-sm font-semibold text-blue-600 hover:underline flex items-center gap-1">
                    <i class="ph ph-checks text-lg"></i> Tandai semua dibaca
                </button>
            </form>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($notifikasi as $notif)
            <div 
                onclick="handleRead('{{ $notif->id }}', this)"
                @class([
                    'p-6 flex gap-4 cursor-pointer transition relative',
                    'bg-white' => $notif->status == 'unread',
                    'bg-slate-50 opacity-60' => $notif->status == 'read'
                ])>
                
                <div class="flex-shrink-0 w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center">
                    <i class="ph ph-envelope-open text-xl text-slate-500"></i>
                </div>

                <div class="flex-1">
                    <p @class([
                        'text-sm text-slate-900',
                        'font-bold' => $notif->status == 'unread',
                        'font-normal' => $notif->status == 'read'
                    ])>
                        {{ $notif->message }}
                    </p>
                    <span class="text-xs text-slate-400">{{ $notif->created_at->diffForHumans() }}</span>
                </div>

                @if($notif->status == 'unread')
                <div class="w-2 h-2 bg-blue-500 rounded-full absolute right-6 top-1/2 -translate-y-1/2"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection