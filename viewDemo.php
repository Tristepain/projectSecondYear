<?php
// ATTENTION : cette page sert uniquement pour une démo du frontController

echo "<h1>Front Controller Demo</h1>";

echo "<p>Controller: " . htmlspecialchars($controName) . "</p>";
echo "<p>Action: " . htmlspecialchars($action) . "</p>";

if( isset($params) && !empty($params) ){
    echo "<h2>Liste des paramètres:</h2>";
    foreach( $params as $key => $value ){
        echo "<p>$key ==> $value";
    }
}

if( isset($allactions) && !empty( $allactions ) ){
    echo "<h2>Liste de toute les actions disponibles pour ce rôle:</h2>";
    foreach( $allactions as $a ){
        echo "<p>$a<p/>";
    }
}


