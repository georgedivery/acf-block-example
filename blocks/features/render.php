<?php
$block_id = !empty($block['anchor']) ? $block['anchor'] : ($block['id'] ?? '');

$title = get_field('section_title') ?: '';
$desc  = get_field('section_description') ?: '';

$variant = get_field('variant') ?: 'default';       // default | highlighted
$columns = get_field('columns') ?: '3';             // 2 | 3 | 4

$variant_class = 'afs-features--variant-' . preg_replace('/[^a-z0-9_-]/i', '', $variant);
$cols_class    = 'afs-features--cols-' . preg_replace('/[^0-9]/', '', (string)$columns);

$wrapper_attrs = get_block_wrapper_attributes([
    'class' => trim("afs-features {$variant_class} {$cols_class}")
]);

$items = get_field('features');
?>

<section <?php echo $wrapper_attrs; ?> <?php echo $block_id ? 'id="' . esc_attr($block_id) . '"' : ''; ?>>
  <div class="afs-features__inner">

    <?php if ($title !== '' || $desc !== ''): ?>
      <header class="afs-features__header">
        <?php if ($title !== ''): ?>
          <h2 class="afs-features__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>

        <?php if ($desc !== ''): ?>
          <p class="afs-features__desc"><?php echo esc_html($desc); ?></p>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <?php if (!empty($items) && is_array($items)): ?>
      <div class="afs-features__grid">
        <?php foreach ($items as $item): ?>
          <?php
          $item_title = $item['feature_title'] ?? '';
          $item_text  = $item['feature_text'] ?? '';
          $icon       = $item['feature_icon'] ?? null; // image field (array or id)

          $icon_html = '';
          if (is_array($icon) && !empty($icon['ID'])) {
              $icon_html = wp_get_attachment_image((int)$icon['ID'], 'thumbnail', false, ['class' => 'afs-features__icon']);
          } elseif (is_numeric($icon)) {
              $icon_html = wp_get_attachment_image((int)$icon, 'thumbnail', false, ['class' => 'afs-features__icon']);
          }
          ?>

          <article class="afs-features__item">
            <?php if ($icon_html): ?>
              <div class="afs-features__iconwrap">
                <?php echo $icon_html; ?>
              </div>
            <?php endif; ?>

            <?php if ($item_title !== ''): ?>
              <h3 class="afs-features__itemtitle"><?php echo esc_html($item_title); ?></h3>
            <?php endif; ?>

            <?php if ($item_text !== ''): ?>
              <p class="afs-features__itemtext"><?php echo esc_html($item_text); ?></p>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>
