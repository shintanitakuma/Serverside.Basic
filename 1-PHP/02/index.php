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

      <?php
        $shinsengumi = [
          "first" => [
            "captain" => "沖田 総司",
            "member" => [
              "室 宅之助" => [
                "age" => 20,
                "from" => "備中国上房郡",
                "position" => "伍長",
                "hobby" => "志士狩り"
              ],
              "村山 謙吉" => [
                "age" => 23,
                "from" => "和泉岸和田",
                "position" => "平隊士",
                "hobby" => "剣道"
              ],
            ],
          ],
          "second" => [
            "captain" => "永倉 新八",
            "member" => [
              "赤羽 音吉" => [
                "age" => 21,
                "from" => "越後",
                "position" => "広報",
                "hobby" => "youtubeに日々の活動を上げること"
              ],
              "馬越 三郎" => [
                "age" => 25,
                "from" => "阿波",
                "position" => "剣術師範",
                "hobby" => "団子屋巡り"
              ],
            ],
          ],
          "third" => [
            "captain" => "齋藤 一",
            "member" => [
              "荒木 信太郎" => [
                "age" => 22,
                "from" => "伊勢桑名",
                "position" => "勘定方",
                "hobby" => "旅行"
              ],
              "阿部 隼太" => [
                "age" => 18,
                "from" => "武蔵八王子",
                "position" => "平隊士",
                "hobby" => "マラソン"
              ],
            ],
          ],
        ];

        // 4番隊を追加
        $shinsengumi["fourth"] = [
          "captain" => "松本 人志",
          "member" => [
            "鈴木 一郎" => [
              "age" => 30,
              "from" => "葛飾",
              "position" => "副長",
              "hobby" => "読書"
            ],
            "鈴木 二郎" => [
              "age" => 28,
              "from" => "江戸川",
              "position" => "医師",
              "hobby" => "釣り"
            ],
            "鈴木 三郎" => [
              "age" => 27,
              "from" => "江東",
              "position" => "会計",
              "hobby" => "書道"
            ],
            "鈴木 四郎" => [
              "age" => 26,
              "from" => "墨田",
              "position" => "平隊士",
              "hobby" => "歌舞伎"
            ],
          ],
        ];

        // 4番隊の3番目の隊士の趣味を出力
        echo "4番隊の3番目の隊士の趣味: " . $shinsengumi["fourth"]["member"]["鈴木 三郎"]["hobby"] . "\n";

        echo '<br>';

        // 3番隊を分離し、新たに$goryoejiという配列に格納
        $goryoeji = $shinsengumi["third"];

        // $goryoeji配列の先頭に「伊東 甲子太郎」を「captain」というkeyで追加
        $goryoeji["captain"] = "伊東 甲子太郎";

        echo('<pre>');
        var_dump($goryoeji);
        echo('</pre>');

      ?>

    </div>
  </main>
</body>

</html>