@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('page-title', 'Contact Messages')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-6 mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Contact Messages</h2>
        <p class="text-slate-500 mt-1">Messages received from the public contact form</p>
    </div>

    @if($messages->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8 text-center text-slate-500">
            No contact messages yet.
        </div>
    @else
        <div class="space-y-4">
            @foreach($messages as $message)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-slate-800">{{ $message->name }}</h3>
                        <span class="text-xs bg-gray-100 text-slate-600 px-2 py-1 rounded-full">
                            {{ $message->created_at->format('d M Y') }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-2">{{ $message->email }}</p>
                    <p class="text-slate-600 mt-3 whitespace-pre-line">{{ $message->message }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
