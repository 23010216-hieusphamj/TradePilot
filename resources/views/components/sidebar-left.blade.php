@props(['course', 'currentLesson'])

<div x-data="{ collapsed: false }" :class="collapsed ? 'w-[60px]' : 'w-[280px]'" class="sticky top-[78px] shrink-0 rounded-2xl border border-line bg-white p-4 shadow-card transition-all">

    <div class="flex items-center justify-between gap-2">
        <div x-show="!collapsed" class="flex min-w-0 items-center gap-2.5">
            <div class="flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-[10px] bg-brand-100 text-[17px] text-brand-700">⛵</div>
            <div class="truncate">
                <div class="text-[14.5px] font-extrabold">Khóa học</div>
                <div class="text-xs text-ink-500">{{ $course->title }}</div>
            </div>
        </div>
        <button @click="collapsed = !collapsed" class="flex h-[26px] w-[26px] shrink-0 items-center justify-center rounded-md border border-line text-ink-500">
            <span x-text="collapsed ? '›' : '‹'"></span>
        </button>
    </div>

    <div x-show="!collapsed" class="mt-4">
        <div class="mb-1.5 flex justify-between text-xs text-ink-500">
            <span>Tiến độ khóa học</span>
            <b class="font-bold text-brand-700">{{ $course->progressFor(auth()->id()) }}%</b>
        </div>
        <div class="h-2 overflow-hidden rounded-full bg-brand-100">
            <span class="block h-full rounded-full bg-gradient-to-r from-brand-500 to-green-500"
                  style="width: {{ $course->progressFor(auth()->id()) }}%"></span>
        </div>
    </div>

    <div x-show="!collapsed" class="mt-4 flex flex-col gap-0.5">
        @foreach ($course->lessons as $lesson)
            @php
                $isCurrent = $lesson->id === $currentLesson->id;
                $isDone = auth()->check() && $lesson->completions()->where('user_id', auth()->id())->exists();
            @endphp
            <a href="{{ route('lessons.show', [$course, $lesson]) }}"
               class="flex items-center gap-2.5 rounded-md px-2 py-2 text-[13px] font-semibold text-ink-700 hover:bg-brand-50
                      {{ $isCurrent ? 'bg-brand-100 text-brand-700' : '' }}">
                <span class="flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full text-[10px]
                             {{ $isDone ? 'bg-green-500 text-white' : ($isCurrent ? 'bg-brand-500 text-white' : 'border-2 border-ink-300') }}">
                    @if ($isDone) ✓ @endif
                </span>
                {{ $lesson->section_number }}. {{ $lesson->title }}
            </a>
        @endforeach
    </div>
</div>
