@if (filled($url ?? null))
    @if (($kind ?? null) === 'pdf')
        <iframe
            src="{{ $url }}"
            title="Aperçu du PDF"
            class="w-full rounded-xl bg-white shadow-sm ring-1 ring-gray-950/10 dark:bg-gray-900 dark:ring-white/10"
            style="height: 32rem"
        ></iframe>
    @else
        <img
            src="{{ $url }}"
            alt="Aperçu"
            class="max-h-80 rounded-xl object-contain ring-1 ring-gray-950/10 dark:ring-white/10"
        >
    @endif
@endif
