<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>JpNormalizerのテスト</title>
<style type="text/css">
  textarea {
    width: 50%;
    height: 20em;
    box-sizing: border-box;
    margin: 0;
    padding: 10px;
    font-size: 16px;
    font-family:"ＭＳ Ｐゴシック","MS Pgothic", sans-serif;
    line-height: 1.5;
    color: #000;
    background-color: #fff;
    resize: none;
  }
  .wrap {
    display: flex;
  }
  .wrap p {
    width: 50%;
    margin: 0;
    padding: 0;
  }
  .btnbox {
    display: flex;
    gap:10px;
    margin: 0 0 10px;
    justify-content: center;
  }
  button {
    line-height: 1.2;
    border: 1px solid #000;
    padding: 10px;
    font-size: 16px;
    box-sizing: border-box;
    background-color: #000;
    color: #fff;
    cursor: pointer;
    margin-top: 10px;
    width: 12em;
  }
  button:hover {
    background-color: #333;
  }
  footer p {
    text-align: center;
  }
</style>

</head>
<body>
<form action="./sample.php" method="post">
<div class="wrap"><p>変換前テキスト</p><p>バイナリ</p></div>
<?php
require "./jpnormalizer.php";
$input = filter_input(INPUT_POST, "input");
if ($input === null || $input === false || $input === "") {
  $output = "";
  $input = 'か'."\xE3\x82\x99".'んは'."\xE3\x82\x99".'れハ'."\xE3\x82\x9A".'ン⼈羽';
} else {
  $output = JpNormalizer::normalize($input);
}
echo '<div class="wrap"><textarea name="input" id="input">'.$input.'</textarea><textarea id="inputbin" readonly></textarea></div>'.PHP_EOL;
echo '<div class="btnbox"><button type="button" id="conv">Javascriptで変換</button><button type="submit">PHPで変換</button></div></form>'.PHP_EOL;
echo '<div class="wrap"><p>変換後テキスト</p><p>バイナリ</p></div>'.PHP_EOL;
echo '<div class="wrap"><textarea id="output">'.$output.'</textarea><textarea id="outputbin" readonly></textarea></div>'.PHP_EOL;
?>
<footer><p>このページはJpNormalizerのテストです。</p></footer>
<script async src="./jpnormalizer.js"></script>
<script>
// --- 使用例 ---
document.getElementById("conv").addEventListener("click", (e) => {
  const input = document.getElementById("input").value;
  const output = jpNormalizer.normalize(input);
  document.getElementById("output").value = output;
  document.getElementById('outputbin').value = toUTF8Hex(document.getElementById('output').value);
});

function toUTF8Hex(str) {
  if (!str) return '';
  const encoder = new TextEncoder(); // UTF-8エンコーダ
  const bytes = encoder.encode(str);
  return Array.from(bytes)
    .map(b => b.toString(16).toUpperCase().padStart(2, '0'))
    .join(' ');
}
function inputHundler(e) {
  const text = e.currentTarget.value;
  const id = e.currentTarget.id+"bin";
  document.getElementById(id).value = text ? toUTF8Hex(text) : '';
}

document.getElementById('input').addEventListener('input', inputHundler);
document.getElementById('output').addEventListener('input', inputHundler);
document.getElementById('inputbin').value = toUTF8Hex(document.getElementById('input').value);
document.getElementById('outputbin').value = toUTF8Hex(document.getElementById('output').value);
</script>
</body>
</html>
