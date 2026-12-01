<?php
$p = "C:/Projek_Ibnu/web_profil_kelas_rpl1/admin/contacts.php";
$s = file_get_contents($p);
$old = "               <div class=\"field\">\n                 <label for=\"value\">Nilai / Alamat</label>\n                 <input type=\"text\" id=\"value\" name=\"value\"\n                   value=\"<?php echo htmlspecialchars(\$edit_contact['value'] ?? ''); ?>\"\n                   placeholder=\"Contoh: nama@email.com\" required>\n                 <span class=\"field-hint\">Teks yang ditampilkan di website.</span>\n               </div>\n";
if (strpos($s, $old) === false) { echo "NOT FOUND\n"; exit; }
$s = str_replace($old, "", $s);
file_put_contents($p, $s);
echo "done\n";
unlink(__FILE__);
