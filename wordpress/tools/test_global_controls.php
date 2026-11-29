<?php
// Regression tests with isolated WordPress API doubles; no live site is modified.
define( 'ABSPATH', __DIR__ );
define( 'SEI_THEME_DIR', dirname( __DIR__ ) . '/theme/seoexpertindia' );
$items = false;
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function get_nav_menu_locations() { return array( 'primary' => 7 ); }
function wp_get_nav_menu_items( $id, $args = array() ) { return $GLOBALS['items']; }
function _wp_menu_item_classes_by_context( $items ) {}
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function check( $condition, $message ) { if ( ! $condition ) throw new RuntimeException( $message ); }
require SEI_THEME_DIR . '/inc/navigation.php';
check( count( sei_menu_tree() ) === 8, 'Empty assigned menu must expose all eight default top-level links.' );
$items = array( (object) array( 'ID' => 10, 'menu_item_parent' => 999, 'title' => 'Orphan', 'url' => '/', 'classes' => array(), 'target' => '' ) );
check( count( sei_menu_tree() ) === 8, 'Orphaned assigned menu must use the default tree.' );
$items[0]->menu_item_parent = 0;
check( sei_menu_tree()[0]['title'] === 'Orphan', 'A valid custom menu must remain editable and not be replaced.' );
$items = false;
$tree = sei_menu_tree();
$links = array_merge( ...array_map( static function ( $column ) { return $column['children']; }, $tree[2]['children'] ) );
check( count( $links ) === 29, 'Fallback Services must preserve all 29 destinations.' );
// Every footer path, including when Pro supplies the footer, calls shared controls once.
$parts = array();
function sei_render_footer() {}
function get_template_part( $part ) { $GLOBALS['parts'][] = $part; }
function wp_footer() {}
ob_start(); require SEI_THEME_DIR . '/footer.php'; ob_end_clean();
check( $parts === array( 'template-parts/sticky-controls' ), 'Global footer must render exactly one shared control template.' );
echo "5 global navigation/footer regression checks passed.\n";