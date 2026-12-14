<?php
/**
 * @var string $name
 * @var array<string, mixed> $field
 * @var string $value Raw (unescaped) value.
 */
$type        = $field['type'] ?? 'text';
$id          = 'setting-' . $name;
$label       = $field['label'] ?? $name;
$hint        = $field['hint'] ?? '';
$required    = ! empty($field['required']);
$wide        = ! empty($field['wide']) || $type === 'textarea';
$rows        = max(2, (int) ($field['rows'] ?? 3));
$placeholder = $field['placeholder'] ?? '';
?><div class="<?= $wide ? 'sm:col-span-2' : '' ?>">
    <label for="<?= esc($id, 'attr') ?>" class="admin-label"><?= esc($label) ?><?php if ($required) : ?> <span class="text-ember-500">*</span><?php endif; ?></label>

    <?php if ($type === 'toggle') : ?>
        <select id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>" class="admin-input">
            <option value="1" <?= $value === '1' ? 'selected' : '' ?>>Tampilkan</option>
            <option value="0" <?= $value === '0' ? 'selected' : '' ?>>Sembunyikan</option>
        </select>
    <?php elseif ($type === 'textarea') : ?>
        <textarea id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>" rows="<?= $rows ?>" class="admin-input leading-6"<?= $required ? ' required' : '' ?>><?= esc($value) ?></textarea>
    <?php else : ?>
        <input type="<?= in_array($type, ['email', 'url'], true) ? $type : 'text' ?>" id="<?= esc($id, 'attr') ?>" name="<?= esc($name, 'attr') ?>" value="<?= esc($value, 'attr') ?>" class="admin-input"<?= $placeholder !== '' ? ' placeholder="' . esc($placeholder, 'attr') . '"' : '' ?><?= $required ? ' required' : '' ?>>
    <?php endif; ?>

    <?php if ($hint !== '') : ?>
        <p class="mt-1.5 text-[9px] leading-4 text-stone-400"><?= esc($hint) ?></p>
    <?php endif; ?>
</div>
