<?php
$motDePasseEnClair = '1234'; // ici tu mets le mot de passe que tu veux
$hash = password_hash($motDePasseEnClair, PASSWORD_DEFAULT);
echo "Mot de passe : $motDePasseEnClair<br>";
echo "Hash généré : <br><textarea cols='100' rows='2'>$hash</textarea>";
