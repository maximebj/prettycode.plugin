<div class="wp-block-prettycode-code <?php echo esc_attr($align); ?> <?php echo esc_attr($customClass); ?>">
  <header class="prettycode-header">
    <div class="prettycode-lang is-lang-<?php echo esc_attr($lang_slug); ?>">
      <?php echo esc_attr($lang_label); ?>
    </div>
    <div class="prettycode-file">
      <?php echo esc_html($file); ?>
    </div>
  </header>
  <div class="prettycode-editor">
    <script type="application/json" class="prettycode-data"><?php
    # The JSON goes through the "the_content" filters, which would alter the code:
    # wptexturize() turns & into &#038; inside anything looking like a <tag>, and do_shortcode() runs [shortcodes].
    # So & < > and [ are written as \uXXXX sequences, which JSON.parse() restores as is.
    # "[" can only come from strings here, as the data has no nested array.
    echo str_replace('[', '\u005b', wp_json_encode([
      'source'    => $source,
      'mode'      => $lang_mode,
      'theme'     => $theme,
      'showLines' => (bool) $showLines,
      'startLine' => (int) $startLine,
      'wrapLines' => (bool) $wrapLines,
    ], JSON_HEX_TAG | JSON_HEX_AMP)); ?></script>
  </div>
</div>
