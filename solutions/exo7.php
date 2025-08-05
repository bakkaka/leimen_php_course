<?php
$phrase = "Bienvenue sur la formation PHP !";
$mot = "formation";
if (strpos($phrase, $mot) !== false) {
    echo "Le mot '$mot' est trouvé.";
} else {
    echo "Mot introuvable.";
}
?>