<x-layouts.app :title="$lesson->title . ' — TradePilot AI'">

    <div class="flex items-start gap-5">

        <x-sidebar-left :course="$course" :current-lesson="$lesson" />

        <main class="min-w-0 flex-1">
            {{-- Breadcrumb --}}
            <div class="mb-4 flex items-center justify-between gap-3 rounded-2xl border border-line bg-white px-4.5 py-3 shadow-card">
                <div class="flex flex-wrap items-center gap-1.5 text-xs text-ink-500">
                    <span>🏠</span><span class="text-ink-300">/</span>
                    <span>Khóa học</span><span class="text-ink-300">/</span>
                    <span>{{ $course->title }}</span><span class="text-ink-300">/</span>
                    <span class="font-bold text-brand-700">Bài {{ $lesson->section_number }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button class="flex items-center gap-1.5 rounded-md border border-line px-3 py-1.5 text-xs font-semibold hover:bg-brand-50">🔖 Đánh dấu</button>
                    @if ($previousLesson)
                        <a href="{{ route('lessons.show', [$course, $previousLesson]) }}"
                           class="flex h-[30px] w-[30px] items-center justify-center rounded-md border border-line hover:bg-brand-50">‹</a>
                    @endif
                    @if ($nextLesson)
                        <a href="{{ route('lessons.show', [$course, $nextLesson]) }}"
                           class="flex h-[30px] w-[30px] items-center justify-center rounded-md border border-line hover:bg-brand-50">›</a>
                    @endif
                </div>
            </div>

            {{-- Nội dung bài học --}}
            <div class="rounded-2xl border border-line bg-white p-7 shadow-card" x-data="{ tab: 'noidung' }">
                <h1 class="mb-2 text-[25px] font-extrabold text-brand-900">{{ $lesson->title }}</h1>
                <p class="mb-5 text-sm leading-relaxed text-ink-500">{{ $lesson->subtitle }}</p>

                <div class="mb-5 flex gap-6 border-b border-line">
                    <button @click="tab = 'noidung'" :class="tab === 'noidung' ? 'text-brand-700 border-brand-600' : 'text-ink-500 border-transparent'"
                            class="-mb-px border-b-[2.5px] pb-3 text-sm font-bold">Nội dung bài học</button>
                    <button @click="tab = 'vidu'" :class="tab === 'vidu' ? 'text-brand-700 border-brand-600' : 'text-ink-500 border-transparent'"
                            class="-mb-px border-b-[2.5px] pb-3 text-sm font-bold">Ví dụ minh họa</button>
                    <button @click="tab = 'tailieu'" :class="tab === 'tailieu' ? 'text-brand-700 border-brand-600' : 'text-ink-500 border-transparent'"
                            class="-mb-px border-b-[2.5px] pb-3 text-sm font-bold">Tài liệu tham khảo</button>
                </div>

                <div x-show="tab === 'noidung'">
                    <h2 class="mb-3 flex items-center gap-2 text-[17px] font-extrabold text-brand-900">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-brand-100 text-xs font-extrabold text-brand-700">1</span>
                        Khái niệm Incoterms
                    </h2>
                    <div class="mb-5 flex gap-3 rounded-xl border border-brand-100 bg-brand-50 p-4">
                        <div class="text-xl">💡</div>
                        <p class="text-[13.5px] leading-relaxed text-ink-700">
                            <b>Incoterms (International Commercial Terms)</b> là bộ quy tắc do Phòng Thương mại Quốc tế (ICC) ban hành,
                            quy định rõ trách nhiệm, chi phí và rủi ro giữa người mua và người bán trong các giao dịch thương mại quốc tế.
                        </p>
                    </div>

                    <h2 class="mb-3 flex items-center gap-2 text-[17px] font-extrabold text-brand-900">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-brand-100 text-xs font-extrabold text-brand-700">2</span>
                        Bảng Incoterms 2020
                    </h2>
                    <p class="mb-3 text-sm leading-relaxed text-ink-700">
                        Incoterms 2020 bao gồm 11 điều kiện giao hàng, được chia thành hai nhóm chính: nhóm dành cho vận tải đa phương thức
                        và nhóm chỉ áp dụng cho vận tải đường biển và đường thủy nội địa.
                    </p>

                    <x-incoterms-table :groups="$lesson->incotermGroups" />

                    <h2 class="mb-3 flex items-center gap-2 text-[17px] font-extrabold text-brand-900">
                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-brand-100 text-xs font-extrabold text-brand-700">3</span>
                        So sánh các điều kiện giao hàng phổ biến
                    </h2>
                    <div class="flex gap-3 rounded-xl border border-green-100 bg-green-50 p-4">
                        <div class="text-xl">⚖️</div>
                        <p class="text-[13.5px] leading-relaxed text-ink-700">
                            Việc lựa chọn điều kiện Incoterms phù hợp sẽ giúp doanh nghiệp tối ưu chi phí, kiểm soát rủi ro
                            và đáp ứng đúng yêu cầu của hợp đồng ngoại thương.
                        </p>
                    </div>
                </div>

                <div x-show="tab === 'vidu'" x-cloak class="prose max-w-none text-sm text-ink-700">
                    {!! $lesson->example_html ?? '<p>Nội dung ví dụ minh họa đang được cập nhật.</p>' !!}
                </div>

                <div x-show="tab === 'tailieu'" x-cloak class="text-sm text-ink-700">
                    <p>Danh sách tài liệu gốc và tài liệu bổ trợ cho bài học này được liệt kê ở cột bên phải.</p>
                </div>
            </div>
        </main>

        {{-- Sidebar phải --}}
        <aside class="sticky top-[78px] flex w-[320px] shrink-0 flex-col gap-[18px]">
            @livewire('notes-card', ['lesson' => $lesson])
            @livewire('quiz-card', ['lesson' => $lesson])
            <x-sidebar-right.references-card :references="$lesson->references" />
        </aside>

    </div>

</x-layouts.app>
