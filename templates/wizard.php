<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap" id="wpss-wrap">
  <h1>WP Screenshot — Setup</h1>

  <form id="wpss-add-form" action="<?php echo esc_url(\admin_url('admin-post.php')); ?>" method="POST" class="card">
    <h2>Add Target</h2>
    <?php wp_nonce_field('wpss_add_target'); ?>
    <input type="hidden" name="action" value="wpss_add_target" />
    <table class="form-table" role="presentation">
      <tr>
        <th scope="row"><label for="wpss-url">Page URL</label></th>
        <td><input type="url" id="wpss-url" name="absolute_url" class="regular-text" placeholder="https://example.com/" required></td>
      </tr>
      <tr>
        <th>Device</th>
        <td>
          <label><input type="radio" name="device" value="desktop" checked> Desktop</label>&nbsp;
          <label><input type="radio" name="device" value="tablet"> Tablet</label>&nbsp;
          <label><input type="radio" name="device" value="mobile"> Mobile</label>
        </td>
      </tr>
      <tr>
        <th>Full Page</th>
        <td><label><input type="checkbox" id="wpss-full" name="full_page" checked> Scroll full page</label></td>
      </tr>
      <tr>
        <th>Retention</th>
        <td><input type="number" name="retention" min="1" value="<?php echo (int) get_option('wpss_default_retention', 10); ?>"></td>
      </tr>
    </table>
    <p>
      <button id="wpss-preview-btn" class="button">Preview</button>
      <button class="button button-primary">Add Target</button>
    </p>
    <img id="wpss-preview-img" src="" alt="Preview">
  </form>

  <div class="card">
    <h2>Existing Targets</h2>
    <table class="widefat striped">
      <thead><tr><th>ID</th><th>URL</th><th>Device</th><th>Full</th><th>Retention</th><th>Last</th></tr></thead>
      <tbody>
        <?php foreach (Wpss\Targets::all() as $t): ?>
          <tr>
            <td><?php echo (int)$t->id; ?></td>
            <td><a href="<?php echo esc_url($t->absolute_url); ?>" target="_blank"><?php echo esc_html($t->absolute_url); ?></a></td>
            <td><?php echo esc_html($t->device); ?></td>
            <td><?php echo $t->full_page ? 'Yes':'No'; ?></td>
            <td><?php echo (int)$t->retention; ?></td>
            <td><?php echo esc_html($t->last_status ?: '-'); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <form method="POST" action="<?php echo esc_url(\admin_url('admin-post.php')); ?>" style="margin-top:12px">
      <?php wp_nonce_field('wpss_run_now'); ?>
      <input type="hidden" name="action" value="wpss_run_now">
      <button class="button button-secondary">Run Now</button>
    </form>
  </div>

  <div class="card">
    <h2>Renderer Settings</h2>
    <form method="post" action="options.php">
      <?php \settings_fields('wpss'); \do_settings_sections('wpss'); ?>
      <table class="form-table">
        <tr>
          <th><label for="wpss_renderer_endpoint">Endpoint</label></th>
          <td><input name="wpss_renderer_endpoint" id="wpss_renderer_endpoint" class="regular-text" value="<?php echo esc_attr(get_option('wpss_renderer_endpoint','')); ?>" placeholder="https://api.screenshot-service.com/take"></td>
        </tr>
        <tr>
          <th><label for="wpss_renderer_key">API Key</label></th>
          <td><input name="wpss_renderer_key" id="wpss_renderer_key" class="regular-text" value="<?php echo esc_attr(get_option('wpss_renderer_key','')); ?>"></td>
        </tr>
        <tr>
          <th><label for="wpss_default_retention">Default Retention</label></th>
          <td><input type="number" name="wpss_default_retention" id="wpss_default_retention" value="<?php echo (int)get_option('wpss_default_retention',10); ?>"></td>
        </tr>
      </table>
      <?php \submit_button('Save Settings'); ?>
    </form>
  </div>
</div>
