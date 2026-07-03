<?php
//----------------------------------
//------------ Flexisite -----------
//- Christian DEWAELE - 11/04/2025 -
//- Christian DEWAELE - 11/04/2025 -
//- contact : flexisite@gmail.com  -
//----------------------------------

// --- Poll Result ---

//if (isset($_GET['exit_page'])) { $exit_page = $_GET['exit_page']; } else { $exit_page ="binh-chon.html?msg='.$msg.'"; }


if ($lg == "vi") { $page_produit = "$lg/binh-chon-ket-qua.html"; }
elseif ($lg =="en") { $page_produit = "$lg/binh-chon-ket-qua.html"; }
else { $page_produit = "$lg/binh-chon-ket-qua.html";}

if ($lg == "vi") { $page_devis = ""; }
elseif ($lg =="en") { $page_devis = ".html"; }
else { $page_devis = "#.html"; }

//$date = new DateTime();
//$date_mysql = $date->format('Y-m-d');
//$date_fr = $date->format('d/m/Y');

if (isset($_GET['pag'])) { $pag = $_GET['pag']; } else { $pag ="1"; }
// choix de l'affichage : en ligne ou grille	
if (isset($_GET['s'])) { $style = $_GET['s']; } else { $style = "style_2"; } 
// choix de l'affichage en fonction de l'ordre de trie
if (isset($_GET['o'])) { $order = $_GET['o']; } else { $order = "date_modif"; }
$ord = "DESC";
if ( $order == "price" ) { $ord = "ASC"; $order = "price"; }
if ( $order == "titre" ) { $ord = "ASC"; } 
if ( $order == "price2" ) { $order = "price"; }

// choix de l'affichage en fonction de la catégorie pour la requete 
if (isset($_POST['cat']) AND $_POST['cat'] !="") { $r_cat = "AND cat_id= ".$_POST['cat'].""; $cat_id = "cat=".$_POST['cat']."&"; } else { $r_cat = ""; $cat_id = "";}
if (isset($_GET['cat']) AND $r_cat =="") { 
	$r_cat = "AND cat_id= ".$_GET['cat'].""; $cat_id = "cat=".$_GET['cat']."&";
	if ($_GET['cat'] == "promo") { $r_cat = "AND promo> 0"; $cat_titre="Promotion "; }
 }

if (isset($_POST['prov']) AND $_POST['prov'] !="") { $prov = $_POST['prov']; }
if (isset($_GET['prov']) ) { $prov = $_GET['prov']; $r_cat = $r_cat." AND prov_id = $prov"; }

// choix en fonction du prix
if (isset($_GET['price']) AND $_GET['price'] !="") {
	$price =  $_GET['price'];
	$price1 = intval(substr($price,0,5))*100000;
	$price2 = intval(substr($price,6,5))*100000;
	//echo "price 1 : $price1 and price2 : $price2";
	if ($price2 == "99999") { $price2 = 999999999999999; }
	$r_cat = " AND (price >= $price1 AND  price <= $price2)"; 
}
// choix en fonction de la marque
$br="";
if (isset($_GET['br']) AND $_GET['br']!="") {
	$br =  $_GET['br'];
	$r_cat .= " AND brand = \"$br\"";
}
// requet en cas de recherche sur un mot
$search="";
if (isset ($_GET['search'])) {
	$search =  $_GET['search'];
	$r_cat .= " AND titre LIKE \"%$search%\"";
}

    // Récupérer les magasins
    $sqlMagasins = $bdd->query('SELECT art_id, titre FROM flex_shop_art WHERE page_id = 403 '.$r_cat.' ');
    $magasins = [];
    while($row = $sqlMagasins->fetch(PDO::FETCH_ASSOC)) {
        $magasins[$row["art_id"]] = $row["titre"];
    }

// affichage de la base de donnée "flex_page"
$reponse = $bdd->query('SELECT keywords,description,titre FROM flex_pages WHERE page_id='.$page.' ');

// On affiche chaque entrée une à une
while ($donnees = $reponse->fetch())
	{
		$page_keywords['fr'] = $page_keywords['en'] = $page_keywords['vi'] = $donnees['keywords'] ; 
		$page_description['vi'] = $page_description['en'] = $page_description['fr'] =  $donnees['description'];
		$page_title['fr'] =	$page_title['en'] = $page_title['vi'] = $donnees['titre'];
	}

// affichage de la base de donnée "flex_articles" changement flex_shop_art
// req combien d'article total pour cette page ?
$reponse = $bdd->query('SELECT * FROM flex_shop_art WHERE site_id='.$cpt.' '.$r_cat.' AND page_id = '.$page.' AND  visible ="O"'); // AND lg="'.$lg.'"
$rowCount = $reponse->rowCount(); // nb total requet

$Affart = 12; // nb d'article a afficher par page
if ($style == "style_1" ) { $Affart = 12; }
if ($style == "style_2" ) { $Affart = 50; }
if ($style == "style_3" ) { $Affart = 8; }

$Affpage = ceil($rowCount/$Affart);

// req affichage des articles de cette page (en fonction de la pagination)
$Limit_1 = ($pag -1)*$Affart;
$reponse = $bdd->query('SELECT * FROM flex_shop_art WHERE site_id='.$cpt.' '.$r_cat.' AND visible ="O" AND page_id = '.$page.' ORDER BY '.$order.' '.$ord.' LIMIT '.$Limit_1.','.$Affart.''); //AND lg="'.$lg.'"

// req affichage menu   
$reponse2 = $bdd->query('SELECT * FROM flex_shop_cat WHERE id_site='.$cpt.' AND lg="'.$lg.'" AND visible ="O" AND menu_key < 200 ORDER BY menu_key');


$page_titre = "So sánh giá tốt nhất ".$page_title[''.$lg.''];
while ($donnees2 = $reponse2->fetch())
	{
		// liste des champs de la base de donnée
		if (isset($_GET['cat'])) { $var_1 = $_GET['cat']; } else { $var_1=""; }
		if ( $donnees2['id_menu'] == $var_1 ) { $cat_titre = $donnees2['item_menu']; } else { $cat_titre = ""; }
		$cat_list ["".$donnees2['id_menu'].""] = $donnees2['item_menu'] ;
	}
    $page_title['fr'] = $page_title['en'] = $page_title['vi'] = $br." ".$page_titre." ".$search;




// ===================================================================

    //$magasin = $magasins[$cat_id];
    $filename = "images/shop/$cat_id-cover.webp";
    $photo = "themes/$theme/imgs/no-pic.jpg";
    if (file_exists($filename)) { $photo = $filename; }

    $poll_array = [];
    $poll_labels = [
        'average' => ['label' => 'Trung bình<br>Average'],
        'product_quality' => ['label' => 'Chất lượng sản phẩm <br>(Product Quality)'],
        'pricing' => ['label' => 'Giá cả và khuyến mãi <br>(Pricing & Promotions)'],
        'customer_service' => ['label' => 'Dịch vụ khách hàng <br>(Customer Service)'],
        'cleanliness' => ['label' => 'Sự sạch sẽ và vệ sinh <br>(Cleanliness & Hygiene)'],
        'layout' => ['label' => 'Sắp xếp và dễ tiếp cận <br>(Layout & Accessibility)'],
        'location' => ['label' => 'Vị trí và tiện ích <br>(Location & Amenities)'],
        'shopping_experience' => ['label' => 'Trải nghiệm mua sắm <br>(Shopping Experience)'],
        'environment_commitment' => ['label' => 'Cam kết bảo vệ môi trường và xã hội <br>(Environmental & Social Responsibility)'],
        'loyalty_program' => ['label' => 'Chương trình khách hàng thân thiết <br>(Loyalty Program)']
    ];

// ===================================================================

$content['content'] ="
<div id=\"content\">
	<div id=\"bloc\">
    <h1>".$page_title[''.$lg.'']." $cat_titre</h1>
		<div id=\"bloc_100\">
            <div id=\"col_3\"></div>
            <div id=\"col_2\" style=\"display:none\"></div>
                <!--div id=\"col_1b\">
                <div id=\"col_1\"-->
                <div class=\"big center\" >$msg</div>
                	<!-- search bar -->
                    <div id=\"search_bar\">
                    <div id=\"search_bar_g\" style=\"text-align:left\">
                    <!--FORM action=\"#\" name=\"select\" id=\"select\">
                        <label for=\"cat\">Chọn một siêu thị từ danh sách </label>
                        <SELECT name=\"cat\" size=\"1\" style=\"text-align:left\" onChange=\"location = this.options[this.selectedIndex].value;\">
                            <OPTION value=\"$page_produit?br=$br&lg=$lg&s=$style&o=$order\">&mdash; ".SHOP_14." &mdash;</OPTION>
                            <OPTION style=\"color:blue\" value=\"$page_produit?br=$br&lg=$lg&s=$style&o=$order\">".SHOP_15."</OPTION>";
                            // liste des champs de la base de donnée des catégories
                            if (isset($_GET['cat'])) { $cat_selected = $_GET['cat']; } else { $cat_selected = "";}
                            foreach ($cat_list as $cat => $category)  {
                                if ($cat == $cat_selected) {
                                    $content['content'].="<OPTION value=\"$page_produit?br=".$br."&cat=$cat&lg=$lg&s=$style&o=$order\" selected>$category</OPTION>";
                                }
                                else {
                                    $content['content'].="<OPTION value=\"$page_produit?br=".$br."&cat=$cat&lg=$lg&s=$style&o=$order\">$category</OPTION>";
                                }
                            }
                        $content['content'] .="</SELECT> và bỏ phiếu bằng cách di chuyển thanh trượt từ 1 đến 9.
                    </FORM-->

                    <FORM action=\"#\" name=\"select\" id=\"select\">
                        <SELECT name=\"cat\" size=\"1\" style=\"text-align:left\" onChange=\"location = this.options[this.selectedIndex].value;\">
                            <OPTION value=\"$page_produit?br=$br&lg=$lg&s=$style&o=$order\">&mdash; ".SHOP_14." &mdash;</OPTION>
                            <OPTION style=\"color:blue\" value=\"$page_produit?br=$br&lg=$lg&s=$style&o=$order\">".SHOP_15."</OPTION>";
                            // liste des champs de la base de donnée des catégories
                            if (isset($_GET['cat'])) { $cat_selected = $_GET['cat']; } else { $cat_selected = "";}
                            foreach ($cat_list as $cat => $category)  {
                                if ($cat == $cat_selected) {
                                    $content['content'].="<OPTION value=\"$page_produit?br=".$br."&cat=$cat&lg=$lg&s=$style&o=$order\" selected>$category</OPTION>";
                                }
                                else {
                                    $content['content'].="<OPTION value=\"$page_produit?br=".$br."&cat=$cat&lg=$lg&s=$style&o=$order\">$category</OPTION>";
                                }
                            }
                            $content['content'] .="<!--OPTION style=\"color:red\" value=\"$page_produit?cat=promo&lg=$lg&s=$style&o=$order\"> Promotion / Giảm</OPTION-->
                        </SELECT>
                        <SELECT name=\"cat\" size=\"1\" style=\"text-align:left\" onChange=\"location = this.options[this.selectedIndex].value;\">
                        <OPTION value=\"$page_produit?$cat_id&lg=$lg&s=$style&o=$order\">&mdash; Brands &mdash;</OPTION>
                        <OPTION style=\"color:blue\" value=\"$page_produit?$cat_id&lg=$lg&s=$style&o=$order\">".SHOP_15."</OPTION>";
                        // liste des marques de la base de donnée des produits
                        $reponse_brand = $bdd->query('SELECT DISTINCT brand FROM flex_shop_art WHERE site_id='.$cpt.' ');
                        
                        while ($donnees_brand = $reponse_brand->fetch())
                            {
                                if ($donnees_brand['brand']!= "") {
                                    if ($br == $donnees_brand['brand']) {
                                        $content['content'] .="
                                        <OPTION style=\"\" value=\"$page_produit?$cat_id"."br=".urlencode($donnees_brand['brand'])."&lg=$lg&s=$style&o=$order\" selected>".$donnees_brand['brand']."</OPTION>";
                                    }
                                    else {
                                        $content['content'] .="
                                        <OPTION style=\"\" value=\"$page_produit?$cat_id"."br=".urlencode($donnees_brand['brand'])."&lg=$lg&s=$style&o=$order\">".$donnees_brand['brand']."</OPTION>";
                                    }
                                }
                            }
                        $content['content'] .="</SELECT>
                        <SELECT name=\"price\" style=\"text-align:left\" onChange=\"location = this.options[this.selectedIndex].value;\">
                            <OPTION>&mdash; Thời kỳ &mdash;</OPTION>
                        </SELECT>
                        <!--SELECT name=\"price\" style=\"text-align:left\" onChange=\"location = this.options[this.selectedIndex].value;\">
                            <OPTION>&mdash; Giá &mdash;</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&br=$br&s=$style&o=$order&price=\">".SHOP_15."</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00000-00001\">&lt; 100 000 $devise</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00001-00003\">100 000 $devise - 300 000 $devise</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00003-00005\">300 000 $devise - 500 000 $devise</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00005-00007\">500 000 $devise - 700 000 $devise</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00007-00010\">700 000 $devise - 1 tr</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00010-00020\">1 tr - 2 tr</OPTION>
                            <OPTION value=\"$page_produit?$cat_id&s=$style&o=$order&price=00020-99999\">> 2 tr</OPTION>
                        </SELECT-->
                    </FORM>

                    </div>
                    </div>
            <p style=\"text-align: center; width:100% \"><a href=\"$lg/binh-chon-top-tot-nhat-sieu-thi.html\">Bỏ phiếu ngay bây giờ (bạn phải mở một tài khoản miễn phí)</a></p>
            <div style=\"clear:both; width:100%; overflow: auto; \">
			<article>
				<table>
					<thead>
						<tr>
							<th></th>";
                            $i=-1;
							foreach ($poll_labels as $id => $item) {
                                $i++;
								$filename = "themes/$theme/imgs/poll-$i.webp";
 								$photo = file_exists($filename) ? $filename : "themes/$theme/imgs/pixel.webp";
								$content['content'] .= "<th><img src=\"".$photo."\" alt=\"".$item['label']."\"><br>".$item['label']."</th>";
							}
							$content['content'] .= "</tr>
					</thead>
					<tbody>";
					$i=0;
					foreach ($magasins as $produitId => $produitNom) {
						//$filename = "images/shop/$produitId-cover.webp";
						//$photo = "themes/$theme/imgs/no-pic.jpg";
						//$photo = $filename;
						//$i++;
						$filename = "images/shop/$produitId-cover.webp";
						$photo = file_exists($filename) ? $filename : "themes/$theme/imgs/no-pic.jpg";
						$content['content'] .= "<tr>
							<td class=\"td_1\"><img src=\"".$photo."\" alt=\"$produitNom\"><br>$i $produitNom</td>";

                            // Récupérer la valeur de poll pour ce magasin               
                            $select = $bdd->prepare("SELECT poll FROM giatot_poll WHERE id_shop = :id_shop");
                            $select->execute(['id_shop' => $produitId]);
                            //$result = $select->fetch(PDO::FETCH_ASSOC);
                            $results = $select->fetchAll(PDO::FETCH_COLUMN);
                            $poll_array = [];

                            if ($results) {
                                foreach ($results as $poll) {
                                    $poll_array[] = str_split($poll); // Découpe en 9 chiffres
                                }
                            
                                // Initialisation du tableau de moyennes
                                $moyennes = [];
                            
                                // Pour chaque position (0 à 8)
                                for ($i = 0; $i < 9; $i++) {
                                    $somme = 0;
                                    $count = 0;
                            
                                    foreach ($poll_array as $vote) {
                                        if (isset($vote[$i]) && is_numeric($vote[$i])) {
                                            $somme += (int)$vote[$i];
                                            $count++;
                                        }
                                    }
                            
                                    $moyennes[$i] = $count > 0 ? round($somme / $count, 2) : null;
                                }
                            } else {
                                // Aucun vote : valeur par défaut
                                $poll_array[] = array_fill(0, 9, '5');
                                $moyennes = array_fill(0, 9, 5);
                            }

                           // Calcul de la moyenne générale
                            $sum = 0;
                            $count = 0;
                            for ($i = 0; $i <= 8; $i++) {
                                if (isset($moyennes[$i])) {
                                    $sum += $moyennes[$i];
                                    $count++;
                                }
                            }
                            $average = $count > 0 ? round($sum / $count, 1) : 0;

                            // Déterminer l'image et la couleur pour la moyenne générale
                            if ($average > 6) {
                                $ratcolor = "#15a019"; $ratimg = "good.png";
                            } 
                            elseif ($average < 4) {
                                $ratcolor = "#FF0000"; $ratimg = "bad.png";
                            } 
                            else {
                                $ratcolor = "#f37a7a"; $ratimg = "fair.png";
                            }
                            $content['content'] .= "<td style=\"background-color:#fcc477;width: 9%;\"><img src=\"themes/$theme/imgs/$ratimg\" class=\"icon\" alt=\"$average\"><br>$average</td>";

                            // Ensuite, les autres moyennes
                            for ($i = 0; $i <= 8; $i++) {
                                if ($moyennes[$i] > 6) {
                                    $ratcolor = "#15a019"; $ratimg = "good.png";
                                } 
                                elseif ($moyennes[$i] < 4) {
                                    $ratcolor = "#FF0000"; $ratimg = "bad.png";
                                } 
                                else {
                                    $ratcolor = "#f37a7a"; $ratimg = "fair.png";
                                }

                                $val = isset($moyennes[$i]) ? $moyennes[$i] : '';
                                $content['content'] .= "<td style=\"width: 9%;\"><img src=\"themes/$theme/imgs/$ratimg\" class=\"icon\" alt=\"$val\"><br>$val</td>";
                            }
						$content['content'] .= "</tr>";
					}
				    $content['content'] .= "
					</tbody>
				</table>
			</article>
			</div>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
		</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var table = document.querySelector('#content table');
	if (!table) return;

	table.querySelectorAll('td, th').forEach(function (cell) {
		cell.addEventListener('mouseenter', function () {
			var index = cell.cellIndex;
			table.querySelectorAll('tr').forEach(function (row) {
				var target = row.children[index];
				if (target) target.classList.add('col-hover');
			});
		});
		cell.addEventListener('mouseleave', function () {
			var index = cell.cellIndex;
			table.querySelectorAll('tr').forEach(function (row) {
				var target = row.children[index];
				if (target) target.classList.remove('col-hover');
			});
		});
	});
});
</script>	

<script>
;( function( $ ) {

	$( '.swipebox' ).swipebox();

} )( jQuery );
</script>

<script>
  // Mise à jour dynamique des valeurs
  const sliders = document.querySelectorAll('input[type=\"range\"]');
  sliders.forEach(slider => {
    const span = document.getElementById(slider.id + '_value');
    slider.oninput = function() {
      span.textContent = slider.value;
    }
  });
</script>";

$content['fr'] = $content['en'] = $content['vi'] = $content['content'];

/*<style>
  #poll span { font-size:2em; color:orange; margin-left:10px }
</style>*/
?>