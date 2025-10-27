<?php if(!isset($_SESSION)){ob_start();session_start();}header("Access-Control-Allow-Origin: *");
include("../lib/DataTables.php");
use	DataTables\Editor;
$Question_Where="";
if(isset($_GET['after']))$Question_Where=" where id = '{$_GET['after']}' ";
$Bot_Question=$db->sql("select * from bot_message $Question_Where ORDER BY id asc  LIMIT 1")->fetchAll();
$Bot_Question=$Bot_Question[0];
$Bot_Answers=$db->sql("select * from message_options where rel = {$Bot_Question['id']} ORDER BY id asc")->fetchAll();
$Bot_Question['answers']=$Bot_Answers;
echo json_encode($Bot_Question);

?>