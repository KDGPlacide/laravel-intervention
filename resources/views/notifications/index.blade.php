@extends('layouts.app')

@section('title', 'Mes notifications')
@section('header', 'Mes notifications')

@section('content')

<div class="rounded-xl bg-white p-6 shadow-sm">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-lg font-bold text-slate-800">
                Historique des notifications
            </h3>
            <p class="text-sm text-slate-500">
                Consulte les informations concernant tes interventions.
            </p>
        </div>

        @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                @method('PATCH')

                <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Tout marquer comme lu
                </button>
            </form>
        @endif
    </div>

    @forelse($notifications as $notification)

        <div class="mb-3 rounded-lg border p-4
            {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-blue-200 bg-blue-50' }}">

            <div class="flex flex-wrap items-start justify-between gap-3">

                <div>
                    <p class="font-semibold text-slate-800">
                        {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        Référence :
                        {{ $notification->data['reference'] ?? 'Non précisée' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        {{ $notification->created_at->format('d/m/Y à H:i') }}
                    </p>

                    @if(!$notification->read_at)
                        <span class="mt-2 inline-block rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                            Non lue
                        </span>
                    @else
                        <span class="mt-2 inline-block rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-500">
                            Lue
                        </span>
                    @endif
                </div>

                @if(!$notification->read_at)
                    <form method="POST"
                        action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                            Marquer comme lue
                        </button>
                    </form>
                @endif

            </div>
        </div>

    @empty
        <p class="py-8 text-center text-slate-500">
            Tu n'as aucune notification pour le moment.
        </p>
    @endforelse

</div>

@endsection
