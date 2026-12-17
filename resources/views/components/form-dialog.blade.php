@props(['id', 'title', 'submitLabel', 'action', 'method' => 'POST', 'triggerLabel' => null, 'reopen' => false, 'destructive' => false, 'showTrigger' => true])

<div data-form-dialog @class(['contents' => ! $showTrigger])>
    @if ($showTrigger)
        <button type="button" data-dialog-open aria-haspopup="dialog" aria-controls="{{ $id }}"
            @if ($triggerLabel) aria-label="{{ $triggerLabel }}" title="{{ $triggerLabel }}" @endif
            @class([
                'inline-flex cursor-pointer items-center justify-center rounded-lg text-sm font-semibold focus-visible:outline-2 focus-visible:outline-offset-2',
                'gap-2 bg-[#166dbe] px-3.5 py-2.5 text-white hover:bg-[#115b9f] focus-visible:outline-[#116cba]' => ! isset($trigger),
                'size-9 border' => isset($trigger),
                'border-[#92acc4] text-[#115b9f] hover:bg-[#eef6fc] focus-visible:outline-[#116cba]' => isset($trigger) && ! $destructive,
                'border-red-200 text-red-700 hover:bg-red-50 focus-visible:outline-red-700' => isset($trigger) && $destructive,
            ])>
            @if (isset($trigger))
                {{ $trigger }}
            @else
                <span class="text-lg leading-none" aria-hidden="true">+</span>
                {{ $title }}
            @endif
        </button>
    @endif

    <dialog id="{{ $id }}" aria-labelledby="{{ $id }}-title" @if ($reopen) data-open-on-load @endif
        class="fixed inset-0 m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-y-auto overscroll-contain rounded-xl border border-[#a8d2ed] bg-[#fefefe] p-5 text-[#081e41] shadow-lg backdrop:bg-[#081e41]/40 sm:p-6">
        <h2 id="{{ $id }}-title" class="mb-4 text-xl font-bold">{{ $title }}</h2>

        <form method="POST" action="{{ $action }}" class="flex flex-col gap-4">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif
            {{ $slot }}

            <div class="mt-1 flex flex-wrap justify-end gap-2 border-t border-[#c5d9eb] pt-4">
                <button type="button" data-dialog-close
                    class="cursor-pointer rounded-lg border border-[#92acc4] px-3.5 py-2 text-sm font-semibold hover:bg-[#eef6fc] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#116cba]">Batal</button>
                <button type="submit"
                    @class([
                        'cursor-pointer rounded-lg px-3.5 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 disabled:cursor-wait disabled:opacity-60',
                        'bg-[#166dbe] hover:bg-[#115b9f] focus-visible:outline-[#116cba]' => ! $destructive,
                        'bg-red-700 hover:bg-red-800 focus-visible:outline-red-700' => $destructive,
                    ])>{{ $submitLabel }}</button>
            </div>
        </form>
    </dialog>
</div>
