<?php
//例外を設定することで、意図的にエラーを発生させることができる
function calcTax($i) {
  if(is_int($i) === false) {
    throw new Exception("数値を指定してください");
  }
  return $i * 1.1;
}

//エラーが起きても処理を続行させる記述
//失敗しても処理を続行させたい場所を"try-catch"で囲む
//try部分でエラーが起きた場合、catch部分に強制的に飛ばし、エラーメッセージとエラーが起きた場所を取得する
//この場合、数値でない「あ」が入っているecho calcTax("あ")を実行した時点でcatchに飛ぶ
//そのため、一行下のecho calcTax(1)は実行されない
//catch処理終了後のecho calcTax(2)は実行される
try {
echo calcTax("あ");
echo calcTax(1);
} catch (Exception $e) {
  echo $e->getMessage();
  echo $e->getTraceAsString();
}

echo calcTax(2);