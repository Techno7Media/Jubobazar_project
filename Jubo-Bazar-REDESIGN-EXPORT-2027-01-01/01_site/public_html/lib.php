<?php
$cf=is_file(__DIR__.'/../config.php')?__DIR__.'/../config.php':__DIR__.'/config.php';$C=require $cf;
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']);session_start();
function db(){static $p;global $C;if(!$p)$p=new PDO("mysql:host={$C['host']};dbname={$C['name']};charset=utf8mb4",$C['user'],$C['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function out($d,$c=200){http_response_code($c);header('Content-Type: application/json; charset=utf-8');echo json_encode($d,JSON_UNESCAPED_UNICODE);exit;}
function fail($m,$c=400){out(['error'=>$m],$c);}
function body(){return json_decode(file_get_contents('php://input'),true)?:[];}
function me(){return $_SESSION['u']??null;}
function need($role=null){$u=me();if(!$u)fail('login',401);if($role&&$u['role']!==$role)fail('forbidden',403);return $u;}
function csrf(){if(empty($_SESSION['t']))$_SESSION['t']=bin2hex(random_bytes(16));return $_SESSION['t'];}
function post(){if($_SERVER['REQUEST_METHOD']!=='POST')fail('post',405);if(!hash_equals(csrf(),$_SERVER['HTTP_X_CSRF']??''))fail('csrf',403);}
function s($v,$n=190){$v=trim((string)$v);return function_exists('mb_substr')?mb_substr($v,0,$n):substr($v,0,$n);}
function vend(){$u=need('vendor');$s=db()->prepare('SELECT * FROM vendors WHERE user_id=?');$s->execute([$u['id']]);$v=$s->fetch();if(!$v)fail('no vendor',403);return $v;}
function coupon_calc($d,$code,$sub){$st=$d->prepare('SELECT * FROM coupons WHERE code=? AND active=1');$st->execute([$code]);$c=$st->fetch();if(!$c)return null;if($c['expires']&&$c['expires']<date('Y-m-d'))return null;if($c['max_uses']&&$c['used']>=$c['max_uses'])return null;if($sub<$c['min_order'])return null;$dc=$c['kind']==='percent'?(int)round($sub*$c['val']/100):min((int)$c['val'],$sub);return [$dc,(int)$c['id']];}
function ledger($d,$vid){$q=$d->prepare("SELECT COALESCE(SUM(i.price*i.qty),0) g,COALESCE(SUM(ROUND(i.price*i.qty*i.comm_pct/100)),0) c FROM order_items i JOIN orders o ON o.id=i.order_id WHERE i.vendor_id=? AND o.status='delivered'");$q->execute([$vid]);$r=$q->fetch();$p=$d->prepare('SELECT COALESCE(SUM(amount),0) FROM payouts WHERE vendor_id=?');$p->execute([$vid]);$paid=(int)$p->fetchColumn();$g=(int)$r['g'];$c=(int)$r['c'];return ['gross'=>$g,'comm'=>$c,'net'=>$g-$c,'paid'=>$paid,'due'=>$g-$c-$paid];}
function save_img($sub){$f=$_FILES['f']??null;if(!$f||$f['error']!==0||$f['size']>2097152)fail('size');$i=@getimagesize($f['tmp_name']);$ext=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'][$i[2]??0]??null;if(!$ext)fail('type');$dir=__DIR__."/uploads/$sub";if(!is_dir($dir)){mkdir($dir,0755,true);copy(__DIR__.'/uploads/.htaccess',"$dir/.htaccess");}$n=bin2hex(random_bytes(8)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],"$dir/$n"))fail('save',500);return "/uploads/$sub/$n";}
function ipath($x){$x=s($x,190);if($x==='')return null;return(preg_match('#^/uploads/[A-Za-z0-9_./-]+$#',$x)&&strpos($x,'..')===false)?$x:false;}
function mail_cfg(){global $C;return ['from'=>$C['mail_from']??'noreply@jubobazar.com','name'=>$C['mail_name']??'Jubo Bazar','site'=>rtrim($C['site_url']??'https://jubobazar.com','/')];}
function send_mail($to,$sub,$html){
 if(!filter_var($to,FILTER_VALIDATE_EMAIL))return false;
 $m=mail_cfg();$b='=_'.bin2hex(random_bytes(8));
 $txt=preg_replace('/[ \t]+\n/',"\n",html_entity_decode(strip_tags(preg_replace(['#<br\s*/?>#i','#</(p|div|tr|h[1-6]|li)>#i'],["\n","\n"],$html)),ENT_QUOTES|ENT_HTML5,'UTF-8'));
 $body="--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n".trim($txt)."\r\n\r\n--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n".$html."\r\n\r\n--$b--";
 $hd=implode("\r\n",['MIME-Version: 1.0','From: =?UTF-8?B?'.base64_encode($m['name']).'?= <'.$m['from'].'>','Reply-To: '.$m['from'],'Content-Type: multipart/alternative; boundary="'.$b.'"']);
 try{return @mail($to,'=?UTF-8?B?'.base64_encode($sub).'?=',$body,$hd,'-f'.$m['from']);}catch(Throwable $e){error_log('mail: '.$e->getMessage());return false;}
}
function order_mail_tpl($o,$it,$kind='new'){
 $m=mail_cfg();$e=fn($x)=>htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');
 $pays=['cod'=>'ক্যাশ অন ডেলিভারি / Cash on delivery','bkash'=>'bKash','nagad'=>'Nagad','card'=>'কার্ড / Card'];
 $sts=['new'=>'নতুন / New','confirmed'=>'নিশ্চিত / Confirmed','shipped'=>'পাঠানো হয়েছে / Shipped','delivered'=>'পৌঁছে দেওয়া হয়েছে / Delivered','cancelled'=>'বাতিল / Cancelled'];
 $ttl=['placed'=>'অর্ডার নিশ্চিত হয়েছে / Order confirmed','confirmed'=>'অর্ডার নিশ্চিত হয়েছে / Order confirmed','shipped'=>'অর্ডার পাঠানো হয়েছে / Order shipped','delivered'=>'অর্ডার পৌঁছে দেওয়া হয়েছে / Order delivered','cancelled'=>'অর্ডার বাতিল হয়েছে / Order cancelled'];
 $msg=['placed'=>'আপনার অর্ডার আমরা পেয়েছি। নিচে তার বিবরণ আছে।','confirmed'=>'আপনার অর্ডার নিশ্চিত হয়েছে। নিচে তার বিবরণ আছে।','shipped'=>'আপনার অর্ডার পাঠানো হয়েছে।','delivered'=>'আপনার অর্ডার পৌঁছে দেওয়া হয়েছে।','cancelled'=>'আপনার অর্ডার বাতিল করা হয়েছে। আগে টাকা দেওয়া থাকলে সম্পূর্ণ ফেরত দেওয়া হবে।'];
 $msgE=['placed'=>'We have received your order. Details are below.','confirmed'=>'Your order is confirmed. Details are below.','shipped'=>'Your order has been shipped.','delivered'=>'Your order has been delivered.','cancelled'=>'Your order has been cancelled. Any amount paid will be refunded.'];
 $k=in_array($kind,array_keys($msg))?$kind:'placed';$title=$ttl[$kind]??'অর্ডার আপডেট / Order update';$td='padding:6px 8px;border-bottom:1px solid #e5e7eb';
 $h='<div style="font-family:Arial,\'Hind Siliguri\',sans-serif;max-width:600px;margin:0 auto;color:#111111;font-size:15px;line-height:1.6">';
 $h.='<div style="background:#0D47A1;color:#ffffff;padding:16px 20px;border-radius:12px 12px 0 0"><div style="font-size:18px;font-weight:700">যুব বাজার · Jubo Bazar</div><div style="font-size:14px;margin-top:2px">'.$e($title).'</div></div>';
 $h.='<div style="border:1px solid #e5e7eb;border-top:0;border-radius:0 0 12px 12px;padding:16px 20px">';
 $h.='<p style="margin:0 0 6px">প্রিয় '.$e($o['name']).',</p><p style="margin:0 0 4px">'.$msg[$k].'</p><p style="margin:0 0 14px;color:#444444">'.$msgE[$k].'</p>';
 $h.='<table style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 12px"><tr><td style="'.$td.'"><b>অর্ডার আইডি / Order ID</b></td><td style="'.$td.';text-align:right"><b>#'.$e($o['code']).'</b></td></tr><tr><td style="'.$td.'">স্ট্যাটাস / Status</td><td style="'.$td.';text-align:right">'.$e($sts[$o['status']??'new']??($o['status']??'')).'</td></tr><tr><td style="'.$td.'">পেমেন্ট / Payment</td><td style="'.$td.';text-align:right">'.$e($pays[$o['pay']??'cod']??($o['pay']??'')).'</td></tr></table>';
 $h.='<table style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 10px"><tr><th style="'.$td.';text-align:left">পণ্য / Item</th><th style="'.$td.';text-align:center">সংখ্যা / Qty</th><th style="'.$td.';text-align:right">দাম / Price</th></tr>';
 $subtot=0;foreach($it as $x){$q=(int)($x['qty']??1);$p=(int)($x['price']??0);$subtot+=$q*$p;$h.='<tr><td style="'.$td.'">'.$e($x['name']??'').'</td><td style="'.$td.';text-align:center">'.$q.'</td><td style="'.$td.';text-align:right">৳'.number_format($q*$p).'</td></tr>';}
 $h.='</table><table style="width:100%;border-collapse:collapse;font-size:14px;margin:0 0 12px">';
 $h.='<tr><td style="padding:3px 0">উপমোট / Subtotal</td><td style="padding:3px 0;text-align:right">৳'.number_format($subtot).'</td></tr>';
 if((int)($o['discount']??0)>0)$h.='<tr><td style="padding:3px 0">কুপন ছাড় / Discount</td><td style="padding:3px 0;text-align:right">−৳'.number_format((int)$o['discount']).'</td></tr>';
 $h.='<tr><td style="padding:3px 0">ডেলিভারি / Delivery</td><td style="padding:3px 0;text-align:right">৳'.number_format((int)($o['delivery']??0)).'</td></tr>';
 $h.='<tr><td style="padding:6px 0;border-top:1px solid #e5e7eb"><b>মোট / Total</b></td><td style="padding:6px 0;border-top:1px solid #e5e7eb;text-align:right"><b>৳'.number_format((int)($o['total']??0)).'</b></td></tr></table>';
 $h.='<p style="margin:0 0 4px"><b>ডেলিভারি ঠিকানা / Delivery address</b></p><p style="margin:0 0 12px">'.$e($o['address']??'').'<br>'.$e($o['phone']??'').'</p>';
 $h.='<p style="margin:0 0 14px"><a href="'.$e($m['site']).'/#track" style="display:inline-block;background:#0D47A1;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:10px;font-weight:700">অর্ডার ট্র্যাক করুন / Track order</a></p>';
 $h.='<p style="margin:0;font-size:13px;color:#444444">কোনো প্রশ্ন থাকলে <a href="'.$e($m['site']).'/#contact" style="color:#0D47A1">যোগাযোগ করুন / contact us</a>।<br>যুব বাজার · Jubo Bazar · '.$e($m['site']).'</p>';
 $h.='</div></div>';
 return [($ttl[$kind]??'Order update').' — #'.$o['code'],$h];
}
function reset_mail_tpl($u,$token){
 $m=mail_cfg();$e=fn($x)=>htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');
 $link=$m['site'].'/#reset-'.$token;
 $h='<div style="font-family:Arial,\'Hind Siliguri\',sans-serif;max-width:600px;margin:0 auto;color:#111111;font-size:15px;line-height:1.6">';
 $h.='<div style="background:#0D47A1;color:#ffffff;padding:16px 20px;border-radius:12px 12px 0 0"><div style="font-size:18px;font-weight:700">যুব বাজার · Jubo Bazar</div><div style="font-size:14px;margin-top:2px">পাসওয়ার্ড রিসেট / Password reset</div></div>';
 $h.='<div style="border:1px solid #e5e7eb;border-top:0;border-radius:0 0 12px 12px;padding:16px 20px">';
 $h.='<p style="margin:0 0 6px">প্রিয় '.$e($u['name']).',</p><p style="margin:0 0 4px">আপনার অ্যাকাউন্টের পাসওয়ার্ড বদলাতে নিচের বোতামে ক্লিক করুন। লিংকটি ১ ঘণ্টা পর্যন্ত কাজ করে এবং একবারই ব্যবহার করা যায়।</p><p style="margin:0 0 14px;color:#444444">Click the button below to change your account password. The link works for 1 hour and can be used once.</p>';
 $h.='<p style="margin:0 0 14px"><a href="'.$e($link).'" style="display:inline-block;background:#0D47A1;color:#ffffff;text-decoration:none;padding:10px 18px;border-radius:10px;font-weight:700">নতুন পাসওয়ার্ড দিন / Set a new password</a></p>';
 $h.='<p style="margin:0 0 12px;font-size:13px;color:#444444">বোতামটি কাজ না করলে এই লিংক খুলুন:<br><a href="'.$e($link).'" style="color:#0D47A1;word-break:break-all">'.$e($link).'</a></p>';
 $h.='<p style="margin:0;font-size:13px;color:#444444">আপনি এই অনুরোধ করেননি? তাহলে এই ইমেইলটি ফেলে দিন। আপনার পাসওয়ার্ড বদলাবে না।<br>Did not ask for this? Ignore this email. Your password will not change.</p>';
 $h.='</div></div>';
 return ['পাসওয়ার্ড রিসেট / Password reset — Jubo Bazar',$h];
}
