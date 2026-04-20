// ajaxを利用したリアルタイムでのデータ更新
// 以下のJavaScript文を基にページ更新無しでのDB更新方法について解説
// ただし、使用しているjQuery及びjQuery UIでの座標取得の方法については割愛する
<script>
    $(function() {
        $('.drag').draggable({
            containment: '#drag-area',
            cursor: 'move',
            opacity: 0.6,
            scroll: true,
            zIndex: 10,
            stop: function(event, ui) {
                let myNum = $(this).data('num');
                let myLeft = (ui.offset.left - $('#drag-area').offset().left);
                let myTop = (ui.offset.top - $('#drag-area').offset().top);
                // AJAX通信
                $.ajax({
                    type: 'POST',
                    // typeパラメーター：POSTかGETか
                    // 今回POST
                    url: 'http://localhost:8001/',
                    // urlパラメーター：飛ばす先のファイル名（今回は自分に戻ってくる）
                    // 本番・汎用環境では'./index.php'（相対パス）のように書くのがベスト
                    data: {
                        // dataパラメーター：データをphpに渡す
                        // data:{ foo:'引数', bar:'引数' }　でPHP側は $_POST['foo'] で'引数'の値を受け取る
                        id: myNum,
                        // key:valueの関係、つまりidのというkeyとそれに入れる値valueはmyNumとなる
                        // この文では上記のjQuery UIで取得した変数になる
                        left: myLeft,
                        top: myTop
                    }
                }).done(function() {
                    // ajaxの通信に成功した場合の処理
                    console.log('成功');
                }).fail(function(XMLHttpRequest, textStatus, errorThrown) {
                    // ajaxの通信に失敗した場合エラー表示
                    console.log(XMLHttpRequest.status);
                    // HTTPの世界共通の「エラー番号」を表示
                    console.log(textStatus);
                    // 人間の読みやすい形でエラーの種類を表示
                    console.log(errorThrown);
                    //ブラウザが教えてくれる、より具体的な「エラーの理由」
                });
                console.log("左: " + myLeft);
                console.log("上: " + myTop);
                //取得したデータの確認
            }
        });
    });
</script>

<?php
if (!empty($_POST['left'])) {
//inputNameがからではない時しか行われないようにする（空のデータが大量生産されるのを防ぐため）
    try {
        $sql  = 'UPDATE `sortable` SET `left_x` = :LEFT, `top_y` = :TOP WHERE `id` = :NUMBER';
        // UPDATE sortableは「sortableという名前のテーブルのデータを更新（上書き）せよ」という宣言
        // SETはテーブル内のどのカラムを上書きするかという宣言
        // この場合、left_xとtop_yの二つを上書きする
        // :LEFT、:TOPは一時的な値
        // WHEREはどの行を更新するか決める宣言 これが無いと全ての行が書き換わってしまう
        // Ajaxから送られてきた id（:NUMBER）と一致する行だけをピンポイントで書き換える

        $stmt = $dbh->prepare($sql);
        //SQLインジェクション対策

        $stmt->bindValue(':LEFT', $_POST['left'], PDO::PARAM_INT);
        $stmt->bindValue(':TOP', $_POST['top'],  PDO::PARAM_INT);
        $stmt->bindValue(':NUMBER', $_POST['id'],   PDO::PARAM_INT);
        //データを紐付け、PDO::PARAM_INTでデータを値と定義

        $stmt->execute();
        //実行
        //exitは必要なし

    } catch (PDOException $e) {
        echo $e->getMessage();
        //PDOが定義した例外に基づき、DBにアクセスできない場合はエラーメッセージを返す
    }
}
