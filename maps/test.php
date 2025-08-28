<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width">
  <script src="https://code.jquery.com/jquery-1.6.4.js"></script>
  <title>JS Bin</title>
</head>
<body>
<div class="display"></div>
  <script>

$.getJSON('https://www.jma.go.jp/bosai/amedas/data/point/44132/20230828_18.json', function(data){
            var display = `<h1></h1><h2>降水率：${date.precipitation10m}
            <br>気　温：${date.temp}
            <br>風向き：${date.windDirection}
            <br>風　速：${date.wind}</h2>`
            $(".display").html(display);
            var popup = L.popup().setContent(com);
        // L.marker([36.105, 139.183]).bindPopup(popup).bindTooltip().addTo(map);
        });
  </script>
</body>
</html>