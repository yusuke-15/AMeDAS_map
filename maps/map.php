<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="plugin/L.Control.SlideMenu.js"></script>
    <link rel="stylesheet" href="plugin/L.Control.SlideMenu.css" />
    <script src="https://code.jquery.com/jquery-1.6.4.js"></script>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.13/css/all.css" integrity="sha384-DNOHZ68U8hZfKXOrtjWvjxusGo9WQnrNx2sqG0tfsghAvtVlRW3tvkXWZh58N9jp" crossorigin="anonymous">

    <link rel="stylesheet" href="map.css">

    <?php
    try {
        include "Errorexeption.php";
        session_start();

        /// Access-Control-Allow-Originエラーを回避する
        header("Access-Control-Allow-Origin: *");

        date_default_timezone_set('Asia/Tokyo');

        $db = new PDO('mysql:host=localhost;dbname=datokintone;charset=utf8', 'root', 'admin');

        $place_area      = array();
        $place_latitude  = array();
        $place_longitude = array();
        $wind_direction  = array();

        $mPlace = $db->prepare("SELECT * FROM m_place");
        $mWind  = $db->prepare("SELECT * FROM m_wind");

        $mPlace->execute();
        $mWind->execute();

        while ($result = $mPlace->fetch()) {
            $place_area += array($result["area_no"] => $result["area"]);
            $place_latitude += array($result["area_no"] => $result["latitude"]);
            $place_longitude += array($result["area_no"] => $result["longitude"]);
        }
        while ($result = $mWind->fetch()) {
            $wind_direction += array($result["wind_direction_no"] =>  $result["wind_direction"]);
        }

        $minusTime = 0;
        if (isset($_GET["minus"])) $minusTime = $_GET["minus"];

    } catch (Exception $e) {
        echo 'データベースに接続できませんでした。';
        $db = null;

        // エラー画面を出す方法その１（エラー画面へ遷移する）
        header("Location:error_view.php?code=" . $e->getCode() . "&class=" . get_class($e));
        // その２（オリジナルエラークラスにスローする）
        throw new OriginalException($e);
        // その３（オリジナルエラークラスのメソッドをスコープ実行する）
        OriginalException::error_show($e);
    }

    ?>
    <script>
        function init() {
            var map = L.map('mapcontainer', {
                zoomControl: false,
                zoom: 15,
                minZoom: 10,
                maxZoom: 17
            });

            var mpoint = [36.005, 139.353];

            map.setView(mpoint, 10);
            L.tileLayer('https://cyberjapandata.gsi.go.jp/xyz/std/{z}/{x}/{y}.png', {
                attribution: "<a href='http://osm.org/copyright' target='_blank'>OpenStreetMap</a>"
            }).addTo(map);

            var display = "<h1></h1>";
            var popup = L.popup();
            var wind = {};
            <?php
            foreach ($wind_direction as $key => $value) {
                echo "wind[$key] = '$value' ; ";
            }

            $minus = 0;
            $now = time() - ($minusTime * 3600);
            echo "-". $now;
            $past = date('Ymd_H', strtotime("-$minus hours", $now));
            
            while (true) {
                if ((date("H", $now) - $minus) % 3 != 0) {
                    $minus += 1;
                } else {
                    break;
                }
            }

            $url = date('Ymd_H', strtotime("-$minus hours", $now));

            $timeKey = date('YmdH', $now) . "0000";

            foreach ($place_area as $area_no => $area) {
                echo "
                    \$.getJSON('https://www.jma.go.jp/bosai/amedas/data/point/$area_no/$url.json', function(data){ 
                    var prec = `\${data[$timeKey].precipitation1h[0]}mm`;
                    var display = `<h2>降水量：`+ prec;
                    if( `\${data[$timeKey].temp}` !== 'undefined'){
                        display += `<br>気　温：\${data[$timeKey].temp[0]}℃`;
                    };
                    if( `\${data[$timeKey].temp}` !== 'undefined'){
                        var wind_no = `\${data[$timeKey].windDirection[0]}`;
                        display += '<br>風向き：' + wind[wind_no];
                    };
                    if( `\${data[$timeKey].temp}` !== 'undefined'){
                        display += `<br>風　速：\${data[$timeKey].wind[0]}m</h2>`;
                    };
                    

                    L.marker([" . $place_latitude[$area_no] . ", " . $place_longitude[$area_no] . "]).bindPopup(popup).bindTooltip('" . $area . "').addTo(map).on('click',function(e){
                        popup
                        .setContent(display)
                        .openOn(map);
                    });
                })
                ";
            }
            
            $timeStamp = '<div style="padding:0px"><ul class="cstm-slidmenu-content">';

            for( $i = 0; date("Ymd_H", strtotime("-$i hours", time())) != date('Ymd_H', strtotime("-12 hours", time())); $i++){
                $timeStamp .= '<div class="dateBox"><a href="map.php?minus='.$i. '" target="_blank"><li>' . date("Y年m月d日H時", strtotime("-$i hours", time())) . '</li></a></div>';
            }
            $timeStamp .= '</ul></div>';
            echo "var timeStamp = '$timeStamp'";
            ?>

            // Slide Menu Content Html
            var header = '<h1 class="cstm-slidmenu-header">時刻一覧</h1>';
            // SlideMenu
            var options = {
                width: '200px',
                height: '95%'
            }
            L.control.slideMenu(header + timeStamp, options).addTo(map);

            $(".leaflet-bar-part").html("<i class='fas fa-bars'></i>");
            $(".fa-bars").css("content", "black");
        }
    </script>
</head>

<body onload="init()" class="display" style="display: flex;">

    <div id="mapcontainer" style="position:absolute;top:0;left:0;right:0;bottom:0;order:5"></div>

</body>

</html>