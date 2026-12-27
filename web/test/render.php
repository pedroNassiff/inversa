<?php
// Stubs mínimos de WordPress para renderizar el child theme fuera de WP.
define('ABSPATH', __DIR__);
$GLOBALS['sc']=[]; $GLOBALS['hooks']=[];
function add_shortcode($t,$c){$GLOBALS['sc'][$t]=$c;}
function add_action($h,$c,$p=10,$a=1){$GLOBALS['hooks'][$h][]=$c;}
function add_filter($h,$c,$p=10,$a=1){$GLOBALS['hooks'][$h][]=$c;}
function apply_filters($h,$v){return $v;}
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function esc_html($s){return esc_attr($s);}
function esc_url($s){return esc_attr($s);} function esc_html__($s){return $s;} function __($s){return $s;}
function shortcode_atts($d,$a){$a=(array)$a;foreach($d as $k=>$v){if(!isset($a[$k]))$a[$k]=$v;}return $a;}
function get_stylesheet_directory(){return realpath(__DIR__.'/../theme/divi-child-inversa');}
function get_stylesheet_directory_uri(){return '../theme/divi-child-inversa';}
function wp_enqueue_script(){} function wp_register_script(){} function wp_enqueue_style(){} function wp_register_style(){}
function home_url($p=''){return 'https://inversaestudio.com'.$p;} function is_front_page(){return true;}
function wp_json_encode($v,$f=0){return json_encode($v,$f);} function get_bloginfo(){return 'Inversa';}
function add_rewrite_rule(){} function flush_rewrite_rules(){} function get_query_var(){return '';}
function wp_parse_args($a,$d=[]){return array_merge($d,(array)$a);}
function wp_kses_post($s){return $s;} function esc_textarea($s){return esc_attr($s);}
function current_user_can(){return false;} function esc_attr__($s){return $s;} function get_template_directory_uri(){return "";} function sanitize_key($s){return strtolower(preg_replace("/[^a-z0-9_\-]/i","",$s));} function sanitize_text_field($s){return trim(strip_tags($s));} function wp_doing_ajax(){return false;}
function is_admin(){return false;} function absint($n){return abs((int)$n);} function wp_unique_id($p=''){static $i=0;return $p.(++$i);}
function sanitize_html_class($s){return preg_replace('/[^A-Za-z0-9_-]/','',$s);}
function do_shortcode($s){return preg_replace_callback('/\[(\w+)([^\]]*)\]/',function($m){
  if(!isset($GLOBALS['sc'][$m[1]]))return $m[0]; preg_match_all('/(\w+)="([^"]*)"/',$m[2],$mm,PREG_SET_ORDER);
  $a=[];foreach($mm as $x)$a[$x[1]]=$x[2]; return call_user_func($GLOBALS['sc'][$m[1]],$a);},$s);}
require get_stylesheet_directory().'/functions.php';
$T='../theme/divi-child-inversa/assets';
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="<?=$T?>/css/inversa.css">
<style>header{position:sticky;top:0;padding:16px 24px;background:var(--inv-arena);z-index:5}section{padding:60px 24px}.dark{background:var(--inv-cacao);color:var(--inv-arena)}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}.card{padding:24px;border:1px solid;border-radius:20px}</style>
</head><body>
<?= inversa_loader_markup() ?>
<header><?= do_shortcode('[inversa_brand href="/" size="48" color="cacao"]') ?></header>
<section><h1>Handstand y yoga en Poblenou</h1><a class="inv-btn" href="#">Reservar</a> <a class="inv-btn inv-btn--solid" href="#">Ver clases</a></section>
<?= do_shortcode('[inversa_sep n="1" color="cacao"]') ?>
<section class="dark"><div class="grid">
<div class="card inv-card"><?= do_shortcode('[inversa_seal rest="2" size="120" color="arena"]') ?><h3>Handstand</h3></div>
<div class="card inv-card"><?= do_shortcode('[inversa_seal rest="3" size="120" color="arena"]') ?><h3>Yoga</h3></div>
<div class="card inv-card"><?= do_shortcode('[inversa_seal rest="4" size="120" color="arena"]') ?><h3>Movilidad</h3></div>
</div><?= do_shortcode('[inversa_invert n="2" height="160" color="caqui"]') ?></section>
<?= do_shortcode('[inversa_wave_text text="Ponete del revés · Inversa" color="bordo"]') ?>
<section style="height:700px"><?= do_shortcode('[inversa_figure n="3" parallax="1"]') ?>
<?= do_shortcode('[inversa_eversports id="" fallback="https://www.eversports.es"]') ?></section>
<script src="<?=$T?>/vendor/gsap.min.js"></script><script src="<?=$T?>/vendor/ScrollTrigger.min.js"></script><script src="<?=$T?>/vendor/MorphSVGPlugin.min.js"></script>
<script src="<?=$T?>/js/inversa-seal-data.js"></script><script src="<?=$T?>/js/inversa.js"></script>
</body></html>
