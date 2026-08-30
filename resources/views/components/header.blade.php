<header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-line bg-white px-6 py-2.5">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-600 to-brand-900 text-lg text-white">⛵</div>
        <div>
            <div class="text-[17px] font-extrabold leading-tight text-brand-900">TradePilot AI</div>
            <div class="text-[11px] text-ink-500">Learn – Practice – Succeed</div>
        </div>
    </a>

    <nav class="hidden flex-1 items-center justify-center gap-1 md:flex">
        @php
            $navItems = [
                ['label' => 'Trang chủ', 'icon' => '🏠', 'route' => 'home'],
                ['label' => 'Khóa học', 'icon' => '📘', 'route' => 'courses.index'],
                ['label' => 'Bài học', 'icon' => '🎓', 'route' => 'lessons.show'],
                ['label' => 'Mô phỏng nghiệp vụ', 'icon' => '🧰', 'route' => null],
                ['label' => 'Theo dõi tiến độ', 'icon' => '📈', 'route' => null],
            ];
        @endphp
        @foreach ($navItems as $item)
            <a href="{{ $item['route'] ? '#' : '#' }}"
               class="flex items-center gap-1.5 rounded-md px-3 py-2 text-[13.5px] font-semibold text-ink-700 hover:bg-brand-50
                      {{ request()->routeIs($item['route']) ? 'bg-brand-100 text-brand-700' : '' }}">
                <span>{{ $item['icon'] }}</span>{{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="flex items-center gap-2.5">
        <div class="flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-[12.5px] font-bold text-amber-700">
            🔥 {{ number_format(auth()->user()->green_points ?? 1250) }} Green Points
        </div>
        <button class="relative flex h-9 w-9 items-center justify-center rounded-full border border-line bg-white text-ink-700">
            🔔<span class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full border border-white bg-red-500"></span>
        </button>
        <div class="flex items-center gap-2 rounded-full px-2 py-1 hover:bg-brand-50">
            <img src="{{ auth()->user()->avatar_url ?? 'https://api.dicebear.com/7.x/notionists/svg?seed=user' }}"
                 class="h-[34px] w-[34px] rounded-full bg-brand-100 object-cover" alt="">
            <div class="leading-tight">
                <div class="text-[13px] font-bold">{{ auth()->user()->name ?? 'Nguyễn Mai Anh' }}</div>
                <div class="text-[11px] text-ink-500">{{ auth()->user()->role_label ?? 'Sinh viên KĐQT' }}</div>
            </div>
        </div>
    </div>
</header>
