<?php
//ループ処理について
//配列（リスト）を回すなら → foreach（一番よく使う）
//回数が決まっているなら → for
//条件を満たすまで続けたいなら → while

//for文
//繰り返す回数が予めわかっている場合や、繰り返す回数を指定したい場合に使用する
//以下は1976から始めて、2020になるまで、1ずつ増やしながら繰り返す処理
//++は1ずつ増やす処理、--は1ずつ減らす処理としてよく使われるので覚える
for ($i=1976; $i<=2020; $i++) {
  echo "<option>" . $i . "年</option>";
}

//$iが5より大きくなった時にループを終了する
for ($i = 0; $i < 10; $i++) {
  if ($i > 5){
    break;   /* breakでループを抜ける */
  }
  echo $i;
}

//%はあまりを表す 2で割った時のあまりが0の場合、つまり偶数の時に無視（continue）するという処理
for ($i = 0; $i < 10; $i++) {
  if ($i % 2 == 0) {  /* iを2で割った時のあまりが0の場合（2で割り切れた場合、つまり偶数！） */
    continue;   /* continueでスキップする */
  }
  echo $i;
}

//while文
//whileは前判定（最初に大きい数字が来ても、条件に合わなければ1回も表示させない）
//繰り返す回数がわからない場合や、特定条件でbreakする場合に使う（無限ループに注意）
$i = 5;            /* 初期設定 */
while ($i < 10) {  /* ① $iが 10 より小さい場合は{処理}を実行。大きくなったら(falseになったら)終了 */
  echo $i;         /* ② いまの$iをecho */
  $i++;            /* ③ いまの$iに 1 を足し、①に戻る */
}

//do〜whileは後判定（最初に大きい数字が来ても、1回は表示させる）
//$i=5の場合は1〜9までの数字が出力される
$z = 50;
do {
  echo $z;
  $z++;
} while ($z < 10);

//foreach文
//配列内のデータをループする際に使用する
//ループ処理内での変数はループ処理内でのみ有効
$arr = ["data1", "data2", "data3"];

foreach ($arr as $data) {
  echo "{$data} ";
}

//連想配列にforeachを使ったループ処理
$releases = [
  [
    "cat" => "SUI-002",
    "title" => "Hallucination from the womb",
    "artist" => "V.A."
  ],
  [
    "cat" => "SUI-001",
    "title" => "rough-textured parallel universe",
    "artist" => "V.A."
  ]
];

//$releasesから受け取ったデータを$releaseとして扱い、配列内の要素の数だけ複製する
//その際、配列内からキーに対応する要素を以下の通りに代入する
foreach ($releases as $release) {
  echo
  "cat# : {$release['cat']}<br>
  title : {$release['title']}<br>
  artist : {$release['artist']}<br>";
}

//以下のように、キー毎にforeach内の変数名を定義すること方法もある
//これを分割代入という
foreach ($releases as ["cat" => $cat, "title" => $title, "artist" => $artist]) {
  echo
  "cat# : {$cat}<br>
  title : {$title}<br>
  artist : {$artist}<br>";
}

//また、as $○○ => $○○の記法でキー名、要素をそれぞれ取得可能
//キー名がない場合はインデックスが取得される（以下はそれを利用した処理）
foreach ($releases as $index => $data) {
  echo
  "{$data['cat']}は、配列の中で{$index}番のインデックスを与えられています。<br>";
}

//ループ処理に当たって配列内にスキップしたい要素がある場合、continueを使う
foreach ($releases as $release) {
  if ($release["cat"] == "SUI-002") {
    continue;
  }
  echo
  "cat# : {$release['cat']}<br>
  title : {$release['title']}<br>
  artist : {$release['artist']}<br>";
}

//ループ処理を止めたい場合、条件に一致した場合にループを強制終了するbreakを使う
//この場合catがSUI-002の場合にbreakするようにしてあるため、何も表示されない
//目当てのデータが見つかった時に処理を切り上げる目的などで使われる
foreach ($releases as $release) {
  if ($release["cat"] == "SUI-002") {
    break;
  }
  echo
  "cat# : {$release['cat']}<br>
  title : {$release['title']}<br>
  artist : {$release['artist']}<br>";
}
