<div class="mx-auto max-w-sm rounded-3xl bg-white p-6 text-slate-900 shadow-xl ring-1 ring-black/10">
    <p class="font-mono text-sm text-slate-600">PartialTranscript</p>
    <p class="mt-2 text-lg text-slate-600">The meeting…</p>
    <div class="my-5 flex h-12 items-center gap-1" aria-hidden="true">
        @foreach ([12, 22, 38, 26, 14, 8, 16, 32, 46, 30, 18, 8, 12, 24, 36, 20, 10, 16, 34, 44, 28, 14, 8] as $height)
            <span class="flex-1 rounded-full bg-teal-600" style="height: {{ $height }}px"></span>
        @endforeach
    </div>
    <p class="font-mono text-sm text-teal-700">FinalTranscript</p>
    <p class="mt-2 text-xl font-semibold">The meeting starts at nine.</p>
</div>
