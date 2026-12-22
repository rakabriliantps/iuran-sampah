@props([
'id' => 'confirm-modal',
'title' => 'Konfirmasi Tindakan',
'message' => 'Apakah Anda yakin ingin melanjutkan?',
'confirmLabel' => 'Lanjutkan',
])
@php($modalId = $id)

<dialog id="{{ $modalId }}" aria-labelledby="{{ $modalId }}-title"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#dfe8e1] bg-white p-0 shadow-[0_20px_60px_rgba(38,53,45,.20)] backdrop:bg-[#10251b]/45">
    <div class="p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#fff1f2] text-[#ba1a1a]">
                <span class="material-symbols-outlined">warning</span>
            </span>
            <div>
                <h3 id="{{ $modalId }}-title" class="text-base font-bold text-[#26352d]">{{ $title }}</h3>
                <p class="mt-1 text-sm leading-6 text-[#64716a]">{{ $message }}</p>
            </div>
        </div>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button" data-confirm-cancel="{{ $id }}" class="sipas-btn sipas-btn-secondary">Batal</button>
            <button type="button" data-confirm-submit="{{ $modalId }}" class="sipas-btn sipas-btn-danger">{{ $confirmLabel }}</button>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const modal = document.getElementById('{{ $modalId }}');
        let activeForm = null;

        document.querySelectorAll('[data-confirm-form="{{ $modalId }}"]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                activeForm = form;
                modal.showModal();
            });
        });

        document.querySelector('[data-confirm-cancel="{{ $modalId }}"]')?.addEventListener('click', () => {
            modal.close();
            activeForm = null;
        });

        document.querySelector('[data-confirm-submit="{{ $modalId }}"]')?.addEventListener('click', () => {
            if (activeForm) {
                if (typeof activeForm.reportValidity === 'function' && !activeForm.reportValidity()) {
                    modal.close();
                    activeForm = null;
                    return;
                }
                activeForm.submit();
            }
        });

        modal?.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.close();
                activeForm = null;
            }
        });
    })();
</script>