<div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-gray-900/60" onclick="closeModal()"></div>

    <div class="relative mx-auto my-6 w-full max-w-xl px-4">
        <div class="card">
            <div class="flex items-start justify-between border-b border-gray-100 px-6 py-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $message->subject }}</h2>
                    <p class="text-sm text-gray-500">{{ $message->name }} &middot; {{ $message->email }}</p>
                </div>
                <button type="button" onclick="closeModal()" class="rounded-md p-2 text-gray-400 hover:bg-gray-100" aria-label="Tutup">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="p-6">
                <p class="mb-1 text-xs text-gray-400">Dikirim {{ $message->created_at?->format('d/m/Y H:i') }}</p>
                <p class="whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $message->message }}</p>
            </div>

            <div class="flex items-center justify-between gap-2 border-t border-gray-100 px-6 py-4">
                <a href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject) }}" class="btn-secondary">Balas via Email</a>
                <button type="button" onclick="closeModal()" class="btn-primary">Tutup</button>
            </div>
        </div>
    </div>
</div>
