<?php
ob_start();
session_start();

require('o365/Office365Service.php');

$login = false;

if(isset($_GET['token'])) {
    $_SESSION['userToken'] = $_GET['token'];
}

header("Access-Control-Allow-Origin: *");

if(!isset($_SESSION['accessToken']) || !($_SESSION['accessToken'])) {
    include("connection.php");
    $requests = array();

    $sql = "SELECT microsoft_token,microsoft_refresh_token FROM users
            WHERE token = '" . $_SESSION['userToken'] . "'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['accessToken'] = $row['microsoft_token'];
            $_SESSION['refreshToken'] = $row['microsoft_refresh_token'];
        }
    } else {
        echo "ERROR";
    }
} else {
    include("connection.php");
    $requests = array();

    $sql = "update users set microsoft_token = '".$_SESSION['accessToken']."' , 
     microsoft_refresh_token = '".$_SESSION['refreshToken']."'
     where token ='".$_SESSION['userToken']."'";

    if ($conn->query($sql) === TRUE) {
        //echo "SUCCESS";
    }
    else
    {
        echo "ERROR";
    }
    $conn->close();

    $login = true;
}


$conn->close();

//print_r($_SESSION);
if(!isset($_SESSION['accessToken']) || !($_SESSION['accessToken'])) {
        $redirectUri = "http" . (($_SERVER["HTTPS"] == "on") ? "s://" : "://") . $_SERVER["HTTP_HOST"] . "/microsoft_calendar/php-calendar-master/o365/authorize.php";
        $loginUrl = Office365Service::getLoginUrl($redirectUri);

        ?>
    <meta http-equiv="refresh" content="0;URL='<?php echo $loginUrl; ?>'" />
        <?php
} else {

    $calendarViewUrl = "https://outlook.office.com/api/v1.0/Me/events?"
        ."\$select=Subject,Start,End" // Use $select to limit the data returned
        ."&\$orderby=Start";           // Sort the results by the start time.

    $events = Office365Service::makeApiCall($_SESSION['accessToken'], "GET", $calendarViewUrl);

    while(isset($events['errorNumber']) && $events['errorNumber'] == '401')
    {
        $getNewToken = Office365Service::getTokenFromRefreshToken($_SESSION['refreshToken']);
        $events = Office365Service::makeApiCall($getNewToken['access_token'], "GET", $calendarViewUrl);

        include("connection.php");
        $requests = array();

        $sql = "update users set microsoft_token = '".$getNewToken['access_token']."' , 
        microsoft_refresh_token = '".$getNewToken['refresh_token']."'
        where token ='".$_SESSION['userToken']."'";

        if ($conn->query($sql) === TRUE) {
            //echo "SUCCESS";
        }
        else
        {
            echo "ERROR";
        }
        $conn->close();
    }

    $eventsResult = new \stdClass;
    $eventsArray = array();

    if (empty($events)) {
        $eventsResult->events = [];
        echo $eventsResult;
    } else {
        foreach ($events['value'] as $event) {

            $eventsJSON = new \stdClass;
            $eventsJSON->starts_at = $event['Start'];
            $eventsJSON->ends_at = $event['End'];;
            $eventsJSON->title = $event['Subject'];
            array_push($eventsArray, $eventsJSON);
            //break;
        }
        //print_r($events);

        $eventsResult->events = $eventsArray;

        $redirectUri = "http".(($_SERVER["HTTPS"] == "on") ? "s://" : "://").$_SERVER["HTTP_HOST"]."/calendar";
        //header("Location: ".Office365Service::getLogoutUrl($redirectUri));
        $logoutUrl = Office365Service::getLogoutUrl($redirectUri);

        $eventsResult->logoutUrl = $logoutUrl;

        echo json_encode($eventsResult);

        if(!isset($_GET['token'])) {
            session_destroy();
        }

        if($login)
            header("Location: http://employee.snapcafe.me/calendar");
    }
    //print_r($events);
}
?>

