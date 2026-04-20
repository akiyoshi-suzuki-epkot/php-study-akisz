<?php
//接続・取得したデータベースを使用する時の記述

$sql = 'SELECT * FROM sortable';
//sqlという変数としてSQL文を定義している

$stmt = $dbh->query($sql)->fetchAll(PDO::FETCH_ASSOC);
//$stmtという変数として接続の時に作ったPDOオブジェクト（ここでは$dbh）を利用してデータを取り出す
//$stmtは「データの塊（オブジェクト）」を受け取るための変数
//ここでは続けてfetchAll()をしているので、最終的に$stmtには「配列」が入る
//queryはPDOインスタンスに変数を渡す関数 ここでは$sqlからSELECT * FROM sortableを受け取っている
//SQL文により、SQLから該当のデータを受け取る
//fetchAllは受け取ったデータをすべて配列にしてくれる関数
//PDO::FETCH_ASSOCの部分は配列を連想配列にしてくれる記述（多くの場合この記述のままでOK）
//因みにstmtはstatementの略としてよく使われる

foreach ($stmt as $result){
  echo '  <div class="drag" data-num="'.$result['id'].'" style="left:'.$result['left_x'].'px; top:'.$result['top_y'].'px;">'.PHP_EOL;
  echo '    <p><span class="name">'.$result['id'].' '.$result['name'].'</span></p>'.PHP_EOL;
  echo '  </div>'.PHP_EOL;
}
//実際に受け取ったデータを使う記述の例
//foreachで作成された連想配列を上から順にHTMLに流し込む
//$stmt（全データが詰まった配列）から、1行分を $result として取り出し、ループが終わるまで繰り返す