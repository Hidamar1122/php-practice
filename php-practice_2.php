<?php
// Q1 tic-tac問題
for($i = 1; $i <= 100; $i++){
    if ($i %4 ===0 && $i %5 ===0) {
        echo "tic-tac\n";
    }elseif ($i %4 === 0) {
        echo "tic\n";
    }elseif($i %5 === 0){
        echo "tac\n";
    }else {
        echo "$i\n";
    }
}


// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

foreach ($personalInfos as $person) {
    if ($person['name'] === 'Bさん') {
        echo "{$person['name']}の電話番号は{$person['tel']}です。";
        break; 
    }
}

foreach ($personalInfos as $index => $person) {
    $number = $index + 1;
    echo "{$number}番目の{$person['name']}のメールアドレスは{$person['mail']}で、電話番号は{$person['tel']}です。\n";
}

$ageList = [25, 30, 18];

foreach ($personalInfos as $index => $person) {
    $personalInfos[$index]['age'] = $ageList[$index];
}

var_dump($personalInfos);

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;
    
    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
        echo "学籍番号{$id}番の生徒は{$name}です。";
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}

$Yamada = new Student(120,'山田');



// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;
    
    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($aaa)
    {
        echo "{$this->studentName}は{$aaa}の授業に出席しました。学籍番号:{$this->studentId}";
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');


// Q5 定義済みクラス
$date = new DateTime();
$date->setDate(2021,3,2);
echo $date->modify('-1 months')->format('Y-m-d');


$day = new DateTime('1992-4-25');
$day2 = new DateTime('2021-3-2');
$diff = $day->diff($day2);
echo 'あの日から'.$diff->format('%a').'日経過しました。';


?>