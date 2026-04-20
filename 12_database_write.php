//データベースに受け取ったデータを書き込む処理
//以下のHTMLのフォームでデータを受け取るという前提
<html>
<body>
    <div id="input_form">
        <form action="index.php" method="POST">
        //actionで指定されたファイル（今回は index.php自身）にデータを送る
        //method POSTがあることによって、$_POSTで箱の中身を確認できる
            <input type="text" name="inputName">
            //後に$_POST['inputName']でデータを受け取るため
            <input type="submit" value="登録">
        </form>
    </div><!--/ #input_form-->
</body>
</html>


<?php
if (!empty($_POST['inputName'])) {
//inputNameがからではない時しか行われないようにする（空のデータが大量生産されるのを防ぐため）
    try {
        $sql  = 'INSERT INTO sortable(name) VALUES(:ONAMAE)';
        //sqlという変数としてSQL文を定義している
        //sortableというテーブルのnameというカラムにVALUES()内の値を追加しろという命令
        //:ONAMAEは一時的な値（関数でいう引数）

        $stmt = $dbh->prepare($sql);
        //prepareを使うことで、VALUESの内容を命令ではなくただの値として扱わせる
        //この一行があることで、SQLインジェクション（フォームにSQL命令を入力し、DBを破壊する行為）を防ぐ

        $stmt->bindValue(':ONAMAE', $_POST['inputName'], PDO::PARAM_STR);
        //bindValueで:ONAMAEにデータを紐付け、$_POSTでinputNameの中身を取得し、カラムに追加
        //PDO::PARAM_STRでデータが文字列であると定義し、命令として実行される可能性を更にシャットアウト

        $stmt->execute();
        //ここまで書いたものを実行

        header('location: http://localhost:8001/');
        //元のページへ移動（リダイレクト）させ、ブラウザの更新ボタンによる二重登録を防ぐ

        exit();
        //終了

    } catch (PDOException $e) {
        echo 'データベースにアクセスできません！' . $e->getMessage();
        //PDOが定義した例外に基づき、DBにアクセスできない場合はエラーメッセージを返す
    }
}
