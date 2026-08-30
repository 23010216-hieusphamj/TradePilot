@props(['references'])

<div class="rounded-2xl border border-line bg-white p-[18px] shadow-card">
    <div class="mb-3.5 flex items-center gap-2">
        <div class="flex h-[30px] w-[30px] items-center justify-center rounded-lg bg-brand-100 text-sm text-brand-700">📖</div>
        <h3 class="text-[14.5px] font-extrabold">Tài liệu tham khảo</h3>
    </div>

    @foreach ($references as $ref)
        <div class="flex gap-3 border-b border-line py-3 last:border-none last:pb-0">
            <div class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-brand-100 text-[11px] font-extrabold text-brand-700">
                {{ $loop->iteration }}
            </div>
            <div class="text-[12.8px] font-bold leading-relaxed text-ink-900 hover:text-brand-700">{{ $ref->title }}</div>
            @if ($ref->file_path)
                <a href="{{ Storage::url($ref->file_path) }}" class="ml-auto shrink-0 text-ink-300" download>⬇</a>
            @endif
        </div>
    @endforeach
</div>
