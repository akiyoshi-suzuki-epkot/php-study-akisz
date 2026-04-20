<?php
//継承
//一部の要素だけ違うクラスを作るとき、全てコピペすると煩雑になる
//extendsを使うことで親要素から子要素に要素を継承しながら、要素を変えたり追加することができる
Class Animal
{
//通常クラスではクラス内でのみ使う属性には private を使用したが、子要素に使用させたい場合は protected にする
  protected $name;
  protected $weight;

  public function __construct($name, $weight)
  {
    $this->name = $name;
    $this->weight = $weight;
  }

  public function eat($food)
  {
    $this->weight += 1;
    echo "体重:{$this->weight}kg";
  }
}

//Animalから要素を継承した子要素Cat
Class Cat extends Animal
{
//鳴き方はニャン
  public function cry()
  {
    echo "私は{$this->name}だニャン！";
  }
}

//Animalから要素を継承した子要素Dog
Class Dog extends Animal
{
//鳴き方はワン
  public function cry()
  {
    echo "私は{$this->name}だワン！";
  }
//Dogの方だけ体重の増加率を上げている
//このような上書きも可能、親要素の方には影響しない
  public function eat($food)
  {
    $this->weight += 2;
    echo "体重:{$this->weight}kg";
  }
}

//実際にインスタンスを作ってみる
$cat = new Cat("たま", 5);
$dog = new Dog("ポチ", 10);

$cat->cry();  // 私はたまだニャン！
$cat->eat("魚"); // 体重:6kg（親の +1 が動く）

$dog->cry();  // 私はポチだワン！
$dog->eat("肉"); // 体重:12kg（独自の +2 が動く）