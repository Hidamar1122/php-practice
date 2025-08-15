<?php
// Q1 変数と文字列
$name = '佐藤';

echo "私の名前は「{$name}」です。";

// Q2 四則演算
$num = 5 * 4 ;
var_dump($num);
var_dump($num / 2);

// Q3 日付操作
$Time = date("Y年m月d日 H時i分s秒");
echo "現在時刻は、{$Time}です。";

// Q4 条件分岐-1 if文
$device = 'mac';
var_dump($device);

if ($device === 'mac') {
    echo'使用OSは、macです。';
}else{
    echo 'どちらでもありません。'; 
}

// Q5 条件分岐-2 三項演算子
$age = 20;
$message = ($age > 18) ?'成人です。':'未成年です。';

echo $message;

// Q6 配列
$prefecture = ['東京都','群馬県','栃木県','千葉県'];
echo "{$prefecture[2]}と{$prefecture[3]}は関東地方の都道府県です。";

// Q7 連想配列-1
$prefecture = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市'
];
foreach($prefecture as $key => $value){
    echo "{$value}\n";
}


// Q8 連想配列-2
foreach ($prefecture as $key => $value){
  if ($key === '埼玉県') {
    echo "{$key}の県庁所在地は、{$value}です。";
    break;
  }
}

// Q9 連想配列-3
$prefecture['愛知県'] = '名古屋市';
$prefecture['大阪府'] = '大阪市';

foreach ($prefecture as $key => $value)
if ($key === '愛知県' || $key === '大阪府') {
    echo "{$key}は関東地方ではありません。\n";
}else {
    echo "{$key}の県庁所在地は、{$value}です\n";
}


// Q10 関数-1
function hello($name = '金谷'){
    echo "{$name}さん、こんにちは。";
}

hello();
hello('安藤');

// Q11 関数-2
function calcTaxInPrice($price){
    return $price * 1.10;
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo "{$price}円の商品の税込価格は{$taxInPrice}円です。";

// Q12 関数とif文
function distinguishNum($num) {
    if ($num % 2 === 0) {
        return "{$num}は偶数です。";
    } else {
        return "{$num}は奇数です。";
    }
}

echo distinguishNum(1) ;
echo distinguishNum(2);

// Q13 関数とswitch文
function evaluateGrade($grade) {
    switch ($grade) {
        case 'A':
        case 'B':
            return "合格です。";
        case 'C':
            return "合格ですが追加課題があります。";
        case 'D':
            return "不合格です。";
        default:
            return "判定不明です。講師に問い合わせてください。";
    }
}

echo evaluateGrade('A') ;
echo evaluateGrade('E') ;