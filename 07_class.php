<?php
//クラス
//クラスの中には変数やメソッドをまとめることができる
//クラス名は大文字で始めるようにする
//クラスの中での変数は属性、もしくはメンバ変数と呼ぶ
//privateと宣言した場合、クラス内でのみ使用可能
Class Cat {
  private $name;
  private $weight;

//publicと宣言すると、クラスの外から代入や参照ができる
//__から始まるのは、PHPが自動で実行する特殊な関数
//__constructはクラスからインスタンスが生成されたとき、真っ先に自動で実行する処理
//$thisはインスタンスのことを指し、->nameで最初に設定した属性を指定している
//引数内の$nameの部分は何でもよいが、属性名と合わせるのが無難
public function __construct($name, $weight)
 {
  $this->name = $name;
  $this->weight = $weight;
 }

 //eatが実行されたら体重が1つ増える
 public function eat($food) {
  $this->weight += 1;
  echo "体重:{$this->weight}kg";
 }


//cryが実行されたら名前を言う
 public function cry() {
  echo "私は{$this->name}だニャン！";
 }
}

//インスタンスとはクラスをnewしたもの
$cat1 = new Cat("たま", 5);
$cat2 = new Cat("みけ", 3);

//クラス内の変数やメソッドを呼び出すときはアロー -> を使う
$cat1->eat("魚"); //体重が6kgに
$cat2->eat("魚"); //体重が4kgに
$cat1->eat("魚"); //体重が7kgに