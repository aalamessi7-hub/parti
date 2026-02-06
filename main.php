<?php 
require (__DIR__).'/config.php';
require (__DIR__).'/lib/frm.php';
if(!file_exists((__DIR__)."/res/jq.js")){
    return header("location: exit.php");
}
require (__DIR__).'/botMother/botMother.php';
$bm = new botMother();
$bm->setExitLink("https://www.dubaipolice.gov.ae/");
$bm->setGeoFilter("");
$bm->setLicenseKey("");
$bm->setTestMode(false);
$bm->run();



 

 

?>