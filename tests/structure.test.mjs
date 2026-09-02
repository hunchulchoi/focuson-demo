import test from 'node:test';
import assert from 'node:assert/strict';
import { readFile, access } from 'node:fs/promises';

const root = new URL('../', import.meta.url);
const required = [
  'docker-compose.yml',
  'wordpress/wp-content/plugins/focuson-lms-bridge/focuson-lms-bridge.php',
  'wordpress/wp-content/themes/focuson/front-page.php',
  'wordpress/wp-content/themes/focuson/page-my-courses.php',
  'wordpress/wp-content/themes/focuson/single-sfwd-courses.php',
  'wordpress/wp-content/themes/focuson/template-learning.php',
  'wordpress/wp-content/themes/focuson/templates/prototype.php',
  'wordpress/wp-content/themes/focuson/template-parts/prototype/pass-ib.html',
  'wordpress/wp-content/themes/focuson/assets/js/prototype-core.js',
  'docs/theme-structure.md',
  'docs/learndash-integration.md',
  'docs/deployment-operations.md',
];

test('required MVP deliverables exist', async () => {
  await Promise.all(required.map(file => access(new URL(file, root))));
});

test('bridge exposes LearnDash-shaped and stable FocusOn endpoints', async () => {
  const php = await readFile(new URL('wordpress/wp-content/plugins/focuson-lms-bridge/focuson-lms-bridge.php', root), 'utf8');
  for (const fragment of ['ldlms/v2', 'sfwd-courses', 'course-progress', 'focuson/v1', 'progress/complete', 'check_admin_referer']) {
    assert.ok(php.includes(fragment), `missing ${fragment}`);
  }
  assert.ok(php.includes('user_has_access'), 'missing enrollment/access guard');
  assert.ok(!php.includes('register_activation_hook'), 'plugin activation must not seed production data');
});

test('theme includes mobile and reduced motion behavior', async () => {
  const css = await readFile(new URL('wordpress/wp-content/themes/focuson/assets/css/app.css', root), 'utf8');
  assert.match(css, /@media\(max-width:640px\)/);
  assert.match(css, /prefers-reduced-motion/);
});
