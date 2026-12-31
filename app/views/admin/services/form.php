<?php
$isEdit = $service !== null;
$selectedCategory = old('category_id', (string) ($service['category_id'] ?? ''));
$selectedBilling = old('billing', $service['billing'] ?? 'monthly');
$isFeatured = old('is_featured', (string) ($service['is_featured'] ?? '0')) === '1';
$isActive = old('is_active', (string) ($service['is_active'] ?? '1')) === '1';
$featuresValue = old('features', implode("\n", service_features($service ?? [])));
?>
<form method="post" action="<?= e($action) ?>" class="panel">
  <?= csrf_field() ?>

  <div class="panel__head">
    <h2><?= $isEdit ? 'Xizmat ma’lumotlari' : 'Yangi xizmat qo‘shish' ?></h2>
    <?php if ($isEdit): ?>
      <a class="link-arrow" href="/services/<?= e($service['slug']) ?>" target="_blank" rel="noopener">Saytda ko‘rish <svg aria-hidden="true"><use href="#i-arrow"></use></svg></a>
    <?php endif; ?>
  </div>

  <div class="panel__body form-grid">
    <div class="field field--full">
      <label for="svc-name">Nomi</label>
      <input class="input<?= has_error('name') ? ' input--error' : '' ?>" id="svc-name" name="name" type="text" required maxlength="120" value="<?= e(old('name', $service['name'] ?? '')) ?>">
      <?php if ($err = form_error('name')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
    </div>

    <div class="field">
      <label for="svc-category">Yo‘nalish</label>
      <select class="input<?= has_error('category_id') ? ' input--error' : '' ?>" id="svc-category" name="category_id" required>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int) $category['id'] ?>"<?= $selectedCategory === (string) $category['id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if ($err = form_error('category_id')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
    </div>

    <div class="field">
      <label for="svc-slug">URL manzil (slug)</label>
      <input class="input<?= has_error('slug') ? ' input--error' : '' ?>" id="svc-slug" name="slug" type="text" maxlength="80" pattern="[a-z0-9-]+" value="<?= e(old('slug', $service['slug'] ?? '')) ?>" placeholder="avtomatik yasaladi">
      <?php if ($err = form_error('slug')): ?>
        <p class="field__error"><?= e($err) ?></p>
      <?php else: ?>
        <p class="field__hint">Faqat lotin harflari, raqam va chiziqcha. Bo‘sh qoldirsangiz nomdan yasaladi.</p>
      <?php endif; ?>
    </div>

    <div class="field field--full">
      <label for="svc-tagline">Qisqa tavsif</label>
      <input class="input<?= has_error('tagline') ? ' input--error' : '' ?>" id="svc-tagline" name="tagline" type="text" required maxlength="180" value="<?= e(old('tagline', $service['tagline'] ?? '')) ?>">
      <?php if ($err = form_error('tagline')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
    </div>

    <div class="field field--full">
      <label for="svc-description">To‘liq tavsif</label>
      <textarea class="input<?= has_error('description') ? ' input--error' : '' ?>" id="svc-description" name="description" rows="5" required maxlength="3000"><?= e(old('description', $service['description'] ?? '')) ?></textarea>
      <?php if ($err = form_error('description')): ?><p class="field__error"><?= e($err) ?></p><?php else: ?><p class="field__hint">Bo‘sh qator bilan yangi abzats hosil bo‘ladi.</p><?php endif; ?>
    </div>

    <div class="field field--full">
      <label for="svc-features">Nimalar kiradi <span class="label-note">(har qatorda bitta band)</span></label>
      <textarea class="input<?= has_error('features') ? ' input--error' : '' ?>" id="svc-features" name="features" rows="6" required><?= e($featuresValue) ?></textarea>
      <?php if ($err = form_error('features')): ?><p class="field__error"><?= e($err) ?></p><?php else: ?><p class="field__hint">Ko‘pi bilan 12 ta band, har biri 160 belgigacha.</p><?php endif; ?>
    </div>

    <div class="field">
      <label for="svc-price">Narx (so‘m)</label>
      <input class="input<?= has_error('price') ? ' input--error' : '' ?>" id="svc-price" name="price" type="number" min="0" step="1000" required value="<?= e(old('price', (string) ($service['price'] ?? ''))) ?>">
      <?php if ($err = form_error('price')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
    </div>

    <div class="field">
      <label for="svc-billing">To‘lov turi</label>
      <select class="input<?= has_error('billing') ? ' input--error' : '' ?>" id="svc-billing" name="billing">
        <option value="monthly"<?= $selectedBilling === 'monthly' ? ' selected' : '' ?>>Oylik</option>
        <option value="once"<?= $selectedBilling === 'once' ? ' selected' : '' ?>>Bir martalik</option>
      </select>
      <?php if ($err = form_error('billing')): ?><p class="field__error"><?= e($err) ?></p><?php endif; ?>
    </div>

    <div class="field">
      <label for="svc-delivery">Muddat (kun)</label>
      <input class="input<?= has_error('delivery_days') ? ' input--error' : '' ?>" id="svc-delivery" name="delivery_days" type="number" min="1" max="180" required value="<?= e(old('delivery_days', (string) ($service['delivery_days'] ?? ''))) ?>">
      <?php if ($err = form_error('delivery_days')): ?><p class="field__error"><?= e($err) ?></p><?php else: ?><p class="field__hint">Oylik xizmatlar uchun — ishga tushirish muddati.</p><?php endif; ?>
    </div>

    <div class="field field--checks">
      <label class="check-field">
        <input type="checkbox" name="is_featured" value="1"<?= $isFeatured ? ' checked' : '' ?>>
        <span>Bosh sahifadagi “Mashhur xizmatlar”da ko‘rsatish</span>
      </label>
      <label class="check-field">
        <input type="checkbox" name="is_active" value="1"<?= $isActive ? ' checked' : '' ?>>
        <span>Katalogda faol (mijozlarga ko‘rinadi)</span>
      </label>
    </div>
  </div>

  <div class="panel__foot">
    <a class="btn btn--outline" href="/admin/services">Bekor qilish</a>
    <button class="btn btn--primary" type="submit"><?= $isEdit ? 'O‘zgarishlarni saqlash' : 'Xizmat yaratish' ?></button>
  </div>
</form>
