JpNormalizer
=========

PDFをコピペして文字がひしゃげたりMacでファイル名をコピペしたときに濁点が分離したりするのを防ぐために康熙部首・CJK部首補助・UTF-8-MACのノーマライザーライブラリです。 
日本語だけ高速にノーマライズしたい場合にお役立ていただけるかと思います。
下記にてサンプルをご覧いただけます。文字の違いが分かりづらいのでバイナリ化したデータも表示するようにしています。
[サンプル](https://uda2.com/github/jpnormalizer_sample.php)


---------------------------------
### Javascrpt版
jpnormalizer.js をダウンロードして、HTMLファイルから読み込んで下さい。
```
<script src="./jpnormalizer.js"></script>
```

後は下記のように変更したい文字（input）を渡すと変換されます。
```
output = jpNormalizer.normalize(input);
```

---------------------------------

### PHP版
jpnormalizer.php をダウンロードして、PHPファイルから読み込んで下さい。
```
require "./jpnormalizer.php";
```

後は下記のように変更したい文字（$input）を渡すと変換されます。
```
$output = JpNormalizer::normalize($input);
```

---------------------------------

また、下記に制作経緯なんかも掲載しています。
[サンプル](https://uda2.com/blog/jpnormalizer)

