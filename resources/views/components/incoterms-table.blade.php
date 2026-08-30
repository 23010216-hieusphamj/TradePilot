@props(['groups'])

<table class="mb-6 w-full overflow-hidden rounded-[10px] border-separate border-spacing-0 text-[13px]">
    <thead>
        <tr>
            <th class="bg-brand-600 px-3.5 py-3 text-left text-[12.5px] font-bold text-white">Nhóm điều kiện</th>
            <th class="bg-brand-600 px-3.5 py-3 text-left text-[12.5px] font-bold text-white">Điều kiện Incoterms 2020</th>
            <th class="bg-brand-600 px-3.5 py-3 text-left text-[12.5px] font-bold text-white">Ý nghĩa chính</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($groups as $group)
            @php $bg = $group->color === 'green' ? 'bg-green-50' : 'bg-brand-50'; @endphp
            @foreach ($group->rows as $i => $row)
                <tr class="border-b border-line hover:[&>td:not(.grp)]:bg-slate-50">
                    @if ($i === 0)
                        <td rowspan="{{ $group->rows->count() }}"
                            class="grp align-top px-3.5 py-2.5 font-extrabold leading-relaxed {{ $bg }}">
                            {{ $group->name }}
                        </td>
                    @endif
                    <td class="px-3.5 py-2.5 text-ink-700">{{ $row->code }} ({{ $row->name }})</td>
                    <td class="px-3.5 py-2.5 text-ink-700">{{ $row->meaning }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
