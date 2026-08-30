<div class="rounded-2xl border border-line bg-white p-[18px] shadow-card">
    <div class="mb-3.5 flex items-center gap-2">
        <div class="flex h-[30px] w-[30px] items-center justify-center rounded-lg bg-brand-100 text-sm text-brand-700">📝</div>
        <h3 class="text-[14.5px] font-extrabold">Ghi chú của bạn</h3>
    </div>

    <textarea wire:model="content"
              placeholder="Ghi chú, câu hỏi hoặc ý tưởng..."
              class="min-h-[90px] w-full resize-y rounded-[10px] border border-line bg-brand-50 p-[11px_12px] text-[13px] focus:bg-white focus:outline-2 focus:outline-brand-500"></textarea>

    <button wire:click="save"
            class="mt-3 flex w-full items-center justify-center gap-2 rounded-[10px] bg-brand-600 py-2.5 text-[13.5px] font-bold text-white hover:bg-brand-700">
        💾 Lưu ghi chú
    </button>

    <div class="mt-2 h-[14px] text-center text-xs font-bold text-green-600"
         x-data="{ show: false }"
         x-on:note-saved.window="show = true; setTimeout(() => show = false, 2500)"
         x-show="show" x-cloak>
        Đã lưu ghi chú ✓
    </div>
</div>
