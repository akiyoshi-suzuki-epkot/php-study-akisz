<?php
//ifを使った条件式
//$scoreが80以下（true）の場合、「合格点です」を出力
$score = 90;
if ($score >= 80) {
  echo "合格点です";
}

//elseを入れるとfalseの場合の条件も書くことができる
$score = 70;
if ($score >= 80) {
  echo "合格点です";
} else {
  echo "失格";
}

//elseifを使うことでさらに条件を追加可能
$score = 70;
if ($score >= 80) {
  echo "合格点です";
} elseif ($score >= 70) {
  echo "惜しい";
} else {
  echo "失格";
}

//&&で2つ以上の条件を指定可能（すべて満たした場合）
$score1 = 90;
$score2 = 80;
if ($score1 >= 80 && $score2 >= 70) {
  echo "合格点です";
}

//||でOR条件を指定可能（どれか一つ満たした場合）
//すべてfalseの場合以外はtrueになる
$score1 = 90;
$score2 = 50;
if ($score1 >= 80 || $score2 >= 70) {
  echo "合格点です";
}

//if文の中にifを使うこともできる
//このような構造をネストと呼ぶ
$gender = "男";
$age = 2;
if ($gender == "男") {
  if (35 <= $age && $age <= 50) {
    echo "あなたは中年です";
  } elseif ($age > 50) {
    echo "あなたは老人です";
  } else {
    echo "ガキ";
  }
} else {
  echo "あなたは女性です";
}

//三項演算子を利用すると、If / else分をより簡略化して書けるようになる
$price = 0;
echo ($price == 0) ? "Free Download" : "¥1,500";

//上記のネスト構造になった構文もこのように書き換えることができる
//三項演算子が長くなりすぎるとバグの元になるため、条件が3つ以上ある場合は無理に三項演算子を使わないほうがいい時もある
echo ($gender == "男")
    ? ( (35 <= $age && $age <= 50) ? "あなたは中年です" : ($age > 50 ? "あなたは老人です" : "ガキ") )
    : "あなたは女性です";

//「〜ではない時」という条件も ! で行える
//主に true/false の判定で使う
$is_released = true;
if (!$is_released) {
    echo "Coming Soon...";
}

//ネストを浅くする工夫に活用可能
if ($gender !== "男") {
    echo "あなたは女性です";
} else {
    echo ($age > 50) ? "老人" : "それ以外";
}