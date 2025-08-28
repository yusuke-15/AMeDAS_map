<!doctype html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>ERROR</title>
    <!-- <link rel="stylesheet" href="../css/Error.css"> -->
   <style> 

  </style>
  </head>
  <body>
  
  <?php
class OriginalException extends Exception{

  function __construct(Exception $e) {
    switch (get_class($e)){
        case 'PDOException':
          $msg = "SQLエラー";
          // PDOExceptionの場合getCodeの戻り値が文字の場合がある
          switch ($e->getCode()){
            case '1045':
              $msg = 'DB接続エラー（ユーザー名エラー）';
              break;
            case '2002':
            case '2003':
              $msg = 'DB接続エラー（サーバー停止）';
              break;
            case '2005':
              $msg = 'DB接続エラー（ホストエラー）';
              break;
          }
          exit($msg.' : メンテナンスへ連絡してください<br>');
          break;
        case 'Exception':
          exit('エラー : メンテナンスへ連絡してください<br>');
          break;
        default:
            echo '予定外のエラーが発生しました。';
    }
  }

  static public function error_show(Exception $e){
    switch (get_class($e)){
      case 'PDOException':
        $msg = "SQLエラー";
        // PDOExceptionの場合getCodeの戻り値が文字の場合がある
        switch ($e->getCode()){
            case '1045':
                $msg = 'DB接続エラー（ユーザー名エラー）';
                break;
            case '2002':
            case '2003':
                $msg = 'DB接続エラー（サーバー停止）';
                break;
            case '2005':
                $msg = 'DB接続エラー（ホストエラー）';
                break;
        }
        exit($msg.' : メンテナンスへ連絡してください<br>');
        break;
      case 'Exception':
        //   $e->getMessage()
        exit('エラー : メンテナンスへ連絡してください<br>');
        break;
      default:
        echo '予定外のエラーが発生しました。';
    }
  }
}
    ?>
</body>
</html>