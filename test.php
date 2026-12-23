<?php
class Modules {}
class Config {
    public array $module_plandalf = ['host'=>'admin.plandalf.dev','mode'=>'test','every'=>false];
    public array $enabled_modules = [];
    static function current() { static $instance; return $instance ??= new self; }
}
require 'plandalf/plandalf.php';
use plandalf\checkout\markup as M;
function check($ok) {
    if (!$ok) throw new RuntimeException('Failed at ' . debug_backtrace()[0]['line']);
}
foreach (['evil.com', 'x.plandalf.dev/path', '.plandalf.dev', '"a.plandalf.dev', 'foo..plandalf.dev'] as $bad)
    check(!M::host($bad));
check(!M::render('timer',['timer'=>'"bad']));
check(!M::render('checkout',['link'=>'x','timer'=>'<>']));
check(!M::render('embed',['link'=>'"bad']));
$test = new Plandalf;
$tag = '<!-- plandalf {"type":"checkout","link":"https://example.org/buy/course?x=2","label":"<img>","class":"<bad>"} -->';
$html = $test->markup_post_text($tag);
check(!str_contains($html,'<img') && !str_contains($html,'<bad') && str_contains($html,'present="course"'));
check(str_contains($html,'mode="test"') && !$test->end_content());
ob_start();
echo $html;
check(str_contains($test->end_content(),'async src="https://admin.plandalf.dev/') && !$test->end_content());
ob_end_clean();
check(str_contains($test->markup_page_text('<!-- plandalf {"type":"embed","link":"course"} -->'),'mount="course"'));
check(str_contains($test->markup_page_text('<!-- plandalf {"type":"timer","timer":"x","show":"bar"} -->'),'frame="bar"'));
Config::current()->module_plandalf['every'] = true;
check((new Plandalf)->end_content());
Config::current()->module_plandalf['host'] = 'evil.com';
check(!(new Plandalf)->end_content() && !$test->markup_post_text($tag));
$policy = M::policy('https-test.plandalf.dev');
check(array_map('count',array_values($policy)) === [5,5,6,2,2,5]);
check(in_array('https://hooks.stripe.com',$policy['frame-src']));
check(in_array("'unsafe-inline'",$policy['style-src-elem']));
echo "Passed\n";
