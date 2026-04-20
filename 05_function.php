<?php
//メソッド
//メソッドとは処理のまとまりの事
//呼び出されるまで実行されない（処理を予約する役割を持つ）
function study($lang) {
  echo "{$lang}入門<br>";
  echo "{$lang}講座<br>";
}

//メソッド呼び出し
study("PHP"); //studyの引数$langにPHPを代入する
study("Ruby"); //上から順に実行

//引数が必要ない場合は書かなくてOK
function ask () {
  echo "質問はコメント欄へ";
}

//呼び出しの際も引数は不必要
ask ();

//引数に何が入るべきか明示することもできる
//int（整数）string（文字列）bool（真偽値）array（配列）などを指定できる
function aaaaa(int $age) {
  echo $age;
}

aaaaa(20);

//複数の引数を受け取りたい場合
//引数にデフォルト値を設定することも可能
function sayAge($me="私", $age=30) {
  echo "{$me}は{$age}才です";
}

//デフォルト値が表示される
sayAge();

// 間違いやすいポイント
sayAge(null, 20);
// nullを渡すと「空」という値が渡ったことになり、デフォルト値は使われない。

//デフォルト値を使いたい場合
sayAge(age: 20); // PHP8.0以降：名前付き引数で指定する
// または
sayAge("私", 20); // デフォルト値を直接書く

//デフォルト値が指定されるのは値がない場合のみなので、以下の場合は引数が反映される
sayAge("君",20);

//returnは呼び出し側に値を返すことができる
//また、returnが読み込まれた時点で処理は強制終了する
function price($age) {
  if ($age >= 20) {
    return "大人料金";
  }
}

$res = price(20);
echo $res;

//なお、同じ関数名を2回以上定義することはできないので注意