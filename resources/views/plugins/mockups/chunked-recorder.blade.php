<div class="mx-auto max-w-sm rounded-3xl bg-white p-5 text-slate-900 shadow-xl ring-1 ring-black/10 sm:p-6">
    <div class="flex items-center justify-between gap-3">
        <p class="flex items-center gap-2 font-medium"><span class="size-2.5 rounded-full bg-red-600"></span>Recording</p>
        <p class="font-mono text-xl">00:32</p>
    </div>
    <div class="my-6 flex h-20 items-center gap-1">
        @foreach ([8, 14, 22, 18, 37, 59, 40, 28, 15, 10, 34, 64, 86, 52, 24, 32, 16, 12, 19, 35, 61, 80, 55, 30, 18, 9, 14, 33, 47, 68, 34, 12, 8] as $height)
            <span class="flex-1 rounded-full bg-indigo-600" style="height: {{ $height }}%"></span>
        @endforeach
    </div>
    <div class="flex gap-1.5">
        @foreach (range(1, 6) as $chunk)
            <span @class(['h-2 flex-1 rounded-full', 'bg-teal-600' => $chunk <= 5, 'bg-slate-200' => $chunk > 5])></span>
        @endforeach
    </div>
    <p class="mt-3 text-sm text-slate-600">5 of 6 chunks uploaded</p>
</div>
