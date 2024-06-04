<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <meta name="expires" content="604800">
  <meta name="format-detection" content="email=no,telephone=no,address=no">
  <title>【参考】 | 基礎カリキュラム（PHP）</title>
  <meta name="description" content="01 | 基礎カリキュラム（PHP）のdescriptionです">
</head>

<body>
  <!--
  phpはこのようにhtml（の記述）に埋め込むことができます。
  コメントアウトの仕様もhtmlファイルとなんら変わりません。

  PHPは<?php ・・・; ?>という記述を１セットとして内部に処理を書いていきます。
  処理の区切りには必ず「;」（セミコロン）を書きましょう。
-->
  <main>
    <div>

      <!-- 1.「PHP-curriculum」というテキストを表示させてください -->
      <h2><?php echo "「PHP-curriculum」"; ?></h2>

      <!-- 2.足し算、引き算、掛け算、割り算の式の結果を表示させる -->
      <p><?php echo "足し算: 10 + 5 =" . (10 + 5) . "です"; ?></p>
      <p><?php echo "引き算: 10 - 5 =" . (10 - 5) . "です"; ?></p>
      <p><?php echo "掛け算: 10 * 5 =" . (10 * 5) . "です"; ?></p>
      <p><?php echo "割り算: 10 / 5 =" . (10 / 5) . "です"; ?></p>

      <!-- 3.変数に「Hello, World!」を格納し、変数から表示させる -->
      <?php
        $greeting = "Hello, World!";
        echo "<p>$greeting</p>"; 
      ?>

      <!-- 4.変数に足し算、引き算、掛け算、割り算を格納し、変数から表示させる -->
      <?php
        $a = 10;
        $b = 5;
        $addition = $a + $b;
        $subtraction = $a - $b;
        $multiplication = $a * $b;
        $division = $a / $b;
        echo "<p>足し算の結果: $addition</p>";
        echo "<p>引き算の結果: $subtraction</p>";
        echo "<p>掛け算の結果: $multiplication</p>";
        echo "<p>割り算の結果: $division</p>"; 
      ?>

      <!-- 5.変数を定義し、定義した変数を上書きする -->
      <?php
        $variable = "初期値";
        $variable = "上書きされた値";
        echo "<p>$variable</p>"; 
      ?>

      <!-- 6.変数に変数を代入する -->
      <?php
        $var1 = "変数1の値";
        $var2 = $var1;
        echo "<p>$var2</p>";
      ?>

      <!-- 7.++を使って変数を定義し、出力前後で変数の値が変わるようにする -->
      <?php
        $num = 1;
        echo "<p>出力前: $num</p>";
        $num++;
        echo "<p>出力後: $num</p>";
      ?>

      <!-- 8.苗字と名前の変数を定義し、フルネームを出力する -->
      <?php
        $surname = "成田";
        $firstname = "明弘";
        echo "<p>$surname $firstname</p>";
        
        // <!-- 9.苗字の変数に’PHP'を加えて出力する -->
        $surname = "成田PHP";
        echo "<p>$surname $firstname</p>";
      ?>

      <!-- 10.「こんにちは！ " '今' 私は’PHP’を勉強しています”。<div></div>はHTMLのタグです。」という文字列を出力してください -->
      <?php
        echo htmlspecialchars("「こんにちは！ \" '今' 私は’PHP’を勉強しています”。<div></div>はHTMLのタグです。」");
      ?>

      <!-- 11.1~10まで数値をランダムで生成して、偶数か奇数かを判定し表示する -->
      <?php
        $random_number = rand(1, 10);
        echo "<p>ランダム数値: $random_number</p>";
        if ($random_number % 2 == 0) {
            echo "<p>$random_number は偶数です。</p>";
        } else {
            echo "<p>$random_number は奇数です。</p>";
        }
      ?>

      <!-- 12.テストの点数をランダムで生成して、成績を表示する -->
      <?php
        $score = rand(0, 100);
        echo "<p>テストの点数: $score</p>";
        if ($score == 100) {
            echo "<p>成績: 満点</p>";
        } elseif ($score >= 80) {
            echo "<p>成績: 優</p>";
        } elseif ($score >= 70) {
            echo "<p>成績: 良</p>";
        } elseif ($score >= 50) {
            echo "<p>成績: 可</p>";
        } else {
            echo "<p>成績: 不可</p>";
        }
      ?>

      <!-- 13.2教科のテストの点数をランダムで生成して合格/不合格を表示する -->
      <?php
        $score1 = rand(0, 100);
        $score2 = rand(0, 100);
        $total = $score1 + $score2;
        echo "<p>教科1の点数: $score1</p>";
        echo "<p>教科2の点数: $score2</p>";
        echo "<p>合計点数: $total</p>";

        if ($score1 >= 60 && $score2 >= 60) {
            echo "<p>合格: 両方とも60点以上</p>";
        } elseif ($total >= 130) {
            echo "<p>合格: 合計が130点以上</p>";
        } elseif ($total >= 100 && ($score1 >= 90 || $score2 >= 90)) {
            echo "<p>合格: 合計が100点以上かつどちらかが90点以上</p>";
        } else {
            echo "<p>不合格</p>";
        }
      ?>

    </div>
  </main>
</body>

</html>