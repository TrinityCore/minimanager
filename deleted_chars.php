<?php
require_once 'header.php'; require_once 'libs/char_lib.php'; valid_login($action_permission['read']);
$sqlc->connect($characters_db[$realm_id]['addr'], $characters_db[$realm_id]['user'], $characters_db[$realm_id]['pass'], $characters_db[$realm_id]['name']);
$q = $sqlc->query("SELECT guid, deleteInfos_Name AS dname, deleteInfos_Account AS dacc, race, gender, class, level, deleteDate FROM characters WHERE deleteInfos_Account IS NOT NULL ORDER BY deleteDate DESC LIMIT 50");
$output .= '<center><div class="top"><h1>Personajes Borrados</h1></div><table class="lined" style="width:720px"><tr><th>GUID</th><th>Nombre</th><th>Raza/Clase</th><th>Nivel</th><th>Cuenta</th><th>Borrado</th></tr>';
while ($r = $sqlc->fetch_assoc($q)) { $n = htmlspecialchars($r['dname'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); $output .= '<tr><td>'.$r['guid'].'</td><td><a href="char.php?id='.$r['guid'].'&amp;realm='.$realm_id.'">'.$n.'</a></td><td><img src="img/c_icons/'.$r['race'].'-'.$r['gender'].'.gif" alt="" /> <img src="img/c_icons/'.$r['class'].'.gif" alt="" /></td><td>'.char_get_level_color($r['level']).'</td><td><a href="user.php?action=edit_user&amp;id='.$r['dacc'].'">'.$r['dacc'].'</a></td><td>'.date('d/m/Y H:i', $r['deleteDate']).'</td></tr>'; }
$output .= '</table></center>'; require_once 'footer.php';
