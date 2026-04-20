<?php
//定数
//一度決めたら絶対変えられない値
#変数と違う、$が付かない
// const を使う場合
const TAX_RATE = 0.1;

// define を使う場合
define('SHIPPING_FEE', 500);

echo TAX_RATE;     // 0.1
echo SHIPPING_FEE; // 500

//constはクラス内でも使用可能、defineは不可
class Release {
    const LABEL_NAME = "DEKASUGI RECORDS"; // 定数は大文字が慣習

    public function showLabel() {
        echo self::LABEL_NAME; // クラス内部から呼ぶときは self::
    }
}
echo Release::LABEL_NAME; // クラス外部から呼ぶときは クラス名::


//defineはクラス内では使用不可な代わりに、条件に応じて値を作れるため、if構文の中に入れることができる
//逆にconstはプログラムが動く前に値を固定するため、ifの中で使用することはできない
$env = 'development'; // 本番環境ならここを 'production' に変える想定

if ($env === 'development') {
    // 開発環境用の設定
    define('BASE_URL', 'http://localhost:8080');
    define('DEBUG_MODE', true);
} else {
    // 本番環境用の設定
    define('BASE_URL', 'https://sugosugi-records.com');
    define('DEBUG_MODE', false);
}

// どこでも定数として使える
echo "接続先: " . BASE_URL;

//基本はconstで、プログラムを動かしながら値を決めたい場合はdefineを使うとよい