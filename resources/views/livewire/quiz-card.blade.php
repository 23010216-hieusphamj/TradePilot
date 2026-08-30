<div class="rounded-2xl border border-line bg-white p-[18px] shadow-card">
    <div class="mb-3.5 flex items-center gap-2">
        <div class="flex h-[30px] w-[30px] items-center justify-center rounded-lg bg-brand-100 text-sm text-brand-700">❓</div>
        <h3 class="text-[14.5px] font-extrabold">Câu hỏi trắc nghiệm</h3>
    </div>

    @if ($this->currentQuestion)
        <div class="mb-2 text-xs font-bold text-ink-500">
            Câu {{ $questionIndex + 1 }}/{{ $lesson->quizQuestions->count() }}
        </div>
        <div class="mb-4 h-1.5 overflow-hidden rounded-full bg-brand-100">
            <span class="block h-full rounded-full bg-brand-600"
                  style="width: {{ ($questionIndex + 1) / $lesson->quizQuestions->count() * 100 }}%"></span>
        </div>

        <div class="mb-3.5 text-[13.5px] font-bold leading-relaxed">{{ $this->currentQuestion->prompt }}</div>

        @foreach ($this->currentQuestion->options as $option)
            @php
                $isSelected = $selectedOptionId === $option->id;
                $showCorrect = $checked && $option->is_correct;
                $showWrong = $checked && $isSelected && ! $option->is_correct;
            @endphp
            <label wire:click="select({{ $option->id }})"
                   class="mb-2 flex cursor-pointer items-center gap-2.5 rounded-[10px] border-[1.5px] px-3 py-2.5 text-[13px] font-semibold
                          {{ $showCorrect ? 'border-green-600 bg-green-50 text-green-600' : '' }}
                          {{ $showWrong ? 'border-red-500 bg-red-50 text-red-600' : '' }}
                          {{ ! $checked && $isSelected ? 'border-brand-600 bg-brand-50 text-brand-700' : '' }}
                          {{ ! $checked && ! $isSelected ? 'border-line text-ink-700 hover:border-brand-500' : '' }}">
                <input type="radio" class="accent-brand-600" {{ $isSelected ? 'checked' : '' }} @if($checked) disabled @endif>
                {{ $option->label }}. {{ $option->text }}
            </label>
        @endforeach

        @if ($checked)
            @php $correct = $this->currentQuestion->options->firstWhere('id', $selectedOptionId)?->is_correct; @endphp
            <div class="my-2 min-h-[16px] text-[12.5px] font-bold {{ $correct ? 'text-green-600' : 'text-red-600' }}">
                {{ $correct ? 'Chính xác!' : 'Chưa đúng. Xem lại đáp án được tô xanh ở trên.' }}
            </div>
        @endif

        @if (! $checked)
            <button wire:click="check" wire:loading.attr="disabled"
                    class="mt-1 flex w-full items-center justify-center gap-2 rounded-[10px] bg-brand-600 py-2.5 text-[13.5px] font-bold text-white hover:bg-brand-700 disabled:opacity-50">
                ✓ Kiểm tra đáp án
            </button>
        @else
            <button wire:click="next"
                    class="mt-1 flex w-full items-center justify-center gap-2 rounded-[10px] bg-brand-700 py-2.5 text-[13.5px] font-bold text-white hover:bg-brand-900">
                Câu tiếp theo →
            </button>
        @endif
    @else
        <p class="text-sm text-ink-500">Chưa có câu hỏi cho bài học này.</p>
    @endif
</div>
