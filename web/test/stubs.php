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
require get_stylesheet_directory()."/functions.php";
