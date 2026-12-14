<?php $formErrors = session()->getFlashdata('errors') ?: []; ?>
<?php if ($formErrors) : ?>
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 text-red-500"><?= icon('alert-circle', 'h-4.5 w-4.5 shrink-0') ?></span>
            <div>
                <p class="text-[12px] font-extrabold text-red-800">Ada isian yang perlu diperbaiki</p>
                <ul class="mt-2 list-disc space-y-1 pl-4 text-[11px] text-red-700">
                    <?php foreach ($formErrors as $message) : ?>
                        <li><?= esc($message) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>
