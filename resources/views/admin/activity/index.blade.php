@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('subtitle', 'Catatan tindakan administrator pada sistem')

@section('content')
    <div class="card overflow-hidden">
        <form method="GET" action="{{ route('admin.activity.index') }}" class="flex flex-wrap items-center gap-2 border-b border-gray-100 p-4">
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-gray-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas…" class="input w-64 pl-9">
            </div>
            <button type="submit" class="btn-secondary">Cari</button>
            <span class="ml-auto text-xs text-gray-400">{{ $activities->total() }} catatan</span>
        </form>

        <div class="overflow-x-auto">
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
                            <td class="whitespace-nowrap text-xs text-gray-500">{{ $activity->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="font-medium text-gray-800">{{ $activity->causer?->name ?? 'Sistem' }}</td>
                            <td>
                                <span class="badge bg-brand-50 text-brand-700">{{ $activity->event ?? 'update' }}</span>
                                <span class="ml-1">{{ $activity->description }}</span>
                            </td>
                            <td class="text-xs text-gray-500">
                                {{ $activity->subject ? class_basename($activity->subject) . ' #' . $activity->subject_id : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-12 text-center text-sm text-gray-400">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 p-4">{{ $activities->links() }}</div>
    </div>
@endsection
