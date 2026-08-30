<x-layouts.app title="Khóa học — TradePilot AI">

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-brand-900">Khóa học của bạn</h1>
        <p class="mt-1 text-sm text-ink-500">Chọn một khóa học để tiếp tục lộ trình học tập.</p>
    </div>

    @if ($courses->isEmpty())
        <div class="rounded-2xl border border-line bg-white p-10 text-center shadow-card">
            <div class="mb-2 text-3xl">📭</div>
            <p class="text-sm text-ink-500">Chưa có khóa học nào. Hãy chạy seeder để nạp dữ liệu mẫu.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($courses as $course)
                @php
                    $progress = $course->progressFor(auth()->id());
                    $firstLesson = $course->lessons()->orderBy('order')->first();
                @endphp
                <div class="flex flex-col rounded-2xl border border-line bg-white p-5 shadow-card">
                    <div class="mb-3 flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-xl text-brand-700">⛵</div>
                        <div class="min-w-0">
                            <h2 class="truncate text-[15px] font-extrabold text-ink-900">{{ $course->title }}</h2>
                            <p class="text-xs text-ink-500">{{ $course->lessons_count }} bài học</p>
                        </div>
                    </div>

                    <p class="mb-4 line-clamp-2 flex-1 text-[13px] leading-relaxed text-ink-700">
                        {{ $course->description ?? 'Chưa có mô tả cho khóa học này.' }}
                    </p>

                    <div class="mb-4">
                        <div class="mb-1.5 flex justify-between text-xs text-ink-500">
                            <span>Tiến độ</span>
                            <b class="font-bold text-brand-700">{{ $progress }}%</b>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-brand-100">
                            <span class="block h-full rounded-full bg-gradient-to-r from-brand-500 to-green-500"
                                  style="width: {{ $progress }}%"></span>
                        </div>
                    </div>

                    @if ($firstLesson)
                        <a href="{{ route('lessons.show', [$course, $firstLesson]) }}"
                           class="flex items-center justify-center gap-2 rounded-[10px] bg-brand-600 py-2.5 text-[13.5px] font-bold text-white hover:bg-brand-700">
                            {{ $progress > 0 ? 'Tiếp tục học' : 'Bắt đầu học' }} →
                        </a>
                    @else
                        <span class="flex items-center justify-center gap-2 rounded-[10px] bg-ink-300 py-2.5 text-[13.5px] font-bold text-white">
                            Chưa có bài học
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</x-layouts.app>