<?php

/**
 * Description                       : Traitement des appels sur les différents  endpoint [CE FICHIER EST LE POINT D'ENTRER DE TOUT LES REQUEST CLIENT]
 * @Version                          : SIDCF_DASH
 * @Author                           : YAO BESSELY SUNDAY JUNIOR : +2250709116844 besselymail@gmail.com _ POUR SYNAPSE
 * Codez en pensant que celui qui maintiendra votre code est un psychopathe qui connaît votre adresse.
 */
!session_id() ?  session_start() : null ;
require_once("app/services/utilities.php");
require_once("app/services/calendar.php");
require_once("app/services/GLOBAL.php");
require_once(getRouteFile());
return;
?>