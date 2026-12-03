@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('subtitle', 'Catatan tindakan administrator pada sistem')

@section('content')
    <div class="card overflow-hidden">
        <form method="GET" action="{{ route('admin.activity.index') }}" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
            <div class="relative w-full sm:w-auto">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas…" class="input w-full pl-9 sm:w-64">
            </div>
            <button type="submit" class="btn-secondary w-full sm:w-auto">Cari</button>
            <span class="w-full text-right text-xs text-gray-400 sm:ml-auto sm:w-auto">{{ $activities->total() }} catatan</span>
        </form>

        <div class="table-admin-wrap overflow-x-auto" tabindex="0" aria-label="Tabel log aktivitas">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Objek</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activities as $activity)
                        <tr>
                            <td data-label="Waktu" class="whitespace-nowrap text-xs text-gray-500">{{ $activity->created_at?->format('d/m/Y H:i') }}</td>
                            <td data-label="Pengguna" class="font-medium text-gray-800">{{ $activity->causer?->name ?? 'Sistem' }}</td>
                            <td data-label="Aktivitas">
                                <div class="min-w-0">
                                    @if ($activity->event && $activity->event !== $activity->description)
                                        <span class="badge bg-brand-50 text-brand-700">{{ $activity->event }}</span>
                                        <span class="ml-1">{{ $activity->description }}</span>
                                    @else
                                        {{ $activity->description }}
                                    @endif
                                </div>
                            </td>
                            <td data-label="Objek" class="text-xs text-gray-500">
                                {{ $activity->subject ? class_basename($activity->subject) . ' #' . $activity->subject_id : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td data-label="" colspan="4" class="py-12 text-center text-sm text-gray-400">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 p-4">{{ $activities->links() }}</div>
    </div>
@endsection
