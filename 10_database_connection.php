<?php
//データベース接続の基本設定
// 1. データベース設定
// 設定を定数（define）にするメリット
// ① 実行中に書き換えられるリスクを防ぐ（安全性）
// ② どこからでも呼び出せ、変更時に一箇所直せば済む（管理性）
define('DB_DSN', 'mysql:host=localhost; dbname=cri_sortable; charset=utf8');
define('DB_USER', 'root');
define('DB_PASSWORD', 'root');

// 2. データベースへ接続
// try-catch：エラー（例外）が発生した際に、真っ白な画面にならず適切に処理するため
try {
    // PDOオブジェクトの作成（DBへの接続開始）
    $dbh = new PDO(DB_DSN, DB_USER, DB_PASSWORD);

    // PDOの動作ルールを設定
    // ATTR_ERRMODE: エラー発生時に「例外（Exception）」を投げるようにする。try-catchで捕まえられるようになる。
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ATTR_EMULATE_PREPARES: 擬似実行をオフ。SQLの組み立てをDB側に任せることで、SQLインジェクション等の攻撃に強くなる。
    $dbh->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // 接続失敗時の処理
    // エラーメッセージを表示し、即座にプログラムを終了（exit）させる
    echo "接続エラー: " . $e->getMessage();
    exit;
}

//実務では、上記の設定をクラス化して別のファイルに格納することが多い
//下記はその例
class Database
{
    private static $instance = null;

    public static function getConnection()
    {
        if (self::$instance === null) {
            try {
                // 実際はここも環境変数などで管理
                $dsn = 'mysql:host=localhost;dbname=cri_sortable;charset=utf8';
                self::$instance = new PDO($dsn, 'root', 'root');
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            } catch (PDOException $e) {
                exit("接続失敗: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}

//実行する際は、使用するHTMLファイルに以下のように記述
require_once 'db_connect.php'; // 接続部品を読み込む（う）
// 必要な時だけ呼び出す
$dbh = Database::getConnection();
// あとは普通にSQLを実行するだけ
$stmt = $dbh->query("SELECT * FROM sortable");

//接続用のファイルにこのような継承クラスを追加することで、
class SelectData extends Connect
{
    /* プロパティ(変数)の宣言 */
    private $sql;

    /* データベースに接続しテーブルデータを取得する メソッド(関数) */
    public function select($sql)
    {
        $items = $this->pdo()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $items;
    }
}

//呼び出す際の記述を以下のように簡略化することもできる
require_once('./Controller/Connect.php');
$select = new SelectData();
$items = $select->select("SELECT * FROM sortable");