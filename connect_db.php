    <?php
    function getdb(){
    $servername = "localhost";
    $username = "csv";
    $password = "csv1234";
    $db = "csv";

    $conn = mysqli_connect('localhost','root','Puls4tron','csv');
//      $conn = mysqli_connect('localhost','','','csv');

    return $conn;
//    $conn = mysqli_connect($servername, $username, $password, $db);
/*    try {

        $conn = mysqli_connect($servername, $username, $password, $db);
         //echo "Connected successfully";
        }
    catch(exception $e)
        {
        echo "Connection failed: " . $e->getMessage();
        }
        return $conn;
*/
    }
    ?>
